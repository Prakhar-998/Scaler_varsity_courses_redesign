<?php
/**
 * Updates from GitHub releases (private repo).
 *
 * Flow: push a tag vX.Y.Z → GitHub Actions attaches varsity-free-courses.zip to a release →
 * WordPress shows "Update available" on Plugins (or updates itself if auto-updates are on).
 * Needs a read-only fine-grained token: Free Courses → Updates.
 */

defined( 'ABSPATH' ) || exit;

const VFC_GH_REPO = 'Prakhar-998/Scaler_varsity_courses_redesign';

function vfc_gh_token() {
	if ( defined( 'VFC_GITHUB_TOKEN' ) && VFC_GITHUB_TOKEN ) {
		return VFC_GITHUB_TOKEN;
	}
	return (string) get_option( 'vfc_github_token', '' );
}

/** Latest release (cached 30 min). Returns array or null. */
function vfc_gh_latest( $force = false ) {
	$cached = get_site_transient( 'vfc_gh_latest' );
	if ( ! $force && false !== $cached ) {
		return $cached ?: null;
	}
	$token = vfc_gh_token();
	if ( ! $token ) {
		return null;
	}
	$res = wp_remote_get( 'https://api.github.com/repos/' . VFC_GH_REPO . '/releases/latest', array(
		'timeout' => 10,
		'headers' => array(
			'Authorization' => 'Bearer ' . $token,
			'Accept'        => 'application/vnd.github+json',
			'User-Agent'    => 'varsity-free-courses',
		),
	) );
	$code = wp_remote_retrieve_response_code( $res );
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	$out  = null;
	if ( 200 === $code && ! empty( $data['tag_name'] ) ) {
		foreach ( (array) ( $data['assets'] ?? array() ) as $a ) {
			if ( substr( $a['name'], -4 ) === '.zip' ) {
				$out = array(
					'version'   => ltrim( $data['tag_name'], 'v' ),
					'asset_api' => $a['url'],
					'html_url'  => $data['html_url'],
					'notes'     => (string) ( $data['body'] ?? '' ),
					'published' => (string) ( $data['published_at'] ?? '' ),
				);
				break;
			}
		}
	}
	update_option( 'vfc_gh_status', array( 'time' => time(), 'code' => (int) $code, 'version' => $out['version'] ?? '' ), false );
	set_site_transient( 'vfc_gh_latest', $out ?: 0, 30 * MINUTE_IN_SECONDS );
	return $out;
}

/** WP 5.8+: plugins with "Update URI: https://github.com/…" ask this filter. */
add_filter( 'update_plugins_github.com', function ( $update, $plugin_data, $plugin_file ) {
	if ( plugin_basename( VFC_FILE ) !== $plugin_file ) {
		return $update;
	}
	$rel = vfc_gh_latest();
	if ( ! $rel ) {
		return $update;
	}
	return array(
		'slug'    => dirname( $plugin_file ),
		'version' => $rel['version'],
		'url'     => $rel['html_url'],
		'package' => $rel['asset_api'],
	);
}, 10, 3 );

/**
 * Download a private release asset ourselves.
 *
 * GitHub answers the asset URL (with the token) with a redirect to a signed
 * storage URL that rejects an Authorization header, so: ask GitHub with the
 * token, then fetch the redirect target with no Authorization header at all,
 * even if another plugin (Git Updater is installed on the site) tries to add
 * one.
 *
 * Runs late (PHP_INT_MAX - 10), after other plugins' download hooks: Git
 * Updater's hook returns false unconditionally, which threw away our download
 * when we ran first (0.5.1–0.6.1), so WordPress fetched the asset URL itself
 * and got JSON instead of a zip (PCLZIP_ERR_BAD_FORMAT). If an earlier hook
 * already produced a valid zip, we keep it. The file is checked to be a real
 * zip before WordPress unpacks it, and every attempt is recorded for
 * Free Courses → Updates.
 */
