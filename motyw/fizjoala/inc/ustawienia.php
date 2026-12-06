<?php
/**
 * Ustawienia → FizjoAla: dane kontaktowe, powiadomienia, Fitssey, newsletter, reelsy.
 *
 * @package fizjoala
 */

defined( 'ABSPATH' ) || exit;

/**
 * Domyślne wartości ustawień.
 */
function fa_domyslne() {
	return array(
		'email_powiadomien' => 'alicjalukaszyktrener@gmail.com',
		'telefon'           => '665 664 854',
		'studio_nazwa'      => 'CorePlace Studio Treningowe',
		'studio_strona'     => 'https://coreplace.pl/',
		'studio_ulica'      => 'ul. Wałbrzyska 5/28',
		'studio_kod'        => '60-198',
		'studio_miasto'     => 'Poznań',
		'studio_dzielnica'  => 'Marcelin',
		'fitssey'           => 'https://app.fitssey.com/coreplace/frontoffice',
		'instagram'         => 'mamanafizjo',
		'firma'             => 'Alicja Łukaszyk',
		'nip'               => '7792567765',
		'adres_firmy'       => 'ul. Jeleniogórska 1/3c lok. 131, 60-178 Poznań',
		'cena_indywidualny' => '250 zł',
		'cena_para'         => '360 zł',
		'mailerlite_klucz'  => '',
		'mailerlite_grupa'  => '',
		'reelsy'            => "https://www.instagram.com/reel/DgAJq_wAvuo/ | Moja historia porodu | Opowiadałam ją setki razy, ale to pierwszy raz bez wyrzutów sumienia. | reel-historia.webp\nhttps://www.instagram.com/reel/DgFVFNDgJRO/ | Pierwsza konsultacja po porodzie | To nie tylko ocena brzucha i dna miednicy. To przede wszystkim spotkanie z Tobą. | reel-konsultacja.webp\nhttps://www.instagram.com/reel/DgaoKKagSCI/ | Wpadnij na wspólny trening | Tak wygląda trening w małej grupie w CorePlace. | reel-trening.webp\nhttps://www.instagram.com/reel/Dd84nJdgSR4/ | SOS dla rodzicielskich pleców | Kilka ruchów, które odciążą plecy po całym dniu noszenia dziecka. | reel-plecy.webp",
	);
}

/**
 * Jedno ustawienie.
 *
 * @param string $klucz Klucz ustawienia.
 */
function fa_opcja( $klucz ) {
	$o = wp_parse_args( (array) get_option( 'fa_ustawienia', array() ), fa_domyslne() );
	return isset( $o[ $klucz ] ) ? $o[ $klucz ] : '';
}

/**
 * Pola strony ustawień: klucz => [etykieta, typ, opis].
 */
function fa_pola() {
	return array(
		'email_powiadomien' => array( 'E-mail do powiadomień', 'email', 'Tu przychodzą zapytania o trening. Włącz powiadomienia Gmaila w telefonie, żeby widzieć je od razu.' ),
		'telefon'           => array( 'Telefon', 'text', '' ),
		'studio_nazwa'      => array( 'Studio', 'text', '' ),
		'studio_strona'     => array( 'Strona studia', 'url', '' ),
		'studio_ulica'      => array( 'Ulica studia', 'text', '' ),
		'studio_kod'        => array( 'Kod pocztowy studia', 'text', 'Uzupełnij — trafi do danych dla Google.' ),
		'studio_miasto'     => array( 'Miasto', 'text', '' ),
		'studio_dzielnica'  => array( 'Dzielnica', 'text', 'Pokazywana w nawiasie po mieście.' ),
		'fitssey'           => array( 'Link do grafiku Fitssey', 'url', '' ),
		'instagram'         => array( 'Instagram (nazwa konta, bez @)', 'text', '' ),
		'firma'             => array( 'Nazwa firmy', 'text', 'Do stopki i polityki prywatności.' ),
		'nip'               => array( 'NIP', 'text', '' ),
		'adres_firmy'       => array( 'Adres firmy (z CEIDG)', 'text', 'Pojawi się w stopce i polityce prywatności.' ),
		'cena_indywidualny' => array( 'Cena: trening indywidualny', 'text', '' ),
		'cena_para'         => array( 'Cena: trening w parze', 'text', '' ),
		'mailerlite_klucz'  => array( 'MailerLite: klucz API', 'password', 'Opcjonalnie. Bez klucza adresy z newslettera zapisują się w Zapytania → Newsletter (można pobrać CSV).' ),
		'mailerlite_grupa'  => array( 'MailerLite: ID grupy', 'text', '' ),
		'reelsy'            => array( 'Reelsy na stronie', 'textarea', 'Jeden reel w linii: link | tytuł | opis | zdjęcie. Zdjęcie: nazwa pliku z motywu (np. g3.webp) albo pełny adres zdjęcia z Biblioteki mediów.' ),
	);
}

