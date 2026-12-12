<?php
/**
 * Removes the plugin's settings when it is deleted. Cut-out images stay in the Media Library.
 */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'zexiie_bgr_options' );
