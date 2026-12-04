<?php
/**
 * Lokalne SEO: dane strukturalne (Google widzi adres, telefon, Instagram)
 * i opis strony głównej. Jeśli zainstalujesz Yoast lub Rank Math, opis oddajemy im.
 *
 * @package fizjoala
 */

defined( 'ABSPATH' ) || exit;

/**
 * Czy działa wtyczka SEO.
 */
function fa_jest_wtyczka_seo() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_action(
	'wp_head',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		if ( ! fa_jest_wtyczka_seo() ) {
			$opis = 'Trening w ciąży i po porodzie w Poznaniu. Alicja Łukaszyk — fizjoterapeutka, trenerka i mama. Treningi indywidualne i w parach, także z dzieckiem, w Core Place na Marcelinie.';
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $opis ) );
			printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $opis ) );
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/hero.webp' ) ) );
			echo '<meta property="og:type" content="website">' . "\n";
			echo '<meta property="og:locale" content="pl_PL">' . "\n";
		}

		$adres = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => fa_opcja( 'studio_ulica' ),
			'addressLocality' => fa_opcja( 'studio_miasto' ),
			'addressCountry'  => 'PL',
		);
		if ( fa_opcja( 'studio_kod' ) ) {
			$adres['postalCode'] = fa_opcja( 'studio_kod' );
		}
		$dane = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'HealthAndBeautyBusiness',
			'name'        => get_bloginfo( 'name' ),
			'description' => 'Treningi dla kobiet w ciąży i po porodzie, fizjoterapia, Pilates Full Body.',
			'url'         => home_url( '/' ),
			'image'       => get_theme_file_uri( 'assets/img/hero.webp' ),
			'telephone'   => '+48 ' . fa_opcja( 'telefon' ),
			'email'       => fa_opcja( 'email_powiadomien' ),
			'address'     => $adres,
			'areaServed'  => 'Poznań',
			'founder'     => array(
				'@type'    => 'Person',
				'name'     => 'Alicja Łukaszyk',
				'jobTitle' => 'Fizjoterapeutka i trenerka personalna',
			),
			'sameAs'      => array_values( array_filter( array( fa_opcja( 'instagram' ) ? 'https://www.instagram.com/' . fa_opcja( 'instagram' ) . '/' : '' ) ) ),
			'priceRange'  => fa_opcja( 'cena_indywidualny' ) . ' – ' . fa_opcja( 'cena_para' ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $dane, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
);
