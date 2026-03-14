<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'probusiness' ); ?></a>

<!-- ============================================
     SITE HEADER
     ============================================ -->
<header id="site-header" role="banner">
    <div class="container">
        <nav class="navbar" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'probusiness' ); ?>">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                <?php
                if ( has_custom_logo() ) :
                    the_custom_logo();
                else :
                ?>
                <span class="logo-text">
                    <?php
                    $logo_text = probusiness_get_option( 'logo_text', get_bloginfo( 'name' ) );
                    $parts     = explode( ' ', $logo_text, 2 );
                    echo esc_html( $parts[0] );
                    if ( ! empty( $parts[1] ) ) {
                        echo ' <span>' . esc_html( $parts[1] ) . '</span>';
                    }
                    ?>
                </span>
                <?php endif; ?>
            </a>

            <!-- Toggle button (mobile) -->
            <button class="menu-toggle" id="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'probusiness' ); ?>">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Primary nav -->
            <div class="nav-menu" id="primary-menu">
                <?php
                if ( has_nav_menu( 'primary' ) ) :
                    wp_nav_menu( [
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-nav-list',
                        'menu_class'     => '',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'depth'          => 2,
                        'fallback_cb'    => false,
                    ] );
                else :
                    // Fallback links
                    $pages = [
                        __( 'Home', 'probusiness' )        => home_url(),
                        __( 'Services', 'probusiness' )    => home_url( '/services/' ),
                        __( 'About', 'probusiness' )       => home_url( '/about/' ),
                        __( 'Contact', 'probusiness' )     => home_url( '/contact/' ),
                    ];
                    foreach ( $pages as $label => $url ) {
                        printf(
                            '<li><a href="%s">%s</a></li>',
                            esc_url( $url ),
                            esc_html( $label )
                        );
                    }
                endif;
                ?>
                <li class="nav-cta">
                    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn-primary">
                        <?php echo esc_html( probusiness_get_option( 'cta_button_text', __( 'Get Free Quote', 'probusiness' ) ) ); ?>
                    </a>
                </li>
            </div>

        </nav>
    </div>
</header>

<main id="main-content" role="main">
