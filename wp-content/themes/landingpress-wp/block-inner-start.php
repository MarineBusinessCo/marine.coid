<?php
if (! defined('ABSPATH')) exit; // Exit if accessed directly
?>
<?php if (get_theme_mod('landingpress_menu_placement') == 'before' && landingpress_is_menu_active() && has_nav_menu('header')) : ?>
  <?php get_template_part('block-menu'); ?>
<?php endif; ?>
<?php if (landingpress_is_header_active()) : ?>
  <?php get_template_part('block-header'); ?>
<?php endif; ?>
<div class="site-inner">
  <?php if (get_theme_mod('landingpress_menu_placement') != 'before' && landingpress_is_menu_active() && has_nav_menu('header')) : ?>
    <?php get_template_part('block-menu'); ?>
  <?php endif; ?>
  <div id="content" class="site-content">
    <div class="container">
      <?php do_action('landingpress_site_content_before'); ?>