<?php
/**
 * Plugin Name: Techno Services Brand Pre-Load Intro
 * Description: Ultra-short (~1.4s) zero-latency brand motion intro on the Homepage with automatic MP4 drop-in support and sessionStorage throttling.
 */

if (!defined('ABSPATH')) exit;

add_action('wp_head', function () {
    if (!is_page(6) && !is_front_page()) return;
    ?>
    <style id="ts-intro-css">
        #tsIntroOverlay {
            position: fixed;
            inset: 0;
            z-index: 999999;
            background: radial-gradient(circle at 50% 45%, #0c2340 0%, #060d1c 62%, #02050b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            opacity: 1;
            transform: translateY(0);
            transition: opacity .52s cubic-bezier(0.16, 1, 0.3, 1), transform .62s cubic-bezier(0.76, 0, 0.24, 1);
            pointer-events: all;
        }
        #tsIntroOverlay.ts-intro-done {
            opacity: 0;
            transform: translateY(-100%);
            pointer-events: none;
        }
        #tsIntroOverlay.ts-intro-gone {
            display: none !important;
        }
        #tsIntroCanvas, #tsIntroVideo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        #tsIntroVideo { display: none; opacity: 0.9; }

        .ts-intro-center {
            position: relative;
            z-index: 3;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            pointer-events: none;
        }
        .ts-intro-ring {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            animation: tsIntroPop .55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .ts-intro-ring::before {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, #38bdf8, #10b981, #f59e0b, #38bdf8);
            animation: tsIntroSpin 1.2s linear infinite;
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 3px));
            mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 3px));
        }
        .ts-intro-core {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 36px rgba(56, 189, 248, 0.45);
            overflow: hidden;
        }
        .ts-intro-core img {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }
        .ts-intro-brand {
            font-size: clamp(18px, 2.6vw, 26px);
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #ffffff;
            margin: 0 0 6px;
            opacity: 0;
            transform: translateY(10px);
            animation: tsIntroText .4s cubic-bezier(0.16, 1, 0.3, 1) .05s forwards;
        }
        .ts-intro-tag {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            background: linear-gradient(90deg, #38bdf8, #34d399, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0;
            transform: translateY(8px);
            animation: tsIntroText .4s cubic-bezier(0.16, 1, 0.3, 1) .15s forwards;
        }
        .ts-intro-bar {
            width: 180px;
            height: 2.5px;
            background: rgba(255,255,255,0.14);
            border-radius: 99px;
            margin-top: 18px;
            overflow: hidden;
        }
        .ts-intro-bar-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #38bdf8, #10b981, #f59e0b);
            animation: tsIntroLoad 2.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        #tsIntroSkip {
            position: absolute;
            right: 22px;
            bottom: 22px;
            z-index: 4;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 7px 14px;
            border-radius: 999px;
            cursor: pointer;
            transition: background .2s, color .2s;
        }
        #tsIntroSkip:hover { background: rgba(255,255,255,0.18); color: #fff; }

        @keyframes tsIntroSpin { to { transform: rotate(360deg); } }
        @keyframes tsIntroPop { from { transform: scale(0.72); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes tsIntroText { to { opacity: 1; transform: translateY(0); } }
        @keyframes tsIntroLoad { to { width: 100%; } }
        @media (prefers-reduced-motion: reduce) {
            #tsIntroOverlay { display: none !important; }
        }
    </style>
    <script>
    // Prevent flash if already played this session (unless ?replay_intro=1)
    (function(){
        var force = window.location.search.indexOf('replay_intro=1') !== -1;
        if (!force && sessionStorage.getItem('ts_intro_played') === '1') {
            document.documentElement.classList.add('ts-skip-intro');
        }
    })();
    </script>
    <style>.ts-skip-intro #tsIntroOverlay { display: none !important; }</style>
    <?php
}, 1);

