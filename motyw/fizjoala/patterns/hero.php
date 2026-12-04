<?php
/**
 * Title: Góra strony (hero)
 * Slug: fizjoala/hero
 * Categories: fizjoala
 * Description: Pierwszy ekran: nagłówek, wstęp, przyciski i zdjęcie Alicji.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"start","className":"fa-band fa-hero","layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group fa-band fa-hero" id="start"><!-- wp:columns {"verticalAlignment":"center","className":"fa-hero-cols"} -->
<div class="wp-block-columns are-vertically-aligned-center fa-hero-cols"><!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"className":"fa-kicker"} -->
<p class="fa-kicker">Fizjoterapeutka, trenerka i mama</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Odnajdź siebie na nowo. <em>Poród to także narodziny Ciebie jako mamy.</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"fa-lead"} -->
<p class="fa-lead">Nie lubię określenia „powrót do formy”. Twoje ciało się zmieniło, prawdopodobnie Ty też. Trenuję z kobietami w ciąży i po porodzie w Core Place na poznańskim Marcelinie, tak żebyś po każdym treningu wychodziła naładowana energią.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#zapisy">Umów trening</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/o-mnie/">Poznaj moją historię</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:group {"className":"fa-facts","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group fa-facts"><!-- wp:paragraph -->
<p><strong>mgr fizjoterapii</strong><br>i trenerka personalna</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Treningi z dzieckiem</strong><br>indywidualnie i w parach</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Core Place</strong><br>Poznań-Marcelin</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%","className":"fa-hero-pic"} -->
<div class="wp-block-column is-vertically-aligned-center fa-hero-pic" style="flex-basis:45%"><!-- wp:image {"sizeSlug":"large","className":"is-style-portret"} -->
<figure class="wp-block-image size-large is-style-portret"><img src="<?php echo fa_img( 'hero.webp' ); ?>" alt="Alicja Łukaszyk z modelem miednicy w studiu Core Place"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"fa-badge"} -->
<p class="fa-badge"><strong>Treningi także z dzieckiem</strong><br>Nie musisz organizować opieki, żeby zadbać o siebie.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
