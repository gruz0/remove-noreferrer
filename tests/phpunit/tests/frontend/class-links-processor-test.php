<?php
/**
 * Unit tests covering Links_Processor functionality.
 *
 * @package Remove_Noreferrer
 * @subpackage Frontend
 * @since 2.0.0
 */

namespace Remove_Noreferrer\Frontend;

/**
 * Test frontend/class-links-processor.php
 *
 * @coversDefaultClass Remove_Noreferrer\Frontend\Links_Processor
 * @group frontend
 */
class Links_Processor_Test extends \PHPUnit\Framework\TestCase {
	/**
	 * Links_Processor instance
	 *
	 * @since 2.0.0
	 * @access private
	 * @var Links_Processor $processor
	 */
	private $processor;

	/**
	 * Prepares environment
	 *
	 * @return void
	 */
	protected function setUp(): void {
		parent::setUp();

		$this->processor = new Links_Processor();
	}

	/**
	 * @dataProvider data_call
	 *
	 * @covers ::call
	 * @covers ::is_not_noreferrer
	 *
	 * @since 2.0.0
	 * @access public
	 *
	 * @param string $input The input string.
	 * @param string $expected The expected function output.
	 *
	 * @return void
	 */
	public function test_call( $input, $expected ) {
		$result = $this->processor->call( $input );

		$this->assertSame( $expected, $result );
	}

	/**
	 * Before 2.1.0 a post like this one came back empty
	 *
	 * @covers ::call
	 *
	 * @since 2.1.0
	 * @access public
	 *
	 * @return void
	 */
	public function test_call_does_not_lose_very_long_content() {
		$text = str_repeat( '<p>' . str_repeat( 'word ', 60 ) . '<a href="#">test</a></p>', 4000 );

		$result = $this->processor->call( $text . '<a rel="noopener noreferrer">test</a>' );

		$this->assertSame( $text . '<a rel="noopener">test</a>', $result );
	}

	/**
	 * Data provider
	 *
	 * @since 2.0.0
	 * @access public
	 *
	 * @return array
	 */
	public function data_call() {
		// phpcs:disable WordPress.Arrays.MultipleStatementAlignment.DoubleArrowNotAligned
		return array(
			'no links found' => array(
				'test',
				'test',
			),
			'no noreferrer found' => array(
				'<a rel="nofollow">test</a>',
				'<a rel="nofollow">test</a>',
			),
			'noreferrer found' => array(
				'<a rel="nofollow noreferrer">test</a>',
				'<a rel="nofollow">test</a>',
			),
			'rel values inside single quotes' => array(
				'<a class="test"   rel=\'nofollow noreferrer\' name="test">test</a>',
				'<a class="test"   rel="nofollow" name="test">test</a>',
			),
			'link has attributes before rel' => array(
				'<a class="test"   rel="nofollow noreferrer">test</a>',
				'<a class="test"   rel="nofollow">test</a>',
			),
			'link has attributes after rel' => array(
				'<a rel="nofollow noreferrer" name="test">test</a>',
				'<a rel="nofollow" name="test">test</a>',
			),
			'removes extra spaces in rel' => array(
				'<a rel="  nofollow   noreferrer   ugc ">test</a>',
				'<a rel="nofollow ugc">test</a>',
			),
			'two links' => array(
				'<a rel="nofollow noreferrer">test</a> <a rel="ugc noreferrer nofollow">test2</a>',
				'<a rel="nofollow">test</a> <a rel="ugc nofollow">test2</a>',
			),
			'rel="nofollow" exists outside the link' => array(
				'<a rel="nofollow noreferrer">rel="noreferrer"</a>',
				'<a rel="nofollow">rel="noreferrer"</a>',
			),
			'rel is removed when it becomes empty' => array(
				'<a href="#" rel="noreferrer">test</a>',
				'<a href="#" >test</a>',
			),
			'rel without quotes' => array(
				'<a href="#" rel=noreferrer>test</a>',
				'<a href="#" >test</a>',
			),
			'uppercase tag, attribute and value' => array(
				'<A HREF="#" REL="NoReferrer nofollow">test</A>',
				'<A HREF="#" rel="nofollow">test</A>',
			),
			'line breaks between attributes' => array(
				"<a\nhref=\"#\"\nrel=\"noopener noreferrer\">test</a>",
				"<a\nhref=\"#\"\nrel=\"noopener\">test</a>",
			),
			'spaces around the equals sign' => array(
				'<a rel = "noopener noreferrer">test</a>',
				'<a rel="noopener">test</a>',
			),
			'data-rel before rel' => array(
				'<a data-rel="noreferrer" rel="noopener noreferrer">test</a>',
				'<a data-rel="noreferrer" rel="noopener">test</a>',
			),
			'text after a link is not changed' => array(
				'<a href="#">test</a> Use rel="noreferrer" here. <a href="#">test</a>',
				'<a href="#">test</a> Use rel="noreferrer" here. <a href="#">test</a>',
			),
			'longer word that contains noreferrer is not changed' => array(
				'<a rel="noreferrer-custom">test</a>',
				'<a rel="noreferrer-custom">test</a>',
			),
			'link without a closing tag' => array(
				'<a rel="noopener noreferrer">test',
				'<a rel="noopener">test',
			),
			'null is returned as is' => array(
				null,
				null,
			),
		);
		// phpcs:enable WordPress.Arrays.MultipleStatementAlignment.DoubleArrowNotAligned
	}
}
