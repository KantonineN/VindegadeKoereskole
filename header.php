<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Vindegade
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'vindeg' ); ?></a>

	<header id="masthead" class="site-header">
        <div class="header-inner">
            <!-- Venstre: logo + tekst -->
            <div>
                <a class="brand" href="/">
                <img class="brand__logo" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Logo" />
                <span class="brand__text">Vindegade køreskole</span>
                </a>
            </div>
            <!-- Højre: top knapper + navigation -->
            <div class="header-right">
                <div class="header-actions">
                    <a class="btn-icon" href="" aria-label="Facebook">Fa</a>
                    <a class="btn-icon" href="" aria-label="Instagram">In</a>
                    <button class="btn btn--primary" type="button" onclick="location.href='/koerekort-til-bil'">
                    Tilmeld dig nu
                </button>
                </div>
                <!-- Nederst: navigation -->
                <nav id="site-navigation" class="main-nav" aria-label="Hovedmenu">
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Primary Menu', 'vindeg' ); ?></button>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'menu-1',
                            'menu_id'        => 'primary-menu',
                            'fallback_cb'    => false,
                        )
                    );
                    ?>
                </nav><!-- #site-navigation -->
            </div>
        </div>



	</header><!-- #masthead -->
