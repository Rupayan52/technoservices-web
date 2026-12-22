<?php
/**
 * Plugin Name: Techno Services Brand Pre-Load Intro
 * Description: Brand video pre-load intro on the Homepage with a brief (~1.1s) hydraulic spiral lead-in/fallback and sessionStorage throttling.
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
            transition: opacity .48s cubic-bezier(0.16, 1, 0.3, 1), transform .58s cubic-bezier(0.76, 0, 0.24, 1);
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
        #tsIntroCanvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            opacity: 1;
            transition: opacity .35s ease;
        }
        #tsIntroVideo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 2;
            opacity: 0;
            transition: opacity .35s ease;
        }
        #tsIntroVideo.ts-vid-ready {
            opacity: 1;
        }
        .ts-intro-vignette {
            position: absolute;
            inset: 0;
            z-index: 2;
            background: radial-gradient(circle at 50% 50%, rgba(2, 8, 20, 0.28) 0%, rgba(2, 6, 16, 0.68) 100%);
            pointer-events: none;
        }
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
            width: 88px;
            height: 88px;
            border-radius: 50%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            animation: tsIntroPop .42s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .ts-intro-ring::before {
            content: "";
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, #7EA4BC, #48826E, #C48A47, #7EA4BC);
            animation: tsIntroSpin 1.1s linear infinite;
            -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 3px));
            mask: radial-gradient(farthest-side, transparent calc(100% - 3.5px), #000 calc(100% - 3px));
        }
        .ts-intro-core {
            width: 74px;
            height: 74px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 36px rgba(198, 144, 77, 0.5);
            overflow: hidden;
        }
        .ts-intro-core img {
            width: 54px;
            height: 54px;
            object-fit: contain;
        }
        .ts-intro-brand {
            font-size: clamp(18px, 2.6vw, 26px);
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #ffffff;
            text-shadow: 0 2px 18px rgba(0, 0, 0, 0.55);
            margin: 0 0 6px;
            opacity: 0;
            transform: translateY(8px);
            animation: tsIntroText .35s cubic-bezier(0.16, 1, 0.3, 1) .06s forwards;
        }
        .ts-intro-tag {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            background: linear-gradient(90deg, #C9A472, #5E9A84, #CFA063);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0;
            transform: translateY(6px);
            animation: tsIntroText .35s cubic-bezier(0.16, 1, 0.3, 1) .14s forwards;
        }
        .ts-intro-bar {
            width: 170px;
            height: 2.5px;
            background: rgba(255,255,255,0.18);
            border-radius: 99px;
            margin-top: 16px;
            overflow: hidden;
        }
        .ts-intro-bar-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #7EA4BC, #48826E, #C48A47);
            animation: tsIntroLoad var(--ts-bar-dur, 2.5s) cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        #tsIntroSkip {
            position: absolute;
            right: 22px;
            bottom: 22px;
            z-index: 4;
            background: rgba(2, 6, 23, 0.55);
            border: 1px solid rgba(255,255,255,0.24);
            backdrop-filter: blur(8px);
            color: #E5DFD5;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 7px 14px;
            border-radius: 999px;
            cursor: pointer;
            transition: background .2s, color .2s;
        }
        #tsIntroSkip:hover { background: rgba(255,255,255,0.2); color: #fff; }

        @keyframes tsIntroSpin { to { transform: rotate(360deg); } }
        @keyframes tsIntroPop { from { transform: scale(0.76); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes tsIntroText { to { opacity: 1; transform: translateY(0); } }
        @keyframes tsIntroLoad { to { width: 100%; } }
        @media (prefers-reduced-motion: reduce) {
            #tsIntroOverlay { display: none !important; }
        }
    </style>
    <script>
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
    $mp4_ver  = $has_mp4 ? filemtime($mp4_path) : 0;
    ?>
    <noscript><style>#tsIntroOverlay{display:none!important;}</style></noscript>
    <div id="tsIntroOverlay" role="presentation" aria-hidden="true" style="--ts-bar-dur: <?php echo $has_mp4 ? '2.6s' : '1.2s'; ?>;">
        <canvas id="tsIntroCanvas"></canvas>
        <?php if ($has_mp4): ?>
            <video id="tsIntroVideo" autoplay muted playsinline preload="auto">
                <source src="/wp-content/uploads/ts-assets/intro.mp4?v=<?php echo (int) $mp4_ver; ?>" type="video/mp4" />
            </video>
        <?php endif; ?>
        <div class="ts-intro-vignette"></div>
        <div class="ts-intro-center">
            <div class="ts-intro-ring">
                <div class="ts-intro-core">
                    <?php if ($logo_url): ?>
                        <img id="tsIntroLogo" src="<?php echo esc_url($logo_url); ?>" alt="Techno Services" />
                    <?php else: ?>
                        <img id="tsIntroLogo" src="" alt="TS" style="display:none;" />
                        <span id="tsIntroFb" style="font-weight:900;color:#0c4a6e;font-size:24px;">TS</span>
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

        var dismissed = false, rafId = 0, canvasStopped = false;
        window.tsDismissIntro = function(){
            if (dismissed) return;
            dismissed = true;
            sessionStorage.setItem('ts_intro_played', '1');
            ov.classList.add('ts-intro-done');
            if (rafId) cancelAnimationFrame(rafId);
            var v = document.getElementById('tsIntroVideo');
            if (v) { try { v.pause(); } catch(e){} }
            setTimeout(function(){ ov.classList.add('ts-intro-gone'); }, 600);
        };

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

        // Short (~1.1s) Hydraulic Spiral Lead-In / Fallback
        var c = document.getElementById('tsIntroCanvas');
        if (c && c.getContext) {
            var ctx = c.getContext('2d');
            var w = c.width = window.innerWidth;
            var h = c.height = window.innerHeight;
            var cx = w / 2, cy = h / 2;
            var streams = [];
            var colors = ['#7EA4BC', '#4A7996', '#48826E', '#C48A47'];
            for (var i = 0; i < 42; i++) {
                var ang = (Math.PI * 2 * i) / 42;
                streams.push({
                    ang: ang,
                    rad: Math.max(w, h) * (0.28 + Math.random() * 0.28),
                    spd: 9.5 + Math.random() * 6.5,
                    rot: 0.055 + Math.random() * 0.03,
                    col: colors[i % colors.length],
                    sz: 1.6 + Math.random() * 2
                });
            }
            var t0 = performance.now();
            function frame(now){
                if (dismissed || canvasStopped) return;
                var dt = (now - t0) / 1100;
                ctx.fillStyle = 'rgba(4, 10, 22, 0.28)';
                ctx.fillRect(0, 0, w, h);

                var pulseR = 44 + (dt * Math.min(w, h) * 0.42);
                ctx.beginPath();
                ctx.arc(cx, cy, pulseR, 0, Math.PI * 2);
                ctx.strokeStyle = 'rgba(198, 144, 77, ' + Math.max(0, 0.35 * (1 - dt)) + ')';
                ctx.lineWidth = 2;
                ctx.stroke();

                for (var i = 0; i < streams.length; i++) {
                    var s = streams[i];
                    var ox = cx + Math.cos(s.ang) * s.rad;
                    var oy = cy + Math.sin(s.ang) * s.rad;
                    s.ang += s.rot;
                    s.rad = Math.max(42, s.rad - s.spd);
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

        // Video Playback & Timing
        var vid = document.getElementById('tsIntroVideo');
        if (vid) {
            var started = false;
            function onVidPlay(){
                if (started) return;
                started = true;
                vid.classList.add('ts-vid-ready');
                if (c) {
                    c.style.opacity = '0';
                    setTimeout(function(){ canvasStopped = true; if (rafId) cancelAnimationFrame(rafId); }, 380);
                }
                // Let the custom brand video play for 2.6s (or until ended)
                setTimeout(tsDismissIntro, 2600);
            }
            vid.addEventListener('playing', onVidPlay);
            vid.addEventListener('ended', tsDismissIntro);
            var p = vid.play();
            if (p && typeof p.catch === 'function') {
                p.catch(function(){ setTimeout(tsDismissIntro, 1250); });
            }
            // Hard failsafe if video stalls on slow mobile
            setTimeout(tsDismissIntro, 4200);
        } else {
            // Short spiral-only fallback (~1.25s)
            setTimeout(tsDismissIntro, 1250);
        }
    })();
    </script>
    <?php
}, 1);
