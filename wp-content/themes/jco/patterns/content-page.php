<?php
/**
 * Title: Content page (whole page)
 * Slug: jcore/content-page
 * Description: A whole page: low hero with the H1, ingress and button, text sections, checklist and cards, table, FAQ, boxes, image and text, and images. Uses Gridible responsive spacers between the sections.
 * Categories: featured
 * Keywords: page, whole page, content, hosting, template
 * Viewport Width: 1280
 * Block Types: core/post-content
 * Post Types: page
 * Inserter: true
 */

$hero_image = wp_get_upload_dir()['baseurl'] . '/2024/10/yllapito-hero-scaled.jpg';
$jco_image  = get_theme_file_uri( 'patterns/images/Jco-we-love-stories-1-1024x576.png' );
$jco_spacer = <<<'HTML'
<!-- wp:gridible/responsive-spacer {"height":"90px","visibility":{"small":false,"medium":false,"large":true},"className":"desktop-big","metadata":{"name":"Offset Desktop 16*6 = 96px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--md desktop-big" style="height:90px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"64px","visibility":{"small":false,"medium":true,"large":false},"className":"tablet-medium","metadata":{"name":"Offset Tablet 16*4 = 64px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--sm gridible-hidden--lg tablet-medium" style="height:64px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->

<!-- wp:gridible/responsive-spacer {"height":"32px","visibility":{"small":true,"medium":false,"large":false},"className":"mobile-small","metadata":{"name":"Offset Mobile 16*2 =32px"}} -->
<div class="wp-block-gridible-responsive-spacer gridible-hidden--md gridible-hidden--lg mobile-small" style="height:32px" aria-hidden="true"></div>
<!-- /wp:gridible/responsive-spacer -->
HTML;
?>
<!-- wp:cover {"url":"<?php echo esc_url( $hero_image ); ?>","id":6965,"hasParallax":true,"dimRatio":0,"overlayColor":"black","isUserOverlayColor":true,"minHeight":600,"minHeightUnit":"px","contentPosition":"bottom left","isDark":false,"align":"full","className":"hero-low","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|fluid-large","bottom":"var:preset|spacing|fluid-medium","left":"var:preset|spacing|fluid-large","right":"var:preset|spacing|fluid-large"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-light has-parallax has-custom-content-position is-position-bottom-left hero-low" style="margin-top:0;padding-top:var(--wp--preset--spacing--fluid-large);padding-right:var(--wp--preset--spacing--fluid-large);padding-bottom:var(--wp--preset--spacing--fluid-medium);padding-left:var(--wp--preset--spacing--fluid-large);min-height:600px"><div class="wp-block-cover__image-background wp-image-6965 has-parallax" style="background-position:50% 50%;background-image:url(<?php echo esc_url( $hero_image ); ?>)"></div><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<h1 class="wp-block-heading has-white-color has-text-color has-link-color">Turvallinen WordPress-hosting</h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|fluid-medium"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--fluid-medium)"><!-- wp:paragraph {"fontSize":"ingress"} -->
<p class="has-ingress-font-size">J&amp;Co Digitalin WordPress-hosting on hallinnoitu hostingpalvelu, jossa sivustoasi valvotaan 24/7, tietoturvapäivitykset asennetaan puolestasi ja varmuuskopiot otetaan päivittäin. Palvelimet ovat Suomessa ISO 27001 -sertifioidussa konesalissa. Palvelun tuottaa tytäryhtiömme Bojaco Oy.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://bojaco.com/">Tutustu hosting-paketteihin</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:heading -->
<h2 class="wp-block-heading">WordPress-hosting</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Hosting on palvelu, jossa verkkosivustosi tiedostot ja tietokanta sijaitsevat palvelimella, josta sivusto näkyy kävijöille. WordPress-hosting on hosting, joka on rakennettu ja ylläpidetty nimenomaan WordPress-sivustoja varten.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Tavallisessa webhotellissa saat palvelintilan, mutta päivitykset, tietoturva ja varmuuskopioiden palautus jäävät sinun vastuullesi. Hallinnoidussa WordPress-hostingissa asiantuntijat huolehtivat niistä puolestasi, eikä sinun tarvitse kirjautua mihinkään hallintapaneeliin.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Korkeatasoinen hosting on osa yrityksen tietoturvaa</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Murrettu sivusto ei vain mene kiinni. Sen kautta voidaan ohjata kävijät huijaussivuille, levittää haittaohjelmia, varastaa käyttäjätunnuksia tai vaihtaa sivuston sisältö. Vahinko osuu yrityksen maineeseen ja asiakkaisiin.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Tekoäly on lisäksi nopeuttanut hyökkäyksiä. Tunnetun haavoittuvuuden hyödyntämiskeinon kehittäminen vei tammikuussa 2025 noin 125 päivää ja huhtikuussa 2026 enää puoli päivää. Siksi korkeatasoinen hosting on tänä päivänä osa yrityksen varautumista.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Korkeatasoinen hosting on osa yrityksen tietoturvaa</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Murrettu sivusto ei vain mene kiinni. Sen kautta voidaan ohjata kävijät huijaussivuille, levittää haittaohjelmia, varastaa käyttäjätunnuksia tai vaihtaa sivuston sisältö. Vahinko osuu yrityksen maineeseen ja asiakkaisiin.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Tekoäly on lisäksi nopeuttanut hyökkäyksiä. Tunnetun haavoittuvuuden hyödyntämiskeinon kehittäminen vei tammikuussa 2025 noin 125 päivää ja huhtikuussa 2026 enää puoli päivää. Siksi korkeatasoinen hosting on tänä päivänä osa yrityksen varautumista.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":5} -->
<h5 class="wp-block-heading">Korkeatasoinen hosting on osa yrityksen tietoturvaa</h5>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Murrettu sivusto ei vain mene kiinni. Sen kautta voidaan ohjata kävijät huijaussivuille, levittää haittaohjelmia, varastaa käyttäjätunnuksia tai vaihtaa sivuston sisältö. Vahinko osuu yrityksen maineeseen ja asiakkaisiin.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Tekoäly on lisäksi nopeuttanut hyökkäyksiä. Tunnetun haavoittuvuuden hyödyntämiskeinon kehittäminen vei tammikuussa 2025 noin 125 päivää ja huhtikuussa 2026 enää puoli päivää. Siksi korkeatasoinen hosting on tänä päivänä osa yrityksen varautumista.</p>
<!-- /wp:paragraph -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide">Mitä hostingiin sisältyy</h2>
<!-- /wp:heading -->

<!-- wp:lohko/card-container {"align":"wide","className":"is-style-checklist"} -->
<div class="wp-block-lohko-card-container alignwide is-style-checklist columns-3"><!-- wp:lohko/card-item {"text": "Valvonta 24/7 ja välitön reagointi kriittisiin uhkiin"} /-->

<!-- wp:lohko/card-item {"text": "SSL-sertifikaatit uusitaan automaattisesti"} /-->

<!-- wp:lohko/card-item {"text": "WordPressin, lisäosien ja palvelimen tietoturvapäivitykset"} /-->

<!-- wp:lohko/card-item {"text": "Staging-ympäristö kehitystä varten"} /-->

<!-- wp:lohko/card-item {"text": "Haittaohjelmaskannaus"} /-->

<!-- wp:lohko/card-item {"text": "Palvelimet Suomessa, ISO 27001 -sertifioitu konesali ja 100 % hiilivapaa sähkö"} /-->

<!-- wp:lohko/card-item {"text": "Päivittäiset varmuuskopiot, säilytys vähintään 30 päivää"} /-->

<!-- wp:lohko/card-item {"text": "Saatavuus 99,9 %"} /-->

<!-- wp:lohko/card-item {"text": "Henkilökohtainen tuki asiantuntijalta suomeksi, ei tikettijonoja"} /-->

</div>
<!-- /wp:lohko/card-container -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:heading {"align":"wide"} -->
<h2 class="wp-block-heading alignwide">Hosting, ylläpito ja kehitys – mikä ero?</h2>
<!-- /wp:heading -->

<!-- wp:lohko/card-container {"align":"wide"} -->
<div class="wp-block-lohko-card-container alignwide columns-3"><!-- wp:lohko/card-item {"icon":"fa-light fa-house-heart","iconColor":"white","title":"Hosting,","text":"pitää sivuston turvassa: palvelin, valvonta ja tietoturvapäivitykset.","backgroundColor":"lavender"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-hands-holding-heart","iconColor":"white","title":"Ylläpito,","text":"pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan kuukausittain.","backgroundColor":"lavender"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-grid-2-plus","iconColor":"white","title":"Kehitys,","text":"vie sivustoa eteenpäin: sisältömuutokset, uudet ominaisuudet ja hakukone- ja AI-optimointi J&Co Digitalin tiimiltä.","backgroundColor":"lavender"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-house-heart","iconColor":"purple","text":"<strong>Hosting</strong> pitää sivuston turvassa: palvelin, valvonta ja tietoturvapäivitykset.","backgroundColor":"light-lavender"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-hands-holding-heart","text":"<strong>Ylläpito</strong> pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan kuukausittain.","backgroundColor":"purple","textColor":"white"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-grid-2-plus","iconColor":"purple","text":"<strong>Kehitys</strong> vie sivustoa eteenpäin: sisältömuutokset, uudet ominaisuudet ja hakukone- ja AI-optimointi J&Co Digitalin tiimiltä.","backgroundColor":"butter"} /--></div>
<!-- /wp:lohko/card-container -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:heading -->
<h2 class="wp-block-heading">Hosting, ylläpito ja kehitys – mikä ero?</h2>
<!-- /wp:heading -->

<!-- wp:lohko/card-container {"columns":2} -->
<div class="wp-block-lohko-card-container columns-2"><!-- wp:lohko/card-item {"icon":"fa-light fa-house-heart","iconColor":"purple","title":"Hosting","text":"Pitää sivuston turvassa: palvelin, valvonta ja tietoturvapäivitykset.","backgroundColor":"light-lavender"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-hands-holding-heart","iconColor":"purple","title":"Ylläpito","text":"Pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan kuukausittain.","backgroundColor":"light-lavender"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-grid-2-plus","iconColor":"purple","title":"Kehitys","text":"Vie sivustoa eteenpäin: sisältömuutokset, uudet ominaisuudet ja hakukone- ja AI-optimointi J&Co Digitalin tiimiltä.","backgroundColor":"light-lavender"} /-->

<!-- wp:lohko/card-item {"icon":"fa-light fa-headset","iconColor":"purple","title":"Tuki","text":"Auttaa, kun tarvitset: henkilökohtainen tuki asiantuntijalta suomeksi, ei tikettijonoja.","backgroundColor":"light-lavender"} /--></div>
<!-- /wp:lohko/card-container -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:heading -->
<h2 class="wp-block-heading">Paketit ja hinnat</h2>
<!-- /wp:heading -->

<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><tbody><tr><th>Paketti</th><th>Sopii</th><th>Hinta (alv 0 %)</th></tr><tr><td>Standard</td><td>Yritysten ja organisaatioiden verkkosivut</td><td>65 €/kk</td></tr><tr><td>Business</td><td>Verkkokaupat ja liiketoimintakriittiset sivustot</td><td>180 €/kk</td></tr><tr><td>Enterprise</td><td>Useita sivustoja tai erityistarpeita</td><td>Pyydä tarjous</td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:paragraph -->
<p>Tarkemmat pakettierot ja ylläpidon hinnat ovat Bojacon sivuilla.</p>
<!-- /wp:paragraph -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:heading -->
<h2 class="wp-block-heading">Miksi Bojaco?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Bojaco Oy on J&amp;Co Digitalin tytäryhtiö, joka on erikoistunut WordPress-sivustojen hostingiin ja ylläpitoon. Takana on J&amp;Co Digitalin yli 18 vuoden kokemus WordPress-sivustojen kehittämisestä. Tiimiin kuuluu tietoturvan ja palvelinympäristöjen asiantuntijoita, jotka tuntevat asiakkaidensa sivustot.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Siirrämme sivustosi ja verkkotunnuksesi puolestasi. Tarkistamme sivuston ennen siirtoa, ja tiedät kokonaishinnan ennen kuin sitoudut.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Siirrä hostinghuolesi meille.</strong> Kerro sivustostasi, niin kerromme, miten hoitaisimme sen. Kartoitus on maksuton eikä sido mihinkään.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:info@bojaco.com">Varaa maksuton kartoitus</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:yoast/faq-block {"questions":[{"id":"faq-question-1796475698952","question":"\u003cstrong\u003eMitä eroa on WordPress-hostingilla ja webhotellilla?\u003c/strong\u003e","answer":"Webhotellissa saat palvelintilan, mutta päivitykset, tietoturva ja varmuuskopiot jäävät sinulle. Hallinnoidussa WordPress-hostingissa asiantuntijat valvovat sivustoa 24/7 ja huolehtivat tietoturvasta puolestasi.","jsonQuestion":"\u003cstrong\u003eMitä eroa on WordPress-hostingilla ja webhotellilla?\u003c/strong\u003e","jsonAnswer":"Webhotellissa saat palvelintilan, mutta päivitykset, tietoturva ja varmuuskopiot jäävät sinulle. Hallinnoidussa WordPress-hostingissa asiantuntijat valvovat sivustoa 24/7 ja huolehtivat tietoturvasta puolestasi.","images":[]},{"id":"faq-question-1796475711990","question":"\u003cstrong\u003eMissä sivustoni data sijaitsee?\u003c/strong\u003e","answer":"Sivustot ja niiden tiedot ovat Suomessa ISO 27001 -sertifioidussa konesalissa. Henkilötiedot eivät hostingin osalta siirry EU:n ulkopuolelle, mikä helpottaa GDPR-vaatimusten täyttämistä.","jsonQuestion":"\u003cstrong\u003eMissä sivustoni data sijaitsee?\u003c/strong\u003e","jsonAnswer":"Sivustot ja niiden tiedot ovat Suomessa ISO 27001 -sertifioidussa konesalissa. Henkilötiedot eivät hostingin osalta siirry EU:n ulkopuolelle, mikä helpottaa GDPR-vaatimusten täyttämistä.","images":[]},{"id":"faq-question-1796475739358","question":"\u003cstrong\u003eSisältyvätkö WordPressin päivitykset hostingiin?\u003c/strong\u003e","answer":"Tietoturvapäivitykset sisältyvät aina. Versiopäivitykset, joissa WordPress, teema ja lisäosat päivitetään ja testataan, kuuluvat Ylläpito-palveluun.","jsonQuestion":"\u003cstrong\u003eSisältyvätkö WordPressin päivitykset hostingiin?\u003c/strong\u003e","jsonAnswer":"Tietoturvapäivitykset sisältyvät aina. Versiopäivitykset, joissa WordPress, teema ja lisäosat päivitetään ja testataan, kuuluvat Ylläpito-palveluun.","images":[]},{"id":"faq-question-1796475752824","question":"\u003cstrong\u003eSopiiko Bojacon hosting verkkokaupalle?\u003c/strong\u003e","answer":"Sopii. Business-paketti on tehty verkkokaupoille ja liiketoimintakriittisille sivustoille. Siihen sisältyvät WooCommerce-tuki, WAF, CDN ja 90 päivän varmuuskopiot.","jsonQuestion":"\u003cstrong\u003eSopiiko Bojacon hosting verkkokaupalle?\u003c/strong\u003e","jsonAnswer":"Sopii. Business-paketti on tehty verkkokaupoille ja liiketoimintakriittisille sivustoille. Siihen sisältyvät WooCommerce-tuki, WAF, CDN ja 90 päivän varmuuskopiot.","images":[]},{"id":"faq-question-1796475825158","question":"\u003cstrong\u003eMiten sivusto siirretään nykyisestä palvelusta?\u003c/strong\u003e","answer":"eemme siirron puolestasi. Kartoitamme ja tarkistamme sivuston ensin, ja kerromme kiinteän hinnan ennen kuin sitoudut.","jsonQuestion":"\u003cstrong\u003eMiten sivusto siirretään nykyisestä palvelusta?\u003c/strong\u003e","jsonAnswer":"eemme siirron puolestasi. Kartoitamme ja tarkistamme sivuston ensin, ja kerromme kiinteän hinnan ennen kuin sitoudut.","images":[]},{"id":"faq-question-1796475835875","question":"\u003cstrong\u003eMiten sivusto suojataan hakkeroinnilta?\u003c/strong\u003e","answer":"Sivustoa valvotaan 24/7, ja haavoittuvuudet korjataan heti, kun korjaus julkaistaan. Palomuuri pysäyttää haitallisen liikenteen ja kirjautumisyritykset, ja sivusto skannataan säännöllisesti haittaohjelmien varalta.","jsonQuestion":"\u003cstrong\u003eMiten sivusto suojataan hakkeroinnilta?\u003c/strong\u003e","jsonAnswer":"Sivustoa valvotaan 24/7, ja haavoittuvuudet korjataan heti, kun korjaus julkaistaan. Palomuuri pysäyttää haitallisen liikenteen ja kirjautumisyritykset, ja sivusto skannataan säännöllisesti haittaohjelmien varalta.","images":[]},{"id":"faq-question-1796475925728","question":"\u003cstrong\u003eKuinka nopeasti reagoitte, jos sivusto kaatuu?\u003c/strong\u003e","answer":"Valvontamme hälyttää heti, kun sivusto lakkaa vastaamasta, ja tartumme asiaan saman tien, usein jo ennen kuin asiakas ehtii huomata katkoa. Kaikkien pakettien SLA takaa 99,9 %:n saatavuuden. Sopimuksen enimmäisvasteaika kriittisessä viassa on Standardissa 4 tuntia ja Businessissa 1 tunti, ja Enterprise-asiakkaille se sovitaan erikseen.","jsonQuestion":"\u003cstrong\u003eKuinka nopeasti reagoitte, jos sivusto kaatuu?\u003c/strong\u003e","jsonAnswer":"Valvontamme hälyttää heti, kun sivusto lakkaa vastaamasta, ja tartumme asiaan saman tien, usein jo ennen kuin asiakas ehtii huomata katkoa. Kaikkien pakettien SLA takaa 99,9 %:n saatavuuden. Sopimuksen enimmäisvasteaika kriittisessä viassa on Standardissa 4 tuntia ja Businessissa 1 tunti, ja Enterprise-asiakkaille se sovitaan erikseen.","images":[]},{"id":"faq-question-1796476080976","question":"\u003cstrong\u003eTarvitsenko ylläpitoa hostingin lisäksi?\u003c/strong\u003e","answer":"Suosittelemme sitä. Hosting pitää sivuston turvassa, mutta ilman versiopäivityksiä lisäosat ja teema vanhenevat, ja tietoturvapäivitys voi rikkoa sivuston. Ylläpito alkaa 180 €/kk.","jsonQuestion":"\u003cstrong\u003eTarvitsenko ylläpitoa hostingin lisäksi?\u003c/strong\u003e","jsonAnswer":"Suosittelemme sitä. Hosting pitää sivuston turvassa, mutta ilman versiopäivityksiä lisäosat ja teema vanhenevat, ja tietoturvapäivitys voi rikkoa sivuston. Ylläpito alkaa 180 €/kk.","images":[]}]} -->
<div class="schema-faq wp-block-yoast-faq-block"><div class="schema-faq-section" id="faq-question-1796475698952"><strong class="schema-faq-question"><strong>Mitä eroa on WordPress-hostingilla ja webhotellilla?</strong></strong> <p class="schema-faq-answer">Webhotellissa saat palvelintilan, mutta päivitykset, tietoturva ja varmuuskopiot jäävät sinulle. Hallinnoidussa WordPress-hostingissa asiantuntijat valvovat sivustoa 24/7 ja huolehtivat tietoturvasta puolestasi.</p> </div> <div class="schema-faq-section" id="faq-question-1796475711990"><strong class="schema-faq-question"><strong>Missä sivustoni data sijaitsee?</strong></strong> <p class="schema-faq-answer">Sivustot ja niiden tiedot ovat Suomessa ISO 27001 -sertifioidussa konesalissa. Henkilötiedot eivät hostingin osalta siirry EU:n ulkopuolelle, mikä helpottaa GDPR-vaatimusten täyttämistä.</p> </div> <div class="schema-faq-section" id="faq-question-1796475739358"><strong class="schema-faq-question"><strong>Sisältyvätkö WordPressin päivitykset hostingiin?</strong></strong> <p class="schema-faq-answer">Tietoturvapäivitykset sisältyvät aina. Versiopäivitykset, joissa WordPress, teema ja lisäosat päivitetään ja testataan, kuuluvat Ylläpito-palveluun.</p> </div> <div class="schema-faq-section" id="faq-question-1796475752824"><strong class="schema-faq-question"><strong>Sopiiko Bojacon hosting verkkokaupalle?</strong></strong> <p class="schema-faq-answer">Sopii. Business-paketti on tehty verkkokaupoille ja liiketoimintakriittisille sivustoille. Siihen sisältyvät WooCommerce-tuki, WAF, CDN ja 90 päivän varmuuskopiot.</p> </div> <div class="schema-faq-section" id="faq-question-1796475825158"><strong class="schema-faq-question"><strong>Miten sivusto siirretään nykyisestä palvelusta?</strong></strong> <p class="schema-faq-answer">eemme siirron puolestasi. Kartoitamme ja tarkistamme sivuston ensin, ja kerromme kiinteän hinnan ennen kuin sitoudut.</p> </div> <div class="schema-faq-section" id="faq-question-1796475835875"><strong class="schema-faq-question"><strong>Miten sivusto suojataan hakkeroinnilta?</strong></strong> <p class="schema-faq-answer">Sivustoa valvotaan 24/7, ja haavoittuvuudet korjataan heti, kun korjaus julkaistaan. Palomuuri pysäyttää haitallisen liikenteen ja kirjautumisyritykset, ja sivusto skannataan säännöllisesti haittaohjelmien varalta.</p> </div> <div class="schema-faq-section" id="faq-question-1796475925728"><strong class="schema-faq-question"><strong>Kuinka nopeasti reagoitte, jos sivusto kaatuu?</strong></strong> <p class="schema-faq-answer">Valvontamme hälyttää heti, kun sivusto lakkaa vastaamasta, ja tartumme asiaan saman tien, usein jo ennen kuin asiakas ehtii huomata katkoa. Kaikkien pakettien SLA takaa 99,9 %:n saatavuuden. Sopimuksen enimmäisvasteaika kriittisessä viassa on Standardissa 4 tuntia ja Businessissa 1 tunti, ja Enterprise-asiakkaille se sovitaan erikseen.</p> </div> <div class="schema-faq-section" id="faq-question-1796476080976"><strong class="schema-faq-question"><strong>Tarvitsenko ylläpitoa hostingin lisäksi?</strong></strong> <p class="schema-faq-answer">Suosittelemme sitä. Hosting pitää sivuston turvassa, mutta ilman versiopäivityksiä lisäosat ja teema vanhenevat, ja tietoturvapäivitys voi rikkoa sivuston. Ylläpito alkaa 180 €/kk.</p> </div> </div>
<!-- /wp:yoast/faq-block -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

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

<!-- wp:group {"align":"wide","className":"is-style-box","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide is-style-box"><!-- wp:group {"style":{"layout":{"selfStretch":"fixed","flexSize":"36rem"}},"layout":{"type":"default"}} -->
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

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:lohko/image-text -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Paketit ja hinnat</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Hosting pitää sivuston turvassa: palvelin, valvonta ja tietoturvapäivitykset. Ylläpito pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan kuukausittain.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-link-arrow"} -->
<div class="wp-block-button is-style-link-arrow"><a class="wp-block-button__link wp-element-button" href="#">Sisältyvätkö WordPressin päivitykset hostingiin?</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:lohko/image-text -->

<!-- wp:lohko/image-text {"imageRight":true} -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Paketit ja hinnat</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Hosting pitää sivuston turvassa: palvelin, valvonta ja tietoturvapäivitykset. Ylläpito pitää sivuston ajan tasalla: WordPressin, teeman ja lisäosien versiopäivitykset testataan ja asennetaan kuukausittain.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-link-arrow"} -->
<div class="wp-block-button is-style-link-arrow"><a class="wp-block-button__link wp-element-button" href="#">Sisältyvätkö WordPressin päivitykset hostingiin?</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:lohko/image-text -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:image {"sizeSlug":"large","align":"wide"} -->
<figure class="wp-block-image alignwide size-large"><img src="<?php echo esc_url( $jco_image ); ?>" alt=""/></figure>
<!-- /wp:image -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:heading -->
<h2 class="wp-block-heading">Miksi Bojaco?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Bojaco Oy on J&amp;Co Digitalin tytäryhtiö, joka on erikoistunut WordPress-sivustojen hostingiin ja ylläpitoon. Takana on J&amp;Co Digitalin yli 18 vuoden kokemus WordPress-sivustojen kehittämisestä. Tiimiin kuuluu tietoturvan ja palvelinympäristöjen asiantuntijoita, jotka tuntevat asiakkaidensa sivustot.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Siirrämme sivustosi ja verkkotunnuksesi puolestasi. Tarkistamme sivuston ennen siirtoa, ja tiedät kokonaishinnan ennen kuin sitoudut.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Siirrä hostinghuolesi meille.</strong> Kerro sivustostasi, niin kerromme, miten hoitaisimme sen. Kartoitus on maksuton eikä sido mihinkään.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:info@bojaco.com">Varaa maksuton kartoitus</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $jco_image ); ?>" alt=""/><figcaption class="wp-element-caption">Kuvateksti: kerro lyhyesti, mitä kuvassa on.</figcaption></figure>
<!-- /wp:image -->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>

<!-- wp:pattern {"slug":"jcore/contact-monica"} /-->

<?php echo $jco_spacer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static block markup. ?>
