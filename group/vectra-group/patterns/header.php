<?php
/**
 * Title: Vectra Group header
 * Slug: vectra-group/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * Same build as the shop header: light top strip, graphite bar with logo, tagline,
 * search, account and cart, then a white category bar.
 */
$vg_logo = esc_url( get_stylesheet_directory_uri() . '/assets/logo/vectra-group-inline-reverse.svg' );
$vg_home = esc_url( home_url( '/' ) );
?>
<!-- wp:group {"tagName":"header","className":"vectra-header vg-header","backgroundColor":"graphite-frame","textColor":"frame-ink","layout":{"type":"default"}} -->
<header class="wp-block-group vectra-header vg-header has-frame-ink-color has-graphite-frame-background-color has-text-color has-background">

<!-- wp:group {"className":"vectra-topstrip","backgroundColor":"tile","textColor":"graphite","fontSize":"small","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group vectra-topstrip has-graphite-color has-tile-background-color has-text-color has-background has-small-font-size">
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Offices in Harare, Sandton and Cape Town · Prices ex VAT, held for 4 working days · <a href="/open-an-account/">Open a business account</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"vectra-header__main","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group vectra-header__main">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"vectra-brandmark","layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
<div class="wp-block-group vectra-brandmark">
<!-- wp:image {"width":"210px","sizeSlug":"full","linkDestination":"custom","className":"vectra-logo"} -->
<figure class="wp-block-image size-full is-resized vectra-logo"><a href="<?php echo $vg_home; ?>"><img src="<?php echo $vg_logo; ?>" alt="Vectra Group" style="width:210px"/></a></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"vectra-logo-tag"} -->
<p class="vectra-logo-tag">Business IT. Prices that hold.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:search {"label":"Search products","showLabel":false,"placeholder":"Search products, brands or part numbers","buttonText":"Search","buttonPosition":"button-inside","buttonUseIcon":true,"query":{"post_type":"product"}} /-->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconClass":"wc-block-customer-account__account-icon"} /-->
<!-- wp:woocommerce/mini-cart /-->
<!-- wp:buttons {"className":"vg-header__cta"} -->
<div class="wp-block-buttons vg-header__cta"><!-- wp:button {"backgroundColor":"copper","textColor":"copper-ink","fontSize":"small"} -->
<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link has-copper-ink-color has-copper-background-color has-text-color has-background wp-element-button" href="/#quote">Get a quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"vectra-catnav vg-catnav","backgroundColor":"card","textColor":"graphite","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-group vectra-catnav vg-catnav has-graphite-color has-card-background-color has-text-color has-background">
<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"typography":{"fontWeight":"700"}},"fontSize":"small"} -->
<!-- wp:navigation-link {"label":"Laptops","url":"/product-category/computers/notebooks/office-notebooks/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Desktops","url":"/product-category/computers/desktop-computers/office-desktops/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Monitors","url":"/product-category/computer-peripherals/monitors/office-monitors/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Docks and headsets","url":"/product-category/computer-peripherals/hubs-docking-stations/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Networking","url":"/product-category/networking-security/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Power and UPS","url":"/product-category/power/ups-inverters/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Quotes","url":"/my-account/quotes/","kind":"custom","className":"vg-catnav__sec vg-catnav__first"} /-->
<!-- wp:navigation-link {"label":"Managed support","url":"/#support","kind":"custom","className":"vg-catnav__sec"} /-->
<!-- wp:navigation-link {"label":"Government","url":"/#government","kind":"custom","className":"vg-catnav__sec"} /-->
<!-- wp:navigation-link {"label":"Offices","url":"/#offices","kind":"custom","className":"vg-catnav__sec"} /-->
<!-- /wp:navigation -->
</div>
<!-- /wp:group -->

</header>
<!-- /wp:group -->
