<?php
/**
 * Plugin Name: Techno Services Enterprise Footer
 * Description: Replaces the unbalanced legacy footer with a sleek, 4-column enterprise footer matching the site's glassmorphic design system, with zero floating-dock overlap.
 */

if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    ?>
    <style id="ts-enterprise-footer-css">
        /* Hide legacy Astra / HFE footer cleanly */
        footer:not(#ts-footer),
        #colophon,
        .site-footer:not(#ts-footer),
        .hfe-site-footer {
            display: none !important;
        }

        /* Enterprise Footer Shell */
        #ts-footer {
            position: relative;
            background:
                radial-gradient(circle at 12% 15%, rgba(74, 121, 150, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 88% 80%, rgba(72, 130, 110, 0.10) 0%, transparent 42%),
                linear-gradient(180deg, #091224 0%, #050a14 100%);
            color: #D2C9BC;
            font-family: inherit;
            overflow: hidden;
            margin-top: 0;
        }
        #ts-footer * { box-sizing: border-box; }

        /* Animated Top Spectrum Line matching Header */
        #ts-footer::before {
            content: "";
            display: block;
            height: 3.5px;
            width: 100%;
            background: linear-gradient(90deg, #31607D, #4A7996, #48826E, #C48A47, #31607D);
            background-size: 220% 100%;
            animation: tsFootSpectrum 8s linear infinite;
        }
        @keyframes tsFootSpectrum {
            0% { background-position: 0% 50%; }
            100% { background-position: 220% 50%; }
        }

        .tsf-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 58px 24px 36px;
        }

        /* 4-Column Balanced Grid */
        .tsf-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.95fr 1fr 1.25fr;
            gap: 36px;
            padding-bottom: 42px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
        }

        /* Brand Column */
        .tsf-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }
        .tsf-logo-wrap {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 16px rgba(74, 121, 150, 0.25);
            overflow: hidden;
        }
        .tsf-logo-wrap img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }
        .tsf-brand-name {
            font-size: 16.5px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
        }
        .tsf-brand-tag {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #7EA4BC;
            margin-top: 2px;
        }
        .tsf-desc {
            font-size: 13.5px;
            line-height: 1.65;
            color: #8B857C;
            margin: 0 0 18px;
        }
        .tsf-offices {
            display: grid;
            gap: 10px;
            font-size: 12.8px;
            line-height: 1.55;
            color: #D2C9BC;
        }
        .tsf-office strong {
            color: #7EA4BC;
            font-weight: 700;
        }
        .tsf-contact-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }
        .tsf-contact-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #FAF8F4 !important;
            text-decoration: none !important;
            font-size: 12.5px;
            font-weight: 600;
            transition: all .2s ease;
        }
        .tsf-contact-pill:hover {
            background: rgba(74, 121, 150, 0.2);
            border-color: #7EA4BC;
        }

        /* Headings & Lists */
        .tsf-col h4 {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.13em;
            color: #ffffff;
            margin: 0 0 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tsf-col h4::before {
            content: "";
            width: 14px;
            height: 2px;
            background: #7EA4BC;
            border-radius: 2px;
        }
        .tsf-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 9px;
        }
        .tsf-list-2col {
            grid-template-columns: 1fr 1fr;
            gap: 8px 14px;
        }
        .tsf-list a {
            color: #D2C9BC !important;
            text-decoration: none !important;
            font-size: 13.5px;
            transition: color .18s ease, padding-left .18s ease;
            display: inline-block;
        }
        .tsf-list a:hover {
            color: #7EA4BC !important;
            padding-left: 4px;
        }
        .tsf-list a.tsf-eco-link {
            color: #5E9A84 !important;
            font-weight: 700;
        }

        /* OEM Chips inside Footer */
        .tsf-oems {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 14px;
        }
        .tsf-oem-chip {
            padding: 5px 10px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #E5DFD5 !important;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 600;
            transition: all .2s ease;
        }
        .tsf-oem-chip:hover {
            background: #31607D;
            border-color: #31607D;
            color: #ffffff !important;
        }

        /* Bottom Bar with Clearance for Floating Enquiry Dock */
        .tsf-bottom {
            padding-top: 22px;
            padding-right: 195px; /* Keeps clear of bottom-right Quick Enquiry dock */
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 12.8px;
            color: #69665F;
        }
        .tsf-bottom-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
        }
        .tsf-bottom-links a {
            color: #8B857C !important;
            text-decoration: none !important;
            font-weight: 600;
        }
        .tsf-bottom-links a:hover {
            color: #7EA4BC !important;
        }

        @media (max-width: 1024px) {
            .tsf-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .tsf-inner { padding: 44px 18px 84px; } /* Extra bottom padding above mobile dock */
            .tsf-grid { grid-template-columns: 1fr; gap: 28px; }
            .tsf-list-2col { grid-template-columns: 1fr 1fr; }
            .tsf-bottom { padding-right: 0; flex-direction: column; align-items: flex-start; }
        }
    
        /* FOOTER CONTRAST FIX */
        #ts-footer, #ts-footer p, #ts-footer div{color:#D2C9BC}
    </style>
    <?php
}, 92);