function vfc_gh_download( $reply, $package ) {
	if ( 0 !== strpos( (string) $package, 'https://api.github.com/repos/' . VFC_GH_REPO . '/releases/assets/' ) ) {
		return $reply;
	}
	if ( is_string( $reply ) && file_exists( $reply ) && true === vfc_zip_check( $reply ) ) {
		return $reply;
	}
	unset( $GLOBALS['vfc_gh_tmp'] );
	$fail = function ( $why ) {
		update_option( 'vfc_gh_download', array( 'time' => time(), 'ok' => false, 'note' => $why ), false );
		return new WP_Error( 'vfc_gh_download', 'Update download failed: ' . $why . ' (details under Free Courses → Updates)' );
	};
	$token = vfc_gh_token();
	if ( ! $token ) {
		return $fail( 'no GitHub token saved.' );
	}

	$res = wp_remote_get( $package, array(
		'timeout'     => 20,
		'redirection' => 0,
		'headers'     => array(
			'Authorization' => 'Bearer ' . $token,
			'Accept'        => 'application/octet-stream',
			'User-Agent'    => 'varsity-free-courses',
		),
	) );
	if ( is_wp_error( $res ) ) {
		return $fail( 'GitHub request failed: ' . $res->get_error_message() );
	}
	$code = (int) wp_remote_retrieve_response_code( $res );
	$loc  = (string) wp_remote_retrieve_header( $res, 'location' );

	require_once ABSPATH . 'wp-admin/includes/file.php';
	$tmp = wp_tempnam( 'varsity-free-courses.zip' );
	if ( ! $tmp ) {
		return $fail( 'could not create a temporary file.' );
	}

	if ( $loc ) {
		$strip = function ( $args, $url ) use ( $loc ) {
			if ( $url === $loc && ! empty( $args['headers'] ) && is_array( $args['headers'] ) ) {
				foreach ( array_keys( $args['headers'] ) as $h ) {
					if ( 'authorization' === strtolower( $h ) ) {
						unset( $args['headers'][ $h ] );
					}
				}
			}
			return $args;
		};
		add_filter( 'http_request_args', $strip, PHP_INT_MAX, 2 );
		$dl = wp_remote_get( $loc, array(
			'timeout'  => 120,
			'stream'   => true,
			'filename' => $tmp,
			'headers'  => array( 'User-Agent' => 'varsity-free-courses' ),
		) );
		remove_filter( 'http_request_args', $strip, PHP_INT_MAX );
		if ( is_wp_error( $dl ) ) {
			wp_delete_file( $tmp );
			return $fail( 'file download failed: ' . $dl->get_error_message() );
		}
		$code = (int) wp_remote_retrieve_response_code( $dl );
		$type = (string) wp_remote_retrieve_header( $dl, 'content-type' );
	} elseif ( 200 === $code ) {
		file_put_contents( $tmp, wp_remote_retrieve_body( $res ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$type = (string) wp_remote_retrieve_header( $res, 'content-type' );
	} else {
		wp_delete_file( $tmp );
		return $fail( 'GitHub answered HTTP ' . $code . ' without a download link. Check the token has Contents: Read-only on the repo.' );
	}

	$head = (string) file_get_contents( $tmp, false, null, 0, 200 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( 200 !== $code || 0 !== strpos( $head, "PK\x03\x04" ) ) {
		wp_delete_file( $tmp );
		$peek = trim( preg_replace( '/[^\x20-\x7E]+/', ' ', $head ) );
		return $fail( 'got HTTP ' . $code . ( $type ? ', ' . $type : '' ) . ' instead of a zip' . ( $peek ? ': "' . mb_substr( $peek, 0, 120 ) . '"' : '' ) . '.' );
	}
	clearstatcache( true, $tmp );
	$bytes = (int) filesize( $tmp );
	$check = vfc_zip_check( $tmp );
	if ( true !== $check ) {
		wp_delete_file( $tmp );
		return $fail( 'downloaded ' . $bytes . ' bytes starting like a zip, but ' . $check );
	}
	$GLOBALS['vfc_gh_tmp'] = array( 'path' => $tmp, 'bytes' => $bytes, 'md5' => md5_file( $tmp ) );
	update_option( 'vfc_gh_download', array(
		'time' => time(),
		'ok'   => true,
		'note' => 'Downloaded and tested a ' . $bytes . '-byte zip (md5 ' . substr( $GLOBALS['vfc_gh_tmp']['md5'], 0, 8 ) . ', unzip via ' . ( class_exists( 'ZipArchive', false ) ? 'ZipArchive' : 'PclZip' ) . ').',
	), false );
	return $tmp;
}
add_filter( 'upgrader_pre_download', 'vfc_gh_download', PHP_INT_MAX - 10, 2 );

/**
 * True if the file opens as a complete zip, else a short reason.
 * Uses the same library WordPress will use to unpack it.
 */
function vfc_zip_check( $file ) {
	if ( class_exists( 'ZipArchive', false ) ) {
		$z = new ZipArchive();
		$r = $z->open( $file );
		if ( true !== $r ) {
			return 'ZipArchive could not open it (code ' . (int) $r . ').';
		}
		$n = $z->numFiles;
		$z->close();
		return $n > 0 ? true : 'the zip is empty.';
	}
	require_once ABSPATH . 'wp-admin/includes/class-pclzip.php';
	$p    = new PclZip( $file );
	$list = $p->listContent();
	return is_array( $list ) && $list ? true : 'PclZip could not read it: ' . $p->errorInfo( true );
}

/**
 * Runs last on the same hook: records what WordPress will actually unpack.
 * If another plugin swapped our file for its own, or changed it, this says so.
 */
add_filter( 'upgrader_pre_download', function ( $reply, $package ) {
	if ( 0 !== strpos( (string) $package, 'https://api.github.com/repos/' . VFC_GH_REPO . '/releases/assets/' ) ) {
		return $reply;
	}
	$ours = $GLOBALS['vfc_gh_tmp'] ?? null;
	if ( is_wp_error( $reply ) ) {
		$note = 'final result is an error: ' . $reply->get_error_message();
	} elseif ( ! is_string( $reply ) ) {
		$note = 'final result is not a file (' . gettype( $reply ) . '), so WordPress downloaded the package itself.';
	} elseif ( ! $ours || $reply !== $ours['path'] ) {
		$note = 'another plugin replaced our download with ' . basename( $reply ) . ( file_exists( $reply ) ? ' (' . filesize( $reply ) . ' bytes, ' . ( true === vfc_zip_check( $reply ) ? 'valid zip' : 'not a valid zip' ) . ')' : ' (missing)' ) . '.';
	} else {
		clearstatcache( true, $reply );
		$same = file_exists( $reply ) && md5_file( $reply ) === $ours['md5'];
		$note = $same ? 'WordPress gets our tested zip unchanged.' : 'our zip was changed or removed before WordPress got it.';
	}
	$dl          = get_option( 'vfc_gh_download', array() );
	$dl['final'] = $note;
	update_option( 'vfc_gh_download', $dl, false );
	return $reply;
}, PHP_INT_MAX, 2 );

/**
 * WordPress asks this filter just before it unzips. Check our file once more
 * at that moment, so we know whether it was still intact.
 */
add_filter( 'unzip_file_use_ziparchive', function ( $use ) {
	$ours = $GLOBALS['vfc_gh_tmp'] ?? null;
	if ( $ours ) {
		clearstatcache( true, $ours['path'] );
		$ok           = file_exists( $ours['path'] ) && md5_file( $ours['path'] ) === $ours['md5'];
		$dl           = get_option( 'vfc_gh_download', array() );
		$dl['unzip']  = ( $ok ? 'Intact' : 'Changed or missing' ) . ' when unzip started; WordPress will use ' . ( $use && class_exists( 'ZipArchive', false ) ? 'ZipArchive' : 'PclZip' ) . '.';
		update_option( 'vfc_gh_download', $dl, false );
	}
	return $use;
}, PHP_INT_MAX );

/** Whatever folder name the zip uses, install into the folder this plugin already lives in. */
add_filter( 'upgrader_source_selection', function ( $source, $remote_source, $upgrader, $extra ) {
	if ( empty( $extra['plugin'] ) || plugin_basename( VFC_FILE ) !== $extra['plugin'] ) {
		return $source;
	}
	global $wp_filesystem;
	$want = trailingslashit( $remote_source ) . dirname( $extra['plugin'] ) . '/';
	if ( untrailingslashit( $source ) === untrailingslashit( $want ) ) {
		return $source;
	}
	return $wp_filesystem->move( $source, $want, true ) ? $want : new WP_Error( 'vfc_rename', 'Could not rename the update folder.' );
}, 10, 4 );

/* ---------- Free Courses → Updates ---------- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=vfc_course', 'Updates', 'Updates', 'manage_options', 'vfc-updates', 'vfc_updates_page' );
}, 30 );

function vfc_updates_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msg = '';
	if ( isset( $_POST['vfc_updates_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['vfc_updates_nonce'] ), 'vfc_updates' ) ) {
		if ( isset( $_POST['vfc_token'] ) && '' !== trim( wp_unslash( $_POST['vfc_token'] ) ) ) { // phpcs:ignore
			update_option( 'vfc_github_token', sanitize_text_field( wp_unslash( $_POST['vfc_token'] ) ), false ); // phpcs:ignore
		}
		if ( ! empty( $_POST['vfc_clear_token'] ) ) {
			delete_option( 'vfc_github_token' );
		}
		delete_site_transient( 'vfc_gh_latest' );
		delete_site_transient( 'update_plugins' );
		vfc_gh_latest( true );
		wp_update_plugins();
		$msg = 'Checked GitHub.';
	}
	$st   = get_option( 'vfc_gh_status', array() );
	$have = (bool) vfc_gh_token();
	$rel  = $have ? vfc_gh_latest() : null;
	?>
	<div class="wrap">
		<h1>Updates from GitHub</h1>
		<?php if ( $msg ) : ?><div class="notice notice-success"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>
		<p>Installed: <strong><?php echo esc_html( VFC_VERSION ); ?></strong>.
		<?php if ( $rel ) : ?>
			Latest on GitHub: <strong><?php echo esc_html( $rel['version'] ); ?></strong>
			<?php echo version_compare( $rel['version'], VFC_VERSION, '>' ) ? '– <a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">update from Plugins</a>' : '– up to date'; ?>
		<?php elseif ( $have && ! empty( $st['code'] ) ) : ?>
			GitHub answered HTTP <?php echo esc_html( $st['code'] ); ?><?php echo 401 === $st['code'] || 404 === $st['code'] ? ' – the token is wrong, expired, or can\'t see the repo' : ''; ?>.
		<?php endif; ?></p>
		<?php $dl = get_option( 'vfc_gh_download', array() ); ?>
		<?php if ( ! empty( $dl['time'] ) ) : ?>
			<p>Last update download (<?php echo esc_html( wp_date( 'j M Y, H:i', $dl['time'] ) ); ?>): <strong><?php echo $dl['ok'] ? 'worked' : 'failed'; ?></strong> – <?php echo esc_html( $dl['note'] ); ?>
			<?php foreach ( array( 'final' => 'Handed to WordPress', 'unzip' => 'Before unzip' ) as $k => $label ) : ?>
				<?php if ( ! empty( $dl[ $k ] ) ) : ?><br><?php echo esc_html( $label . ': ' . $dl[ $k ] ); ?><?php endif; ?>
			<?php endforeach; ?></p>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'vfc_updates', 'vfc_updates_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="vfc-token">GitHub token</label></th>
					<td><input id="vfc-token" class="regular-text" type="password" name="vfc_token" autocomplete="off" placeholder="<?php echo $have ? 'Saved – leave blank to keep' : 'github_pat_…'; ?>">
					<p class="description">Fine-grained token, repository <code><?php echo esc_html( VFC_GH_REPO ); ?></code> only, permission <em>Contents: Read-only</em>.</p>
					<?php if ( $have ) : ?><label><input type="checkbox" name="vfc_clear_token" value="1"> Remove saved token</label><?php endif; ?></td></tr>
			</table>
			<?php submit_button( $have ? 'Save and check now' : 'Save token' ); ?>
		</form>
	</div>
	<?php
}
