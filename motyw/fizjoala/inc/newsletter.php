<?php
/**
 * Zapis na newsletter. Z kluczem MailerLite adres trafia prosto do MailerLite
 * (z potwierdzeniem e-mailem, jeśli jest włączone w MailerLite).
 * Bez klucza adresy zapisują się w panelu: Zapytania → Newsletter, z eksportem CSV.
 *
 * @package fizjoala
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'fa_subskrybent',
			array(
				'labels'       => array(
					'name'          => 'Newsletter',
					'singular_name' => 'Subskrybentka',
					'all_items'     => 'Newsletter',
					'not_found'     => 'Nikt jeszcze się nie zapisał.',
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => 'edit.php?post_type=fa_zapytanie',
				'supports'     => array( 'title' ),
				'capabilities' => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap' => true,
			)
		);
	}
);

add_shortcode(
	'fa_newsletter',
	function () {
		$stan = isset( $_GET['newsletter'] ) ? sanitize_key( $_GET['newsletter'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( 'ok' === $stan ) {
			return '<p class="fa-dzieki-news" role="status">Dziękuję! Jesteś na liście. Jeśli przyjdzie e-mail z prośbą o potwierdzenie, kliknij link.</p>';
		}
		ob_start();
		?>
		<form class="fa-news" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-fa-form>
			<input type="hidden" name="action" value="fa_newsletter">
			<input type="hidden" name="wroc" value="<?php echo esc_url( ( is_singular() ? get_permalink() : home_url( '/' ) ) ); ?>">
			<p class="fa-hp" aria-hidden="true"><label>Strona www <input type="text" name="strona" tabindex="-1" autocomplete="off"></label></p>
			<div class="fa-line">
				<input type="email" name="email" placeholder="Twój e-mail" autocomplete="email" aria-label="Adres e-mail" required maxlength="120">
				<button class="wp-element-button" type="submit">Zapisz się</button>
			</div>
			<label class="fa-check"><input type="checkbox" name="zgoda" value="1" required><span>Zgadzam się na otrzymywanie newslettera z poradami i informacjami o zajęciach na podany adres e-mail. Zgodę mogę wycofać w każdej chwili.</span></label>
			<?php if ( 'blad' === $stan ) : ?>
				<p class="fa-blad" role="alert">Sprawdź adres e-mail i zaznacz zgodę.</p>
			<?php endif; ?>
			<p class="fa-note" data-fa-err role="alert"></p>
		</form>
		<?php
		return ob_get_clean();
	}
);

add_action( 'admin_post_nopriv_fa_newsletter', 'fa_obsluz_newsletter' );
add_action( 'admin_post_fa_newsletter', 'fa_obsluz_newsletter' );

/**
 * Obsługa zapisu na newsletter.
 */
function fa_obsluz_newsletter() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$wroc  = wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['wroc'] ?? '' ) ), home_url( '/' ) );
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$zgoda = ! empty( $_POST['zgoda'] );
	$bot   = ! empty( $_POST['strona'] );
	// phpcs:enable
	if ( $bot ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'ok', $wroc ) . '#newsletter' );
		exit;
	}
	if ( ! is_email( $email ) || ! $zgoda ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'blad', $wroc ) . '#newsletter' );
		exit;
	}

	$klucz = fa_opcja( 'mailerlite_klucz' );
	$ok    = false;
	if ( $klucz ) {
		$body = array( 'email' => $email );
		if ( fa_opcja( 'mailerlite_grupa' ) ) {
			$body['groups'] = array( fa_opcja( 'mailerlite_grupa' ) );
		}
		$odp = wp_remote_post(
			'https://connect.mailerlite.com/api/subscribers',
			array(
				'timeout' => 10,
				'headers' => array(
					'Authorization' => 'Bearer ' . $klucz,
					'Content-Type'  => 'application/json',
					'Accept'        => 'application/json',
				),
				'body'    => wp_json_encode( $body ),
			)
		);
		$ok = ! is_wp_error( $odp ) && in_array( (int) wp_remote_retrieve_response_code( $odp ), array( 200, 201 ), true );
	}

	// Bez MailerLite (albo gdy MailerLite nie odpowie) adres zapisuje się w panelu.
	$juz = get_posts( array( 'post_type' => 'fa_subskrybent', 'post_status' => 'any', 'title' => $email, 'fields' => 'ids', 'posts_per_page' => 1 ) );
	if ( ! $ok && ! $juz ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'fa_subskrybent',
				'post_status' => 'private',
				'post_title'  => $email,
			)
		);
		if ( $id ) {
			update_post_meta( $id, 'fa_zgoda', current_time( 'mysql' ) );
		}
	}

	wp_safe_redirect( add_query_arg( 'newsletter', 'ok', $wroc ) . '#newsletter' );
	exit;
}

/* Eksport listy do CSV (do importu w MailerLite). */
add_action(
	'admin_notices',
	function () {
		$ekran = get_current_screen();
		if ( ! $ekran || 'edit-fa_subskrybent' !== $ekran->id ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=fa_csv' ), 'fa_csv' );
		printf( '<div class="notice notice-info"><p>Lista osób zapisanych na newsletter. <a class="button" href="%s">Pobierz CSV</a> — plik zaimportujesz w MailerLite.</p></div>', esc_url( $url ) );
	}
);
add_action(
	'admin_post_fa_csv',
	function () {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( 'Brak uprawnień.' );
		}
		check_admin_referer( 'fa_csv' );
		$osoby = get_posts(
			array(
				'post_type'      => 'fa_subskrybent',
				'post_status'    => 'any',
				'posts_per_page' => -1,
			)
		);
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=newsletter-' . gmdate( 'Y-m-d' ) . '.csv' );
		$f = fopen( 'php://output', 'w' );
		fputcsv( $f, array( 'email', 'zgoda' ) );
		foreach ( $osoby as $o ) {
			fputcsv( $f, array( $o->post_title, get_post_meta( $o->ID, 'fa_zgoda', true ) ) );
		}
		exit;
	}
);
