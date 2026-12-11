<?php
/**
 * Title: Contact Monica SV
 * Slug: jcore/contact-form-sv
 * Description: Wide white box: "Fångade vi ditt intresse? Hör av dig!", Monica's photo and contact details with a calendar link, and the Swedish contact form.
 * Categories: featured
 * Keywords: contact, form, monica, kontakt, ta kontakt
 * Viewport Width: 1280
 * Inserter: true
 */

$monica_image = wp_get_upload_dir()['baseurl'] . '/2024/10/Monica_2a.png';
?>
<!-- wp:group {"align":"wide","className":"forms-reusable is-style-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|fluid-small","bottom":"var:preset|spacing|fluid-small"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide forms-reusable is-style-box has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--fluid-small);padding-bottom:var(--wp--preset--spacing--fluid-small)"><!-- wp:heading {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|fluid-small","bottom":"var:preset|spacing|fluid-small"}}}} -->
<h2 class="wp-block-heading alignwide" style="padding-top:var(--wp--preset--spacing--fluid-small);padding-bottom:var(--wp--preset--spacing--fluid-small)">Fångade vi ditt intresse<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-lilly-color">?</mark> Hör av dig!</h2>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}},"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"145px"}} -->
<div class="wp-block-group alignwide" style="padding-top:0;padding-bottom:0"><!-- wp:group {"style":{"layout":{"rowSpan":1,"columnSpan":3},"spacing":{"padding":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:0;padding-bottom:0"><!-- wp:image {"lightbox":{"enabled":false},"id":8159,"width":"225px","sizeSlug":"full","linkDestination":"none","className":"forms-img","style":{"layout":{"columnSpan":1,"rowSpan":1}}} -->
<figure class="wp-block-image size-full is-resized forms-img"><img src="<?php echo esc_url( $monica_image ); ?>" alt="Monica Javanainen" class="wp-image-8159" style="width:225px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"style":{"spacing":{"margin":{"top":"var:preset|spacing|fluid-medium"}}},"level":3,"fontSize":"heading-5"} -->
<h3 class="wp-block-heading has-heading-5-font-size" style="margin-top:var(--wp--preset--spacing--fluid-medium)">Monica Javanainen</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"},":hover":{"color":{"text":"var:preset|color|dark"}}}}},"textColor":"dark","fontSize":"paragraph"} -->
<p class="has-dark-color has-text-color has-link-color has-paragraph-font-size"><a href="tel:+358456517914">045 651 7914</a><br><a href="mailto:monica@jco.fi">monica@jco.fi</a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-link-arrow"} -->
<div class="wp-block-button is-style-link-arrow"><a class="wp-block-button__link wp-element-button" href="https://calendly.com/monica-javanainen/varaa-sinulle-sopiva-aika-kalenteristani-30min">Boka en 30-minuters tid från min kalender här</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"layout":{"rowSpan":1,"columnSpan":4},"spacing":{"padding":{"top":"0","bottom":"0"},"margin":{"top":"var:preset|spacing|fluid-large","bottom":"var:preset|spacing|fluid-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--fluid-large);margin-bottom:var(--wp--preset--spacing--fluid-large);padding-top:0;padding-bottom:0"><!-- wp:heading {"level":3,"fontSize":"heading-5"} -->
<h3 class="wp-block-heading has-heading-5-font-size">Ta kontakt</h3>
<!-- /wp:heading -->

<!-- wp:gravityforms/form {"formId":"4","title":false,"inputPrimaryColor":"#204ce5"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
