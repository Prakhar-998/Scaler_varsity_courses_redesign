<?php
// Storage stand-in: serves the zip, rejects requests that carry Authorization (like S3 does).
if ( isset( $_SERVER['HTTP_AUTHORIZATION'] ) ) { http_response_code( 400 ); header( 'Content-Type: application/xml' ); echo '<Error><Code>InvalidArgument</Code><Message>Only one auth mechanism allowed</Message></Error>'; return true; }
header( 'Content-Type: application/octet-stream' );
readfile( __DIR__ . '/varsity-free-courses.zip' );
return true;
