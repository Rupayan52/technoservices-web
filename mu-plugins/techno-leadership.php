<?php
/**
 * Plugin Name: Techno Services Leadership & Site Operations Bench
 * Description: Adds the "People Behind Techno Services" section (Nilanjan Das, Suranjana Das & Site Operations Leads) in the warm industrial palette on /about-us/ and via [ts_leadership_team].
 */
if (!defined('ABSPATH')) {
    exit;
}

add_filter('litespeed_optimize_css_excludes', function ($list) {
    $list = is_array($list) ? $list : [];
    $list[] = 'ts-leadership-css';
    return $list;
});

function ts_render_leadership_section() {
    /**
     * EASY PHOTO & NAME SWAP:
     * Once Rajjit / Suranjana share real headshots, paste each WordPress Media URL
     * into 'photo' => 'https://www.technoservicesengineering.com/wp-content/uploads/...'
     * and update the Site Ops lead names below. Empty 'photo' renders an executive monogram frame.
     */
    $directors = [
        [
            'name'     => 'Nilanjan Das',
            'initials' => 'ND',
            'role'     => 'Director — Engineering & Institutional Execution',
            'hub'      => 'Kolkata HQ & Eastern / NE Projects',
            'bio'      => 'Leads technical architecture, OEM principal alignments, and heavy industrial pumping & water-treatment execution across Power, Mining, Steel, and PSU utilities.',
            'focus'    => ['Heavy Pumping & Slurry Systems', 'OEM Technical Alignment', 'PSU & Defence Execution'],
            'photo'    => '',
        ],
        [
            'name'     => 'Suranjana Das',
            'initials' => 'SD',
            'role'     => 'Director — Strategy, Operations & Client Partnerships',
            'hub'      => 'Kolkata HQ & Regional Growth',
            'bio'      => 'Guides sector-wise client partnerships, operational governance, commercial responsiveness, and Techno Services\' own engineered water-product initiatives.',
            'focus'    => ['Sector Strategy & Client Desk', 'Own Engineered Products', 'Commercial Governance'],
            'photo'    => '',
        ],
    ];

    $site_ops = [
        [
            'name'     => 'Kolkata & South Bengal Field Ops',
            'initials' => 'KB',
            'role'     => 'Site Commissioning & Pumping Energy Audits',
            'hub'      => 'Kolkata HQ',
            'bio'      => 'Handles on-site ultrasonic flow & power audits, commercial booster/HVAC retrofits, and rapid breakdown diagnostics across West Bengal, Odisha, and Jharkhand.',
            'photo'    => '',
        ],
        [
            'name'     => 'Guwahati & North-East Operations',
            'initials' => 'NE',
            'role'     => 'Refinery, Utility & Remote Water Execution',
            'hub'      => 'Guwahati Branch',
            'bio'      => 'Supports Assam and North-East India refineries, tea estates, municipal high-iron groundwater belts, and community solar water handovers.',
            'photo'    => '',
        ],
        [
            'name'     => 'Maheshtala Works & QA Desk',
            'initials' => 'MW',
            'role'     => 'Skid Fabrication, Wet-Testing & Spares',
            'hub'      => 'Maheshtala Works, Kolkata',
            'bio'      => 'Builds, hydro-tests, and commissions 24VDC Solar RO/UF skids, Auto-Backwash Iron Removal Filters, Cabinet RO + Chillers, and packaged WTP/STP units before dispatch.',
            'photo'    => '',
        ],
    ];

    ob_start();
    ?>
    <style id="ts-leadership-css" data-no-optimize="1" data-cfasync="false">
      .tsld-wrap {
        max-width: 1220px;
        margin: 28px auto 52px;
        padding: 36px 28px;
        background: #F5F0E8;
        border: 1px solid #DDD5C9;
        border-radius: 22px;
        box-sizing: border-box;
        color: #1E262D;
      }
      .tsld-wrap * { box-sizing: border-box; }
      .tsld-kicker {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #2E5775;
        background: rgba(46, 87, 117, 0.08);
        border: 1px solid rgba(46, 87, 117, 0.2);
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 12px;
      }
      .tsld-h2 {
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
        color: #1E262D;
        margin: 0 0 8px;
        line-height: 1.2;
      }
      .tsld-lead {
        font-size: 15px;
        color: #515355;
        max-width: 780px;
        line-height: 1.65;
        margin: 0 0 28px;
      }
      .tsld-directors {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 24px;
      }
      .tsld-dir-card {
        background: #FFFDF9;
        border: 1px solid #DDD5C9;
        border-top: 4px solid #C6904D;
        border-radius: 18px;
        padding: 24px;
        display: grid;
        grid-template-columns: 92px 1fr;
        gap: 20px;
        align-items: start;
        box-shadow: 0 8px 24px rgba(34, 30, 24, 0.05);
      }
      .tsld-avatar {
        width: 92px;
        height: 92px;
        border-radius: 16px;
        overflow: hidden;
        background: linear-gradient(145deg, #1E262D 0%, #2E5775 100%);
        border: 2px solid #C6904D;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #F5F0E8;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: 0.04em;
        flex-shrink: 0;
      }
      .tsld-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
      }
      .tsld-dir-card h3 {
        margin: 0 0 4px;
        font-size: 20px;
        font-weight: 800;
        color: #1E262D;
      }
      .tsld-role {
        font-size: 13px;
        font-weight: 700;
        color: #2E5775;
        margin-bottom: 4px;
      }
      .tsld-hub {
        font-size: 11.5px;
        font-weight: 700;
        color: #8C6230;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 10px;
      }
      .tsld-bio {
        font-size: 13.5px;
        line-height: 1.6;
        color: #515355;
        margin: 0 0 12px;
      }
      .tsld-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
      }
      .tsld-pill {
        font-size: 11px;
        font-weight: 700;
        color: #243442;
        background: #F3EFE8;
        border: 1px solid #DDD5C9;
        padding: 4px 10px;
        border-radius: 999px;
      }
      .tsld-subhead {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #515355;
        margin: 6px 0 14px;
      }
      .tsld-ops-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
      }
      .tsld-ops-card {
        background: #FFFDF9;
        border: 1px solid #DDD5C9;
        border-top: 3px solid #2E5775;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 8px;
      }
      .tsld-ops-top {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .tsld-ops-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        overflow: hidden;
        background: #243442;
        color: #C9A472;
        font-size: 14px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
      }
      .tsld-ops-badge img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
      .tsld-ops-card h4 {
        margin: 0;
        font-size: 15.5px;
        font-weight: 800;
        color: #1E262D;
        line-height: 1.25;
      }
      .tsld-ops-role {
        font-size: 12px;
        font-weight: 700;
        color: #31607D;
      }
      @media (max-width: 920px) {
        .tsld-directors, .tsld-ops-grid { grid-template-columns: 1fr; }
        .tsld-wrap { padding: 24px 18px; }
      }
      @media (max-width: 560px) {
        .tsld-dir-card { grid-template-columns: 1fr; }
      }
    </style>

    <section class="tsld-wrap" id="ts-leadership-team">
      <div class="tsld-kicker">The People Behind Techno Services</div>
      <h2 class="tsld-h2">Leadership &amp; On-Ground Engineering Operations</h2>
      <p class="tsld-lead">Every installation, energy audit, and commissioning handover is backed by accountable leadership in Kolkata and dedicated site-operations teams stationed across Eastern &amp; North-East India.</p>

      <div class="tsld-directors">
        <?php foreach ($directors as $d): ?>
          <article class="tsld-dir-card">
            <div class="tsld-avatar">
              <?php if (!empty($d['photo'])): ?>
                <img src="<?php echo esc_url($d['photo']); ?>" alt="<?php echo esc_attr($d['name']); ?>" loading="lazy" />
              <?php else: ?>
                <span><?php echo esc_html($d['initials']); ?></span>
              <?php endif; ?>
            </div>
            <div>
              <h3><?php echo esc_html($d['name']); ?></h3>
              <div class="tsld-role"><?php echo esc_html($d['role']); ?></div>
              <div class="tsld-hub"><?php echo esc_html($d['hub']); ?></div>
              <p class="tsld-bio"><?php echo esc_html($d['bio']); ?></p>
              <div class="tsld-pills">
                <?php foreach ($d['focus'] as $f): ?>
                  <span class="tsld-pill"><?php echo esc_html($f); ?></span>
                <?php endforeach; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="tsld-subhead">Site Operations, Workshop &amp; Field Execution Leads</div>
      <div class="tsld-ops-grid">
        <?php foreach ($site_ops as $op): ?>
          <article class="tsld-ops-card">
            <div class="tsld-ops-top">
              <div class="tsld-ops-badge">
                <?php if (!empty($op['photo'])): ?>
                  <img src="<?php echo esc_url($op['photo']); ?>" alt="<?php echo esc_attr($op['name']); ?>" loading="lazy" />
                <?php else: ?>
                  <span><?php echo esc_html($op['initials']); ?></span>
                <?php endif; ?>
              </div>
              <div>
                <h4><?php echo esc_html($op['name']); ?></h4>
                <div class="tsld-ops-role"><?php echo esc_html($op['role']); ?></div>
              </div>
            </div>
            <p class="tsld-bio" style="margin:4px 0 0;"><?php echo esc_html($op['bio']); ?></p>
            <div class="tsld-hub" style="margin:auto 0 0;padding-top:6px;"><?php echo esc_html($op['hub']); ?></div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

add_shortcode('ts_leadership_team', 'ts_render_leadership_section');

// Inject on /about-us/ right before Performance Credentials (which runs at priority 115)
add_filter('the_content', function ($content) {
    if (is_admin() || !is_main_query() || !in_the_loop()) return $content;
    if (is_page(2166) || is_page('about-us')) {
        return $content . ts_render_leadership_section();
    }
    return $content;
}, 112);
