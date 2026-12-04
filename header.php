<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php if ( is_front_page() || is_home() ) { echo 'Beginner Pickleball Lessons in Boynton Beach | PB Academy'; } else { wp_title('|', true, 'right'); bloginfo('name'); } ?></title>
    
    <?php if ( is_front_page() || is_home() ) : ?>
    <meta name="description" content="PB Academy provides friendly, structured pickleball instruction for beginners, seniors and active adults in Boynton Beach and Palm Beach County. Explore Core 4, private lessons, clinics and group programs.">
    <?php endif; ?>

    <!-- CRITICAL CRAWLER FIX -->
    <?php if ( is_singular() || is_page() ) : ?>
        <link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>" />
        <meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>" />
    <?php endif; ?>

    <!-- Schema.org LocalBusiness Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "SportsClub",
        "name": "PB Pickleball Academy",
        "alternateName": "PB Academy",
        "url": "<?php echo esc_url( home_url('/') ); ?>",
        "telephone": "+1-561-855-9500",
        "email": "info@gopbacademy.com",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "1375 Gateway Blvd Ste 545",
            "addressLocality": "Boynton Beach",
            "addressRegion": "FL",
            "postalCode": "33426",
            "addressCountry": "US"
        },
        "sameAs": [
            "https://www.facebook.com/gopbacademy",
            "https://www.instagram.com/gopbacademy",
            "https://www.linkedin.com/company/go-pickleball-academy/",
            "https://www.youtube.com/@gopbacademy"
        ]
    }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
    <link rel="icon" type="image/png" href="<?php echo esc_url(get_template_directory_uri()); ?>/media/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_template_directory_uri()); ?>/media/favicon/favicon.svg" />
    <link rel="shortcut icon" href="<?php echo esc_url(get_template_directory_uri()); ?>/media/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(get_template_directory_uri()); ?>/media/favicon/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="PB Academy" />
    <link rel="manifest" href="<?php echo esc_url(get_template_directory_uri()); ?>/media/favicon/site.webmanifest" />
</head>

<body <?php body_class(); ?>>

    <!-- Announcement Bar -->
    <div class="announcement-bar" role="banner" aria-label="Site announcement">
        <div class="container announcement-inner">
            <div class="announcement-left">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <a href="<?php echo home_url('/contact-us/'); ?>" class="ann-location-link" style="color: inherit; text-decoration: none;">
                    <span style="letter-spacing: 0.5px;">PB Academy</span>
                    &nbsp;|&nbsp; 1375 Gateway Blvd Ste 545, Boynton Beach, FL 33426
                </a>
            </div>
            <div class="announcement-right">
                <a href="tel:5618559500" class="ann-contact">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.21 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.11 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16.92z"/></svg>
                    561-855-9500
                </a>
                <div class="ann-divider"></div>
                <a href="mailto:info@gopbacademy.com" class="ann-contact">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    info@gopbacademy.com
                </a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container header-content">

            <div class="logo">
                <a href="<?php echo home_url('/'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/media/weblogo.png" alt="PB Academy" class="logo-img">
                </a>
            </div>

            <!-- Main Navigation -->
            <nav id="mainNav">
                
                <!-- MOBILE SEARCH BAR (Hidden on Desktop) -->
                <div class="mobile-search-wrap">
                    <form class="premium-search-form" onsubmit="return false;">
                        <input type="search" id="pba-search-mobile" class="premium-search-input" placeholder="Search..." aria-label="Search" />
                        <button type="button" class="premium-search-btn" aria-label="Submit Search">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </button>
                    </form>
                </div>

                <ul class="nav-links">
                    <li><a href="<?php echo home_url('/'); ?>" <?php if (is_front_page() || is_home() || is_page('home')) echo 'class="active"'; ?>>HOME</a></li>
                    <li><a href="<?php echo home_url('/about-pba/'); ?>" <?php if (is_page('about-pba')) echo 'class="active"'; ?>>ABOUT</a></li>
                    <li><a href="<?php echo home_url('/program-and-lessons/'); ?>" <?php if (is_page(array('program-and-lessons', 'lessons-programs'))) echo 'class="active"'; ?>>PROGRAMS</a></li>
                    <li><a href="<?php echo home_url('/program-and-lessons/#core-4'); ?>">CORE 4</a></li>
                    <li><a href="<?php echo home_url('/resources/'); ?>" <?php if (is_page('resources')) echo 'class="active"'; ?>>RESOURCES</a></li>
                    <li><a href="<?php echo home_url('/contact-us/'); ?>" <?php if (is_page('contact-us')) echo 'class="active"'; ?>>CONTACT</a></li>
                    <li><a href="<?php echo home_url('/book-a-lesson/'); ?>" <?php if (is_page('book-a-lesson')) echo 'class="active"'; ?>>REGISTER</a></li>
                    
                    <!-- New Grouped Tab for Secondary Links -->
                    <li class="nav-dropdown">
                        <a href="#" class="nav-dropbtn" onclick="event.preventDefault();">MORE ▾</a>
                        <ul class="nav-dropdown-content">
                            <li><a href="<?php echo home_url('/our-instructor/'); ?>">Instructors</a></li>
                            <li><a href="<?php echo home_url('/beginner-manual/'); ?>">Manual</a></li>
                            <li><a href="<?php echo home_url('/retreats/'); ?>">Retreats</a></li>
                            <li><a href="<?php echo home_url('/events/'); ?>">Events</a></li>
                            <li><a href="<?php echo home_url('/shop/'); ?>">Shop</a></li>
                            <li><a href="<?php echo home_url('/reviews/'); ?>">Reviews</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <div class="header-right-actions">

                <!-- Search Bar -->
                <!-- Cart & Search Actions -->
                <div class="header-actions" style="display: flex; flex-direction: row; gap: 10px; align-items: center;">
                    <a href="<?php echo wc_get_cart_url(); ?>" class="btn btn-outline" style="padding: 10px 15px; border-color: var(--gray-light); color: var(--navy); background: var(--white); font-size: 0.75rem;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 4px;"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        CART (<span class="pba-cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>)
                    </a>
                    <a href="<?php echo home_url('/book-a-lesson/'); ?>" class="btn btn-green" style="padding: 10px 18px; font-size: 0.75rem;">
                        Register Now
                    </a>
                </div>
                <div class="header-search-wrap">
                    <form class="premium-search-form" onsubmit="return false;">
                        <input type="search" id="pba-search-desktop" class="premium-search-input" placeholder="Search..." aria-label="Search" />
                        <button type="button" class="premium-search-btn" aria-label="Submit Search">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </button>
                    </form>
                </div>


                <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mainNav"
                    aria-label="Toggle navigation menu">
                    <span></span><span></span><span></span>
                </button>
            </div>

        </div>
    </header>