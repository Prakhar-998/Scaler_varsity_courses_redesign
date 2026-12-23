<?php
/**
 * Draws the certificate background (assets/img/cert-bg.jpg): watermark waves,
 * double frame, the right-hand ribbon and the seal. Run from the repo root:
 *   php tools/cert-art.php
 * The page is A4 landscape, 842 x 595 pt, drawn at 3x. Live text (name, course,
 * date, credential ID, QR) is placed on top by includes/certificate-design.php,
 * so the ribbon and seal positions here must match vfc_cert_layout().
 *
 * Fonts: Georgia (macOS) for the ribbon and seal lettering. Pass another TTF
 * with --font=/path/to/font.ttf on other systems.
 */

$k    = 3;                 // pixels per pt
$W    = 842 * $k;
$H    = 595 * $k;
$root = dirname( __DIR__ );
$opt  = getopt( '', array( 'font::' ) );
$font = $opt['font'] ?? '/System/Library/Fonts/Supplemental/Georgia Bold.ttf';
if ( ! is_readable( $font ) ) {
	fwrite( STDERR, "Font not found: $font\n" );
	exit( 1 );
}

$im = imagecreatetruecolor( $W, $H );
imagealphablending( $im, true );
imageantialias( $im, true );
$col = function ( $hex, $alpha = 0 ) use ( $im ) {
	$hex = ltrim( $hex, '#' );
	return imagecolorallocatealpha( $im, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ), $alpha );
};
imagefilledrectangle( $im, 0, 0, $W, $H, $col( '#fffdf9' ) );

// Ribbon geometry (pt). Keep in step with vfc_cert_layout().
$rx1 = 584; $rx2 = 744; $rtop = 26; $rbody = 418; $rtip = 476;
$cx  = 664; $cy = 300; // seal centre

// 1. Watermark: families of fine sine waves, very light, behind the left side.
imagesetthickness( $im, 1 );
$wave = $col( '#efdccd', 88 );
for ( $f = 0; $f < 2; $f++ ) {
	for ( $i = 0; $i < 36; $i++ ) {
		$base = 40 + $i * 15;
		$amp  = 9 + 5 * sin( $i / 5 + $f );
		$prev = null;
		for ( $x = 30; $x <= 812; $x += 1.5 ) {
			$y = $base + $amp * sin( $x / ( 38 + 9 * $f ) + $i * 0.35 + $f * 1.7 ) + 4 * sin( $x / 11 + $i );
			if ( $y < 30 || $y > 565 ) {
				$prev = null;
				continue;
			}
			$pt = array( (int) round( $x * $k ), (int) round( $y * $k ) );
			if ( $prev ) {
				imageline( $im, $prev[0], $prev[1], $pt[0], $pt[1], $wave );
			}
			$prev = $pt;
		}
	}
}

// 2. Frame: outer and inner rules, small corner squares.
$rule = function ( $x1, $y1, $x2, $y2, $hex, $wpt ) use ( $im, $k, $col ) {
	imagesetthickness( $im, max( 1, (int) round( $wpt * $k ) ) );
	imagerectangle( $im, (int) ( $x1 * $k ), (int) ( $y1 * $k ), (int) ( $x2 * $k ), (int) ( $y2 * $k ), $col( $hex ) );
};
$rule( 14, 14, 828, 581, '#d9c3b3', 1.2 );
$rule( 22, 22, 820, 573, '#e8d8cc', 0.6 );
foreach ( array( array( 14, 14 ), array( 828, 14 ), array( 14, 581 ), array( 828, 581 ) ) as $c ) {
	imagesetthickness( $im, 1 );
	imagefilledrectangle( $im, (int) ( ( $c[0] - 4 ) * $k ), (int) ( ( $c[1] - 4 ) * $k ), (int) ( ( $c[0] + 4 ) * $k ), (int) ( ( $c[1] + 4 ) * $k ), $col( '#fffdf9' ) );
	$rule( $c[0] - 4, $c[1] - 4, $c[0] + 4, $c[1] + 4, '#cdb2a0', 0.8 );
}

