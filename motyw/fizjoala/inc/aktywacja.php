<?php
/**
 * Pierwsze uruchomienie motywu: tworzy podstrony, kategorie bloga,
 * szkice 8 wpisów z planu i politykę prywatności. Robi to tylko raz
 * i nie nadpisuje stron, które już istnieją.
 *
 * @package fizjoala
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'fa_pierwsze_uruchomienie' );

/**
 * Znajdź stronę po adresie albo utwórz ją.
 *
 * @param string $slug    Adres strony.
 * @param string $tytul   Tytuł.
 * @param string $tresc   Treść (bloki).
 * @param string $szablon Szablon strony.
 */
function fa_strona( $slug, $tytul, $tresc = '', $szablon = '' ) {
	$jest = get_page_by_path( $slug );
	if ( $jest ) {
		return $jest->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $tytul,
			'post_content' => $tresc,
		)
	);
	if ( $id && $szablon ) {
		update_post_meta( $id, '_wp_page_template', $szablon );
	}
	return $id;
}

/**
 * Tworzy strukturę strony.
 */
function fa_pierwsze_uruchomienie() {
	if ( get_option( 'fa_zainstalowano' ) ) {
		return;
	}

	// Tytuł strony: tylko jeśli został domyślny z instalatora WordPressa.
	if ( in_array( get_option( 'blogname' ), array( '', 'Moja witryna WordPress', 'Moja witryna', 'My WordPress Website', 'My Blog' ), true ) ) {
		update_option( 'blogname', 'FizjoAla — Alicja Łukaszyk' );
		update_option( 'blogdescription', 'Trening w ciąży i po porodzie, Poznań' );
	}

	$w = fn( $slug ) => '<!-- wp:pattern {"slug":"fizjoala/' . $slug . '"} /-->';

	$glowna = fa_strona( 'strona-glowna', 'Strona główna' );
	fa_strona( 'o-mnie', 'O mnie', $w( 'o-mnie' ) . "\n" . $w( 'kroki' ) . "\n" . $w( 'instagram' ), 'page-wide' );
	fa_strona( 'oferta', 'Oferta', $w( 'sciezki' ) . "\n" . $w( 'kroki' ) . "\n" . $w( 'zapisy' ) . "\n" . $w( 'faq' ), 'page-wide' );
	fa_strona( 'kontakt', 'Kontakt', $w( 'zapisy' ) . "\n" . $w( 'miejsce' ), 'page-wide' );
	$blog = fa_strona( 'blog', 'Blog' );

	$polityka = fa_strona( 'polityka-prywatnosci', 'Polityka prywatności', fa_tresc_polityki() );
	update_option( 'wp_page_for_privacy_policy', $polityka );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $glowna );
	update_option( 'page_for_posts', $blog );
	update_option( 'blogdescription', 'Trening w ciąży i po porodzie, Poznań' );
	update_option( 'timezone_string', 'Europe/Warsaw' );
	update_option( 'date_format', 'j F Y' );

	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules();
	}

	// Kategorie i szkice wpisów z planu bloga.
	$kat = array();
	foreach ( array( 'Ciąża', 'Po porodzie', 'Trening i ruch' ) as $nazwa ) {
		$t            = term_exists( $nazwa, 'category' );
		$t            = $t ? $t : wp_insert_term( $nazwa, 'category' );
		$kat[ $nazwa ] = is_array( $t ) ? (int) $t['term_id'] : (int) $t;
	}
	$wpisy = array(
		array( 'Kiedy można wrócić do ćwiczeń po porodzie? Fizjoterapeutka odpowiada', 'Po porodzie' ),
		array( 'Rozejście mięśni prostych brzucha: jak je sprawdzić i co dalej', 'Po porodzie' ),
		array( 'Dno miednicy po porodzie: 5 rzeczy, o których nikt Ci nie powiedział', 'Po porodzie' ),
		array( 'Jak wygląda pierwsza konsultacja po porodzie (krok po kroku)', 'Po porodzie' ),
		array( 'Czy można ćwiczyć w ciąży, jeśli wcześniej nie trenowałaś?', 'Ciąża' ),
		array( 'Ból pleców w ciąży: ćwiczenia, które pomagają', 'Ciąża' ),
		array( 'Moja historia porodu i co zmieniła w mojej pracy', 'Po porodzie' ),
		array( 'Pilates dla początkujących: czego się spodziewać na pierwszych zajęciach', 'Trening i ruch' ),
	);
	foreach ( $wpisy as $wpis ) {
		$juz = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'any',
				'title'          => $wpis[0],
				'fields'         => 'ids',
				'posts_per_page' => 1,
			)
		);
		if ( $juz ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'draft',
				'post_title'    => $wpis[0],
				'post_content'  => "<!-- wp:paragraph -->\n<p>Tu wpisz treść. Na końcu wpisu automatycznie pojawi się przycisk „Umów trening” i zapis na newsletter.</p>\n<!-- /wp:paragraph -->",
				'post_category' => array( $kat[ $wpis[1] ] ),
			)
		);
	}

	// Usuń przykładowe treści WordPressa, jeśli nikt ich nie zmieniał.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status ) {
		wp_trash_post( $hello->ID );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample ) {
		wp_trash_post( $sample->ID );
	}

	update_option( 'fa_zainstalowano', FA_VERSION );
}

/**
 * Projekt polityki prywatności (do sprawdzenia przez prawnika przed publikacją).
 */
function fa_tresc_polityki() {
	$p = fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n";
	$h = fn( $t ) => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n";
	return $p( '<em>Ostatnia aktualizacja: [data]. Projekt do sprawdzenia przez prawnika przed publikacją.</em>' )
		. $h( 'Administrator danych' )
		. $p( 'Administratorem Twoich danych jest [fa_firma], e-mail: [fa_email].' )
		. $h( 'Jakie dane zbieram i po co' )
		. $p( '<strong>Formularz zapytania o trening:</strong> imię, telefon, e-mail, rodzaj treningu i preferowane terminy. Przetwarzam je, żeby odpowiedzieć na zapytanie i ustalić termin (art. 6 ust. 1 lit. f RODO). Formularz nie zbiera informacji o zdrowiu — omawiamy je na spotkaniu.' )
		. $p( '<strong>Newsletter:</strong> adres e-mail, na podstawie Twojej zgody (art. 6 ust. 1 lit. a RODO). Zgodę możesz wycofać w każdej chwili, klikając link w wiadomości.' )
		. $p( '<strong>Zapisy na zajęcia grupowe</strong> odbywają się w systemie Fitssey. Tam obowiązuje polityka prywatności Fitssey i Core Place.' )
		. $h( 'Komu przekazuję dane' )
		. $p( 'Firmie hostingowej, dostawcy newslettera (MailerLite) oraz — tylko gdy klikniesz „Odtwórz” przy filmie — Instagramowi (Meta).' )
		. $h( 'Jak długo przechowuję dane' )
		. $p( 'Zapytania z formularza usuwają się automatycznie po 12 miesiącach. Adres w newsletterze przechowuję do wycofania zgody.' )
		. $h( 'Twoje prawa' )
		. $p( 'Masz prawo do dostępu do danych, ich sprostowania, usunięcia, ograniczenia przetwarzania, przeniesienia, sprzeciwu i wycofania zgody, a także prawo do skargi do Prezesa UODO.' )
		. $h( 'Pliki cookies' )
		. $p( 'Strona używa tylko niezbędnych plików cookies. Filmy z Instagrama ładują się dopiero po kliknięciu. Jeśli dodamy statystyki (np. Google Analytics), pojawi się baner zgód.' );
}