add_action('wp_body_open', function () {
    if (!is_page(6) && !is_front_page()) return;
    $logo_id  = get_theme_mod('custom_logo');
    $logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
    $mp4_path = ABSPATH . 'wp-content/uploads/ts-assets/intro.mp4';
    $has_mp4  = file_exists($mp4_path);
    ?>
    <noscript><style>#tsIntroOverlay{display:none!important;}</style></noscript>
    <div id="tsIntroOverlay" role="presentation" aria-hidden="true">
        <canvas id="tsIntroCanvas"></canvas>
        <?php if ($has_mp4): ?>
            <video id="tsIntroVideo" autoplay muted playsinline preload="auto" style="display:block;">
                <source src="/wp-content/uploads/ts-assets/intro.mp4" type="video/mp4" />
            </video>
        <?php endif; ?>
        <div class="ts-intro-center">
            <div class="ts-intro-ring">
                <div class="ts-intro-core">
                    <?php if ($logo_url): ?>
                        <img id="tsIntroLogo" src="<?php echo esc_url($logo_url); ?>" alt="Techno Services" />
                    <?php else: ?>
                        <img id="tsIntroLogo" src="" alt="TS" style="display:none;" />
                        <span id="tsIntroFb" style="font-weight:900;color:#0c4a6e;font-size:26px;">TS</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="ts-intro-brand">Techno Services</div>
            <div class="ts-intro-tag">Pumping &bull; Treatment &bull; Power &bull; Solar</div>
            <div class="ts-intro-bar"><div class="ts-intro-bar-fill"></div></div>
        </div>
        <button type="button" id="tsIntroSkip" onclick="tsDismissIntro()">Skip &rarr;</button>
    </div>

    <script>
    (function(){
        var ov = document.getElementById('tsIntroOverlay');
        if (!ov || document.documentElement.classList.contains('ts-skip-intro')) return;

        var dismissed = false, rafId = 0;
        window.tsDismissIntro = function(){
            if (dismissed) return;
            dismissed = true;
            sessionStorage.setItem('ts_intro_played', '1');
            ov.classList.add('ts-intro-done');
            if (rafId) cancelAnimationFrame(rafId);
            setTimeout(function(){ ov.classList.add('ts-intro-gone'); }, 620);
        };

        // Sync logo from header once DOM parses
        document.addEventListener('DOMContentLoaded', function(){
            var iImg = document.getElementById('tsIntroLogo');
            var iFb  = document.getElementById('tsIntroFb');
            if (iImg && (!iImg.getAttribute('src') || iImg.style.display === 'none')) {
                var hImg = document.querySelector('.site-header .site-logo-img img, .site-header img.custom-logo');
                if (hImg && hImg.src) {
                    iImg.src = hImg.src; iImg.style.display = 'block';
                    if (iFb) iFb.style.display = 'none';
                }
            }
        });

        // Procedural 60fps Hydraulic-Turbine + Solar-Pulse Motion Canvas
        var c = document.getElementById('tsIntroCanvas');
        if (c && c.getContext) {
            var ctx = c.getContext('2d');
            var w = c.width = window.innerWidth;
            var h = c.height = window.innerHeight;
            var cx = w / 2, cy = h / 2;
            var streams = [];
            var colors = ['#38bdf8', '#0ea5e9', '#10b981', '#f59e0b'];
            for (var i = 0; i < 48; i++) {
                var ang = (Math.PI * 2 * i) / 48;
                streams.push({
                    ang: ang,
                    rad: Math.max(w, h) * (0.35 + Math.random() * 0.35),
                    spd: 3.2 + Math.random() * 3.5,
                    rot: 0.045 + Math.random() * 0.03,
                    col: colors[i % colors.length],
                    sz: 1.6 + Math.random() * 2.2
                });
            }
            var t0 = performance.now();
            function frame(now){
                if (dismissed) return;
                var dt = (now - t0) / 2800;
                ctx.fillStyle = 'rgba(4, 10, 22, 0.24)';
                ctx.fillRect(0, 0, w, h);

                // Expanding sonar hydraulic ring
                var pulseR = 46 + (dt * Math.min(w, h) * 0.48);
                ctx.beginPath();
                ctx.arc(cx, cy, pulseR, 0, Math.PI * 2);
                ctx.strokeStyle = 'rgba(56, 189, 248, ' + Math.max(0, 0.35 * (1 - dt)) + ')';
                ctx.lineWidth = 2;
                ctx.stroke();

                // Spiraling hydraulic & power energy streaks converging on brand core
                for (var i = 0; i < streams.length; i++) {
                    var s = streams[i];
                    var ox = cx + Math.cos(s.ang) * s.rad;
                    var oy = cy + Math.sin(s.ang) * s.rad;
                    s.ang += s.rot;
                    s.rad = Math.max(44, s.rad - s.spd);
                    var nx = cx + Math.cos(s.ang) * s.rad;
                    var ny = cy + Math.sin(s.ang) * s.rad;
                    ctx.beginPath();
                    ctx.moveTo(ox, oy);
                    ctx.lineTo(nx, ny);
                    ctx.strokeStyle = s.col;
                    ctx.lineWidth = s.sz;
                    ctx.lineCap = 'round';
                    ctx.stroke();
                }
                rafId = requestAnimationFrame(frame);
            }
            rafId = requestAnimationFrame(frame);
        }

        // Auto-lift after ~1.4 seconds (hard failsafe at 2.2s)
        var vid = document.getElementById('tsIntroVideo');
        if (vid) {
            vid.addEventListener('ended', tsDismissIntro);
            setTimeout(tsDismissIntro, 3200);
        } else {
            setTimeout(tsDismissIntro, 2800);
        }
        setTimeout(tsDismissIntro, 4000);
    })();
    </script>
    <?php
}, 1);
