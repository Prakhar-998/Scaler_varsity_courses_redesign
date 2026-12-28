<?php
/**
 * Plugin Name:       Varsity Free Courses
 * Description:       Free text courses with a one-time lead form, lesson navigation, quick checks and a final assessment, under /free-courses/.
 * Version:           0.26.4
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Prakhar Jaiswal
 * Text Domain:       varsity-free-courses
 * Update URI:        https://github.com/Prakhar-998/Scaler_varsity_courses_redesign
 */

defined( 'ABSPATH' ) || exit;

define( 'VFC_VERSION', '0.26.4' );
define( 'VFC_LESSON_SEGMENT', 'lesson' ); // old 0.12.0-0.25.x lesson URLs /free-courses/<course>/lesson/<lesson>/ now 301 to /free-courses/<course>/<lesson>/
define( 'VFC_REWRITE_VER', 3 );
define( 'VFC_FILE', __FILE__ );
define( 'VFC_DIR', plugin_dir_path( __FILE__ ) );
define( 'VFC_URL', plugin_dir_url( __FILE__ ) );

require_once VFC_DIR . 'includes/settings.php';
require_once VFC_DIR . 'includes/post-types.php';
require_once VFC_DIR . 'includes/meta.php';
require_once VFC_DIR . 'includes/helpers.php';
require_once VFC_DIR . 'includes/frontend.php';
require_once VFC_DIR . 'includes/seo.php';
require_once VFC_DIR . 'includes/pressprimer.php';
require_once VFC_DIR . 'includes/screens.php';
require_once VFC_DIR . 'includes/nav-badge.php';
require_once VFC_DIR . 'includes/leads.php';
require_once VFC_DIR . 'includes/certificate-design.php';
require_once VFC_DIR . 'includes/importer.php';
require_once VFC_DIR . 'includes/updater.php';

register_activation_hook( __FILE__, function () {
	vfc_register_post_types();
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, function () {
	flush_rewrite_rules();
} );
