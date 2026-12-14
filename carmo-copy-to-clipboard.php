<?php
/**
 * Plugin Name:       Carmo Copy to Clipboard
 * Plugin URI:        https://github.com/carmopereira/carmo-copy-to-clipboard
 * Description:       Adds a "Copy to Clipboard" button and syntax highlighting to Gutenberg code blocks.
 * Version:           1.1.0
 * Requires at least: 6.9
 * Requires PHP:      8.2
 * Author:            carmopereira
 * Author URI:        https://carmo.pt
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       carmo-copy-to-clipboard
 * Domain Path:       /languages
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

const CARMOCTC_VERSION       = '1.1.0';
const CARMOCTC_PRISM_VERSION = '1.30.0';

/**
 * Registers the front-end assets. They are only enqueued when a code block is rendered.
 */
function carmoctc_register_assets(): void {
	wp_register_style( 'carmoctc-prism', plugins_url( 'css/prism-okaidia.min.css', __FILE__ ), array(), CARMOCTC_PRISM_VERSION );
	wp_register_style( 'carmoctc', plugins_url( 'css/carmo-copy-to-clipboard.css', __FILE__ ), array( 'carmoctc-prism' ), CARMOCTC_VERSION );

	wp_register_script( 'carmoctc-prism', plugins_url( 'js/prism.min.js', __FILE__ ), array(), CARMOCTC_PRISM_VERSION, true );
	// "clipboard" is the ClipboardJS copy bundled with WordPress.
	wp_register_script( 'carmoctc', plugins_url( 'js/copy-button.js', __FILE__ ), array( 'clipboard', 'carmoctc-prism' ), CARMOCTC_VERSION, true );
}
add_action( 'init', 'carmoctc_register_assets' );

/**
 * Adds the copy button to a rendered core/code block.
 *
 * @param string $block_content Rendered block HTML.
 */
function carmoctc_add_button( string $block_content ): string {
	// The button needs the plugin's JavaScript, which feeds and REST responses do not carry.
	if ( is_admin() || is_feed() || wp_is_serving_rest_request() ) {
		return $block_content;
	}

	$closing_tag = strripos( $block_content, '</pre>' );
	$tags        = new WP_HTML_Tag_Processor( $block_content );
	if ( false === $closing_tag || ! $tags->next_tag( 'pre' ) ) {
		return $block_content;
	}

	$button = sprintf(
		'<button type="button" class="copy-button" data-copied="%s">%s</button>',
		esc_attr__( 'Copied', 'carmo-copy-to-clipboard' ),
		esc_html__( 'Copy', 'carmo-copy-to-clipboard' )
	);

	$tags = new WP_HTML_Tag_Processor( substr_replace( $block_content, $button, $closing_tag, 0 ) );
	$tags->next_tag( 'pre' );
	$tags->add_class( 'has-copy-button' );

	// Keep a language set through the block's "Additional CSS class(es)" field.
	if ( ! preg_match( '/(?:^|\s)lang(?:uage)?-[\w-]+/i', (string) $tags->get_attribute( 'class' ) ) ) {
		$tags->add_class( 'language-javascript' );
	}

	wp_enqueue_style( 'carmoctc' );
	wp_enqueue_script( 'carmoctc' );

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/code', 'carmoctc_add_button' );
