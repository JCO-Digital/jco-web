<?php
/**
 * Title: New page (short)
 * Slug: jcore/new-page-short
 * Description: A short whole page: low hero with the H1, ingress, two image and text blocks, checklist, a third image and text block with a list, a short text, FAQ and the Nostoboksi. Gridible responsive spacers between the sections and at the end.
 * Categories: featured
 * Keywords: page, whole page, new page, short, template, uusi sivu
 * Viewport Width: 1280
 * Block Types: core/post-content
 * Post Types: page
 * Inserter: true
 */

$hero_image = wp_get_upload_dir()['baseurl'] . '/2024/10/jarjestelma-hero-scaled.jpg';
?>
<!-- wp:cover {"url":"<?php echo esc_url( $hero_image ); ?>","id":6993,"hasParallax":true,"dimRatio":0,"overlayColor":"black","isUserOverlayColor":true,"minHeight":600,"minHeightUnit":"px","contentPosition":"bottom left","isDark":false,"align":"full","className":"hero-low","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|fluid-large","bottom":"var:preset|spacing|fluid-medium","left":"var:preset|spacing|fluid-large","right":"var:preset|spacing|fluid-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-light has-parallax has-custom-content-position is-position-bottom-left hero-low" style="margin-top:0;padding-top:var(--wp--preset--spacing--fluid-large);padding-right:var(--wp--preset--spacing--fluid-large);padding-bottom:var(--wp--preset--spacing--fluid-medium);padding-left:var(--wp--preset--spacing--fluid-large);min-height:600px"><div class="wp-block-cover__image-background wp-image-6993 has-parallax" style="background-position:50% 50%;background-image:url(<?php echo esc_url( $hero_image ); ?>)"></div><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-link-color">Interaktiivinen kuvatyökalu</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:paragraph {"fontSize":"ingress"} -->
<p class="has-ingress-font-size">Tee kuvistasi osa käyttäjäkokemusta.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"ingress"} -->
<p class="has-ingress-font-size">Yksi kuva kertoo enemmän kuin tuhat sanaa, mutta interaktiivinen kuva kertoo koko tarinan. J&amp;Co:n kuvatyökalulla muutat staattiset kuvat osallistavaksi tietolähteeksi. Kun kuvaan lisätään selityspisteitä, hotspoteja, käyttäjä voi tutkia sisältöä omaan tahtiinsa ja löytää olennaisen nopeasti. Se toimii erityisesti tilanteissa, joissa pelkkä tekstikuvaus ei riitä.</p>
<!-- /wp:paragraph -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:lohko/image-text {"imageId":12501,"focalPoint":{"x":0.58,"y":0.39}} -->
<!-- wp:heading -->
<h2 class="wp-block-heading">WordPress-ylläpito pitää sivustosi teknisesti ajan tasalla </h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>WordPress, teemat, lisäosat ja PHP kehittyvät jatkuvasti. Sivuston eri osien on toimittava saumattomasti yhteen myös uusien versioiden julkaisemisen jälkeen. Huolehdimme versiopäivityksistä ja niiden testauksesta hallitusti, jotta sivustosi toimii luotettavasti eikä sinun tarvitse huolehtia teknisestä ylläpidosta.</p>
<!-- /wp:paragraph -->
<!-- /wp:lohko/image-text -->

<!-- wp:lohko/image-text {"imageId":9610,"imageRight":true} -->
<!-- wp:heading -->
<h2 class="wp-block-heading">WordPressin säännölliset päivitykset pidentävät sivuston elinkaarta</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Päivittämätön verkkosivusto kerää teknistä velkaa. Vanhentuneet ohjelmistoversiot ja lisäosat voivat aiheuttaa yhteensopivuusongelmia, hidastaa sivustoa ja vaikeuttaa sen jatkokehitystä.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Säännöllinen ylläpito vähentää toimintahäiriöiden riskiä, ehkäisee kalliita korjaustöitä ja auttaa säilyttämään verkkosivustoon tehdyn investoinnin arvon.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Korkeatasoinen hosting on olennainen osa yrityksen riskienhallintaa, tietoturvaa ja liiketoiminnan jatkuvuutta.</p>
<!-- /wp:paragraph -->
<!-- /wp:lohko/image-text -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide">Mitä WordPress-ylläpito sisältää?</h2>
<!-- /wp:heading -->

