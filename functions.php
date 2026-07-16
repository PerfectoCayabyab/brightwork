<?php
/**
 * Brightwork theme functions.
 *
 * A block theme needs very little PHP — most of the design lives in theme.json.
 * This file wires up theme supports, stylesheets, a pattern category, and a few
 * custom block styles.
 *
 * @package Brightwork
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'brightwork_setup' ) ) {
	/**
	 * Basic theme supports.
	 */
	function brightwork_setup() {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/brightwork.css' );
		load_theme_textdomain( 'brightwork', get_template_directory() . '/languages' );
	}
}
add_action( 'after_setup_theme', 'brightwork_setup' );

/**
 * Enqueue the theme stylesheet and a small layer of extra polish.
 */
function brightwork_enqueue_styles() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'brightwork-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_style( 'brightwork-extra', get_theme_file_uri( 'assets/brightwork.css' ), array(), $version );
}
add_action( 'wp_enqueue_scripts', 'brightwork_enqueue_styles' );

/**
 * Register a pattern category so the theme's patterns group together.
 */
function brightwork_register_pattern_category() {
	register_block_pattern_category(
		'brightwork',
		array( 'label' => __( 'Brightwork', 'brightwork' ) )
	);
}
add_action( 'init', 'brightwork_register_pattern_category' );

/**
 * Register custom block styles with self-contained inline CSS.
 */
function brightwork_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'         => 'card',
			'label'        => __( 'Card', 'brightwork' ),
			'inline_style' => '.wp-block-group.is-style-card{background:var(--wp--preset--color--surface);border:1px solid color-mix(in srgb, var(--wp--preset--color--contrast) 10%, transparent);border-radius:12px;padding:var(--wp--preset--spacing--40);box-shadow:0 10px 34px color-mix(in srgb, var(--wp--preset--color--contrast) 6%, transparent);}',
		)
	);
	register_block_style(
		'core/image',
		array(
			'name'         => 'rounded',
			'label'        => __( 'Rounded', 'brightwork' ),
			'inline_style' => '.wp-block-image.is-style-rounded img{border-radius:14px;}',
		)
	);
	register_block_style(
		'core/quote',
		array(
			'name'         => 'editorial',
			'label'        => __( 'Editorial', 'brightwork' ),
			'inline_style' => '.wp-block-quote.is-style-editorial{border:0;padding-left:0;font-size:var(--wp--preset--font-size--x-large);font-family:var(--wp--preset--font-family--serif);line-height:1.35;}',
		)
	);
}
add_action( 'init', 'brightwork_register_block_styles' );
