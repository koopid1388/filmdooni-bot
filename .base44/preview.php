<?php
/**
 * Plugin Name: Base44 preview bridge
 * Description: Preview-only adjustments for the Base44 proxy. Loaded as a mu-plugin.
 *
 * The preview proxy terminates TLS and rewrites the Host header to the internal
 * sandbox host, while WordPress is configured with the public preview URL. The
 * two hosts differ, so WordPress's canonical redirect bounces every request
 * back to itself (ERR_TOO_MANY_REDIRECTS).
 *
 * Everything here is gated on BASE44_PREVIEW_MODE being exactly "1". With the
 * variable unset or set to anything else, none of it runs.
 *
 * @package Base44
 */

if ( getenv( 'BASE44_PREVIEW_MODE' ) !== '1' ) {
	return;
}

add_filter( 'redirect_canonical', '__return_false' );

/**
 * Keep the public preview origin available to same-origin checks even though the
 * request itself arrives with the sandbox host.
 *
 * @param string[] $origins Allowed origins.
 * @return string[]
 */
function b44_preview_allowed_origins( $origins ) {
	$suffix = getenv( 'BASE44_PUBLIC_HOST_SUFFIX' );

	if ( $suffix ) {
		$origins[] = 'https://3000-' . $suffix;
	}

	return $origins;
}
add_filter( 'allowed_http_origins', 'b44_preview_allowed_origins' );
