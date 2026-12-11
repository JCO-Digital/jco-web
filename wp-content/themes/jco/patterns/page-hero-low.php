<?php
/**
 * Title: Page hero (low)
 * Slug: jcore/page-hero-low
 * Description: Lower hero with the page title (H1), followed by an ingress and a button.
 * Categories: header
 * Keywords: page, hero, pagehero, low, ingress
 * Viewport Width: 1280
 * Inserter: true
 */

$hero_image = wp_get_upload_dir()['baseurl'] . '/2024/10/yllapito-hero-scaled.jpg';
?>
<!-- wp:cover {"url":"<?php echo esc_url( $hero_image ); ?>","id":6965,"hasParallax":true,"dimRatio":0,"overlayColor":"black","isUserOverlayColor":true,"minHeight":480,"minHeightUnit":"px","contentPosition":"bottom left","isDark":false,"align":"full","className":"hero-low","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|fluid-large","bottom":"var:preset|spacing|fluid-medium","left":"var:preset|spacing|fluid-large","right":"var:preset|spacing|fluid-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-light has-parallax has-custom-content-position is-position-bottom-left hero-low" style="margin-top:0;padding-top:var(--wp--preset--spacing--fluid-large);padding-right:var(--wp--preset--spacing--fluid-large);padding-bottom:var(--wp--preset--spacing--fluid-medium);padding-left:var(--wp--preset--spacing--fluid-large);min-height:480px"><div class="wp-block-cover__image-background wp-image-6965 has-parallax" style="background-position:50% 50%;background-image:url(<?php echo esc_url( $hero_image ); ?>)"></div><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-link-color">Sivun otsikko</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|fluid-medium"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--fluid-medium)"><!-- wp:paragraph {"fontSize":"ingress"} -->
<p class="has-ingress-font-size">Ingressi: lyhyt johdanto sivun aiheeseen. Kerro yhdellä tai kahdella virkkeellä, mistä sivulla on kyse.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Painike</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
