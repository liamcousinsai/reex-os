<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div style="font-family:Arial,Helvetica,sans-serif;color:#000;background:#F9F9F9;min-height:100vh;">
<?php get_template_part('template-parts/pre-nav'); ?>
<header id="reex-header">
<?php get_template_part('template-parts/' . (is_front_page() ? 'nav-transparent' : 'nav-static')); ?>
</header>
<?php get_template_part('template-parts/mobile-menu'); ?>
