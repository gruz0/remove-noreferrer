<?php
/**
 * Links Processor removes noreferrer in `rel` attribute from the links
 *
 * Removes rel attributes from the links
 *
 * @package Remove_Noreferrer
 * @subpackage Frontend
 * @since 2.0.0
 */

namespace Remove_Noreferrer\Frontend;

/**
 * Links Processor
 *
 * @since 2.0.0
 */
class Links_Processor {
	/**
	 * Removes `noreferrer` from the `rel` attribute of every link
	 *
	 * All other markup is returned unchanged.
	 *
	 * @since 2.0.0
	 * @since 2.1.0 Uses WP_HTML_Tag_Processor.
	 * @access public
	 * @static
	 *
	 * @param string $input Input.
	 *
	 * @return string
	 */
	public static function call( $input ) {
		if ( ! is_string( $input ) || false === stripos( $input, 'noreferrer' ) ) {
			return $input;
		}

		$html = new \WP_HTML_Tag_Processor( $input );

		while ( $html->next_tag( 'A' ) ) {
			$rel = $html->get_attribute( 'rel' );

			if ( ! is_string( $rel ) ) {
				continue;
			}

			$values = preg_split( '/\s+/', $rel, -1, PREG_SPLIT_NO_EMPTY );
			$kept   = array_filter( $values, array( __CLASS__, 'is_not_noreferrer' ) );

			if ( count( $kept ) === count( $values ) ) {
				continue;
			}

			if ( empty( $kept ) ) {
				$html->remove_attribute( 'rel' );
			} else {
				$html->set_attribute( 'rel', implode( ' ', $kept ) );
			}
		}

		return $html->get_updated_html();
	}

	/**
	 * Checks that a value of the `rel` attribute is not `noreferrer`
	 *
	 * @since 2.1.0
	 * @access private
	 * @static
	 *
	 * @param string $value Value.
	 *
	 * @return bool
	 */
	private static function is_not_noreferrer( $value ) {
		return 0 !== strcasecmp( $value, 'noreferrer' );
	}
}
