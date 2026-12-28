<?php
/**
 * Plugin Name: My Chat Button
 * Description: Shows a floating chat button on every page.
 * Version:     0.1.0
 * License:     GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mychatbtn_show_button() {
	echo '<a href="https://wa.me/12025550123" style="position:fixed;right:24px;bottom:24px;z-index:9999;padding:16px 24px;border-radius:99px;background:#1c7c54;color:#fff">Chat with us</a>';
}
add_action( 'wp_footer', 'mychatbtn_show_button' );
