<?php
/**
 * Plugin Name: Techno Services Contact Hub, LinkedIn & Brochure Integration
 * Description: Rebuilds /contact-us/ (ID 2168) with 3-location map switcher, styled CF7 form, LinkedIn showcase, and injects Final-brochure.pdf specs & clientele across Smart Water (1925) and About Us (2166).
 */

if (!defined('ABSPATH')) exit;

// 1. Scoped CSS for Contact Us (ID: 2168)
add_action('wp_head', function () {
    if (!is_page(2168)) return;
    ?>
    <style id="ts-contact-css">
        .page-id-2168 .entry-header, .page-id-2168 .ast-single-post-title { display: none !important; }
        .page-id-2168 .ast-separate-container #primary,
        .page-id-2168 .ast-separate-container .ast-article-single {
            background: transparent !important; padding: 0 !important; margin: 0 auto !important; box-shadow: none !important;
        }
        .tsc-wrap { max-width: 1220px; margin: 28px auto 72px; padding: 0 20px; font-family: inherit; color: #1e293b; box-sizing: border-box; }
        .tsc-wrap * { box-sizing: border-box; }

        /* Hero */
        .tsc-hero {
            position: relative; overflow: hidden; border-radius: 22px; padding: 56px 42px; margin-bottom: 42px; color: #fff;
            background: linear-gradient(128deg, #0b1120 0%, #0c4a6e 56%, #0f766e 130%);
            box-shadow: 0 24px 60px rgba(15,23,42,0.18);
        }
        .tsc-hero::before {
            content: ""; position: absolute; inset: 0; opacity: 0.13; pointer-events: none;
            background-image: linear-gradient(rgba(255,255,255,0.22) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.22) 1px, transparent 1px);
            background-size: 36px 36px;
        }
        .tsc-hero-inner { position: relative; z-index: 2; max-width: 820px; }
        .tsc-kicker { text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px; font-weight: 800; color: #7dd3fc; margin-bottom: 10px; }
        .tsc-hero h1 { font-size: clamp(30px, 4.4vw, 48px); font-weight: 800; line-height: 1.12; margin: 0 0 14px; color: #fff; letter-spacing: -0.025em; }
        .tsc-hero p { font-size: 16.5px; line-height: 1.7; color: #e2e8f0; margin: 0; max-width: 700px; }

        /* Department Routing Strip */
        .tsc-depts { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 48px; }
        .tsc-dept { background: #fff; border: 1px solid #e2e8f0; border-top: 4px solid #0284c7; border-radius: 14px; padding: 24px; box-shadow: 0 6px 18px rgba(15,23,42,0.04); transition: transform .22s ease, box-shadow .22s ease; }
        .tsc-dept:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(15,23,42,0.08); }
        .tsc-dept h3 { font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px; }
        .tsc-dept p { font-size: 13.5px; color: #64748b; margin: 0 0 14px; line-height: 1.55; }
        .tsc-dept a { display: inline-flex; align-items: center; gap: 6px; font-size: 13.5px; font-weight: 700; color: #0284c7 !important; text-decoration: none !important; margin-right: 14px; }
        .tsc-dept a:hover { text-decoration: underline !important; }

        /* Main Split: Form + LinkedIn & Direct Desk */
        .tsc-main { display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 28px; margin-bottom: 56px; align-items: start; }
        .tsc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 32px; box-shadow: 0 10px 30px rgba(15,23,42,0.05); }
        .tsc-card h2 { font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 8px; }
        .tsc-card .tsc-sub { font-size: 14.5px; color: #64748b; margin: 0 0 22px; line-height: 1.6; }

        /* Polish Contact Form 7 inputs */
        .tsc-cf7 .wpcf7-form p { margin-bottom: 14px; }
        .tsc-cf7 label { display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        .tsc-cf7 input[type="text"],
        .tsc-cf7 input[type="email"],
        .tsc-cf7 input[type="tel"],
        .tsc-cf7 select,
        .tsc-cf7 textarea {
            width: 100% !important; padding: 11px 14px !important; border: 1.5px solid #cbd5e1 !important;
            border-radius: 10px !important; background: #f8fafc !important; font-size: 14px !important;
            color: #0f172a !important; transition: border-color .2s, box-shadow .2s;
        }
        .tsc-cf7 input:focus, .tsc-cf7 textarea:focus {
            border-color: #0284c7 !important; background: #fff !important;
            box-shadow: 0 0 0 3px rgba(2,132,199,0.14) !important; outline: none !important;
        }
        .tsc-cf7 input[type="submit"] {
            background: linear-gradient(135deg, #0284c7, #0ea5e9) !important; color: #fff !important;
            border: none !important; border-radius: 10px !important; padding: 13px 26px !important;
            font-size: 14.5px !important; font-weight: 700 !important; cursor: pointer !important;
            box-shadow: 0 8px 22px rgba(2,132,199,0.28) !important; transition: transform .2s !important;
        }
        .tsc-cf7 input[type="submit"]:hover { transform: translateY(-2px); }

        /* Seamless LinkedIn Company Showcase Card */
        .tsc-li-card {
            background: linear-gradient(135deg, #0a66c2 0%, #004182 100%);
            color: #fff; border-radius: 18px; padding: 28px; margin-bottom: 22px;
            box-shadow: 0 16px 38px rgba(10, 102, 194, 0.24); position: relative; overflow: hidden;
        }
        .tsc-li-card::after {
            content: "in"; position: absolute; right: -10px; bottom: -26px; font-size: 130px;
            font-weight: 900; color: rgba(255,255,255,0.08); line-height: 1; pointer-events: none;
        }
        .tsc-li-hdr { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
        .tsc-li-ico { width: 46px; height: 46px; border-radius: 12px; background: #fff; color: #0a66c2; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 24px; flex-shrink: 0; }
        .tsc-li-card h3 { margin: 0; font-size: 19px; font-weight: 800; color: #fff; line-height: 1.25; }
        .tsc-li-card .tsc-li-sub { font-size: 12.5px; color: #bae6fd; font-weight: 600; }
        .tsc-li-card p { font-size: 14px; line-height: 1.65; color: #e0f2fe; margin: 0 0 18px; position: relative; z-index: 2; }
        .tsc-li-btn {
            display: inline-flex; align-items: center; gap: 8px; background: #fff; color: #0a66c2 !important;
            text-decoration: none !important; font-weight: 800; font-size: 13.5px; padding: 11px 20px;
            border-radius: 999px; transition: transform .2s, box-shadow .2s; position: relative; z-index: 2;
        }
        .tsc-li-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }

        /* Interactive 3-Location Map Hub */
        .tsc-loc-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 24px; align-items: stretch; }
        .tsc-loc-list { display: grid; gap: 14px; }
        .tsc-loc-btn {
            text-align: left; background: #fff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 20px;
            cursor: pointer; transition: all .2s ease; width: 100%;
        }
        .tsc-loc-btn:hover { border-color: #38bdf8; background: #f8fafc; }
        .tsc-loc-btn.active { border-color: #0284c7; background: #f0f9ff; box-shadow: 0 8px 22px rgba(2,132,199,0.12); }
        .tsc-loc-tag { display: inline-block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em; color: #0284c7; margin-bottom: 6px; }
        .tsc-loc-btn h4 { margin: 0 0 6px; font-size: 16.5px; font-weight: 800; color: #0f172a; }
        .tsc-loc-btn p { margin: 0 0 10px; font-size: 13.5px; color: #475569; line-height: 1.55; }
        .tsc-loc-dir { font-size: 12.5px; font-weight: 700; color: #0284c7 !important; text-decoration: none !important; }
        .tsc-map-box { background: #0f172a; border-radius: 18px; overflow: hidden; min-height: 410px; border: 1px solid #e2e8f0; box-shadow: 0 12px 32px rgba(15,23,42,0.08); }
        .tsc-map-box iframe { width: 100%; height: 100%; min-height: 410px; border: 0; display: block; }

        @media (max-width: 900px) {
            .tsc-main, .tsc-loc-grid { grid-template-columns: 1fr; }
            .tsc-hero { padding: 38px 24px; }
            .tsc-card { padding: 24px 20px; }
        }
    </style>
    <?php
}, 36);

// 2. Render Upgraded Contact Us (2168) + Brochure Enrichments on Smart Water (1925) & About Us (2166)
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    $pid = get_queried_object_id();

    // --- CONTACT US REBUILD (ID: 2168) ---
    if ($pid === 2168) {
        $li_url = 'https://www.linkedin.com/company/techno-services-engineering-systems-private-limited/home/';
        $cf7_html = do_shortcode('[contact-form-7 id="2220"]');
        if (strpos($cf7_html, 'wpcf7-form') === false) {
            $cf7_html = do_shortcode('[contact-form-7 id="28"]');
        }

        ob_start(); ?>
        <div class="tsc-wrap">
            <section class="tsc-hero">
                <div class="tsc-hero-inner">
                    <div class="tsc-kicker">Kolkata HQ • Guwahati Branch • Maheshtala Works</div>
                    <h1>Connect With Our Engineering &amp; Service Desk</h1>
                    <p>Direct access to our hydraulic design engineers, OEM specialists, and OEM-trained after-sales service teams across Eastern and North-East India.</p>
                </div>
            </section>

            <!-- DEPARTMENT FAST-TRACK -->
            <section class="tsc-depts">
                <div class="tsc-dept" style="border-top-color:#0284c7;">
                    <h3>Sales &amp; Engineered Solutions</h3>
                    <p>New industrial pumping, WTP/RO/STP plants, HT/LT motors, and gearbox RFQs.</p>
                    <a href="tel:+919831690211">📞 +91 98316 90211</a>
                    <a href="mailto:enquiry@technoservicesengineering.com">✉️ Email RFQ</a>
                </div>
                <div class="tsc-dept" style="border-top-color:#d97706;">
                    <h3>After-Sales Service &amp; AMC</h3>
                    <p>OEM-trained field technicians for commissioning, energy audits, and genuine spares.</p>
                    <a href="tel:+919674217718">📞 +91 96742 17718</a>
                    <a href="tel:03335101659">☎️ 033 3510 1659</a>
                </div>
                <div class="tsc-dept" style="border-top-color:#0f766e;">
                    <h3>Corporate &amp; Renewable Desk</h3>
                    <p>Solar WTPs (1,500–2,000 LPD), green building compliance, and institutional tenders.</p>
                    <a href="mailto:technoservices@technoservicesinkol.com">✉️ technoservices@technoservicesinkol.com</a>
                </div>
            </section>

            <!-- FORM + LINKEDIN INTEGRATION -->
            <section class="tsc-main">
                <div class="tsc-card tsc-cf7">
                    <h2>Send an Engineering Enquiry</h2>
                    <p class="tsc-sub">Share your duty point, plant capacity, or service requirement—our team responds within 1 business day.</p>
                    <?php echo $cf7_html; ?>
                </div>

                <div>
                    <!-- Seamless LinkedIn Showcase -->
                    <div class="tsc-li-card">
                        <div class="tsc-li-hdr">
                            <div class="tsc-li-ico">in</div>
                            <div>
                                <h3>Techno Services Engineering Systems Pvt. Ltd.</h3>
                                <div class="tsc-li-sub">Official LinkedIn Company Page • Kolkata &amp; Guwahati</div>
                            </div>
                        </div>
                        <p>Follow our LinkedIn page for live site commissioning updates, IE5 energy-audit case studies, solar water innovations, and engineering career openings.</p>
                        <a href="<?php echo esc_url($li_url); ?>" target="_blank" rel="noopener noreferrer" class="tsc-li-btn">
                            Follow Us on LinkedIn →
                        </a>
                    </div>

                    <!-- Direct Contact Card -->
                    <div class="tsc-card">
                        <h2 style="font-size:20px;">Direct Contact Directory</h2>
                        <p class="tsc-sub" style="margin-bottom:16px;">Reach our Kolkata Corporate Office or Guwahati Branch directly:</p>
                        <div style="display:grid;gap:12px;font-size:14px;color:#334155;">
                            <div><strong>Mobile Desk:</strong> <a href="tel:+919831690211" style="color:#0284c7;font-weight:700;text-decoration:none;">+91 98316 90211</a> / <a href="tel:+919674217718" style="color:#0284c7;font-weight:700;text-decoration:none;">+91 96742 17718</a></div>
                            <div><strong>Landline:</strong> <a href="tel:03335101659" style="color:#0284c7;font-weight:700;text-decoration:none;">033 3510 1659</a></div>
                            <div><strong>Enquiries:</strong> <a href="mailto:enquiry@technoservicesengineering.com" style="color:#0284c7;font-weight:700;text-decoration:none;">enquiry@technoservicesengineering.com</a></div>
                            <div><strong>Corporate Mail:</strong> <a href="mailto:technoservices@technoservicesinkol.com" style="color:#0284c7;font-weight:700;text-decoration:none;">technoservices@technoservicesinkol.com</a></div>
                            <div><strong>Working Hours:</strong> Mon – Sat, 9:30 AM – 6:30 PM IST</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- INTERACTIVE 3-LOCATION MAP HUB -->
            <section>
                <div class="ts-kicker">Our Footprint • Offices &amp; Manufacturing Works</div>
                <h2 class="ts-h2">Locate Our Offices &amp; Works</h2>
                <p class="ts-lead">Select any facility below to switch the interactive map view or launch turn-by-turn Google Maps directions.</p>

                <div class="tsc-loc-grid">
                    <div class="tsc-loc-list">
                        <button type="button" class="tsc-loc-btn active" onclick="tscSwitchMap(this, 'https://maps.google.com/maps?q=22.5031106,88.3482115+(Techno+Services+Engineering+Systems+Pvt.+Ltd.)&t=&z=17&ie=UTF8&iwloc=B&output=embed')">
                            <span class="tsc-loc-tag">Corporate Office • HQ</span>
                            <h4>Kolkata Corporate Office</h4>
                            <p>1st Floor, 84, Purna Chandra Mitra Ln, beside Riddhi School, Swiss Park, Badam Talla, Tollygunge, Kolkata – 700 033, West Bengal</p>
                            <a class="tsc-loc-dir" href="https://www.google.com/maps/search/84,+Purna+Chandra+Mitra+Ln,+beside+Riddhi+School,+Swiss+Park,+Badam+Talla,+Tollygunge,+Kolkata,+West+Bengal+700033,+India/@22.5031106,88.3482115,17z?hl=en" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()">Open in Google Maps ↗</a>
                        </button>

                        <button type="button" class="tsc-loc-btn" onclick="tscSwitchMap(this, 'https://maps.google.com/maps?q=Dr+R+P+Baruah+Road,+Dispur,+Guwahati,+Assam+781006&t=&z=15&ie=UTF8&iwloc=&output=embed')">
                            <span class="tsc-loc-tag" style="color:#d97706;">North-East Hub</span>
                            <h4>Guwahati Branch Office</h4>
                            <p>House No. 1, Dr. R P Baruah Road, 1st Floor, Dispur, Kamrup, Assam – 781 006</p>
                            <a class="tsc-loc-dir" href="https://www.google.com/maps/search/?api=1&query=Dr+R+P+Baruah+Road+Dispur+Guwahati+Assam+781006" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()">Open in Google Maps ↗</a>
                        </button>

                        <button type="button" class="tsc-loc-btn" onclick="tscSwitchMap(this, 'https://maps.google.com/maps?q=Palan+Industrial+Estate,+Maheshtala,+Kolkata+700141&t=&z=15&ie=UTF8&iwloc=&output=embed')">
                            <span class="tsc-loc-tag" style="color:#0f766e;">Manufacturing &amp; Assembly</span>
                            <h4>Maheshtala Works</h4>
                            <p>E4-38/3, Factory Complex Road, Palan Industrial Estate, Maheshtala Municipality, Kolkata – 700 141</p>
                            <a class="tsc-loc-dir" href="https://www.google.com/maps/search/?api=1&query=Palan+Industrial+Estate+Maheshtala+Kolkata+700141" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()">Open in Google Maps ↗</a>
                        </button>
                    </div>

                    <div class="tsc-map-box">
                        <iframe id="tscMapFrame" src="https://maps.google.com/maps?q=22.5031106,88.3482115+(Techno+Services+Engineering+Systems+Pvt.+Ltd.)&t=&z=17&ie=UTF8&iwloc=B&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Techno Services Office Location"></iframe>
                    </div>
                </div>
            </section>
        </div>
        <script>
        function tscSwitchMap(btn, src){
            document.querySelectorAll('.tsc-loc-btn').forEach(function(b){ b.classList.remove('active'); });
            btn.classList.add('active');
            var f = document.getElementById('tscMapFrame');
            if (f) f.src = src;
        }
        </script>
        <?php
        return ob_get_clean();
    }

    // --- BROCHURE ENRICHMENT: SMART WATER & SOLAR (ID: 1925) ---
    if ($pid === 1925) {
        ob_start(); ?>
        <div class="ts-wrap" style="margin-top:0;">
            <div class="ts-sec">
                <div class="ts-kicker" style="color:#0f766e;">Brochure Technical Specifications • 100% Solar Autonomy</div>
                <h2 class="ts-h2">Solar-Powered WTP Product Ranges</h2>
                <p class="ts-lead">Engineered for rural communities, institutions, and remote site offices with irregular grid power—featuring zero-chemical purification and automatic backwash.</p>
                <div class="ts-grid-4">
                    <div class="ts-card"><span class="ts-badge ts-badge-green">Solar RO</span><h3>Up to 1,500 LPD</h3><p>High-recovery solar PV reverse osmosis with automated flush &amp; TDS control.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">Solar UF</span><h3>Up to 2,000 LPD</h3><p>Chemical-free ultrafiltration membrane skid for bacteria &amp; turbidity removal.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">Solar RO + UF</span><h3>Up to 2,000 LPD</h3><p>Dual-barrier purification ideal for schools, site offices, and community water ATMs.</p></div>
                    <div class="ts-card"><span class="ts-badge ts-badge-green">Solar IRF</span><h3>Up to 2,000 LPD</h3><p>Dedicated Iron Removal Filter pre-treatment unit for iron-rich groundwater belts.</p></div>
                </div>
            </div>
            <div class="ts-sec">
                <div class="ts-card" style="border-left:5px solid #0f766e;">
                    <span class="ts-badge ts-badge-green">Executed Institutional Project • NBIRT</span>
                    <h3>Bolpur Sikshaniketan Ashram Vidyalaya</h3>
                    <p><strong>Configuration:</strong> 1,600 LPD Solar-Powered RO + UF System with Pre-Treatment Iron Removal Filter — delivering 100% solar-autonomous, chemical-free potable water with auto-backwash.</p>
                </div>
            </div>
        </div>
        <?php
        return $content . ob_get_clean();
    }

    // --- BROCHURE ENRICHMENT: ABOUT US EXPANDED CLIENTELE (ID: 2166) ---
    if ($pid === 2166) {
        ob_start(); ?>
        <div class="ts-wrap" style="margin-top:0;">
            <div class="ts-sec">
                <div class="ts-kicker">Expanded Public Infrastructure, PSU &amp; Industrial Clientele</div>
                <h2 class="ts-h2">Additional Major Clients &amp; Engineering Organizations Served</h2>
                <div class="ts-clients">
                    <?php
                    $more = ['Airports Authority of India (AAI)', 'Kolkata Metro Rail Corp. (KMRCL)', 'Dept. of Irrigation', 'SAIL', 'DVC', 'NEEPCO', 'Star Cement', 'Rashmi Group', 'Tata Projects', 'GE', 'Thyssenkrupp', 'Kalpataru Power', 'Simplex Infrastructures', 'Alstom', 'Techno Electric', 'Macmet Engineering', 'BTL EPC Ltd.', 'Merlin Group', 'Mani Group', 'Urbana'];
                    foreach ($more as $m) echo '<span class="ts-chip">' . esc_html($m) . '</span>';
                    ?>
                </div>
            </div>
        </div>
        <?php
        return $content . ob_get_clean();
    }

    return $content;
}, 102);