add_action(
	'admin_menu',
	function () {
		add_options_page( 'FizjoAla', 'FizjoAla', 'manage_options', 'fizjoala', 'fa_strona_ustawien' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'fa_ustawienia',
			'fa_ustawienia',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $in ) {
					$out = array();
					foreach ( fa_pola() as $k => $p ) {
						$v = isset( $in[ $k ] ) ? wp_unslash( $in[ $k ] ) : '';
						if ( 'email' === $p[1] ) {
							$v = sanitize_email( $v );
						} elseif ( 'url' === $p[1] ) {
							$v = esc_url_raw( $v );
						} elseif ( 'textarea' === $p[1] ) {
							$v = sanitize_textarea_field( $v );
						} else {
							$v = sanitize_text_field( $v );
						}
						$out[ $k ] = $v;
					}
					return $out;
				},
			)
		);
	}
);

/**
 * Strona ustawień.
 */
function fa_strona_ustawien() {
	?>
	<div class="wrap">
		<h1>FizjoAla — ustawienia strony</h1>
		<p>Teksty i zdjęcia sekcji zmienisz w <a href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>">Wygląd → Edytor</a>. Tutaj są dane, które pojawiają się w kilku miejscach naraz.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'fa_ustawienia' ); ?>
			<table class="form-table" role="presentation">
			<?php foreach ( fa_pola() as $k => $p ) : ?>
				<tr>
					<th scope="row"><label for="fa-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $p[0] ); ?></label></th>
					<td>
						<?php if ( 'textarea' === $p[1] ) : ?>
							<textarea id="fa-<?php echo esc_attr( $k ); ?>" name="fa_ustawienia[<?php echo esc_attr( $k ); ?>]" rows="6" class="large-text code"><?php echo esc_textarea( fa_opcja( $k ) ); ?></textarea>
						<?php else : ?>
							<input id="fa-<?php echo esc_attr( $k ); ?>" type="<?php echo esc_attr( $p[1] ); ?>" name="fa_ustawienia[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( fa_opcja( $k ) ); ?>" class="regular-text" autocomplete="off">
						<?php endif; ?>
						<?php if ( $p[2] ) : ?>
							<p class="description"><?php echo esc_html( $p[2] ); ?></p>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</table>
			<?php submit_button( 'Zapisz' ); ?>
		</form>
	</div>
	<?php
}

/* Krótkie kody z danymi — działają w każdym miejscu strony. */
add_shortcode( 'fa_telefon', fn() => esc_html( fa_opcja( 'telefon' ) ) );
add_shortcode( 'fa_email', fn() => esc_html( fa_opcja( 'email_powiadomien' ) ) );
add_shortcode( 'fa_cena', fn( $a ) => esc_html( fa_opcja( 'para' === ( $a['typ'] ?? '' ) ? 'cena_para' : 'cena_indywidualny' ) ) );
add_shortcode( 'fa_fitssey', fn() => esc_url( fa_opcja( 'fitssey' ) ) );
add_shortcode(
	'fa_studio',
	fn() => esc_html( fa_opcja( 'studio_ulica' ) . ', ' . fa_opcja( 'studio_miasto' ) . ( fa_opcja( 'studio_dzielnica' ) ? ' (' . fa_opcja( 'studio_dzielnica' ) . ')' : '' ) )
);
add_shortcode(
	'fa_studio_nazwa',
	function () {
		$nazwa = esc_html( fa_opcja( 'studio_nazwa' ) );
		$url   = fa_opcja( 'studio_strona' );
		return $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . $nazwa . '</a>' : $nazwa;
	}
);
add_shortcode(
	'fa_firma',
	function () {
		$czesci = array_filter( array( fa_opcja( 'firma' ), fa_opcja( 'adres_firmy' ), fa_opcja( 'nip' ) ? 'NIP ' . fa_opcja( 'nip' ) : '' ) );
		return esc_html( implode( ' · ', $czesci ) );
	}
);
add_shortcode( 'fa_rok', fn() => esc_html( wp_date( 'Y' ) ) );

/*
 * Krótkie kody [fa_…] działają w każdym bloku: w sekcjach strony głównej (wzorce),
 * w linkach przycisków (href="[fa_fitssey]") i w stopce.
 * WordPress wykonuje krótkie kody w szablonie przed rozwinięciem wzorców, więc robimy to tutaj.
 */
add_filter(
	'render_block',
	function ( $html ) {
		return ( false !== strpos( $html, '[fa_' ) ) ? do_shortcode( $html ) : $html;
	}
);
