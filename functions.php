<?php
/**
 * Funktioner för temat Ugglehyllan.
 *
 * @package Ugglehyllan
 */

/**
 * Aktiverar stöd för sidtitlar och utvalda bilder.
 */
function ugglehyllan_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'ugglehyllan_setup' );

/**
 * Laddar temats stilmall på webbplatsen.
 */
function ugglehyllan_enqueue_styles() {
	wp_enqueue_style( 'ugglehyllan-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'ugglehyllan_enqueue_styles' );

/**
 * Registrerar platsen för huvudmenyn.
 */
function ugglehyllan_register_menu() {
	register_nav_menu( 'primary', 'Huvudmeny' );
}
add_action( 'after_setup_theme', 'ugglehyllan_register_menu' );

/**
 * Registrerar en widgetyta i sidfoten.
 */
function ugglehyllan_widgets_init() {
	register_sidebar(
		array(
			'name'          => 'Sidfot',
			'id'            => 'footer-widgets',
			'description'   => 'Widgetar som visas i sidfoten.',
			'before_widget' => '<section class="footer-widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2>',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ugglehyllan_widgets_init' );