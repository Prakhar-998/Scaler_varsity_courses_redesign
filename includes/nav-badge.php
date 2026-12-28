<?php
/**
 * Header menu badge (0.26.1): a small animated tag ("New" by default, Settings → Header menu badge) after the
 * theme's menu item that links to the free courses page, on every blog page. The menu itself belongs to the
 * theme (Blocksy); this only adds a <span> to that item's title and a few lines of CSS.
 */
defined( 'ABSPATH' ) || exit;

/** True if a menu item links to the free courses hub (/<base>/), whatever the host or trailing slash. */
function vfc_nav_is_hub_link( $url ) {
	$path = trim( (string) wp_parse_url( (string) $url, PHP_URL_PATH ), '/' );
	$base = trim( (string) vfc_opt( 'base_slug' ), '/' );
	return '' !== $base && ( $path === $base || substr( $path, -strlen( '/' . $base ) ) === '/' . $base );
}

add_filter( 'nav_menu_item_title', function ( $title, $item ) {
	$badge = trim( (string) vfc_opt( 'nav_badge' ) );
	if ( '' === $badge || is_admin() || empty( $item->url ) || ! vfc_nav_is_hub_link( $item->url ) || false !== strpos( $title, 'vfc-navnew' ) ) {
		return $title;
	}
	return $title . '<span class="vfc-navnew"><i aria-hidden="true"></i>' . esc_html( $badge ) . '</span>';
}, 10, 2 );

add_action( 'wp_head', function () {
	if ( '' === trim( (string) vfc_opt( 'nav_badge' ) ) ) {
		return;
	}
	?>
<style id="vfc-navnew-css">
.vfc-navnew{position:relative;display:inline-flex;align-items:center;gap:5px;margin-left:7px;padding:4px 7px 4px 6px;border-radius:4px;background:linear-gradient(135deg,#ff5a1f 0%,#ff7a2f 100%);color:#fff;font-size:10px;font-weight:700;line-height:1;letter-spacing:.07em;text-transform:uppercase;vertical-align:middle;overflow:hidden;box-shadow:0 2px 10px rgba(255,90,31,.35);transform:translateY(-1px)}
.vfc-navnew i{position:relative;flex:none;width:6px;height:6px;border-radius:50%;background:#fff}
.vfc-navnew i::after{content:"";position:absolute;inset:0;border-radius:50%;background:#fff;animation:vfc-navnew-ping 1.8s cubic-bezier(0,0,.2,1) infinite}
.vfc-navnew::after{content:"";position:absolute;top:0;bottom:0;left:-70%;width:45%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.6),transparent);transform:skewX(-20deg);animation:vfc-navnew-shine 3.6s ease-in-out infinite}
a:hover>.vfc-navnew,a:focus-visible>.vfc-navnew{box-shadow:0 3px 14px rgba(255,90,31,.5)}
@keyframes vfc-navnew-ping{0%{transform:scale(1);opacity:.75}80%,100%{transform:scale(2.6);opacity:0}}
@keyframes vfc-navnew-shine{0%,55%{left:-70%}100%{left:130%}}
@media (prefers-reduced-motion:reduce){.vfc-navnew i::after,.vfc-navnew::after{animation:none;display:none}}
</style>
	<?php
}, 100 );