// 3. Ribbon: warm vertical gradient, pointed end, ember top edge, fine edge line.
$poly = array( $rx1, $rtop, $rx2, $rtop, $rx2, $rbody, ( $rx1 + $rx2 ) / 2, $rtip, $rx1, $rbody );
$mask = imagecreatetruecolor( $W, $H );
imagefill( $mask, 0, 0, imagecolorallocate( $mask, 0, 0, 0 ) );
imagefilledpolygon( $mask, array_map( function ( $v ) use ( $k ) { return (int) round( $v * $k ); }, $poly ), imagecolorallocate( $mask, 255, 255, 255 ) );
$top = array( 0xfb, 0xee, 0xe5 ); $bot = array( 0xf6, 0xdf, 0xd1 );
for ( $y = (int) ( $rtop * $k ); $y <= (int) ( $rtip * $k ); $y++ ) {
	$t = ( $y - $rtop * $k ) / ( ( $rtip - $rtop ) * $k );
	$c = imagecolorallocate( $im, (int) ( $top[0] + ( $bot[0] - $top[0] ) * $t ), (int) ( $top[1] + ( $bot[1] - $top[1] ) * $t ), (int) ( $top[2] + ( $bot[2] - $top[2] ) * $t ) );
	for ( $x = (int) ( $rx1 * $k ); $x <= (int) ( $rx2 * $k ); $x++ ) {
		if ( imagecolorat( $mask, $x, $y ) & 0xFF ) {
			imagesetpixel( $im, $x, $y, $c );
		}
	}
}
unset( $mask );
imagesetthickness( $im, 2 );
imagepolygon( $im, array_map( function ( $v ) use ( $k ) { return (int) round( $v * $k ); }, $poly ), $col( '#ecc9b4' ) );
imagefilledrectangle( $im, (int) ( $rx1 * $k ), (int) ( $rtop * $k ), (int) ( $rx2 * $k ), (int) ( ( $rtop + 6 ) * $k ), $col( '#ff5a1f' ) );

// 4. Ribbon title, letter-spaced.
$ink  = $col( '#3b1a0a' );
$deep = $col( '#d4490f' );
$track = function ( $text, $size_pt, $y_pt, $color, $spacing ) use ( $im, $k, $font, $cx ) {
	$size = $size_pt * $k;
	$ws   = array();
	$tot  = 0;
	foreach ( mb_str_split( $text ) as $ch ) {
		$b    = imagettfbbox( $size, 0, $font, $ch );
		$w    = $b[2] - $b[0];
		$ws[] = array( $ch, $w );
		$tot += $w;
	}
	$tot += $spacing * $k * ( count( $ws ) - 1 );
	$x = $cx * $k - $tot / 2;
	foreach ( $ws as $p ) {
		imagettftext( $im, $size, 0, (int) round( $x ), (int) round( $y_pt * $k ), $color, $font, $p[0] );
		$x += $p[1] + $spacing * $k;
	}
};
$track( 'COURSE', 12.5, 98, $ink, 3.2 );
$track( 'CERTIFICATE', 12.5, 120, $ink, 3.2 );
imagesetthickness( $im, 2 );
imageline( $im, ( $cx - 22 ) * $k, 138 * $k, ( $cx + 22 ) * $k, 138 * $k, $deep );

