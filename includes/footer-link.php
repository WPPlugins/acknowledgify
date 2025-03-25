<?php
/**
 * footer-link.php
 *
 * Outputs a customizable footer link and provides a shortcode.
 */

// Define a namespace for the plugin Footer-Link
namespace Acknowledgify\Includes;
use Acknowledgify\Includes\Helper;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Footer_Link {
	public static function footer_output($placement_selector) {
		if ( Helper::get_setting( 'enable_footer_link', 0 ) == 1 ) {
			$placement_options = esc_attr( Helper::get_setting( 'footer_placement_options', 'auto_insert' ) );		
			$link_text = wp_kses( 
				Helper::get_setting( 'footer_link_text', 'Powered by <strong>Made Neat</strong>' ), 
				array( 
					'strong' => array(), 
					'em'     => array(), 
					'b'      => array(), 
					'i'      => array(), 
					'u'      => array(),
					'span'   => array( 'class' => true ), // Allow class attribute in span
   					'div'    => array( 'class' => true ), // Allow class attribute in div
				) 
			);
			$link_url  = esc_url( Helper::get_setting( 'footer_link_url', 'https://madeneat.com' ) );
			$custom_class = esc_attr( Helper::get_setting( 'footer_custom_class', '' ) );
			
			$output = '<div class="ack-footer-link ' . esc_attr( $custom_class );

			//Set Text Color and Font Size only when Auto-Insert mode is enabled.
			if ( $placement_options === 'auto_insert' ) {

				$text_color  = esc_attr( Helper::get_setting( 'footer_text_color', '#000000' ) );
				$font_size   = esc_attr( Helper::get_setting( 'footer_font_size', '16px' ) );
				$style = 'color:' . $text_color . '; font-size:' . $font_size . ';';
				$output = $output . '" style="' . esc_attr($style);
			}
			
			$output = $output . '">
			<a href="' . $link_url . '" target="_blank">' . $link_text . '</a>
			</div>';


			if ( $placement_options === $placement_selector ) {
				echo wp_kses_post( $output );
			}			
		}
	}
}