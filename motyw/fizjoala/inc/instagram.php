<?php
/**
 * Reelsy z Instagrama. Film ładuje się dopiero po kliknięciu „Odtwórz”,
 * więc strona nie wysyła danych do Instagrama bez zgody i działa szybko.
 *
 * @package fizjoala
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lista reelsów z ustawień.
 *
 * @return array<int, array{url:string,kod:string,tytul:string,opis:string,img:string}>
 */
function fa_reelsy() {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) fa_opcja( 'reelsy' ) ) as $linia ) {
		$p = array_map( 'trim', explode( '|', $linia ) );
		if ( empty( $p[0] ) || ! preg_match( '~instagram\.com/(?:reel|p)/([A-Za-z0-9_-]+)~', $p[0], $m ) ) {
			continue;
		}
		$img = $p[3] ?? '';
		if ( $img && ! preg_match( '~^https?://~', $img ) ) {
			$img = get_theme_file_uri( 'assets/img/' . basename( $img ) );
		}
		$out[] = array(
			'url'   => 'https://www.instagram.com/reel/' . $m[1] . '/',
			'kod'   => $m[1],
			'tytul' => $p[1] ?? '',
			'opis'  => $p[2] ?? '',
			'img'   => $img ? $img : get_theme_file_uri( 'assets/img/hero.webp' ),
		);
	}
	return $out;
}

add_shortcode(
	'fa_reelsy',
	function () {
		$reelsy = fa_reelsy();
		if ( ! $reelsy ) {
			return '';
		}
		ob_start();
		?>
		<div class="fa-rail" data-fa-rail tabindex="0" aria-label="Reelsy z Instagrama">
			<?php foreach ( $reelsy as $r ) : ?>
				<figure class="fa-reel" data-kod="<?php echo esc_attr( $r['kod'] ); ?>">
					<img src="<?php echo esc_url( $r['img'] ); ?>" alt="" loading="lazy" width="800" height="1000">
					<button type="button" class="fa-play" aria-label="<?php echo esc_attr( 'Odtwórz: ' . $r['tytul'] ); ?>"><svg width="20" height="22" viewBox="0 0 20 22" aria-hidden="true"><path d="M2 1.5v19l16-9.5z" fill="currentColor"/></svg></button>
					<figcaption>
						<strong><?php echo esc_html( $r['tytul'] ); ?></strong>
						<?php if ( $r['opis'] ) : ?><span><?php echo esc_html( $r['opis'] ); ?></span><?php endif; ?>
						<a href="<?php echo esc_url( $r['url'] ); ?>" target="_blank" rel="noopener">Otwórz na Instagramie ↗</a>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
		<div class="fa-rail-nav">
			<button type="button" data-dir="-1" aria-label="Poprzedni reel">←</button>
			<button type="button" data-dir="1" aria-label="Następny reel">→</button>
		</div>
		<p class="fa-note">Film ładuje się z Instagrama po kliknięciu „Odtwórz”.</p>
		<?php
		return ob_get_clean();
	}
);