<!-- wp:lohko/card-container {"align":"wide","className":"is-style-checklist"} -->
<div class="wp-block-lohko-card-container alignwide columns-3 is-style-checklist"><!-- wp:lohko/card-item {"text":"Teeman ja lisäosien säännölliset versiopäivitykset"} /-->

<!-- wp:lohko/card-item {"text":"WordPressin ja PHP:n suunnitelmalliset versiopäivitykset"} /-->

<!-- wp:lohko/card-item {"text":"Päivitysten testaus staging-ympäristössä"} /-->

<!-- wp:lohko/card-item {"text":"Päivitysten aiheuttamien ongelmien korjaus"} /-->

<!-- wp:lohko/card-item {"text":"Sivuston suorituskyvyn tarkistus"} /-->

<!-- wp:lohko/card-item {"text":"Lisäosien arviointi ja korvaavien ratkaisujen kartoitus"} /-->

<!-- wp:lohko/card-item {"text":"Lisenssien hallinta ja sivuston tekninen inventaario"} /-->

<!-- wp:lohko/card-item {"text":"Kuukausiraportti tehdyistä töistä ja sivuston kunnosta"} /-->

<!-- wp:lohko/card-item {"text":"Nimetty yhteyshenkilö, joka tuntee sivustosi"} /--></div>
<!-- /wp:lohko/card-container -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:lohko/image-text {"imageId":12519,"focalPoint":{"x":0.58,"y":0.39}} -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Ylläpidosta jatkuvaan kehittämiseen</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tekninen ylläpito pitää sivustosi toimintakunnossa, mutta jatkuva kehitys auttaa sitä palvelemaan liiketoimintaasi entistä paremmin. Saat käyttöösi asiantuntijatiimin, joka tuntee sivustosi, tunnistaa kehityskohteita ja auttaa toteuttamaan niitä.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Pienkehityksen palveluihin kuuluvat</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Sisältömuutokset ja uusien sivujen toteutus</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Kampanjasivut ja visuaaliset uudistukset</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Hakukone- ja tekoälyoptimointi (SEO ja GEO)</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Saavutettavuuden kehittäminen</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Uudet toiminnallisuudet ja integraatiot</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Kehitystyön suunnittelu ja konsultointi</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- /wp:lohko/image-text -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tuntityönä tai palvelupaketin muodossa</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Pienkehitystä voit ostaa tuntityönä tai kuukausittaisena palvelupakettina. Tuntityössä laskutus perustuu toteutuneisiin työtunteihin (105–120 €/h). </p>
<!-- /wp:paragraph -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Usein kysyttyä</h2>
<!-- /wp:heading -->

