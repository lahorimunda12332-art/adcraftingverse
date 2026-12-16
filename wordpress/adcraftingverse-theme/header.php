<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="acv-site-header">
 <div class="acv-container acv-header-inner">
  <a class="acv-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="AdCraftingVerse home"><span class="acv-brand-mark">A<span>.</span></span><span>AdCrafting<span class="acv-brand-accent">Verse</span></span></a>
  <button class="acv-menu-toggle" type="button" aria-expanded="false" aria-controls="acv-navigation">Menu</button>
  <nav id="acv-navigation" class="acv-nav" aria-label="Primary navigation">
   <a href="<?php echo esc_url(home_url('/#home')); ?>">Home</a><a href="<?php echo esc_url(home_url('/#services')); ?>">Services</a><a href="<?php echo esc_url(home_url('/#about')); ?>">About</a><a href="<?php echo esc_url(home_url('/#process')); ?>">Our Process</a><a href="<?php echo esc_url(home_url('/#contact')); ?>">Contact</a>
   <a class="acv-nav-cta" href="<?php echo esc_url(home_url('/client-portal/')); ?>">Client Portal ↗</a>
  </nav>
 </div>
</header>
<main id="main-content">
