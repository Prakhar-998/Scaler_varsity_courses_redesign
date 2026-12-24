<?php
/**
 * Builds assets/img/cert-bg.jpg (PDF background, 2526 x 1785 = A4 landscape at 3 px/pt) and
 * assets/img/cert-bg-web.jpg (site previews) from tools/cert-design.png, the approved design.
 * The variable parts of the design (name, course, date, QR, ID) are erased by copying the faint
 * wave pattern from rows a multiple of its 39 px period away; vfc_cert_layout() prints them live.
 * Run from the repo root: php -d memory_limit=1G tools/cert-bg.php
 * If the design changes, update the erase boxes below and the positions in vfc_cert_layout()
 * and in the .vfc-cert-* rules of assets/vfc.css.
 */
$root = dirname( __DIR__ );
$src  = imagecreatefrompng( $root . '/tools/cert-design.png' );
$W    = 2526;
$H    = 1785;
$im   = imagecreatetruecolor( $W, $H );
imagecopyresampled( $im, $src, 0, 0, 0, 0, $W, $H, imagesx( $src ), imagesy( $src ) );

// Boxes to erase, in px of the resized image: name, course, date, QR + ID, and (0.23.2) the signature and the signer name and title above and below the signature line.
$rects = array( array( 759, 677, 1771, 826 ), array( 352, 998, 2178, 1109 ), array( 1012, 1129, 1507, 1189 ), array( 1947, 1365, 2206, 1677 ), array( 370, 1312, 770, 1472 ), array( 395, 1456, 480, 1481 ), array( 300, 1500, 812, 1625 ) );
$is_text = function ( $c ) {
	$r = ( $c >> 16 ) & 255; $g = ( $c >> 8 ) & 255; $b = $c & 255;
	return ( $r + $g + $b ) < 640 || ( $r - $b ) > 70;
};
$mask = str_repeat( "\0", $W * $H ); // text pixels, grown by 4 px
for ( $y = 0; $y < $H; $y++ ) {
	for ( $x = 0; $x < $W; $x++ ) {
		if ( $is_text( imagecolorat( $im, $x, $y ) ) ) {
			for ( $dy = -4; $dy <= 4; $dy++ ) {
				$yy = $y + $dy;
				if ( $yy < 0 || $yy >= $H ) { continue; }
				for ( $dx = -4; $dx <= 4; $dx++ ) {
					$xx = $x + $dx;
					if ( $xx >= 0 && $xx < $W ) { $mask[ $yy * $W + $xx ] = "\1"; }
				}
			}
		}
	}
}
$in_rect = function ( $x, $y ) use ( $rects ) {
	foreach ( $rects as $r ) {
		if ( $x >= $r[0] && $x <= $r[2] && $y >= $r[1] && $y <= $r[3] ) { return true; }
	}
	return false;
};
$out = imagecreatetruecolor( $W, $H );
imagecopy( $out, $im, 0, 0, 0, 0, $W, $H );
$period = 39;
foreach ( $rects as $r ) {
	for ( $y = $r[1]; $y <= $r[3]; $y++ ) {
		for ( $x = $r[0]; $x <= $r[2]; $x++ ) {
			$c = imagecolorat( $im, 120, 700 );
			for ( $k = 1; $k <= 12; $k++ ) {
				foreach ( array( $k, -$k ) as $kk ) {
					$sy = $y + $period * $kk;
					if ( $sy >= 30 && $sy < $H - 30 && "\1" !== $mask[ $sy * $W + $x ] && ! $in_rect( $x, $sy ) ) {
						$c = imagecolorat( $im, $x, $sy );
						break 2;
					}
				}
			}
			imagesetpixel( $out, $x, $y, $c );
		}
	}
}
imagejpeg( $out, $root . '/assets/img/cert-bg.jpg', 85 );
$web = imagecreatetruecolor( 1000, (int) round( 1000 * $H / $W ) );
imagecopyresampled( $web, $out, 0, 0, 0, 0, imagesx( $web ), imagesy( $web ), $W, $H );
imagejpeg( $web, $root . '/assets/img/cert-bg-web.jpg', 78 );
echo 'cert-bg.jpg ' . round( filesize( $root . '/assets/img/cert-bg.jpg' ) / 1024 ) . ' KB, cert-bg-web.jpg ' . round( filesize( $root . '/assets/img/cert-bg-web.jpg' ) / 1024 ) . " KB\n";
