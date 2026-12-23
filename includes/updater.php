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
 * Private release assets need the token, but GitHub redirects to a signed S3 URL that rejects
 * an Authorization header. So resolve the redirect with the token, then download without it.
 */
add_filter( 'upgrader_pre_download', function ( $reply, $package ) {
	if ( false !== $reply || 0 !== strpos( (string) $package, 'https://api.github.com/repos/' . VFC_GH_REPO . '/releases/assets/' ) ) {
		return $reply;
	}
	$res = wp_remote_get( $package, array(
		'timeout'     => 15,
		'redirection' => 0,
		'headers'     => array(
			'Authorization' => 'Bearer ' . vfc_gh_token(),
			'Accept'        => 'application/octet-stream',
			'User-Agent'    => 'varsity-free-courses',
		),
	) );
	$loc = wp_remote_retrieve_header( $res, 'location' );
	if ( ! $loc ) {
		return new WP_Error( 'vfc_gh_download', 'Could not download the release from GitHub (HTTP ' . wp_remote_retrieve_response_code( $res ) . '). Check the token under Free Courses → Updates.' );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	return download_url( $loc, 120 );
}, 10, 2 );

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
