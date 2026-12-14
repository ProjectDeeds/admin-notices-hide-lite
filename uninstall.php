<?php
/**
 * Apply each site's uninstall preference.
 *
 * @package Admin_Notices_Hide_Lite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$hanl_cleanup = static function () {
	delete_transient( 'hanl_temp_show' );
	// Older installations kept their settings on deletion.
	if ( '0' === get_option( 'hanl_keep_settings', '1' ) ) {
		delete_option( 'hanl_enabled' );
		delete_option( 'hanl_mode' );
		delete_option( 'hanl_keep_settings' );
	}
};

if ( is_multisite() ) {
	$hanl_offset = 0;
	do {
		$hanl_sites = get_sites(
			array(
				'fields' => 'ids',
				'number' => 100,
				'offset' => $hanl_offset,
			)
		);
		foreach ( $hanl_sites as $hanl_site ) {
			switch_to_blog( $hanl_site );
			try {
				$hanl_cleanup();
			} finally {
				restore_current_blog();
			}
		}
		$hanl_offset += 100;
	} while ( 100 === count( $hanl_sites ) );
} else {
	$hanl_cleanup();
}
