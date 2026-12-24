<?php
/**
 * Unit tests covering the autoloader.
 *
 * @package Remove_Noreferrer
 * @since 2.1.0
 */

namespace Remove_Noreferrer;

/**
 * Test inc/autoloader.php
 *
 * @coversNothing
 */
class Autoloader_Test extends \PHPUnit\Framework\TestCase {
	/**
	 * @since 2.1.0
	 * @access public
	 *
	 * @return void
	 */
	public function test_loads_plugin_classes() {
		$this->assertTrue( class_exists( 'Remove_Noreferrer\Admin\Options_Page' ) );
		$this->assertTrue( class_exists( 'Remove_Noreferrer\Frontend\Links_Processor' ) );
	}

	/**
	 * Before 2.1.0 this stopped the whole site
	 *
	 * @since 2.1.0
	 * @access public
	 *
	 * @return void
	 */
	public function test_ignores_unknown_classes() {
		$this->assertFalse( class_exists( 'Remove_Noreferrer\Unknown_Class' ) );
		$this->assertFalse( class_exists( 'Another_Plugin\Remove_Noreferrer_Integration' ) );
	}
}
