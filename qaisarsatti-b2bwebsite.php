<?php
/**
 * Plugin Name: Qaisar Satti Private Website
 * Plugin URI: https://store.qaisarsatti.com
 * Description: Free Wordpress Private Website plugin. Empower you restrict your website to login user.
 * Version: 1.0.0
 * Text Domain: Qaisar Satti Store
 * Author: Qaisar Satti
 * Author URI: https://store.qaisarsatti.com
 */
	add_action( 'init', 'qaisarsatti_website_redirect' );
	function qaisarsatti_website_redirect() {

	if ( !is_user_logged_in() ) {
		  	$loginUrl = wp_login_url();
		  	$currentUrl = home_url($_SERVER['REQUEST_URI']); 
		  	if($loginUrl!=$currentUrl) {
	      		wp_redirect( wp_login_url());   
	   			exit;
			}
	   }
	}