add_action('wp_footer', function () {
    $base = 'https://www.technoservicesengineering.com';
    $logo_id = get_theme_mod('custom_logo');
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
    ?>
    <footer id="ts-footer" role="contentinfo">
        <div class="tsf-inner">
            <div class="tsf-grid">
                <!-- COL 1: BRAND & OFFICES -->
                <div class="tsf-col">
                    <div class="tsf-brand">
                        <div class="tsf-logo-wrap">
                            <?php if ($logo_url): ?>
                                <img id="tsfLogoImg" src="<?php echo esc_url($logo_url); ?>" alt="Techno Services Logo" />
                            <?php else: ?>
                                <img id="tsfLogoImg" src="" alt="TS" style="display:none;" />
                                <span id="tsfLogoFallback" style="font-weight:900;color:#0c4a6e;font-size:18px;">TS</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="tsf-brand-name">Techno Services Engg. Systems Pvt. Ltd.</div>
                            <div class="tsf-brand-tag">Concept to Commissioning • Est. 2007</div>
                        </div>
                    </div>
                    <p class="tsf-desc">Authorized OEM partner &amp; customized engineering specialist for Pumping, Water Treatment, Power Transmission &amp; Smart Solar Water across Eastern and North-East India.</p>
                    <div class="tsf-offices">
                        <div class="tsf-office"><strong>Kolkata HQ:</strong> 1st Floor, 84, Purna Chandra Mitra Ln, Swiss Park, Tollygunge, Kolkata – 700033</div>
                        <div class="tsf-office"><strong>Guwahati Branch:</strong> House No. 1, Dr. R P Baruah Road, 1st Floor, Dispur, Assam – 781006</div>
                        <div class="tsf-office"><strong>Works:</strong> E4-38/3, Factory Complex Road, Palan Industrial Estate, Maheshtala, Kolkata – 700141</div>
                    </div>
                    <div class="tsf-contact-links">
                        <a class="tsf-contact-pill" href="tel:+919831690211">📞 +91 98316 90211 / 96742 17718</a>
                        <a class="tsf-contact-pill" href="https://www.linkedin.com/company/techno-services-engineering-systems-private-limited/home/" target="_blank" rel="noopener noreferrer" style="background:rgba(10,102,194,0.28);border-color:#7EA4BC;">in LinkedIn</a>
                        <a class="tsf-contact-pill" href="tel:03335101659">☎️ 033 3510 1659</a>
                        <a class="tsf-contact-pill" href="mailto:enquiry@technoservicesengineering.com">✉️ enquiry@technoservicesengineering.com</a>
                    </div>
                </div>

                <!-- COL 2: APPLICATIONS & SERVICES -->
                <div class="tsf-col">
                    <h4>Applications</h4>
                    <ul class="tsf-list">
                        <li><a href="<?php echo esc_url("$base/pumping/"); ?>">Pumping Systems</a></li>
                        <li><a href="<?php echo esc_url("$base/intake/"); ?>">River Water Intake</a></li>
                        <li><a href="<?php echo esc_url("$base/slurry/"); ?>">Slurry &amp; Ash Handling</a></li>
                        <li><a href="<?php echo esc_url("$base/mine-de-watering/"); ?>">Mine De-Watering</a></li>
                        <li><a href="<?php echo esc_url("$base/hydropneumatic-systems/"); ?>">Hydropneumatic &amp; HVAC</a></li>
                        <li><a href="<?php echo esc_url("$base/treatment/"); ?>">WTP / RO / STP / ETP</a></li>
                        <li><a href="<?php echo esc_url("$base/power-transmission/"); ?>">HT/LT Motors &amp; Gearboxes</a></li>
                        <li><a href="<?php echo esc_url("$base/energy-audits/"); ?>">Pumping Energy Audits</a></li>
                        <li><a class="tsf-eco-link" href="<?php echo esc_url("$base/renewable-energy-products/"); ?>">✦ Smart Water &amp; Solar</a></li>
                    </ul>
                </div>

                <!-- COL 3: PROJECTS & OEM PARTNERS -->
                <div class="tsf-col">
                    <h4>Projects &amp; Company</h4>
                    <ul class="tsf-list">
                        <li><a href="<?php echo esc_url("$base/projects/"); ?>">All Executed Projects (14)</a></li>
                        <li><a href="<?php echo esc_url("$base/industrial/"); ?>">Industrial Installations</a></li>
                        <li><a href="<?php echo esc_url("$base/infrastructure/"); ?>">Infrastructure Installations</a></li>
                        <li><a href="<?php echo esc_url("$base/about-us/"); ?>">About Us &amp; Milestones</a></li>
                        <li><a href="<?php echo esc_url("$base/careers/"); ?>">Careers</a></li>
                        <li><a href="<?php echo esc_url("$base/gallery/"); ?>">Execution Gallery</a></li>
                        <li><a href="<?php echo esc_url("$base/contact-us/"); ?>">Contact &amp; Service Desk</a></li>
                    </ul>

                    <h4 style="margin-top:22px;margin-bottom:8px;">Authorized OEMs</h4>
                    <div class="tsf-oems">
                        <a class="tsf-oem-chip" href="<?php echo esc_url("$base/grundfos/"); ?>">Grundfos</a>
                        <a class="tsf-oem-chip" href="<?php echo esc_url("$base/ion-exchange/"); ?>">Ion Exchange</a>
                        <a class="tsf-oem-chip" href="<?php echo esc_url("$base/aqua-machineries-pvt-ltd/"); ?>">Aqua Machineries</a>
                        <a class="tsf-oem-chip" href="<?php echo esc_url("$base/sam-turbo-industry-pvt-ltd/"); ?>">SAM Turbo</a>
                        <a class="tsf-oem-chip" href="<?php echo esc_url("$base/premium/"); ?>">Premium</a>
                        <a class="tsf-oem-chip" href="<?php echo esc_url("$base/marathon-motors/"); ?>">WEG / Marathon</a>
                        <a class="tsf-oem-chip" href="<?php echo esc_url("$base/bharat-bijlee/"); ?>">Bharat Bijlee</a>
                    </div>
                </div>

                <!-- COL 4: COMPACT 2-COLUMN PRODUCTS DIRECTORY -->
                <div class="tsf-col">
                    <h4>Engineering Divisions</h4>
                    <ul class="tsf-list tsf-list-2col">
                        <li><a href="<?php echo esc_url("$base/product/horizontal-centrifugal-pumps/"); ?>">Centrifugal Pumps</a></li>
                        <li><a href="<?php echo esc_url("$base/product/vertical-cantilever-pumps/"); ?>">Cantilever Pumps</a></li>
                        <li><a href="<?php echo esc_url("$base/product/slurry-pumps/"); ?>">Slurry Pumps</a></li>
                        <li><a href="<?php echo esc_url("$base/product/submersible-pumps-2/"); ?>">Submersible Pumps</a></li>
                        <li><a href="<?php echo esc_url("$base/product/chiller-pumps/"); ?>">Chiller Pumps</a></li>
                        <li><a href="<?php echo esc_url("$base/product/booster-pumps/"); ?>">Booster Pumps</a></li>
                        <li><a href="<?php echo esc_url("$base/product/hydropneumatic-systems-2/"); ?>">Hydropneumatic</a></li>
                        <li><a href="<?php echo esc_url("$base/product/lt-motors/"); ?>">LT Motors</a></li>
                        <li><a href="<?php echo esc_url("$base/product/ht-motors/"); ?>">HT Motors</a></li>
                        <li><a href="<?php echo esc_url("$base/product/slip-ring-motors/"); ?>">Slip Ring Motors</a></li>
                        <li><a href="<?php echo esc_url("$base/product/helical-gearbox/"); ?>">Helical Gearbox</a></li>
                        <li><a href="<?php echo esc_url("$base/product/worm-gearbox/"); ?>">Worm Gearbox</a></li>
                        <li><a href="<?php echo esc_url("$base/product/geared-motor/"); ?>">Geared Motors</a></li>
                        <li><a href="<?php echo esc_url("$base/product/fluid-coupling/"); ?>">Fluid Couplings</a></li>
                        <li><a href="<?php echo esc_url("$base/product/water-treatment-plant-2/"); ?>">Water Treatment</a></li>
                        <li><a href="<?php echo esc_url("$base/product/reverse-osmosis-system-2/"); ?>">RO Systems</a></li>
                        <li><a href="<?php echo esc_url("$base/product/sewage-treatment-plant-2/"); ?>">STP Plants</a></li>
                        <li><a href="<?php echo esc_url("$base/product/effluent-treatment-plant-2/"); ?>">ETP Plants</a></li>
                        <li><a href="<?php echo esc_url("$base/product/solar-power-wtp/"); ?>">Solar Power WTP</a></li>
                        <li><a href="<?php echo esc_url("$base/all-products/"); ?>" style="color:#7EA4BC !important;font-weight:700;">All Products →</a></li>
                    </ul>
                </div>
            </div>

            <div class="tsf-bottom">
                <div>&copy; <?php echo date('Y'); ?> Techno Services Engineering Systems Pvt. Ltd. All rights reserved.</div>
                <div class="tsf-bottom-links">
                    <a href="<?php echo esc_url("$base/energy-audits/"); ?>">Energy Audits</a>
                    <a href="<?php echo esc_url("$base/about-us/"); ?>">Corporate Profile</a>
                    <a href="javascript:void(0)" onclick="tsOpenModal('AMC & Service Support')">24×7 AMC Desk</a>
                </div>
            </div>
        </div>
    </footer>
    <script>
    // Sync header logo automatically if theme_mod custom_logo wasn't set
    (function(){
        var fImg = document.getElementById('tsfLogoImg');
        var fFb  = document.getElementById('tsfLogoFallback');
        if (fImg && (!fImg.getAttribute('src') || fImg.style.display === 'none')) {
            var hImg = document.querySelector('.site-header .site-logo-img img, .site-header img.custom-logo');
            if (hImg && hImg.src) {
                fImg.src = hImg.src;
                fImg.style.display = 'block';
                if (fFb) fFb.style.display = 'none';
            }
        }
    })();
    </script>
    <?php
}, 20);
