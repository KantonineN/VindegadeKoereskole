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
            <div class= "site-branding">
                <?php the_custom_logo(); ?>
                <span class="site-title">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
                </span>
            </div>

            <!-- Højre: top knapper + navigation -->
            <div class="header-right">
                <div class="header-actions">
                    <a class="btn--icon btn--icon-facebook" href="" aria-label="Facebook"></a>
                    <a class="btn--icon btn--icon-instagram" href="" aria-label="Instagram"></a>
                    <button class="btn btn--primary" type="button" onclick="document.location='/koerekort-til-bil'">
                        Tilmeld dig nu
                    </button>
                </div>

                <!-- Nederst: navigation -->
                <nav id="site-navigation" class="main-nav" aria-label="hovedmenu">
                    <button 
                        class="menu-toggle"
                        type="button"
                        aria-controls="primary-menu"
                        aria-expanded="false"
                        aria-label="Åbn menu"
                    >
                        <span class="menu-toggle__icon" aria-hidden="true"></span>
                    </button>

                    <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'menu-1',
                                'menu_id'        => 'primary-menu',
                                'menu_class'     => 'nav-menu', 
                                'fallback_cb'    => false,
                            )
                        );
                    ?>
                </nav><!-- #site-navigation -->
            </div>
        </div>
	</header><!-- #masthead -->
