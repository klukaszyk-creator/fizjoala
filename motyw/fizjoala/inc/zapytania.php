<?php
/**
 * Formularz zapytania o trening indywidualny lub w parze.
 * Zgłoszenie zapisuje się w panelu (Zapytania) i przychodzi e-mailem.
 * Formularz nie pyta o zdrowie (dane szczególnej kategorii, art. 9 RODO).
 *
 * @package fizjoala
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'fa_zapytanie',
			array(
				'labels'          => array(
					'name'          => 'Zapytania',
					'singular_name' => 'Zapytanie',
					'menu_name'     => 'Zapytania',
					'all_items'     => 'Zapytania o trening',
					'edit_item'     => 'Zapytanie',
					'not_found'     => 'Brak zapytań.',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 25,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
		register_post_status(
			'fa_umowione',
			array(
				'label'                     => 'Umówione',
				'public'                    => false,
				'internal'                  => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: liczba */
				'label_count'               => _n_noop( 'Umówione <span class="count">(%s)</span>', 'Umówione <span class="count">(%s)</span>' ),
			)
		);
	}
);

/**
 * Pola formularza: klucz => etykieta.
 */
function fa_pola_zapytania() {
	return array(
		'imie'    => 'Imię',
		'telefon' => 'Telefon',
		'email'   => 'E-mail',
		'rodzaj'  => 'Rodzaj treningu',
		'terminy' => 'Preferowane dni i godziny',
	);
}

