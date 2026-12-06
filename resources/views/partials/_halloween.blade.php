@if (!($minimalHeader ?? false) && \App\Models\SiteSetting::getBool('halloween_theme'))
    <style>
        /* ══════════════ HALLOWEEN STOREFRONT THEME (OCTOBER EDITION) ══════════════ */

        /* 1. Midnight-to-Pumpkin Top Info Bar */
        body.halloween-theme>div:first-of-type {
            background: linear-gradient(90deg, #160826 0%, #581c87 20%, #c2410c 50%, #581c87 80%, #160826 100%) !important;
            border-bottom: 1px solid rgba(251, 146, 60, 0.45);
        }

        /* 2. Header Atmosphere & Spooky Tricolour Ribbon */
        body.halloween-theme #brx-header {
            border-bottom: 2px solid rgba(234, 88, 12, 0.42) !important;
            box-shadow: 0 8px 30px -8px rgba(234, 88, 12, 0.22);
        }

        html.dark body.halloween-theme #brx-header {
            background-color: #130b1f !important;
            border-bottom: 2px solid rgba(249, 115, 22, 0.5) !important;
            box-shadow: 0 8px 32px -6px rgba(234, 88, 12, 0.28);
        }

        body.halloween-theme .tricolour {
            height: 5px;
            background: linear-gradient(90deg, #4c1d95 0%, #ea580c 28%, #facc15 50%, #ea580c 72%, #4c1d95 100%) !important;
        }

        /* 3. Haunted Storefront Background & Homepage Halloween Doodle Wallpaper */
        body.halloween-theme {
            background-color: #fdf8f4;
        }

        html.dark body.halloween-theme {
            background-color: #0d0716 !important;
        }

        body.halloween-theme .home-doodle-bg {
            background-color: #fcf6f0 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200' viewBox='0 0 200 200' fill='none'%3E%3Cg stroke='%23ea580c' stroke-opacity='0.11' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'%3E%3C!-- Jack-o'-lantern --%3E%3Cellipse cx='34' cy='38' rx='15' ry='12'/%3E%3Cellipse cx='34' cy='38' rx='7.5' ry='12'/%3E%3Cpath d='M33 26c0-4 3-6 5-5'/%3E%3Cpath d='M27 35l3 2-3 1M41 35l-3 2 3 1M28 42q6 4 12 0'/%3E%3C!-- Witch Hat --%3E%3Cpath d='M122 44h34M129 44l10-22 9 22M130 39h18'/%3E%3C!-- Crescent Moon & Star --%3E%3Cpath d='M92 22a11 11 0 1 0 11 14 8.5 8.5 0 1 1-11-14Z'/%3E%3Cpath d='M108 18l1.5 3.5 3.5 1.5-3.5 1.5L108 28l-1.5-3.5L103 23l3.5-1.5Z'/%3E%3C!-- Flying Bat --%3E%3Cpath d='M88 94c-4-4-10-4-15 1 4 1 7 3 8 6 2-2 5-2 7 0 2-2 5-2 7 0 1-3 4-5 8-6-5-5-11-5-15-1Z'/%3E%3C!-- Cute Ghost --%3E%3Cpath d='M154 106v-12a11 11 0 0 1 22 0v12l-4-3-3.5 3-3.5-3-3.5 3-3.5-3-4 3Z'/%3E%3Ccircle cx='161' cy='93' r='1.2' fill='%23ea580c' fill-opacity='0.15'/%3E%3Ccircle cx='169' cy='93' r='1.2' fill='%23ea580c' fill-opacity='0.15'/%3E%3C!-- Candy Corn --%3E%3Cpath d='M30 108l9-18 9 18H30Z'/%3E%3Cpath d='M34 101h10M36.5 96h5'/%3E%3C!-- Spider Web Corner --%3E%3Cpath d='M20 156l24-10M20 156l18 18M20 156l-2 24M29 152q7 7 6 16M37 149q10 10 9 23'/%3E%3C!-- Potion Bottle --%3E%3Crect x='96' y='148' width='18' height='20' rx='6'/%3E%3Cpath d='M101 148v-6h8v6M99 142h12'/%3E%3Cpath d='M100 158q5-3 10 0'/%3E%3C!-- Second Pumpkin --%3E%3Cellipse cx='162' cy='162' rx='13' ry='10'/%3E%3Cpath d='M161 152c0-3 2-5 4-4M157 160l2 2M167 160l-2 2M158 165q4 3 8 0'/%3E%3C/g%3E%3C/svg%3E") !important;
            background-size: 200px 200px !important;
        }

        html.dark body.halloween-theme .home-doodle-bg {
            background-color: #0d0716 !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200' viewBox='0 0 200 200' fill='none'%3E%3Cg stroke='%23fb923c' stroke-opacity='0.11' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cellipse cx='34' cy='38' rx='15' ry='12'/%3E%3Cellipse cx='34' cy='38' rx='7.5' ry='12'/%3E%3Cpath d='M33 26c0-4 3-6 5-5'/%3E%3Cpath d='M27 35l3 2-3 1M41 35l-3 2 3 1M28 42q6 4 12 0'/%3E%3Cpath d='M122 44h34M129 44l10-22 9 22M130 39h18'/%3E%3Cpath d='M92 22a11 11 0 1 0 11 14 8.5 8.5 0 1 1-11-14Z'/%3E%3Cpath d='M108 18l1.5 3.5 3.5 1.5-3.5 1.5L108 28l-1.5-3.5L103 23l3.5-1.5Z'/%3E%3Cpath d='M88 94c-4-4-10-4-15 1 4 1 7 3 8 6 2-2 5-2 7 0 2-2 5-2 7 0 1-3 4-5 8-6-5-5-11-5-15-1Z'/%3E%3Cpath d='M154 106v-12a11 11 0 0 1 22 0v12l-4-3-3.5 3-3.5-3-3.5 3-3.5-3-4 3Z'/%3E%3Ccircle cx='161' cy='93' r='1.2' fill='%23fb923c' fill-opacity='0.18'/%3E%3Ccircle cx='169' cy='93' r='1.2' fill='%23fb923c' fill-opacity='0.18'/%3E%3Cpath d='M30 108l9-18 9 18H30Z'/%3E%3Cpath d='M34 101h10M36.5 96h5'/%3E%3Cpath d='M20 156l24-10M20 156l18 18M20 156l-2 24M29 152q7 7 6 16M37 149q10 10 9 23'/%3E%3Crect x='96' y='148' width='18' height='20' rx='6'/%3E%3Cpath d='M101 148v-6h8v6M99 142h12'/%3E%3Cpath d='M100 158q5-3 10 0'/%3E%3Cellipse cx='162' cy='162' rx='13' ry='10'/%3E%3Cpath d='M161 152c0-3 2-5 4-4M157 160l2 2M167 160l-2 2M158 165q4 3 8 0'/%3E%3C/g%3E%3C/svg%3E") !important;
            background-size: 200px 200px !important;
        }

        body.halloween-theme .home-doodle-bg [class*="from-[#f7f9f8]"] {
            --tw-gradient-from: #fcf6f0 var(--tw-gradient-from-position) !important;
        }

        html.dark body.halloween-theme .home-doodle-bg [class*="dark:from-[#0a0f0d]"] {
            --tw-gradient-from: #0d0716 var(--tw-gradient-from-position) !important;
        }

        /* 4. Product Card Spooky Makeovers (Candlelight Glow, Pumpkin Stamp & Warm Prices/Buttons) */
        body.halloween-theme main article.group {
            border-color: rgba(234, 88, 12, 0.18);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        html.dark body.halloween-theme main article.group {
            background-color: #160f24 !important;
            border-color: rgba(249, 115, 22, 0.22) !important;
        }

        body.halloween-theme main article.group:hover {
            border-color: rgba(234, 88, 12, 0.55) !important;
            box-shadow: 0 14px 32px -10px rgba(234, 88, 12, 0.28), 0 0 18px -6px rgba(168, 85, 247, 0.22) !important;
        }

        /* Tiny Pumpkin Seal on Product Image Corners */
        body.halloween-theme main article.group>a:first-child::after {
            content: '';
            position: absolute;
            top: 8px;
            left: 8px;
            width: 24px;
            height: 24px;
            z-index: 15;
            pointer-events: none;
            opacity: 0.85;
            transition: transform 0.3s ease, opacity 0.3s ease;
            background-repeat: no-repeat;
            background-size: contain;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Ccircle cx='18' cy='18' r='16' fill='%231b0b2e' fill-opacity='0.82' stroke='%23fb923c' stroke-opacity='0.65' stroke-width='1.5'/%3E%3Cpath d='M17.5 10c0-2 2-3 3.5-2.5-1.2 1-1.5 1.8-1.5 3z' fill='%2322c55e'/%3E%3Cellipse cx='18' cy='20' rx='9.5' ry='7.5' fill='%23ea580c'/%3E%3Cellipse cx='18' cy='20' rx='4.8' ry='7.5' fill='%23f97316'/%3E%3Cpolygon points='13.5,17 16,18.8 13,19.5' fill='%23fef08a'/%3E%3Cpolygon points='22.5,17 20,18.8 23,19.5' fill='%23fef08a'/%3E%3Cpath d='M13.8 22.2q4.2 3.2 8.4 0' stroke='%23fef08a' stroke-width='1.4' stroke-linecap='round' fill='none'/%3E%3C/svg%3E");
        }

        body.halloween-theme main article.group:hover>a:first-child::after {
            transform: scale(1.14) rotate(-8deg);
            opacity: 1;
        }

        /* Pumpkin-Orange Price & Add-to-Cart Button Accents */
        body.halloween-theme main article.group button[aria-label*="to cart"] {
            background: linear-gradient(135deg, #f97316 0%, #c2410c 100%) !important;
            box-shadow: 0 3px 10px -2px rgba(234, 88, 12, 0.45);
        }

        body.halloween-theme main article.group button[aria-label*="to cart"]:hover {
            filter: brightness(1.06);
        }

        body.halloween-theme main article.group .text-\[\#2C7A2C\] {
            color: #c2410c !important;
        }

        html.dark body.halloween-theme main article.group .dark\:text-emerald-400 {
            color: #fb923c !important;
        }

        body.halloween-theme ::selection {
            background: rgba(234, 88, 12, 0.3);
            color: inherit;
        }

        /* 5. Haunted Harvest Moon & Corner Cobwebs */
        .hw-harvest-moon {
            pointer-events: none;
            position: fixed;
            top: 96px;
            right: 28px;
            z-index: 5;
            width: 112px;
            height: 112px;
            opacity: 0.24;
            filter: drop-shadow(0 0 28px rgba(251, 146, 60, 0.45));
        }

        html.dark .hw-harvest-moon {
            opacity: 0.32;
            filter: drop-shadow(0 0 36px rgba(251, 191, 36, 0.5));
        }

        .halloween-cobweb {
            pointer-events: none;
            position: fixed;
            z-index: 35;
            width: 155px;
            height: 155px;
            opacity: 0.16;
            color: #c2410c;
        }

        html.dark .halloween-cobweb {
            opacity: 0.24;
            color: #fb923c;
        }

        @media (max-width: 640px) {
            .halloween-cobweb {
                width: 92px;
                height: 92px;
            }

            .hw-harvest-moon {
                width: 72px;
                height: 72px;
                top: 92px;
                right: 12px;
            }
        }

        /* 6. Keyframes & Decorative Animations */
        @keyframes hw-sway-a {

            0%,
            100% {
                transform: rotate(-5deg);
            }

            50% {
                transform: rotate(5deg);
            }
        }

        @keyframes hw-sway-b {

            0%,
            100% {
                transform: rotate(4.5deg);
            }

            50% {
                transform: rotate(-4.5deg);
            }
        }

        @keyframes hw-flicker {

            0%,
            100% {
                opacity: 0.96;
                filter: drop-shadow(0 0 7px rgba(251, 146, 60, 0.85));
            }

            30% {
                opacity: 0.78;
                filter: drop-shadow(0 0 3px rgba(245, 158, 11, 0.55));
            }

            55% {
                opacity: 1;
                filter: drop-shadow(0 0 11px rgba(253, 224, 71, 0.95));
            }

            80% {
                opacity: 0.86;
                filter: drop-shadow(0 0 5px rgba(249, 115, 22, 0.65));
            }
        }

        @keyframes hw-float-bob {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        @keyframes hw-ghost-peek {

            0%,
            100% {
                transform: translateY(0px) rotate(-4deg);
            }

            50% {
                transform: translateY(-7px) rotate(4deg);
            }
        }

        @keyframes hw-pop-up {
            0% {
                opacity: 0;
                transform: translate(-50%, 8px) scale(0.75);
            }

            16% {
                opacity: 1;
                transform: translate(-50%, -10px) scale(1.06);
            }

            80% {
                opacity: 1;
                transform: translate(-50%, -30px) scale(1);
            }

            100% {
                opacity: 0;
                transform: translate(-50%, -44px) scale(0.92);
            }
        }

        /* 7. Hanging Header Pumpkin, Ghost & Bat Garland */
        .hw-garland-wrap {
            pointer-events: none;
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            height: 52px;
            overflow: visible;
            display: flex;
            justify-content: space-between;
            padding: 0 1.5%;
            z-index: 45;
        }

        .hw-charm {
            transform-origin: top center;
            will-change: transform;
        }

        .hw-charm-a {
            animation: hw-sway-a 4s ease-in-out infinite;
        }

        .hw-charm-b {
            animation: hw-sway-b 5s ease-in-out infinite;
        }

        .hw-pumpkin-glow {
            animation: hw-flicker 2.6s ease-in-out infinite;
        }

        .hw-mascot-btn {
            animation: hw-float-bob 3.4s ease-in-out infinite;
        }

        .hw-ghost-float {
            animation: hw-ghost-peek 3.8s ease-in-out infinite;
        }

        .hw-treat-bubble {
            animation: hw-pop-up 2.1s ease-out forwards;
        }

        /* 8. Footer Haunted Pumpkin Patch Skyline */
        #brx-footer {
            border-top: 2px solid rgba(234, 88, 12, 0.42) !important;
        }

        html.dark #brx-footer {
            background-color: #0e0817 !important;
        }

        .hw-footer-patch {
            pointer-events: none;
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 92px;
            opacity: 0.2;
            z-index: 0;
        }

        html.dark .hw-footer-patch {
            opacity: 0.34;
        }

        @media (prefers-reduced-motion: reduce) {

            .hw-charm-a,
            .hw-charm-b,
            .hw-pumpkin-glow,
            .hw-mascot-btn,
            .hw-ghost-float {
                animation: none !important;
            }
        }
    </style>

    <!-- Haunted Full Harvest Moon -->
    <svg class="hw-harvest-moon" viewBox="0 0 120 120" fill="none" aria-hidden="true">
        <defs>
            <radialGradient id="hwMoonGrad" cx="45%" cy="40%" r="55%">
                <stop offset="0%" stop-color="#fef08a" />
                <stop offset="65%" stop-color="#fb923c" />
                <stop offset="100%" stop-color="#ea580c" stop-opacity="0.2" />
            </radialGradient>
        </defs>
        <circle cx="60" cy="60" r="46" fill="url(#hwMoonGrad)" />
        <circle cx="46" cy="48" r="6" fill="#c2410c" fill-opacity="0.16" />
        <circle cx="72" cy="68" r="9" fill="#c2410c" fill-opacity="0.14" />
        <circle cx="66" cy="38" r="4" fill="#c2410c" fill-opacity="0.15" />
        <!-- Tiny Bat Crossing the Moon -->
        <path
            d="M52 55 C48 50, 40 50, 34 56 C38 57, 41 60, 43 63 C46 60, 49 60, 52 63 C55 60, 58 60, 61 63 C63 60, 66 57, 70 56 C64 50, 56 50, 52 55 Z"
            fill="#1e0b36" fill-opacity="0.82" />
    </svg>

    <!-- Decorative Corner Cobwebs with Dangling Spiders -->
    <svg class="halloween-cobweb top-0 left-0" viewBox="0 0 140 140" fill="none" stroke="currentColor"
        stroke-width="1.25" aria-hidden="true">
        <path d="M0 0 L135 0 M0 0 L0 135 M0 0 L122 48 M0 0 L98 98 M0 0 L48 122" />
        <path d="M26 0 Q22 19 0 26" />
        <path d="M54 0 Q46 39 0 54" />
        <path d="M84 0 Q70 60 0 84" />
        <path d="M116 0 Q96 84 0 116" />
        <line x1="78" y1="31" x2="78" y2="70" stroke-dasharray="2 2" />
        <circle cx="78" cy="74" r="4.2" fill="currentColor" stroke="none" />
        <circle cx="78" cy="80" r="2.6" fill="currentColor" stroke="none" />
        <path d="M74 72 L70 69 M82 72 L86 69 M73 75 L69 76 M83 75 L87 76 M74 78 L70 81 M82 78 L86 81"
            stroke-width="1" />
    </svg>
    <svg class="halloween-cobweb top-0 right-0 scale-x-[-1]" viewBox="0 0 140 140" fill="none"
        stroke="currentColor" stroke-width="1.25" aria-hidden="true">
        <path d="M0 0 L135 0 M0 0 L0 135 M0 0 L122 48 M0 0 L98 98 M0 0 L48 122" />
        <path d="M26 0 Q22 19 0 26" />
        <path d="M54 0 Q46 39 0 54" />
        <path d="M84 0 Q70 60 0 84" />
        <path d="M116 0 Q96 84 0 116" />
        <line x1="62" y1="44" x2="62" y2="85" stroke-dasharray="2 2" />
        <circle cx="62" cy="89" r="3.6" fill="currentColor" stroke="none" />
        <path d="M59 87 L55 85 M65 87 L69 85 M58 90 L54 91 M66 90 L70 91" stroke-width="1" />
    </svg>

    <!-- Full-Screen Halloween Particle Canvas (Pumpkins, Bats, Ghosts, Autumn Leaves, Embers & Sparkles) -->
    <canvas id="halloween-canvas" aria-hidden="true"
        class="pointer-events-none fixed inset-0 z-40 w-full h-full"></canvas>

    <!-- Interactive Pumpkin Patch Trio & Peeking Ghost Mascot (Bottom-Left) -->
    <div id="halloween-pumpkin-widget" class="hidden sm:flex items-end gap-1 fixed bottom-5 left-5 z-30">
        <button type="button" id="halloween-pumpkin-btn"
            aria-label="Happy Halloween! Click the pumpkin patch for a spooky surprise"
            title="Click the Pumpkin Patch for a Halloween surprise!"
            class="hw-mascot-btn group relative px-2.5 py-2 rounded-2xl bg-gradient-to-br from-[#2b1042]/95 via-[#1b0b2e]/95 to-[#0f061a]/95 backdrop-blur-md border border-orange-400/50 shadow-xl shadow-orange-950/40 hover:scale-105 active:scale-95 transition-transform flex items-end gap-0.5 focus:outline-none focus:ring-2 focus:ring-orange-400">
            <!-- Peeking Cute Mini Ghost -->
            <svg class="w-6 h-7 -mr-2 mb-3 hw-ghost-float opacity-95" viewBox="0 0 36 42" fill="none"
                aria-hidden="true">
                <path d="M6 34 V17 C6 9 11.5 4 18 4 C24.5 4 30 9 30 17 V34 L25.5 30 L21.8 34 L18 30 L14.2 34 L10.5 30 Z"
                    fill="#f8fafc" fill-opacity="0.92" />
                <circle cx="14" cy="17" r="2" fill="#1e0b36" />
                <circle cx="22" cy="17" r="2" fill="#1e0b36" />
                <ellipse cx="18" cy="22" rx="2.2" ry="1.6" fill="#fb923c" />
            </svg>

            <!-- Hero Carved Jack-o'-Lantern with Witch Hat -->
            <svg class="w-12 h-12 hw-pumpkin-glow" viewBox="0 0 72 72" fill="none" aria-hidden="true">
                <!-- Witch Hat Perched on Pumpkin -->
                <path d="M18 22 Q36 16 54 22 Q36 25 18 22 Z" fill="#3b0764" stroke="#f97316" stroke-width="1.2" />
                <path d="M25 21 L34 4 L46 21 Z" fill="#4c1d95" />
                <path d="M26 18.5 Q36 16.5 45 18.5" stroke="#f59e0b" stroke-width="2.2" stroke-linecap="round" />
                <!-- Curly Green Vine -->
                <path d="M48 22 C54 19, 57 24, 53 27" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round" />
                <!-- Pumpkin Body & Ribs -->
                <ellipse cx="36" cy="44" rx="24" ry="19" fill="#c2410c" />
                <ellipse cx="36" cy="44" rx="17" ry="19.5" fill="#ea580c" />
                <ellipse cx="36" cy="44" rx="9.5" ry="19.5" fill="#f97316" />
                <!-- Glowing Carved Eyes -->
                <polygon points="24,36 31,40 22,42" fill="#fef08a" />
                <polygon points="48,36 41,40 50,42" fill="#fef08a" />
                <!-- Nose -->
                <polygon points="36,43 33.5,47 38.5,47" fill="#fde047" />
                <!-- Toothy Grin -->
                <path d="M23 50 Q30 57 36 54.5 Q42 57 49 50 Q45 60 36 59 Q27 60 23 50 Z" fill="#fef08a" />
                <rect x="29.5" y="50" width="3.2" height="3.5" fill="#ea580c" />
                <rect x="39.5" y="50" width="3.2" height="3.5" fill="#ea580c" />
            </svg>

            <!-- Baby Pumpkin Companion -->
            <svg class="w-6 h-6 -ml-2 hw-pumpkin-glow" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                <path d="M19 8 C19 5, 22 4, 24 5 C22 6, 21 7, 21 10 Z" fill="#16a34a" />
                <ellipse cx="20" cy="24" rx="14" ry="11.5" fill="#c2410c" />
                <ellipse cx="20" cy="24" rx="9" ry="11.8" fill="#f97316" />
                <circle cx="15" cy="21" r="1.8" fill="#fef08a" />
                <circle cx="25" cy="21" r="1.8" fill="#fef08a" />
                <path d="M14.5 27 Q20 31.5 25.5 27" stroke="#fef08a" stroke-width="1.8" stroke-linecap="round" />
            </svg>

            <!-- Pop-up Surprise Badge -->
            <span id="halloween-treat-toast"
                class="pointer-events-none hidden absolute -top-4 left-1/2 whitespace-nowrap px-3 py-1 rounded-full bg-[#1e0b36] text-amber-300 border border-orange-400/60 text-[11px] font-bold shadow-lg">
                Trick or Treat!
            </span>
        </button>
    </div>

    <script>
        (() => {
            document.body.classList.add('halloween-theme');

            // 1) Playful Mini Witch Hat on Storefront Logo + Swaying Pumpkin Garland
            const header = document.getElementById('brx-header');
            if (header) {
                const logoBrand = header.querySelector('.font-brand');
                if (logoBrand && !document.getElementById('hw-logo-hat')) {
                    logoBrand.style.position = 'relative';
                    logoBrand.style.display = 'inline-block';
                    const hat = document.createElement('span');
                    hat.id = 'hw-logo-hat';
                    hat.setAttribute('aria-hidden', 'true');
                    hat.style.cssText =
                        'position:absolute;top:-11px;left:-9px;width:24px;height:20px;pointer-events:none;transform:rotate(-18deg);z-index:20;';
                    hat.innerHTML = `
                        <svg viewBox="0 0 40 34" fill="none" class="w-full h-full drop-shadow">
                            <path d="M4 27 Q20 22 36 27 Q20 30 4 27 Z" fill="#3b0764" stroke="#fb923c" stroke-width="1.2" />
                            <path d="M11 26 L19 4 L29 26 Z" fill="#581c87" />
                            <path d="M12 23.5 Q20 21.5 28 23.5" stroke="#f59e0b" stroke-width="2.4" stroke-linecap="round" />
                        </svg>
                    `;
                    logoBrand.appendChild(hat);
                }

                if (!document.getElementById('hw-header-garland')) {
                    const garland = document.createElement('div');
                    garland.id = 'hw-header-garland';
                    garland.className = 'hw-garland-wrap';
                    garland.setAttribute('aria-hidden', 'true');

                    const pumpkinCharmSvg = (len, delayClass, sizeCls = 'w-6 h-6 sm:w-7 sm:h-7') => `
                        <div class="hw-charm ${delayClass} flex flex-col items-center">
                            <div style="width:1.5px;height:${len}px;background:linear-gradient(to bottom,rgba(234,88,12,0.8),rgba(251,146,60,0.95));"></div>
                            <svg class="${sizeCls} hw-pumpkin-glow -mt-0.5" viewBox="0 0 48 48" fill="none">
                                <path d="M23 9 C23 6, 26 5, 28 6 C26 7, 25 8, 25 11 Z" fill="#16a34a" />
                                <ellipse cx="24" cy="27" rx="16" ry="13.5" fill="#c2410c" />
                                <ellipse cx="24" cy="27" rx="11.5" ry="13.8" fill="#ea580c" />
                                <ellipse cx="24" cy="27" rx="6.5" ry="13.8" fill="#f97316" />
                                <polygon points="16,22 20.5,25 15,26.5" fill="#fef08a" />
                                <polygon points="32,22 27.5,25 33,26.5" fill="#fef08a" />
                                <path d="M16 31 Q24 37 32 31 Q28 36 24 35.5 Q20 36 16 31 Z" fill="#fef08a" />
                            </svg>
                        </div>
                    `;

                    const ghostCharmSvg = (len, delayClass) => `
                        <div class="hw-charm ${delayClass} hidden sm:flex flex-col items-center">
                            <div style="width:1px;height:${len}px;background:rgba(251,146,60,0.55);"></div>
                            <svg class="w-5 h-6 -mt-0.5 drop-shadow" viewBox="0 0 32 38" fill="none">
                                <path d="M5 31 V15 C5 8 10 4 16 4 C22 4 27 8 27 15 V31 L23 27.5 L19.5 31 L16 27.5 L12.5 31 L9 27.5 Z"
                                    fill="#fff7ed" stroke="#fb923c" stroke-width="1.2" />
                                <circle cx="12.5" cy="15.5" r="1.8" fill="#1e0b36" />
                                <circle cx="19.5" cy="15.5" r="1.8" fill="#1e0b36" />
                                <circle cx="16" cy="20" r="1.6" fill="#ea580c" />
                            </svg>
                        </div>
                    `;

                    const batCharmSvg = (len, delayClass) => `
                        <div class="hw-charm ${delayClass} hidden md:flex flex-col items-center">
                            <div style="width:1px;height:${len}px;background:rgba(168,85,247,0.65);"></div>
                            <svg class="w-7 h-4 -mt-0.5 text-[#2e1065] dark:text-orange-400/95 drop-shadow" viewBox="0 0 40 24" fill="currentColor">
                                <path d="M20 9 C16 4, 8 4, 2 10 C6 11, 9 14, 11 17 C14 14, 17 14, 20 17 C23 14, 26 14, 29 17 C31 14, 34 11, 38 10 C32 4, 24 4, 20 9 Z" />
                                <circle cx="18" cy="11" r="1" fill="#fde047" />
                                <circle cx="22" cy="11" r="1" fill="#fde047" />
                            </svg>
                        </div>
                    `;

                    garland.innerHTML = [
                        pumpkinCharmSvg(10, 'hw-charm-a'),
                        batCharmSvg(20, 'hw-charm-b'),
                        ghostCharmSvg(14, 'hw-charm-a'),
                        pumpkinCharmSvg(16, 'hw-charm-b', 'w-7 h-7 sm:w-8 sm:h-8'),
                        batCharmSvg(12, 'hw-charm-a'),
                        pumpkinCharmSvg(18, 'hw-charm-a'),
                        ghostCharmSvg(15, 'hw-charm-b'),
                        batCharmSvg(19, 'hw-charm-a'),
                        pumpkinCharmSvg(11, 'hw-charm-b'),
                    ].join('');

                    header.appendChild(garland);
                }
            }

            // 2) Glowing Carved Pumpkin Patch & Haunted Tree Silhouette Along the Footer Bottom
            const footer = document.getElementById('brx-footer');
            if (footer && !document.getElementById('hw-footer-patch')) {
                const patch = document.createElement('div');
                patch.id = 'hw-footer-patch';
                patch.className = 'hw-footer-patch';
                patch.setAttribute('aria-hidden', 'true');
                patch.innerHTML = `
                    <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 1200 100" fill="none">
                        <!-- Rolling Haunted Hill -->
                        <path d="M0 100 L0 78 Q180 65 360 80 T720 74 T1080 80 L1200 72 L1200 100 Z" fill="#431407" />
                        <!-- Spooky Crooked Fence Left -->
                        <path d="M24 84 L24 58 M48 83 L48 56 M72 82 L72 60 M14 66 L82 64 M14 75 L82 73" stroke="#431407" stroke-width="3" stroke-linecap="round" />
                        <!-- Left Carved Jack-o'-Lantern Duo -->
                        <ellipse cx="132" cy="74" rx="22" ry="17" fill="#c2410c" />
                        <rect x="130" y="53" width="4" height="6" rx="1" fill="#166534" />
                        <polygon points="122,68 127,72 121,73" fill="#fef08a" />
                        <polygon points="142,68 137,72 143,73" fill="#fef08a" />
                        <path d="M123 78 Q132 84 141 78" stroke="#fef08a" stroke-width="2" stroke-linecap="round" />
                        <ellipse cx="168" cy="79" rx="14" ry="11" fill="#ea580c" />
                        <circle cx="163" cy="76" r="1.8" fill="#fef08a" />
                        <circle cx="173" cy="76" r="1.8" fill="#fef08a" />
                        <!-- Center-Left Pumpkin -->
                        <ellipse cx="420" cy="76" rx="18" ry="14" fill="#c2410c" />
                        <rect x="418" y="58" width="4" height="5" rx="1" fill="#166534" />
                        <polygon points="413,72 417,75 412,76" fill="#fef08a" />
                        <polygon points="427,72 423,75 428,76" fill="#fef08a" />
                        <!-- Crescent Moon & Flying Bats -->
                        <path d="M624 16 A16 16 0 1 0 640 32 A12.5 12.5 0 1 1 624 16 Z" fill="#fb923c" />
                        <path d="M680 26 C675 21, 668 21, 663 27 C667 28, 670 31, 672 34 C674 31, 677 31, 680 34 C683 31, 686 31, 688 34 C690 31, 693 28, 697 27 C692 21, 685 21, 680 26 Z" fill="#2e1065" />
                        <!-- Right Pumpkin Patch Trio -->
                        <ellipse cx="940" cy="76" rx="23" ry="17" fill="#c2410c" />
                        <rect x="938" y="54" width="4" height="6" rx="1" fill="#166534" />
                        <polygon points="930,70 935,74 929,75" fill="#fef08a" />
                        <polygon points="950,70 945,74 951,75" fill="#fef08a" />
                        <path d="M930 80 Q940 86 950 80" stroke="#fef08a" stroke-width="2" stroke-linecap="round" />
                        <ellipse cx="978" cy="80" rx="14" ry="11" fill="#ea580c" />
                        <ellipse cx="1110" cy="75" rx="20" ry="15" fill="#c2410c" />
                        <rect x="1108" y="55" width="4" height="6" rx="1" fill="#166534" />
                        <polygon points="1102,70 1106,73 1101,74" fill="#fef08a" />
                        <polygon points="1118,70 1114,73 1119,74" fill="#fef08a" />
                    </svg>
                `;
                footer.appendChild(patch);
            }

            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)')
                .matches;
            if (prefersReducedMotion) {
                return;
            }

            // 3) Full Canvas Halloween Engine (Pumpkins, Bats, Ghosts, Autumn Leaves, Cursor Magic & Surprises)
            const canvas = document.getElementById('halloween-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width = canvas.width = window.innerWidth;
            let height = canvas.height = window.innerHeight;

            window.addEventListener('resize', () => {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            });

            const burstParticles = [];
            const swoopBats = [];
            const risingGhosts = [];
            const cursorSparks = [];

            // Subtle Mouse Sparkle Trail on Desktop
            let lastSparkAt = 0;
            if (window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
                window.addEventListener('mousemove', (e) => {
                    const now = performance.now();
                    if (now - lastSparkAt < 45 || cursorSparks.length > 36) return;
                    lastSparkAt = now;
                    cursorSparks.push({
                        x: e.clientX + (Math.random() - 0.5) * 8,
                        y: e.clientY + (Math.random() - 0.5) * 8,
                        vx: (Math.random() - 0.5) * 24,
                        vy: -15 - Math.random() * 25,
                        size: 2.2 + Math.random() * 2.5,
                        life: 1,
                        color: Math.random() < 0.65 ? '#fb923c' : '#c084fc',
                    });
                }, {
                    passive: true
                });
            }

            // Interactive Pumpkin Trio Mascot Cycling Through 3 Creative Surprises
            const mascotBtn = document.getElementById('halloween-pumpkin-btn');
            const treatToast = document.getElementById('halloween-treat-toast');
            const surprises = [{
                    label: 'Pumpkin Blast!',
                    mode: 'pumpkins'
                },
                {
                    label: 'Bat Swarm!',
                    mode: 'bats'
                },
                {
                    label: 'Boo! Happy October!',
                    mode: 'ghosts'
                },
                {
                    label: 'Trick or Treat!',
                    mode: 'pumpkins'
                },
            ];
            let surpriseIdx = 0;

            if (mascotBtn) {
                mascotBtn.addEventListener('click', () => {
                    const rect = mascotBtn.getBoundingClientRect();
                    const originX = rect.left + rect.width / 2;
                    const originY = rect.top + rect.height / 2;
                    const current = surprises[surpriseIdx % surprises.length];
                    surpriseIdx++;

                    if (treatToast) {
                        treatToast.textContent = current.label;
                        treatToast.classList.remove('hidden', 'hw-treat-bubble');
                        void treatToast.offsetWidth;
                        treatToast.classList.add('hw-treat-bubble');
                    }

                    if (current.mode === 'bats') {
                        for (let i = 0; i < 12; i++) {
                            swoopBats.push({
                                x: originX + (Math.random() - 0.5) * 30,
                                y: originY - Math.random() * 20,
                                vx: 180 + Math.random() * 220,
                                vy: -(90 + Math.random() * 160),
                                wingPhase: Math.random() * Math.PI * 2,
                                scale: 0.75 + Math.random() * 0.6,
                                alpha: 0.85,
                            });
                        }
                    } else if (current.mode === 'ghosts') {
                        for (let i = 0; i < 7; i++) {
                            risingGhosts.push({
                                x: originX + (i - 3) * 26 + (Math.random() - 0.5) * 16,
                                y: originY - 10,
                                vy: -(65 + Math.random() * 55),
                                sway: Math.random() * Math.PI * 2,
                                size: 12 + Math.random() * 7,
                                life: 1.0,
                            });
                        }
                    } else {
                        for (let i = 0; i < 20; i++) {
                            const angle = -Math.PI * 0.1 - Math.random() * Math.PI * 0.8;
                            const speed = 150 + Math.random() * 220;
                            burstParticles.push({
                                x: originX,
                                y: originY,
                                vx: Math.cos(angle) * speed,
                                vy: Math.sin(angle) * speed,
                                life: 1.0,
                                decay: 0.5 + Math.random() * 0.4,
                                size: 9 + Math.random() * 7,
                                rot: (Math.random() - 0.5) * 0.6,
                                rotSpeed: (Math.random() - 0.5) * 4.5,
                                kind: i % 3 === 0 ? 'spark' : 'pumpkin',
                            });
                        }
                    }
                });
            }

            // Ambient Particles (Pumpkins, Autumn Leaves, Embers & Bats)
            const emberColors = [
                'rgba(249, 115, 22,',
                'rgba(245, 158, 11,',
                'rgba(220, 38, 38,',
                'rgba(168, 85, 247,',
            ];

            const particleCount = Math.min(58, Math.max(26, Math.floor(width / 26)));
            const particles = Array.from({
                length: particleCount
            }, (_, idx) => {
                const depth = Math.random();
                let kind = 'ember';
                if (idx % 4 === 0) {
                    kind = 'pumpkin'; // 25% drifting glowing jack-o'-lantern pumpkins
                } else if (Math.random() < 0.45) {
                    kind = 'leaf';
                }
                return {
                    kind,
                    x: Math.random() * width,
                    y: Math.random() * height,
                    size: kind === 'pumpkin' ? 8.5 + depth * 6.5 : (kind === 'leaf' ? 4.5 + depth * 4 : 1.6 +
                        depth * 2.2),
                    vy: kind === 'pumpkin' ? 20 + depth * 24 : 18 + depth * 26,
                    vx: (Math.random() - 0.5) * 15,
                    wobble: Math.random() * Math.PI * 2,
                    wobbleSpeed: 0.7 + Math.random() * 0.9,
                    wobbleAmp: 10 + depth * 15,
                    rot: (Math.random() - 0.5) * 0.4,
                    rotSpeed: kind === 'pumpkin' ? (Math.random() - 0.5) * 0.6 : (Math.random() - 0.5) * 1.6,
                    color: emberColors[Math.floor(Math.random() * emberColors.length)],
                    alpha: kind === 'pumpkin' ? 0.58 + depth * 0.34 : 0.3 + depth * 0.45,
                };
            });

            const batCount = width < 640 ? 3 : 6;
            const bats = Array.from({
                length: batCount
            }, (_, i) => ({
                x: Math.random() * width,
                y: 72 + Math.random() * (height * 0.45),
                vx: (i % 2 === 0 ? 1 : -1) * (36 + Math.random() * 30),
                vyWave: Math.random() * Math.PI * 2,
                wingPhase: Math.random() * Math.PI * 2,
                scale: 0.68 + Math.random() * 0.48,
                alpha: 0.25 + Math.random() * 0.22,
            }));

            function drawMiniPumpkin(x, y, size, rot, alpha) {
                ctx.save();
                ctx.translate(x, y);
                ctx.rotate(rot);
                ctx.globalAlpha = alpha;

                const halo = ctx.createRadialGradient(0, 0, size * 0.2, 0, 0, size * 1.5);
                halo.addColorStop(0, 'rgba(251, 146, 60, 0.38)');
                halo.addColorStop(1, 'rgba(251, 146, 60, 0)');
                ctx.fillStyle = halo;
                ctx.beginPath();
                ctx.arc(0, 0, size * 1.5, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = '#16a34a';
                ctx.beginPath();
                ctx.moveTo(-size * 0.12, -size * 0.68);
                ctx.quadraticCurveTo(0, -size * 1.05, size * 0.22, -size * 0.95);
                ctx.lineTo(size * 0.12, -size * 0.68);
                ctx.closePath();
                ctx.fill();

                ctx.fillStyle = '#c2410c';
                ctx.beginPath();
                ctx.ellipse(0, 0, size * 0.98, size * 0.75, 0, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = '#f97316';
                ctx.beginPath();
                ctx.ellipse(0, 0, size * 0.48, size * 0.75, 0, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = '#fef08a';
                ctx.beginPath();
                ctx.moveTo(-size * 0.42, -size * 0.22);
                ctx.lineTo(-size * 0.18, -size * 0.04);
                ctx.lineTo(-size * 0.46, size * 0.02);
                ctx.closePath();
                ctx.fill();

                ctx.beginPath();
                ctx.moveTo(size * 0.42, -size * 0.22);
                ctx.lineTo(size * 0.18, -size * 0.04);
                ctx.lineTo(size * 0.46, size * 0.02);
                ctx.closePath();
                ctx.fill();

                ctx.beginPath();
                ctx.arc(0, size * 0.14, size * 0.42, 0.15 * Math.PI, 0.85 * Math.PI);
                ctx.lineWidth = Math.max(1.2, size * 0.14);
                ctx.strokeStyle = '#fef08a';
                ctx.stroke();

                ctx.restore();
            }

            function drawGhost(g) {
                ctx.save();
                ctx.translate(g.x, g.y);
                ctx.globalAlpha = g.life * 0.85;
                const s = g.size;
                ctx.fillStyle = '#fff7ed';
                ctx.beginPath();
                ctx.arc(0, -s * 0.2, s * 0.65, Math.PI, 0);
                ctx.lineTo(s * 0.65, s * 0.7);
                ctx.lineTo(s * 0.22, s * 0.45);
                ctx.lineTo(0, s * 0.7);
                ctx.lineTo(-s * 0.22, s * 0.45);
                ctx.lineTo(-s * 0.65, s * 0.7);
                ctx.closePath();
                ctx.fill();
                ctx.fillStyle = '#1e0b36';
                ctx.beginPath();
                ctx.arc(-s * 0.22, -s * 0.18, s * 0.1, 0, Math.PI * 2);
                ctx.arc(s * 0.22, -s * 0.18, s * 0.1, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = '#ea580c';
                ctx.beginPath();
                ctx.arc(0, s * 0.08, s * 0.11, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }

            function drawEmber(p) {
                const grad = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.size * 1.8);
                grad.addColorStop(0, `${p.color} ${p.alpha})`);
                grad.addColorStop(0.6, `${p.color} ${p.alpha * 0.5})`);
                grad.addColorStop(1, `${p.color} 0)`);
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.size * 1.8, 0, Math.PI * 2);
                ctx.fillStyle = grad;
                ctx.fill();
            }

            function drawLeaf(p) {
                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.rotate(p.rot);
                ctx.fillStyle = `${p.color} ${p.alpha})`;
                ctx.beginPath();
                ctx.moveTo(0, -p.size);
                ctx.quadraticCurveTo(p.size * 0.9, -p.size * 0.2, 0, p.size);
                ctx.quadraticCurveTo(-p.size * 0.9, -p.size * 0.2, 0, -p.size);
                ctx.fill();
                ctx.restore();
            }

            function drawBat(b) {
                const flap = Math.sin(b.wingPhase) * 6;
                ctx.save();
                ctx.translate(b.x, b.y);
                ctx.scale(b.scale * (b.vx >= 0 ? 1 : -1), b.scale);
                ctx.fillStyle = `rgba(30, 16, 46, ${b.alpha})`;
                ctx.beginPath();
                ctx.ellipse(0, 0, 4, 2.5, 0, 0, Math.PI * 2);
                ctx.moveTo(-2, -1);
                ctx.quadraticCurveTo(-10, -8 + flap, -16, -2 + flap * 0.8);
                ctx.quadraticCurveTo(-10, 2, -2, 1);
                ctx.moveTo(2, -1);
                ctx.quadraticCurveTo(10, -8 + flap, 16, -2 + flap * 0.8);
                ctx.quadraticCurveTo(10, 2, 2, 1);
                ctx.fill();
                ctx.fillStyle = `rgba(253, 224, 71, ${Math.min(0.85, b.alpha * 1.8)})`;
                ctx.fillRect(1.5, -1, 1.2, 1.2);
                ctx.restore();
            }

            let lastTime = performance.now();

            function frame(now) {
                const dt = Math.min(0.05, (now - lastTime) / 1000);
                lastTime = now;

                ctx.clearRect(0, 0, width, height);

                for (const p of particles) {
                    p.wobble += p.wobbleSpeed * dt;
                    p.rot += p.rotSpeed * dt;
                    p.x += (p.vx + Math.sin(p.wobble) * p.wobbleAmp) * dt;
                    p.y += p.vy * dt;

                    if (p.y > height + 24) {
                        p.y = -24;
                        p.x = Math.random() * width;
                    }
                    if (p.x > width + 24) p.x = -24;
                    if (p.x < -24) p.x = width + 24;

                    if (p.kind === 'pumpkin') {
                        drawMiniPumpkin(p.x, p.y, p.size, Math.sin(p.wobble) * 0.22, p.alpha);
                    } else if (p.kind === 'leaf') {
                        drawLeaf(p);
                    } else {
                        drawEmber(p);
                    }
                }

                for (const b of bats) {
                    b.wingPhase += dt * 9;
                    b.vyWave += dt * 2.2;
                    b.x += b.vx * dt;
                    b.y += Math.sin(b.vyWave) * 14 * dt;

                    if (b.vx > 0 && b.x > width + 32) {
                        b.x = -32;
                        b.y = 72 + Math.random() * (height * 0.45);
                    } else if (b.vx < 0 && b.x < -32) {
                        b.x = width + 32;
                        b.y = 72 + Math.random() * (height * 0.45);
                    }

                    drawBat(b);
                }

                // Swooping Bats Surprise
                for (let i = swoopBats.length - 1; i >= 0; i--) {
                    const sb = swoopBats[i];
                    sb.wingPhase += dt * 18;
                    sb.x += sb.vx * dt;
                    sb.y += sb.vy * dt;
                    sb.vy -= 25 * dt;
                    if (sb.x > width + 40 || sb.y < -40) {
                        swoopBats.splice(i, 1);
                        continue;
                    }
                    drawBat(sb);
                }

                // Rising Ghosts Surprise
                for (let i = risingGhosts.length - 1; i >= 0; i--) {
                    const g = risingGhosts[i];
                    g.sway += dt * 4;
                    g.x += Math.sin(g.sway) * 28 * dt;
                    g.y += g.vy * dt;
                    g.life -= 0.34 * dt;
                    if (g.life <= 0 || g.y < -40) {
                        risingGhosts.splice(i, 1);
                        continue;
                    }
                    drawGhost(g);
                }

                // Pumpkin Blast Particles
                for (let i = burstParticles.length - 1; i >= 0; i--) {
                    const bp = burstParticles[i];
                    bp.vy += 320 * dt;
                    bp.x += bp.vx * dt;
                    bp.y += bp.vy * dt;
                    bp.rot += bp.rotSpeed * dt;
                    bp.life -= bp.decay * dt;

                    if (bp.life <= 0) {
                        burstParticles.splice(i, 1);
                        continue;
                    }

                    if (bp.kind === 'pumpkin') {
                        drawMiniPumpkin(bp.x, bp.y, bp.size, bp.rot, bp.life);
                    } else {
                        ctx.save();
                        ctx.globalAlpha = bp.life;
                        ctx.fillStyle = '#fde047';
                        ctx.beginPath();
                        ctx.arc(bp.x, bp.y, bp.size * 0.32, 0, Math.PI * 2);
                        ctx.fill();
                        ctx.restore();
                    }
                }

                // Subtle Mouse Magic Sparkles
                for (let i = cursorSparks.length - 1; i >= 0; i--) {
                    const cs = cursorSparks[i];
                    cs.x += cs.vx * dt;
                    cs.y += cs.vy * dt;
                    cs.life -= 1.6 * dt;
                    if (cs.life <= 0) {
                        cursorSparks.splice(i, 1);
                        continue;
                    }
                    ctx.save();
                    ctx.globalAlpha = cs.life * 0.75;
                    ctx.fillStyle = cs.color;
                    ctx.beginPath();
                    ctx.arc(cs.x, cs.y, cs.size * cs.life, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.restore();
                }

                requestAnimationFrame(frame);
            }

            requestAnimationFrame(frame);
        })();
    </script>
@endif
