<?php
    $html_lang = (isset($html_lang) && $html_lang === 'ta') ? 'ta' : 'en';
    $seo_locale = (isset($og_locale) && $og_locale !== '') ? $og_locale : ($html_lang === 'ta' ? 'ta_IN' : 'en_IN');
?>
<!DOCTYPE html>
<html lang="<?php echo $html_lang; ?>" dir="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $ga4_part = 'head'; include __DIR__ . '/ga4.php'; ?>
<?php
    $seo_title = (isset($title) && $title !== '') ? $title : 'Ananya Homes | Plots and Villas in Coimbatore';
    $seo_description = (isset($meta_description) && $meta_description !== '')
        ? $meta_description
        : 'Discover premium plots, villas, and investment properties in prime Coimbatore locations with Ananya Homes. Verified projects and expert guidance.';
    $seo_path = isset($canonical_path) ? (string) $canonical_path : uri_string();
    $seo_qpos = strpos($seo_path, '?');
    if ($seo_qpos !== false) {
        $seo_path = substr($seo_path, 0, $seo_qpos);
    }
    $seo_path = trim($seo_path, '/');
    $seo_canonical = 'https://ananyahomes.com/' . ($seo_path === '' ? '' : $seo_path);
    $seo_image = (isset($og_image) && $og_image !== '') ? $og_image : 'https://ananyahomes.com/assets/images/og-image.png';
    $seo_type = (isset($og_type) && $og_type !== '') ? $og_type : 'website';
    $seo_robots = (isset($robots_meta) && $robots_meta !== '') ? $robots_meta : 'index, follow';
    $area_served = array(array('@type' => 'City', 'name' => 'Coimbatore'));
    if (function_exists('get_instance')) {
        $seo_ci = get_instance();
        if (is_object($seo_ci) && isset($seo_ci->load)) {
            $seo_ci->load->model('Location_model');
            $seo_locations = $seo_ci->Location_model->get_locations_with_property_count(0);
            if (is_array($seo_locations)) {
                foreach ($seo_locations as $seo_location) {
                    $seo_area = isset($seo_location->location) ? place_label($seo_location->location) : '';
                    if ($seo_area !== '' && strcasecmp($seo_area, 'Coimbatore') !== 0) {
                        $area_served[] = array('@type' => 'Place', 'name' => $seo_area . ', Coimbatore');
                    }
                }
            }
        }
    }
    $seo_jsonld = array(
        '@context' => 'https://schema.org',
        '@type' => array('RealEstateAgent', 'LocalBusiness', 'Organization'),
        'name' => 'Ananya Homes',
        'url' => 'https://ananyahomes.com/',
        'image' => 'https://ananyahomes.com/assets/images/og-image.png',
        'logo' => array(
            '@type' => 'ImageObject',
            'url' => 'https://ananyahomes.com/assets/images/logo/ananya-homes-logo-schema.png',
            'width' => 600,
            'height' => 600,
        ),
        'email' => 'ananyahomes112@gmail.com',
        'telephone' => '+91-9363429797',
        'contactPoint' => array(
            array(
                '@type' => 'ContactPoint',
                'telephone' => '+91-9363429797',
                'contactType' => 'sales',
                'areaServed' => 'IN',
                'availableLanguage' => array('en', 'ta'),
            ),
            array(
                '@type' => 'ContactPoint',
                'telephone' => '+91-9944336364',
                'contactType' => 'sales',
                'areaServed' => 'IN',
                'availableLanguage' => array('en', 'ta'),
            ),
        ),
        'description' => 'Ananya Homes is a dedicated real estate company based in Coimbatore, focused on delivering quality residential properties across prime locations.',
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => 'No: 1/359D, Dheeran Arcade, Sathy Road (Opp to LGB), Ganesapuram',
            'addressLocality' => 'Coimbatore',
            'postalCode' => '641107',
            'addressCountry' => 'IN',
        ),
        'areaServed' => $area_served,
        'geo' => array(
            '@type' => 'GeoCoordinates',
            'latitude' => 11.16980218900389,
            'longitude' => 77.05120847504764,
        ),
    );
    ?>
    <meta name="description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="author" content="Ananya Homes">
    <meta name="robots" content="<?php echo htmlspecialchars($seo_robots, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="google-site-verification" content="Z1ijGTej4bS_p9mObCZprTA1inIoGcc8BhS38kSUbNU" />
    <link rel="canonical" href="<?php echo htmlspecialchars($seo_canonical, ENT_QUOTES, 'UTF-8'); ?>">
    <?php $hreflang = (isset($html_lang) && $html_lang === 'ta') ? 'ta' : 'en'; ?>
    <link rel="alternate" hreflang="<?php echo $hreflang; ?>" href="<?php echo htmlspecialchars($seo_canonical, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo htmlspecialchars($seo_canonical, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!empty($preload_image)): ?>
    <link rel="preload" as="image" href="<?php echo htmlspecialchars($preload_image, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <meta property="og:locale" content="<?php echo htmlspecialchars($seo_locale, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:site_name" content="Ananya Homes">
    <meta property="og:type" content="<?php echo htmlspecialchars($seo_type, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($seo_canonical, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($seo_image, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($seo_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($seo_image, ENT_QUOTES, 'UTF-8'); ?>">
    <script type="application/ld+json"><?php echo json_encode($seo_jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php if (!empty($breadcrumbs) && is_array($breadcrumbs)):
        $breadcrumb_items = array();
        $breadcrumb_position = 1;
        foreach ($breadcrumbs as $breadcrumb) {
            if (empty($breadcrumb['name']) || empty($breadcrumb['url'])) {
                continue;
            }
            $breadcrumb_items[] = array(
                '@type' => 'ListItem',
                'position' => $breadcrumb_position++,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url'],
            );
        }
        if ($breadcrumb_items):
            $breadcrumb_jsonld = array(
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $breadcrumb_items,
            );
    ?>
    <script type="application/ld+json"><?php echo json_encode($breadcrumb_jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php endif; endif; ?>
    <?php if (!empty($extra_jsonld) && is_array($extra_jsonld)): ?>
    <script type="application/ld+json"><?php echo json_encode($extra_jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
    <?php endif; ?>
    <?php if (!empty($faq_jsonld) && is_array($faq_jsonld)): ?>
    <script type="application/ld+json"><?php echo json_encode($faq_jsonld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
    <?php endif; ?>
    <link rel="icon" href="<?php echo base_url('favicon.ico'); ?>" sizes="48x48" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url('assets/images/icons/favicon-32x32.png'); ?>" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url('assets/images/icons/favicon-16x16.png'); ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url('assets/images/icons/apple-touch-icon.png'); ?>" />
    <link rel="manifest" href="<?php echo base_url('site.webmanifest'); ?>" />
    <meta name="theme-color" content="#055f5c" />
    <title><?php echo htmlspecialchars($seo_title, ENT_QUOTES, 'UTF-8'); ?></title>

    <!--Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,500,500i,600,600i,700,700i,800,800i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Tamil:wght@400;600;700&amp;display=swap" rel="stylesheet">

    <!-- range slider css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/jquery-ui.css'); ?>">

    <!-- animate css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/animate.css'); ?>">

    <!-- Template css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/bootstrap.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/color1.css?v=4'); ?>">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/css/ah-redesign.css?v=7'); ?>">

    <style>
        /* Match the previous breadcrumb h2 so the single page h1 does not change the banner. */
        .breadcrumb-section .breadcrumb-content div h1,
        .breadcrumb-section .breadcrumb-content div .breadcrumb-heading {
            color: #ffffff;
            font-family: Montserrat, "Noto Sans Tamil", sans-serif;
            font-size: calc(18px + (36 - 18) * ((100vw - 320px) / (1920 - 320)));
            font-weight: 700;
            letter-spacing: 0.001em;
            line-height: 1.2;
            text-transform: capitalize;
            display: inline-block;
            margin-top: 0;
            margin-bottom: 0.5rem;
        }
        .blog-sidebar h5,
        .blog-sidebar a,
        .filter-cards .advance-card .recent-property .media-body h5,
        .filter-cards .advance-card .recent-property .media-body a,
        .blog-box h6,
        .blog-box a,
        .breadcrumb-item,
        .breadcrumb-heading,
        [lang="ta"] {
            font-family: Montserrat, Roboto, "Noto Sans Tamil", sans-serif;
        }
        .blog-single-detail .blog-title h1 {
            margin-bottom: calc(7px + (15 - 7) * ((100vw - 320px) / (1920 - 320)));
            margin-top: 15px;
            text-transform: none;
            font-weight: 600;
            font-size: 24px;
            letter-spacing: 0.03em;
            line-height: 1.2;
            font-family: Montserrat, "Noto Sans Tamil", sans-serif;
        }
        .blog-single-detail .details-property h2,
        .blog-single-detail .details-property h3 {
            font-family: Montserrat, "Noto Sans Tamil", sans-serif;
            font-weight: 600;
            line-height: 1.35;
            letter-spacing: 0;
            text-transform: none;
        }
        .blog-single-detail .details-property h2 {
            font-size: 22px;
            margin: 1.6rem 0 0.6rem;
        }
        .blog-single-detail .details-property h3 {
            font-size: 18px;
            margin: 1.2rem 0 0.45rem;
        }
        .blog-single-detail .details-property p,
        .blog-single-detail .details-property li {
            font-family: Roboto, "Noto Sans Tamil", sans-serif;
        }
        .blog-single-detail .details-property ul.blog-points,
        .blog-single-detail .details-property ol.blog-steps {
            display: block;
            margin: 0.25rem 0 1.2rem;
            padding-left: 1.35rem;
        }
        .blog-single-detail .details-property ul.blog-points {
            list-style: disc outside;
        }
        .blog-single-detail .details-property ol.blog-steps {
            list-style: decimal outside;
            padding-left: 1.6rem;
        }
        .blog-single-detail .details-property ul.blog-points > li,
        .blog-single-detail .details-property ol.blog-steps > li {
            display: list-item;
            float: none;
            width: auto;
            margin: 0.4rem 0;
            padding: 0;
            font-size: 15px;
            line-height: 1.65;
            color: #1c2d3a;
        }
        .blog-single-detail .details-property ul.blog-areas {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.6rem;
            list-style: none;
            margin: 0.35rem 0 1.35rem;
            padding: 0;
        }
        .blog-single-detail .details-property ul.blog-areas > li {
            display: flex;
            float: none;
            width: auto;
            margin: 0;
            padding: 0;
            min-width: 0;
        }
        .blog-single-detail .details-property ul.blog-areas > li > a {
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            flex: 1 1 auto;
            width: 100%;
            min-height: 48px;
            padding: 0.55rem 0.75rem;
            border: 1px solid #cfe0de;
            border-radius: 8px;
            background: #f3f7f6;
            color: #055f5c;
            font-weight: 600;
            font-size: 14.5px;
            line-height: 1.35;
            text-align: center;
            text-decoration: none;
        }
        .blog-single-detail .details-property ul.blog-areas > li > a:hover,
        .blog-single-detail .details-property ul.blog-areas > li > a:focus {
            background: #055f5c;
            border-color: #055f5c;
            color: #ffffff;
        }
        .blog-single-detail .details-property ul.blog-areas > li > a:focus-visible {
            outline: 2px solid #fdb139;
            outline-offset: 2px;
        }
        @media (min-width: 768px) {
            .blog-single-detail .details-property ul.blog-areas {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .blog-single-detail .details-property .blog-note {
            margin-top: 1.25rem;
            padding: 0.9rem 1rem;
            background: #f6f6f6;
            border-left: 3px solid #2c2c2c;
        }
        .loader-spinner {
            width: 42px;
            height: 42px;
            border: 3px solid #e6e1d8;
            border-top-color: #055f5c;
            border-radius: 50%;
            animation: ananya-spin 0.8s linear infinite;
        }
        @keyframes ananya-spin {
            to { transform: rotate(360deg); }
        }
    </style>

</head>

<body>
    <?php $ga4_part = 'noscript'; include __DIR__ . '/ga4.php'; ?>
    <!-- Loader start -->
    <div class="loader-wrapper">
        <div class="loader-spinner" role="status" aria-label="Loading"></div>
    </div>
    <!-- Loader end -->

    <!-- header start -->
    <header class="header-1 fixed-header">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="menu">
                        <div class="brand-logo">
                            <a href="<?php echo base_url(); ?>">
                                <img src="<?php echo base_url('assets/images/logo/ananya-homes-logo-white.png'); ?>" alt="Ananya Homes" class="img-fluid ah-logo ah-logo-header" width="517" height="128">
                            </a>
                        </div>
                        <nav>
                            <div class="main-navbar">
                                <div id="mainnav">
                                    <div class="toggle-nav"><i class="fa fa-bars sidebar-bar"></i></div>
                                    <ul class="nav-menu">
                                        <li class="back-btn">
                                            <div class="mobile-back text-end">
                                                <span>Back</span>
                                                <i aria-hidden="true" class="fa fa-angle-right ps-2"></i>
                                            </div>
                                        </li>
                                        <li class="<?php echo (uri_string() == '' || uri_string() == 'welcome') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url(); ?>" class="nav-link menu-title">Home</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'about') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('about'); ?>" class="nav-link menu-title">About</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'Projects') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('listing'); ?>" class="nav-link menu-title">Projects</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'blog') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('blog'); ?>" class="nav-link menu-title">Blog</a>
                                        </li>
                                        <li class="<?php echo (uri_string() == 'contact') ? 'active' : ''; ?>">
                                            <a href="<?php echo base_url('contact'); ?>" class="nav-link menu-title">Contact</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->
