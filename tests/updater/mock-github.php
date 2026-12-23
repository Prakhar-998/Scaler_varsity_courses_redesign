<?php
/**
 * Test only (tests/updater/run.sh): answers the GitHub API the way the real one
 * does for a private release asset. The release version comes from the
 * VFC_TEST_RELEASE environment variable; the zip is served by storage-router.php.
 */
add_filter( 'pre_http_request', function ( $pre, $args, $url ) {
	$log = function ( $m ) { file_put_contents( WP_CONTENT_DIR . '/mock.log', gmdate( 'H:i:s ' ) . $m . "\n", FILE_APPEND ); };
	$repo = 'https://api.github.com/repos/Prakhar-998/Scaler_varsity_courses_redesign';
	if ( $url === $repo . '/releases/latest' ) {
		$log( 'releases/latest auth=' . ( $args['headers']['Authorization'] ?? '-' ) );
		return array( 'headers' => array(), 'body' => wp_json_encode( array(
			'tag_name' => 'v' . getenv( 'VFC_TEST_RELEASE' ), 'html_url' => 'https://github.com/x', 'body' => '', 'published_at' => '2026-12-23T10:00:00Z',
			'assets' => array( array( 'name' => 'varsity-free-courses.zip', 'url' => $repo . '/releases/assets/1' ) ),
		) ), 'response' => array( 'code' => 200, 'message' => 'OK' ), 'cookies' => array(), 'filename' => null );
	}
	if ( $url === $repo . '/releases/assets/1' ) {
		$h = array_change_key_case( (array) $args['headers'] );
		$log( 'asset accept=' . ( $h['accept'] ?? '-' ) . ' auth=' . ( isset( $h['authorization'] ) ? 'yes' : 'no' ) . ' redirection=' . $args['redirection'] . ' stream=' . ( $args['stream'] ? 'yes' : 'no' ) );
		if ( empty( $h['authorization'] ) ) {
			return array( 'headers' => array(), 'body' => '{"message":"Not Found"}', 'response' => array( 'code' => 404, 'message' => 'Not Found' ), 'cookies' => array(), 'filename' => null );
		}
		if ( 'application/octet-stream' !== ( $h['accept'] ?? '' ) ) {
			// Real GitHub returns the asset's JSON metadata, with 200, when Accept isn't octet-stream.
			$body = '{"url":"' . $url . '","name":"varsity-free-courses.zip","size":1}';
			if ( ! empty( $args['stream'] ) && ! empty( $args['filename'] ) ) { file_put_contents( $args['filename'], $body ); }
			return array( 'headers' => array( 'content-type' => 'application/json' ), 'body' => $body, 'response' => array( 'code' => 200, 'message' => 'OK' ), 'cookies' => array(), 'filename' => $args['filename'] ?? null );
		}
		return array( 'headers' => array( 'location' => 'http://127.0.0.1:8900/varsity-free-courses.zip?X-Amz-Signature=abc' ), 'body' => '', 'response' => array( 'code' => 302, 'message' => 'Found' ), 'cookies' => array(), 'filename' => null );
	}
	if ( 0 === strpos( $url, 'http://127.0.0.1:8900/' ) ) {
		$h = array_change_key_case( (array) $args['headers'] );
		$log( 'storage auth=' . ( isset( $h['authorization'] ) ? 'YES (S3 would reject)' : 'no' ) . ' stream=' . ( ! empty( $args['stream'] ) ? 'yes' : 'no' ) );
	}
	return $pre;
}, 10, 3 );
