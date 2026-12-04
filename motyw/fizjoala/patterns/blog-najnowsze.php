<?php
/**
 * Title: Z bloga: trzy najnowsze wpisy
 * Slug: fizjoala/blog-najnowsze
 * Categories: fizjoala
 * Description: Trzy ostatnie opublikowane wpisy.
 */
?>
<!-- wp:group {"tagName":"section","anchor":"blog","className":"fa-band","layout":{"type":"constrained","contentSize":"1200px"}} -->
<section class="wp-block-group fa-band" id="blog"><!-- wp:group {"className":"fa-head","layout":{"type":"default"}} -->
<div class="wp-block-group fa-head"><!-- wp:paragraph {"className":"fa-kicker"} -->
<p class="fa-kicker">Blog</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Odpowiedzi na pytania, <em>które zadajesz sobie nocą.</em></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":21,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"fa-posts"} -->
<div class="wp-block-query fa-posts"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"fa-post","layout":{"type":"default"}} -->
<div class="wp-block-group fa-post"><!-- wp:post-terms {"term":"category","className":"fa-tag"} /-->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"moreText":"Czytaj dalej →"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"fa-lead"} -->
<p class="fa-lead">Pierwsze wpisy już wkrótce: kiedy wrócić do ćwiczeń po porodzie, rozejście mięśni brzucha i ruch w ciąży. Zapisz się na newsletter, żeby ich nie przegapić.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