<!-- wp:yoast/faq-block {"questions":[{"id":"faq-question-1796478163504","question":"<strong>Mitä eroa on hostingilla ja ylläpidolla?</strong>","answer":"Hosting pitää sivuston turvassa: palvelin, valvonta 24/7 ja tietoturvapäivitykset. Ylläpito pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan säännöllisesti.","jsonQuestion":"<strong>Mitä eroa on hostingilla ja ylläpidolla?</strong>","jsonAnswer":"Hosting pitää sivuston turvassa: palvelin, valvonta 24/7 ja tietoturvapäivitykset. Ylläpito pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan säännöllisesti.","images":[]},{"id":"faq-question-1796478175759","question":"<strong>Kuinka usein WordPress-sivusto pitää päivittää?</strong>","answer":"Lisäosien ja teeman versiopäivitykset kannattaa tehdä vähintään kuukausittain. Ylläpidossa päivitämme ne kuukausittain ja Business-ylläpidossa kahden viikon välein. ","jsonQuestion":"<strong>Kuinka usein WordPress-sivusto pitää päivittää?</strong>","jsonAnswer":"Lisäosien ja teeman versiopäivitykset kannattaa tehdä vähintään kuukausittain. Ylläpidossa päivitämme ne kuukausittain ja Business-ylläpidossa kahden viikon välein. ","images":[]},{"id":"faq-question-1796478193608","question":"<strong>Mitä tapahtuu, jos päivitys rikkoo sivuston</strong>?","answer":"Testaamme päivitykset staging-ympäristössä ennen julkaisua, joten useimmat ongelmat löytyvät ennen kuin ne näkyvät kävijöille. Jos jokin silti rikkoutuu, korjaamme sen osana ylläpitoa.","jsonQuestion":"<strong>Mitä tapahtuu, jos päivitys rikkoo sivuston</strong>?","jsonAnswer":"Testaamme päivitykset staging-ympäristössä ennen julkaisua, joten useimmat ongelmat löytyvät ennen kuin ne näkyvät kävijöille. Jos jokin silti rikkoutuu, korjaamme sen osana ylläpitoa.","images":[]},{"id":"faq-question-1796478220558","question":"<strong>Päivitetäänkö myös WordPress ja PHP?</strong>","answer":"Päivitetään. WordPressin ja PHP:n versiopäivitykset tehdään suunnitellusti, kun uusi versio julkaistaan, ja testataan ensin, että teema ja lisäosat toimivat sen kanssa.","jsonQuestion":"<strong>Päivitetäänkö myös WordPress ja PHP?</strong>","jsonAnswer":"Päivitetään. WordPressin ja PHP:n versiopäivitykset tehdään suunnitellusti, kun uusi versio julkaistaan, ja testataan ensin, että teema ja lisäosat toimivat sen kanssa.","images":[]},{"id":"faq-question-1796478254092","question":"<strong>Hoidatteko maksullisten lisäosien lisenssit</strong>?","answer":"Hoidamme. Pidämme kirjaa sivuston lisäosista, lisensseistä ja verkkotunnuksista ja huolehdimme, ettei lisenssi vanhene huomaamatta.","jsonQuestion":"<strong>Hoidatteko maksullisten lisäosien lisenssit</strong>?","jsonAnswer":"Hoidamme. Pidämme kirjaa sivuston lisäosista, lisensseistä ja verkkotunnuksista ja huolehdimme, ettei lisenssi vanhene huomaamatta.","images":[]}]} -->
<div class="schema-faq wp-block-yoast-faq-block"><div class="schema-faq-section" id="faq-question-1796478163504"><strong class="schema-faq-question"><strong>Mitä eroa on hostingilla ja ylläpidolla?</strong></strong> <p class="schema-faq-answer">Hosting pitää sivuston turvassa: palvelin, valvonta 24/7 ja tietoturvapäivitykset. Ylläpito pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan säännöllisesti.</p> </div> <div class="schema-faq-section" id="faq-question-1796478175759"><strong class="schema-faq-question"><strong>Kuinka usein WordPress-sivusto pitää päivittää?</strong></strong> <p class="schema-faq-answer">Lisäosien ja teeman versiopäivitykset kannattaa tehdä vähintään kuukausittain. Ylläpidossa päivitämme ne kuukausittain ja Business-ylläpidossa kahden viikon välein. </p> </div> <div class="schema-faq-section" id="faq-question-1796478193608"><strong class="schema-faq-question"><strong>Mitä tapahtuu, jos päivitys rikkoo sivuston</strong>?</strong> <p class="schema-faq-answer">Testaamme päivitykset staging-ympäristössä ennen julkaisua, joten useimmat ongelmat löytyvät ennen kuin ne näkyvät kävijöille. Jos jokin silti rikkoutuu, korjaamme sen osana ylläpitoa.</p> </div> <div class="schema-faq-section" id="faq-question-1796478220558"><strong class="schema-faq-question"><strong>Päivitetäänkö myös WordPress ja PHP?</strong></strong> <p class="schema-faq-answer">Päivitetään. WordPressin ja PHP:n versiopäivitykset tehdään suunnitellusti, kun uusi versio julkaistaan, ja testataan ensin, että teema ja lisäosat toimivat sen kanssa.</p> </div> <div class="schema-faq-section" id="faq-question-1796478254092"><strong class="schema-faq-question"><strong>Hoidatteko maksullisten lisäosien lisenssit</strong>?</strong> <p class="schema-faq-answer">Hoidamme. Pidämme kirjaa sivuston lisäosista, lisensseistä ja verkkotunnuksista ja huolehdimme, ettei lisenssi vanhene huomaamatta.</p> </div> </div>
<!-- /wp:yoast/faq-block -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:group {"align":"wide","className":"is-style-box","backgroundColor":"butter","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide is-style-box has-butter-background-color has-background"><!-- wp:group {"style":{"layout":{"selfStretch":"fixed","flexSize":"36rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"heading-3"} -->
<h2 class="wp-block-heading has-heading-3-font-size">Miksi Bojaco?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Bojaco Oy on J&amp;Co Digitalin tytäryhtiö, joka on erikoistunut WordPress-sivustojen hostingiin ja ylläpitoon.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Varaa maksuton kartoitus</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->
