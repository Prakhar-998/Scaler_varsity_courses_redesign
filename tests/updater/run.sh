#!/usr/bin/env bash
# Update test: installs the plugin from this checkout in a throwaway WordPress,
# then updates it to a fake next release through the real WordPress upgrader,
# with GitHub mocked (tests/updater/mock-github.php) and a storage server that,
# like S3, rejects requests carrying Authorization.
#
# Runs four ways: with and without Git Updater active (it is installed on the
# live site and broke updates in 0.5.1-0.6.1), and with ZipArchive and PclZip.
#
#   PHP=/path/to/php tests/updater/run.sh        (PHP defaults to `php`)
#
# Needs network access to wordpress.org and github.com. Exits non-zero on failure.
set -euo pipefail
PHP="${PHP:-php}"
REPO="$(cd "$(dirname "$0")/../.." && pwd)"
WORK="$(mktemp -d)"
PORT=8900
SRV=""
trap 'kill $SRV 2>/dev/null || true; [ -n "${KEEP:-}" ] && echo "kept $WORK" || rm -rf "$WORK"' EXIT
WP() { "$PHP" -d memory_limit=512M "$WORK/wp-cli.phar" --path="$WORK/wp" "$@"; }

cd "$WORK"
curl -fsSL -o wp.zip https://wordpress.org/latest.zip
curl -fsSL -o sqlite.zip https://downloads.wordpress.org/plugin/sqlite-database-integration.latest-stable.zip
curl -fsSL -o wp-cli.phar https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
# Pinned: 15.0.2 reproduces the live site's failure (its upgrader_pre_download hook returns false).
curl -fsSL -o gu.zip https://github.com/afragen/git-updater/releases/download/15.0.2/git-updater-15.0.2.zip
unzip -q wp.zip && mv wordpress wp
(cd wp/wp-content/plugins && unzip -q ../../../sqlite.zip && unzip -q ../../../gu.zip)
GU_DIR="$(cd wp/wp-content/plugins && ls -d git-updater* | head -1)"
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$WORK/wp/wp-content/plugins/sqlite-database-integration#" \
    -e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#" \
    wp/wp-content/plugins/sqlite-database-integration/db.copy > wp/wp-content/db.php
WP config create --dbname=wp --dbuser=x --dbpass=x --skip-check --quiet
WP core install --url="http://127.0.0.1:8899" --title=T --admin_user=admin --admin_password=admin --admin_email=a@example.com --skip-email --quiet
mkdir -p wp/wp-content/mu-plugins && cp "$REPO/tests/updater/mock-github.php" wp/wp-content/mu-plugins/

# Two builds of this checkout, zipped like CI does: "installed" and the next "release".
CUR="$(grep -m1 -E '^\s*\*\s*Version:' "$REPO/varsity-free-courses.php" | awk '{print $NF}')"
NEXT="$(echo "$CUR" | awk -F. '{print $1"."$2"."$3+1}')"
export VFC_TEST_RELEASE="$NEXT"   # read by mock-github.php in every WP-CLI call
build() { # version, output zip
	rm -rf src && mkdir src && (cd "$REPO" && git ls-files -z | xargs -0 tar cf -) | (cd src && tar xf -)
	(cd src && sed -i.bak -E "s/^( \* Version: +)[0-9.]+/\1$1/; s/define\( 'VFC_VERSION', '[0-9.]+' \);/define( 'VFC_VERSION', '$1' );/" varsity-free-courses.php && rm -f varsity-free-courses.php.bak \
		&& cp "$REPO/.gitattributes" . && git init -q && git add -A && git -c user.name=t -c user.email=t@t commit -qm t \
		&& git archive --format=zip --prefix=Scaler_varsity_courses_redesign/ -o "$2" HEAD)
}
mkdir -p srv && build "$CUR" "$WORK/installed.zip" && build "$NEXT" "$WORK/srv/varsity-free-courses.zip"
cp "$REPO/tests/updater/storage-router.php" srv/router.php
(cd srv && exec "$PHP" -S 127.0.0.1:$PORT router.php >/dev/null 2>&1) & SRV=$!
sleep 1

fail=0
for gu in on off; do for unzip in ziparchive pclzip; do
	rm -rf wp/wp-content/plugins/Scaler_varsity_courses_redesign
	(cd wp/wp-content/plugins && unzip -q "$WORK/installed.zip")
	WP plugin activate Scaler_varsity_courses_redesign --quiet
	WP option update vfc_github_token test-token --quiet
	WP option delete vfc_gh_download --quiet >/dev/null 2>&1 || true
	WP transient delete --all --quiet; WP transient delete --all --network --quiet
	if [ "$gu" = on ]; then WP plugin activate "$GU_DIR" --quiet; else WP plugin deactivate "$GU_DIR" --quiet >/dev/null 2>&1 || true; fi
	if [ "$unzip" = pclzip ]; then echo "<?php add_filter( 'unzip_file_use_ziparchive', '__return_false', 1 );" > wp/wp-content/mu-plugins/force-pclzip.php; else rm -f wp/wp-content/mu-plugins/force-pclzip.php; fi
	WP plugin update Scaler_varsity_courses_redesign >/dev/null 2>&1 || true
	got="$(WP plugin get Scaler_varsity_courses_redesign --field=version)"
	if [ "$got" = "$NEXT" ]; then echo "PASS  git-updater=$gu unzip=$unzip  $CUR -> $NEXT"
	else echo "FAIL  git-updater=$gu unzip=$unzip  still $got"; WP option get vfc_gh_download --format=json || true; fail=1; fi
done; done
exit $fail
