<?php
/**
 * Plugin integration tests.
 *
 * @package wpcsp
 */

/**
 * Plugin integration tests.
 */
class Test_Plugin extends WP_UnitTestCase {
	/**
	 * Verify the plugin is loaded and initialized.
	 */
	public function test_plugin_registers_its_post_type_and_shortcode() {
		$this->assertTrue( post_type_exists( 'wpcs_session' ) );
		$this->assertTrue( shortcode_exists( 'schedule' ) );
	}

	/**
	 * Verify the requested WordPress installation mode is active.
	 */
	public function test_requested_multisite_mode_is_active() {
		$this->assertSame( '1' === getenv( 'WP_MULTISITE' ), is_multisite() );
	}
}