add_shortcode(
	'fa_zapytanie',
	function () {
		$stan = isset( $_GET['zapytanie'] ) ? sanitize_key( $_GET['zapytanie'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$ind  = fa_opcja( 'cena_indywidualny' );
		$para = fa_opcja( 'cena_para' );
		$pp   = get_privacy_policy_url();
		$ig   = fa_opcja( 'instagram' );
		ob_start();
		if ( 'ok' === $stan ) :
			?>
			<div class="fa-form fa-dzieki" role="status" tabindex="-1" id="zapytanie-wyslane">
				<h3>Dziękuję!</h3>
				<p>Odezwę się, żeby ustalić termin.</p>
			</div>
			<?php
			return ob_get_clean();
		endif;
		?>
		<form class="fa-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-fa-form>
			<input type="hidden" name="action" value="fa_zapytanie">
			<input type="hidden" name="czas" value="<?php echo esc_attr( time() ); ?>">
			<input type="hidden" name="wroc" value="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>">
			<p class="fa-hp" aria-hidden="true"><label>Strona www <input type="text" name="strona" tabindex="-1" autocomplete="off"></label></p>
			<?php if ( 'blad' === $stan ) : ?>
				<p class="fa-blad" role="alert">Nie udało się wysłać. Sprawdź, czy wszystkie pola są wypełnione, i spróbuj jeszcze raz.</p>
			<?php endif; ?>
			<div class="fa-row2">
				<label class="fa-f">Imię<input name="imie" autocomplete="given-name" required maxlength="80"></label>
				<label class="fa-f">Telefon<input name="telefon" type="tel" autocomplete="tel" inputmode="tel" required maxlength="30"></label>
			</div>
			<label class="fa-f">E-mail<input name="email" type="email" autocomplete="email" required maxlength="120"></label>
			<fieldset>
				<legend>Rodzaj treningu</legend>
				<div class="fa-opts">
					<label class="fa-opt"><input type="radio" name="rodzaj" value="Indywidualny" checked><span>Indywidualny<small><?php echo esc_html( $ind ); ?></small></span></label>
					<label class="fa-opt"><input type="radio" name="rodzaj" value="W parze"><span>W parze<small><?php echo esc_html( $para ); ?> za dwie osoby</small></span></label>
				</div>
			</fieldset>
			<label class="fa-f">Preferowane dni i godziny<textarea name="terminy" maxlength="500" placeholder="np. wtorki i czwartki rano, po 9:00"></textarea></label>
			<label class="fa-check"><input type="checkbox" name="zgoda" value="1" required><span>Akceptuję <a href="<?php echo esc_url( $pp ? $pp : '#' ); ?>">Politykę prywatności</a>. Administratorem danych jest <?php echo esc_html( fa_opcja( 'firma' ) ); ?>. Dane przetwarzam, żeby odpowiedzieć na zapytanie.</span></label>
			<button class="wp-element-button" type="submit">Wyślij zapytanie</button>
			<p class="fa-note" data-fa-err role="alert"></p>
			<p class="fa-note">Szczegóły dotyczące zdrowia omówimy na spotkaniu.<?php if ( $ig ) : ?> Wolisz napisać? <a href="<?php echo esc_url( 'https://ig.me/m/' . $ig ); ?>" target="_blank" rel="noopener">Wiadomość na Instagramie</a>.<?php endif; ?></p>
		</form>
		<?php
		return ob_get_clean();
	}
);

add_action( 'admin_post_nopriv_fa_zapytanie', 'fa_obsluz_zapytanie' );
add_action( 'admin_post_fa_zapytanie', 'fa_obsluz_zapytanie' );

/**
 * Obsługa wysłanego formularza.
 */
function fa_obsluz_zapytanie() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formularz publiczny, chroniony pułapką na boty, czasem i limitem.
	$wroc = isset( $_POST['wroc'] ) ? esc_url_raw( wp_unslash( $_POST['wroc'] ) ) : home_url( '/' );
	$wroc = wp_validate_redirect( $wroc, home_url( '/' ) );
	$blad = add_query_arg( 'zapytanie', 'blad', $wroc ) . '#zapisy';

	// Pułapka na boty: ukryte pole wypełnione albo formularz wysłany w mniej niż 3 sekundy.
	$czas = isset( $_POST['czas'] ) ? (int) $_POST['czas'] : 0;
	if ( ! empty( $_POST['strona'] ) || ( time() - $czas ) < 3 ) {
		wp_safe_redirect( add_query_arg( 'zapytanie', 'ok', $wroc ) . '#zapisy' );
		exit;
	}

	// Limit: najwyżej 5 zgłoszeń z jednego adresu na godzinę.
	$ip_klucz = 'fa_zap_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$ile      = (int) get_transient( $ip_klucz );
	if ( $ile >= 5 ) {
		wp_safe_redirect( $blad );
		exit;
	}

	$d = array(
		'imie'    => sanitize_text_field( wp_unslash( $_POST['imie'] ?? '' ) ),
		'telefon' => sanitize_text_field( wp_unslash( $_POST['telefon'] ?? '' ) ),
		'email'   => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'rodzaj'  => in_array( wp_unslash( $_POST['rodzaj'] ?? '' ), array( 'Indywidualny', 'W parze' ), true ) ? sanitize_text_field( wp_unslash( $_POST['rodzaj'] ) ) : 'Indywidualny',
		'terminy' => sanitize_textarea_field( wp_unslash( $_POST['terminy'] ?? '' ) ),
	);
	$zgoda = ! empty( $_POST['zgoda'] );
	// phpcs:enable

	if ( '' === $d['imie'] || '' === $d['telefon'] || ! is_email( $d['email'] ) || ! $zgoda ) {
		wp_safe_redirect( $blad );
		exit;
	}
	set_transient( $ip_klucz, $ile + 1, HOUR_IN_SECONDS );

	$id = wp_insert_post(
		array(
			'post_type'   => 'fa_zapytanie',
			'post_status' => 'private',
			'post_title'  => sprintf( '%s — %s', $d['imie'], $d['rodzaj'] ),
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $d as $k => $v ) {
			update_post_meta( $id, 'fa_' . $k, $v );
		}
		update_post_meta( $id, 'fa_zgoda', current_time( 'mysql' ) );
	}

	$tresc = "Nowe zapytanie o trening ze strony:\n\n";
	foreach ( fa_pola_zapytania() as $k => $etykieta ) {
		$tresc .= $etykieta . ': ' . ( '' !== $d[ $k ] ? $d[ $k ] : '—' ) . "\n";
	}
	$tresc .= "\nOdpowiedz na tego maila, żeby napisać do klientki, albo zadzwoń.\n";
	if ( $id ) {
		$tresc .= 'W panelu: ' . admin_url( 'post.php?post=' . $id . '&action=edit' ) . "\n";
	}
	wp_mail(
		fa_opcja( 'email_powiadomien' ) ? fa_opcja( 'email_powiadomien' ) : get_option( 'admin_email' ),
		sprintf( 'Zapytanie o trening: %s (%s)', $d['imie'], $d['rodzaj'] ),
		$tresc,
		array( 'Reply-To: ' . $d['imie'] . ' <' . $d['email'] . '>' )
	);

	wp_safe_redirect( add_query_arg( 'zapytanie', 'ok', $wroc ) . '#zapisy' );
	exit;
}

/* Panel: kolumny i podgląd zapytania. */
add_filter(
	'manage_fa_zapytanie_posts_columns',
	function () {
		return array(
			'cb'          => '<input type="checkbox">',
			'title'       => 'Klientka',
			'fa_telefon' => 'Telefon',
			'fa_email'   => 'E-mail',
			'fa_terminy' => 'Terminy',
			'date'        => 'Wysłano',
		);
	}
);
add_action(
	'manage_fa_zapytanie_posts_custom_column',
	function ( $kol, $id ) {
		$v = get_post_meta( $id, $kol, true );
		if ( 'fa_telefon' === $kol ) {
			printf( '<a href="tel:%s">%s</a>', esc_attr( preg_replace( '/[^0-9+]/', '', $v ) ), esc_html( $v ) );
		} elseif ( 'fa_email' === $kol ) {
			printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $v ) );
		} else {
			echo esc_html( $v );
		}
	},
	10,
	2
);
add_action(
	'add_meta_boxes_fa_zapytanie',
	function () {
		add_meta_box(
			'fa_dane',
			'Dane z formularza',
			function ( $post ) {
				echo '<table class="widefat striped"><tbody>';
				foreach ( fa_pola_zapytania() as $k => $etykieta ) {
					printf( '<tr><th style="width:220px">%s</th><td>%s</td></tr>', esc_html( $etykieta ), nl2br( esc_html( get_post_meta( $post->ID, 'fa_' . $k, true ) ) ) );
				}
				printf( '<tr><th>Zgoda na politykę prywatności</th><td>%s</td></tr>', esc_html( get_post_meta( $post->ID, 'fa_zgoda', true ) ) );
				echo '</tbody></table><p>Gdy umówisz termin, zmień status na „Umówione” albo przenieś zapytanie do kosza.</p>';
			},
			'fa_zapytanie',
			'normal',
			'high'
		);
	}
);

/* Status „Umówione” w edycji zapytania. */
add_action(
	'post_submitbox_misc_actions',
	function ( $post ) {
		if ( 'fa_zapytanie' !== $post->post_type ) {
			return;
		}
		?>
		<script>
		document.addEventListener('DOMContentLoaded',function(){var s=document.getElementById('post_status');if(!s)return;var o=new Option('Umówione','fa_umowione');s.add(o);<?php if ( 'fa_umowione' === $post->post_status ) : ?>o.selected=true;document.getElementById('post-status-display').textContent='Umówione';<?php endif; ?>});
		</script>
		<?php
	}
);

/* RODO: zapytania starsze niż 12 miesięcy usuwają się same. */
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'fa_sprzatanie' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'fa_sprzatanie' );
		}
	}
);
add_action(
	'fa_sprzatanie',
	function () {
		$stare = get_posts(
			array(
				'post_type'      => 'fa_zapytanie',
				'post_status'    => 'any',
				'date_query'     => array( array( 'before' => '12 months ago' ) ),
				'fields'         => 'ids',
				'posts_per_page' => 100,
			)
		);
		foreach ( $stare as $id ) {
			wp_delete_post( $id, true );
		}
	}
);