// 5. Seal: dotted ring, ring of text, inner rings, V mark.
$R_dots = 64; $R_out = 58; $R_text = 49; $R_in = 40;
$disc = function ( $r, $hex ) use ( $im, $k, $cx, $cy, $col ) {
	imagefilledellipse( $im, $cx * $k, $cy * $k, (int) ( 2 * $r * $k ), (int) ( 2 * $r * $k ), $col( $hex ) );
};
$ring = function ( $r, $wpt, $hex ) use ( $im, $k, $cx, $cy, $col ) {
	$c = $col( $hex );
	$steps = 1440;
	for ( $s = 0; $s < $steps; $s++ ) {
		$a = 2 * M_PI * $s / $steps;
		for ( $d = -$wpt / 2; $d <= $wpt / 2; $d += 0.2 ) {
			imagesetpixel( $im, (int) round( ( $cx + ( $r + $d ) * cos( $a ) ) * $k ), (int) round( ( $cy + ( $r + $d ) * sin( $a ) ) * $k ), $c );
		}
	}
};
$disc( $R_dots + 4, '#fff8f3' );
for ( $s = 0; $s < 72; $s++ ) {
	$a = 2 * M_PI * $s / 72;
	imagefilledellipse( $im, (int) round( ( $cx + $R_dots * cos( $a ) ) * $k ), (int) round( ( $cy + $R_dots * sin( $a ) ) * $k ), (int) ( 2.2 * $k ), (int) ( 2.2 * $k ), $deep );
}
$ring( $R_out, 1.6, '#d4490f' );
$ring( $R_in, 1.1, '#d4490f' );
// Text around the ring, clockwise from the top-left, letter by letter.
$ring_text = 'VARSITY BY INTERVIEWBIT  ·  FREE COURSE CERTIFICATE  ·  ';
$chars     = mb_str_split( $ring_text );
$size      = 6.6 * $k;
$widths    = array();
$total     = 0;
foreach ( $chars as $ch ) {
	$b        = imagettfbbox( $size, 0, $font, ' ' === $ch ? 'n' : $ch );
	$w        = ( $b[2] - $b[0] ) * ( ' ' === $ch ? 0.55 : 1 );
	$widths[] = $w;
	$total   += $w;
}
$circ  = 2 * M_PI * $R_text * $k;
$gap   = ( $circ - $total ) / count( $chars );
$angle = -M_PI / 2 - ( $widths[0] / 2 ) / ( $R_text * $k ); // start at the top
$along = 0;
foreach ( $chars as $i => $ch ) {
	$mid = -M_PI / 2 + ( $along + $widths[ $i ] / 2 ) / ( $R_text * $k );
	$along += $widths[ $i ] + $gap;
	if ( ' ' === $ch ) {
		continue;
	}
	$x   = ( $cx * $k ) + ( $R_text * $k ) * cos( $mid );
	$y   = ( $cy * $k ) + ( $R_text * $k ) * sin( $mid );
	$rot = -rad2deg( $mid + M_PI / 2 ); // GD angles are anticlockwise
	// Offset so the glyph is centred on the point and its baseline sits on the circle's inside.
	$hw  = $widths[ $i ] / 2;
	$hh  = $size * 0.36;
	$ox  = -$hw * cos( $mid + M_PI / 2 ) - $hh * cos( $mid );
	$oy  = -$hw * sin( $mid + M_PI / 2 ) - $hh * sin( $mid );
	imagettftext( $im, $size, $rot, (int) round( $x + $ox ), (int) round( $y + $oy ), $deep, $font, $ch );
}
// V mark in the middle.
$mark = imagecreatefrompng( $root . '/assets/img/varsity-mark.png' );
if ( $mark ) {
	$mw = 34 * $k; // at or below the PNG's own size, so it stays sharp
	$mh = (int) ( $mw * imagesy( $mark ) / imagesx( $mark ) );
	imagecopyresampled( $im, $mark, (int) ( $cx * $k - $mw / 2 ), (int) ( $cy * $k - $mh / 2 + 2 * $k ), 0, 0, (int) $mw, $mh, imagesx( $mark ), imagesy( $mark ) );
}

imagejpeg( $im, $root . '/assets/img/cert-bg.jpg', 84 );
echo 'wrote assets/img/cert-bg.jpg (' . round( filesize( $root . '/assets/img/cert-bg.jpg' ) / 1024 ) . " KB)\n";
