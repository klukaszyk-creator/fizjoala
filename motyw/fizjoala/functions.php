<?php
/**
 * Motyw FizjoAla.
 *
 * @package fizjoala
 */

defined( 'ABSPATH' ) || exit;

define( 'FA_VERSION', '1.0.0' );

require_once __DIR__ . '/inc/ustawienia.php';
require_once __DIR__ . '/inc/zapytania.php';
require_once __DIR__ . '/inc/newsletter.php';
require_once __DIR__ . '/inc/instagram.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/aktywacja.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		// Sklep dodamy później: motyw jest gotowy na WooCommerce.
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'fizjoala', get_theme_file_uri( 'assets/css/theme.css' ), array(), FA_VERSION );
		wp_enqueue_script( 'fizjoala', get_theme_file_uri( 'assets/js/theme.js' ), array(), FA_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

/* Zdjęcie z góry strony ładuje się od razu, bez opóźnień. */
add_action(
	'wp_head',
	function () {
		if ( is_front_page() ) {
			printf( '<link rel="preload" as="image" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/hero.webp' ) ) );
		}
	},
	2
);

/* Kategorie wzorców w edytorze. */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'fizjoala', array( 'label' => 'FizjoAla — sekcje strony' ) );

		register_block_style( 'core/group', array( 'name' => 'karta', 'label' => 'Karta' ) );
		register_block_style( 'core/button', array( 'name' => 'pudrowy', 'label' => 'Pudrowy róż' ) );
		register_block_style( 'core/image', array( 'name' => 'portret', 'label' => 'Portret 4:5' ) );
	}
);

/**
 * Adres zdjęcia z motywu (do wzorców).
 *
 * @param string $plik Nazwa pliku w assets/img.
 */
function fa_img( $plik ) {
	return esc_url( get_theme_file_uri( 'assets/img/' . $plik ) );
}

/* Krótsze zajawki na blogu. */
add_filter( 'excerpt_length', fn() => 26 );
add_filter( 'excerpt_more', fn() => '…' );
