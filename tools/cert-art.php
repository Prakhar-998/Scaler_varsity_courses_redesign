<?php
/**
 * Draws the certificate background (assets/img/cert-bg.jpg): white margin, ember
 * outer frame, cream panel, thin inner rule and ember corner brackets. Run from
 * the repo root:
 *   php tools/cert-art.php
 * The page is A4 landscape, 842 x 595 pt, drawn at 3x. All text, the logo and
 * the QR are placed on top by vfc_cert_layout() in includes/certificate-design.php.
 */

$k    = 3;                 // pixels per pt
$W    = 842 * $k;
$H    = 595 * $k;
$root = dirname( __DIR__ );

$im  = imagecreatetruecolor( $W, $H );
$col = function ( $hex ) use ( $im ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocate( $im, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
};
// Filled box in pt.
$box = function ( $x1, $y1, $x2, $y2, $hex ) use ( $im, $k, $col ) {
	imagefilledrectangle( $im, (int) round( $x1 * $k ), (int) round( $y1 * $k ), (int) round( $x2 * $k ) - 1, (int) round( $y2 * $k ) - 1, $col( $hex ) );
};
// Rectangle outline in pt, drawn inward from the given edge.
$frame = function ( $in, $wpt, $hex ) use ( $box ) {
	$box( $in, $in, 842 - $in, $in + $wpt, $hex );
	$box( $in, 595 - $in - $wpt, 842 - $in, 595 - $in, $hex );
	$box( $in, $in, $in + $wpt, 595 - $in, $hex );
	$box( 842 - $in - $wpt, $in, 842 - $in, 595 - $in, $hex );
};

$ember = '#ee5a24';
$box( 0, 0, 842, 595, '#ffffff' );       // white margin
$box( 9, 9, 833, 586, '#fffaf4' );       // cream panel
$frame( 9, 3, $ember );                  // outer ember frame
$frame( 24, 0.8, '#f2b190' );            // thin inner rule

// Corner brackets: L shapes over the inner rule.
$in = 22; $arm = 50; $t = 3.2;
foreach ( array( array( 1, 1 ), array( -1, 1 ), array( 1, -1 ), array( -1, -1 ) ) as $s ) {
	$cx = $s[0] > 0 ? $in : 842 - $in;
	$cy = $s[1] > 0 ? $in : 595 - $in;
	$box( min( $cx, $cx + $s[0] * $arm ), min( $cy, $cy + $s[1] * $t ), max( $cx, $cx + $s[0] * $arm ), max( $cy, $cy + $s[1] * $t ), $ember );
	$box( min( $cx, $cx + $s[0] * $t ), min( $cy, $cy + $s[1] * $arm ), max( $cx, $cx + $s[0] * $t ), max( $cy, $cy + $s[1] * $arm ), $ember );
}

imagejpeg( $im, $root . '/assets/img/cert-bg.jpg', 88 );
echo 'wrote assets/img/cert-bg.jpg (' . round( filesize( $root . '/assets/img/cert-bg.jpg' ) / 1024 ) . " KB)\n";
