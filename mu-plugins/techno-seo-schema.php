<?php
/**
 * Plugin Name: Techno Services SEO Schema, LinkedIn/WhatsApp Cards & Nav Link Sync
 * Description: Injects page-specific Open Graph / LinkedIn / WhatsApp metadata, 3-location Organization JSON-LD schema, and aligns Downloads/Careers links.
 */
if (!defined('ABSPATH')) exit;

// 1. Page-specific Open Graph, Twitter/X, and Meta Description tags (zero Turnkey claims)
add_action('wp_head', function () {
    if (is_admin()) return;

    $site = 'Techno Services Engineering Systems Pvt. Ltd.';
    $base = 'https://www.technoservicesengineering.com';
    $url  = esc_url(home_url(add_query_arg([], $_SERVER['REQUEST_URI'] ?? '/')));
    $url  = strtok($url, '?');

    // Auto-resolve live corporate logo / site icon for WhatsApp & LinkedIn link previews
    $logo_url = get_site_icon_url(512);
    if (!$logo_url && has_custom_logo()) {
        $logo_id = get_theme_mod('custom_logo');
        $img = wp_get_attachment_image_src($logo_id, 'full');
        if (!empty($img[0])) $logo_url = $img[0];
    }

    $title = 'Techno Services Engineering Systems | Concept to Commissioning';
    $desc  = 'Authorized OEM engineering partner across Eastern & North-East India for Industrial Pumping, Water & Wastewater Treatment, Power Transmission, Pumping Energy Audits, and Smart Solar Water.';

    if (is_page(['careers', 'career'])) {
        $title = 'Careers & Engineering Team | Techno Services Engineering Systems';
        $desc  = 'Build real industrial impact across Kolkata HQ, Guwahati Branch, and Maheshtala Works. Explore engineering, field audit, workshop, and B2B technical sales tracks.';
    } elseif (is_page(['downloads', 'brochures'])) {
        $title = 'Company Brochures & Official OEM Portals | Techno Services';
        $desc  = 'Access Techno Services corporate documentation and visit our Authorized OEM Principals (Grundfos, Ion Exchange, Aqua Machineries, SAM Turbo, Premium, WEG/Marathon, Bharat Bijlee).';
    } elseif (is_page(2166) || is_page('about-us')) {
        $title = 'About Us, Track Record & Principal Partnerships | Techno Services';
        $desc  = 'Est. 2007. Multi-disciplinary engineering organization serving PSUs, Defence, heavy industry, and infrastructure across Eastern & North-East India.';
    } elseif (is_page(2168) || is_page('contact-us')) {
        $title = 'Contact Kolkata HQ, Guwahati Branch & Maheshtala Works | Techno Services';
        $desc  = 'Submit a case-specific plant enquiry, explore OEM principal partnerships for Eastern & NE India, or connect with our engineering and AMC service desk.';
    } elseif (is_page('energy-audits')) {
        $title = 'Non-Intrusive Pumping Energy Audits | Techno Services';
        $desc  = 'On-site ultrasonic flow and 3-phase power diagnostics delivering verified 20%–35% pumping kWh savings with 12–18 month payback.';
    }

    echo "\n<!-- Techno Services Social & SEO Metadata -->\n";
    echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    if ($logo_url) {
        echo '<meta property="og:image" content="' . esc_url($logo_url) . '">' . "\n";
    }
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";

    // 2. Multi-Location Organization & Engineering Service JSON-LD Schema
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        'name'        => $site,
        'alternateName' => 'Techno Services',
        'url'         => $base,
        'foundingDate'=> '2007',
        'email'       => 'enquiry@technoservicesengineering.com',
        'telephone'   => '+91-98316-90211',
        'sameAs'      => [
            'https://www.linkedin.com/company/techno-services-engineering-systems-pvt-ltd/',
        ],
        'areaServed'  => ['West Bengal', 'Assam', 'Eastern India', 'North-East India'],
        'knowsAbout'  => [
            'Industrial Pumping Systems',
            'Water and Wastewater Treatment Plants (WTP, RO, STP, ETP)',
            'Pumping Energy Audits',
            'Power Transmission, HT/LT Motors and Gearboxes',
            'Smart Solar Water Systems',
        ],
        'department'  => [
            [
                '@type'     => 'LocalBusiness',
                'name'      => 'Techno Services — Kolkata Headquarters',
                'telephone' => '+91-98316-90211',
                'address'   => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => '1st Floor, 84, Purna Chandra Mitra Lane, Swiss Park, Tollygunge',
                    'addressLocality' => 'Kolkata',
                    'addressRegion'   => 'West Bengal',
                    'postalCode'      => '700033',
                    'addressCountry'  => 'IN',
                ],
                'geo' => [
                    '@type'     => 'GeoCoordinates',
                    'latitude'  => 22.5031106,
                    'longitude' => 88.3482115,
                ],
            ],
            [
                '@type'     => 'LocalBusiness',
                'name'      => 'Techno Services — Guwahati Branch',
                'telephone' => '+91-96742-17718',
                'address'   => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => 'House No. 1, Dr. R P Baruah Road, 1st Floor, Dispur',
                    'addressLocality' => 'Guwahati',
                    'addressRegion'   => 'Assam',
                    'postalCode'      => '781006',
                    'addressCountry'  => 'IN',
                ],
            ],
            [
                '@type'   => 'LocalBusiness',
                'name'    => 'Techno Services — Maheshtala Manufacturing Works',
                'address' => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => 'E4-38/3, Factory Complex Road, Palan Industrial Estate, Maheshtala',
                    'addressLocality' => 'Kolkata',
                    'addressRegion'   => 'West Bengal',
                    'postalCode'      => '700141',
                    'addressCountry'  => 'IN',
                ],
            ],
        ],
    ];
    if ($logo_url) $schema['logo'] = $logo_url;

    echo '<script type="application/ld+json" id="ts-org-schema-v2">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 2);

// 3. Ensure Footer & Header links to Downloads/Corporate Profile and Careers always point to live hubs
add_action('wp_footer', function () {
    $dl_url  = esc_url(home_url('/downloads/'));
    $car_url = esc_url(home_url('/careers/'));
    ?>
    <script id="ts-nav-sync-js">
    document.addEventListener('DOMContentLoaded', function(){
        document.querySelectorAll('#ts-footer a, header a, .ast-mobile-header-content a').forEach(function(a){
            var txt = (a.textContent || '').trim().toLowerCase();
            var href = (a.getAttribute('href') || '').trim();
            if (txt === 'corporate profile' || (txt === 'downloads' && (href === '#' || href === '' || href === 'javascript:void(0)'))) {
                a.setAttribute('href', '<?php echo esc_js($dl_url); ?>');
            }
            if (txt === 'careers' && (href === '#' || href === '' || href.indexOf('career') === -1)) {
                a.setAttribute('href', '<?php echo esc_js($car_url); ?>');
            }
        });
    });
    </script>
    <?php
}, 100);
