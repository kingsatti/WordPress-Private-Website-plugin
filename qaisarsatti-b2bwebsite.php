<?php
/**
 * Plugin Name: Qaisar Satti Private Website
 * Plugin URI: https://store.qaisarsatti.com
 * Description: Free Wordpress Private Website plugin. Empower you restrict your website to login user.
 * Version: 1.1.0
 * Text Domain: Qaisar Satti Store
 * Author: Qaisar Satti
 * Author URI: https://store.qaisarsatti.com
 */
add_action( 'template_redirect', 'qaisarsatti_website_redirect' );
function qaisarsatti_website_redirect() {
	if ( ! is_user_logged_in() ) {
		auth_redirect(); // sends guests to the login page and back here after login
	}
}

add_filter( 'rest_authentication_errors', 'qaisarsatti_website_redirect_rest' );
function qaisarsatti_website_redirect_rest( $result ) {
	if ( null === $result && ! is_user_logged_in() ) {
		return new WP_Error( 'rest_not_logged_in', 'You must be logged in.', array( 'status' => 401 ) );
	}
	return $result;
}
