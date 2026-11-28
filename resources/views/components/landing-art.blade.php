@php
    $art = $art ?? 'hero-robot';
    $uid = 'la_' . uniqid();
@endphp

@switch($art)
    {{-- ==================== NAVBAR & UI ICONS ==================== --}}
    @case('ico-home')
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/>
        </svg>
        @break

    @case('ico-book')
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        @break

    @case('ico-spark')
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3l2.2 5.6L20 10.5l-4.5 3.8 1.4 5.7L12 17l-4.9 3 1.4-5.7L4 10.5l5.8-1.9L12 3z"/>
        </svg>
        @break

    @case('ico-bolt')
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
        </svg>
        @break

    @case('ico-info')
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
        </svg>
        @break

    @case('ico-users')
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        @break

    @case('ico-mail')
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-10 6L2 7"/>
        </svg>
        @break

    {{-- ==================== HERO STAT BADGE ICONS ==================== --}}
    @case('stat-algo')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 3L2 8l10 5 10-5-10-5z" fill="#3B82F6"/>
            <path d="M6 10.5v5c0 1.8 2.7 3.5 6 3.5s6-1.7 6-3.5v-5l-6 3-6-3z" fill="#60A5FA"/>
            <path d="M21 9v6" stroke="#1D4ED8" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('stat-game')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="2.5" y="6.5" width="19" height="11" rx="5.5" fill="#6366F1"/>
            <path d="M8 10v4M6 12h4" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
            <circle cx="15.5" cy="11" r="1.2" fill="#FDE047"/>
            <circle cx="17.5" cy="13" r="1.2" fill="#4ADE80"/>
        </svg>
        @break

    @case('stat-users')
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="9.5" cy="8.5" r="3.5" fill="#0EA5E9"/>
            <path d="M3.5 19c.5-3.2 2.9-5 6-5s5.5 1.8 6 5" fill="#38BDF8"/>
            <circle cx="16.5" cy="9.5" r="2.7" fill="#2563EB"/>
            <path d="M16 14.5c2.4.2 4.1 1.6 4.5 4.5" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
        @break

    {{-- ==================== HERO ROBOT ILLUSTRATION ==================== --}}
    @case('hero-robot')
        <svg class="pq-hero-svg" viewBox="0 0 500 430" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <radialGradient id="{{ $uid }}_halo" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#60A5FA" stop-opacity="0.35"/>
                    <stop offset="60%" stop-color="#BFDBFE" stop-opacity="0.16"/>
                    <stop offset="100%" stop-color="#EFF6FF" stop-opacity="0"/>
                </radialGradient>
                <linearGradient id="{{ $uid }}_body" x1="175" y1="95" x2="325" y2="355" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FFFFFF"/>
                    <stop offset="60%" stop-color="#EAF3FF"/>
                    <stop offset="100%" stop-color="#C2DEFF"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_blue" x1="160" y1="100" x2="335" y2="360" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#56B0FF"/>
                    <stop offset="100%" stop-color="#1D56D1"/>
                </linearGradient>
                <linearGradient id="{{ $uid }}_visor" x1="190" y1="125" x2="310" y2="195" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#17326A"/>
                    <stop offset="100%" stop-color="#091533"/>
                </linearGradient>
                <radialGradient id="{{ $uid }}_bulb" cx="45%" cy="40%" r="55%">
                    <stop offset="0%" stop-color="#FEF9C3"/>
                    <stop offset="55%" stop-color="#FACC15"/>
                    <stop offset="100%" stop-color="#F59E0B"/>
                </radialGradient>
                <filter id="{{ $uid }}_cardshadow" x="-15%" y="-15%" width="130%" height="140%">
                    <feDropShadow dx="0" dy="10" stdDeviation="10" flood-color="#1D4ED8" flood-opacity="0.14"/>
                </filter>
            </defs>

            <!-- Ambient Aura -->
            <circle cx="255" cy="210" r="195" fill="url(#{{ $uid }}_halo)"/>
            <ellipse cx="255" cy="382" rx="160" ry="18" fill="#93C5FD" fill-opacity="0.45"/>

            <!-- Organic Soft Clouds Behind Robot -->
            <path d="M52 364C52 338 78 320 108 332C122 308 160 306 178 328C204 320 228 336 224 364H52Z" fill="#FFFFFF" fill-opacity="0.9"/>
            <path d="M286 368C286 344 312 328 338 338C352 314 390 314 406 336C428 330 450 346 446 368H286Z" fill="#FFFFFF" fill-opacity="0.9"/>

            <!-- Subtle Sparkles -->
            <path class="pq-anim-pulse" d="M134 68l3 8 8 3-8 3-3 8-3-8-8-3 8-3 3-8z" fill="#60A5FA"/>
            <path class="pq-anim-pulse" d="M412 126l2.5 6.5 6.5 2.5-6.5 2.5-2.5 6.5-2.5-6.5-6.5-2.5 6.5-2.5 2.5-6.5z" fill="#FBBF24"/>

            <!-- Floating Code Window (Top Left) -->
            <g class="pq-float-slow" filter="url(#{{ $uid }}_cardshadow)">
                <g transform="translate(26 78) rotate(-7)">
                    <rect width="128" height="86" rx="16" fill="#0F1D3A" stroke="#60A5FA" stroke-width="2.2"/>
                    <circle cx="18" cy="16" r="4" fill="#FB7185"/>
                    <circle cx="31" cy="16" r="4" fill="#FBBF24"/>
                    <circle cx="44" cy="16" r="4" fill="#4ADE80"/>
                    <text x="16" y="42" fill="#38BDF8" font-family="JetBrains Mono, monospace" font-size="10.5" font-weight="600">def sort(arr):</text>
                    <rect x="24" y="51" width="76" height="6" rx="3" fill="#FBBF24" fill-opacity="0.88"/>
                    <rect x="24" y="64" width="54" height="6" rx="3" fill="#93C5FD" fill-opacity="0.85"/>
                </g>
            </g>

            <!-- Glowing Lightbulb (Top Right) -->
            <g class="pq-float-delayed">
                <g transform="translate(342 36)">
                    <circle cx="38" cy="44" r="36" fill="#FEF08A" fill-opacity="0.32"/>
                    <line x1="38" y1="0" x2="38" y2="12" stroke="#FBBF24" stroke-width="4.2" stroke-linecap="round"/>
                    <line x1="8" y1="16" x2="18" y2="24" stroke="#FBBF24" stroke-width="4.2" stroke-linecap="round"/>
                    <line x1="68" y1="16" x2="58" y2="24" stroke="#FBBF24" stroke-width="4.2" stroke-linecap="round"/>
                    <path d="M38 18C22 18 11 30 11 45C11 55 19 62 23 70H53C57 62 65 55 65 45C65 30 54 18 38 18Z" fill="url(#{{ $uid }}_bulb)" stroke="#F59E0B" stroke-width="2.4"/>
                    <path d="M29 44c3 4 6-4 9 0s6-4 9 0" stroke="#FFFBEB" stroke-width="2.5" stroke-linecap="round"/>
                    <rect x="26" y="72" width="24" height="6" rx="3" fill="#3B82F6"/>
                    <rect x="29" y="80" width="18" height="5" rx="2.5" fill="#1D4ED8"/>
                </g>
            </g>

            <!-- Floating Bar Chart Card (Right) -->
            <g class="pq-float-slow" filter="url(#{{ $uid }}_cardshadow)">
                <g transform="translate(362 158)">
                    <rect width="106" height="82" rx="16" fill="#FFFFFF" stroke="#BFDBFE" stroke-width="2"/>
                    <rect x="16" y="42" width="14" height="26" rx="5" fill="#38BDF8"/>
                    <rect x="36" y="28" width="14" height="40" rx="5" fill="#3B82F6"/>
                    <rect x="56" y="16" width="14" height="52" rx="5" fill="#2563EB"/>
                    <rect x="76" y="34" width="14" height="34" rx="5" fill="#FBBF24"/>
                </g>
            </g>

            <!-- Floating Node Path Pill (Bottom Right) -->
            <g class="pq-float-delayed" filter="url(#{{ $uid }}_cardshadow)">
                <g transform="translate(342 260)">
                    <rect width="120" height="68" rx="16" fill="#FFFFFF" stroke="#BFDBFE" stroke-width="2"/>
                    <line x1="26" y1="26" x2="60" y2="44" stroke="#93C5FD" stroke-width="3"/>
                    <line x1="60" y1="44" x2="94" y2="24" stroke="#93C5FD" stroke-width="3"/>
                    <circle cx="26" cy="26" r="8" fill="#60A5FA"/>
                    <circle cx="60" cy="44" r="9" fill="#2563EB"/>
                    <circle cx="94" cy="24" r="8" fill="#22C55E"/>
                </g>
            </g>

            <!-- Robot Character (Gentle Breathe) -->
            <g class="pq-robot-breathe">
                <!-- Antennae -->
                <line x1="216" y1="104" x2="196" y2="68" stroke="#1D56D1" stroke-width="5.5" stroke-linecap="round"/>
                <circle cx="194" cy="64" r="10.5" fill="#38BDF8" stroke="#1D56D1" stroke-width="3"/>
                <circle cx="191" cy="60" r="3" fill="#FFFFFF"/>

                <line x1="286" y1="104" x2="306" y2="68" stroke="#1D56D1" stroke-width="5.5" stroke-linecap="round"/>
                <circle cx="308" cy="64" r="10.5" fill="#38BDF8" stroke="#1D56D1" stroke-width="3"/>
                <circle cx="305" cy="60" r="3" fill="#FFFFFF"/>

                <!-- Ears -->
                <rect x="160" y="144" width="18" height="42" rx="9" fill="url(#{{ $uid }}_blue)"/>
                <rect x="324" y="144" width="18" height="42" rx="9" fill="url(#{{ $uid }}_blue)"/>

                <!-- Head -->
                <rect x="174" y="96" width="154" height="114" rx="46" fill="url(#{{ $uid }}_body)" stroke="#93C5FD" stroke-width="3.5"/>
                <path d="M196 108c24-8 86-8 110 0" stroke="#FFFFFF" stroke-width="6" stroke-linecap="round"/>

                <!-- Visor Screen -->
                <rect x="192" y="120" width="118" height="68" rx="28" fill="url(#{{ $uid }}_visor)" stroke="#38BDF8" stroke-width="3"/>
                <path d="M206 130c18-5 66-5 88 0" stroke="#FFFFFF" stroke-opacity="0.18" stroke-width="4" stroke-linecap="round"/>
                <!-- Happy Glowing Eyes & Smile -->
                <path d="M216 152C222 140 234 140 240 152" stroke="#67E8F9" stroke-width="6.5" stroke-linecap="round"/>
                <path d="M262 152C268 140 280 140 286 152" stroke="#67E8F9" stroke-width="6.5" stroke-linecap="round"/>
                <path d="M235 166C242 175 260 175 267 166" stroke="#67E8F9" stroke-width="4.8" stroke-linecap="round"/>

                <!-- Pointing Right Arm -->
                <path d="M312 238C342 224 358 198 360 168" stroke="url(#{{ $uid }}_body)" stroke-width="24" stroke-linecap="round"/>
                <circle cx="360" cy="164" r="14" fill="url(#{{ $uid }}_blue)" stroke="#93C5FD" stroke-width="3"/>
                <line x1="360" y1="150" x2="360" y2="132" stroke="#2563EB" stroke-width="7.5" stroke-linecap="round"/>

                <!-- Torso -->
                <rect x="188" y="214" width="126" height="98" rx="38" fill="url(#{{ $uid }}_body)" stroke="#93C5FD" stroke-width="3.5"/>
                <rect x="212" y="232" width="78" height="48" rx="18" fill="url(#{{ $uid }}_blue)"/>
                <circle cx="251" cy="256" r="15" fill="#FFFFFF" fill-opacity="0.22"/>
                <path d="M242 256c0-6 6-9 11-6l5 6-5 6c-5 3-11 0-11-6z" fill="#67E8F9"/>

                <!-- Feet -->
                <rect x="198" y="308" width="42" height="34" rx="15" fill="url(#{{ $uid }}_blue)" stroke="#1E40AF" stroke-width="2"/>
                <rect x="262" y="308" width="42" height="34" rx="15" fill="url(#{{ $uid }}_blue)" stroke="#1E40AF" stroke-width="2"/>

                <!-- Left Arm + Python Book -->
                <path d="M190 238C166 244 154 262 160 278" stroke="url(#{{ $uid }}_body)" stroke-width="24" stroke-linecap="round"/>
                <g transform="translate(92 224) rotate(-14)" filter="url(#{{ $uid }}_cardshadow)">
                    <rect width="80" height="94" rx="12" fill="#1D4ED8" stroke="#1E3A8A" stroke-width="2.5"/>
                    <rect x="8" y="7" width="65" height="80" rx="8" fill="#3B82F6"/>
                    <rect x="0" y="0" width="13" height="94" rx="5" fill="#1E3A8A"/>
                    <path d="M40 26c-8 0-9 4-9 8v4h12v2H27c-4 0-6 3-6 8s2 8 6 8h4v-5c0-4 3-7 8-7h10c3 0 5-2 5-6v-6c0-4-4-6-14-6z" fill="#93C5FD"/>
                    <path d="M44 64c8 0 9-4 9-8v-4H41v-2h16c4 0 6-3 6-8s-2-8-6-8h-4v5c0 4-3 7-8 7H35c-3 0-5 2-5 6v6c0 4 4 6 14 6z" fill="#FBBF24"/>
                    <circle cx="35" cy="32" r="2.2" fill="#FFFFFF"/>
                    <circle cx="49" cy="58" r="2.2" fill="#FFFFFF"/>
                </g>
            </g>
        </svg>
        @break

    {{-- ==================== FEATURE DUOTONE GLOSSY ICONS ==================== --}}
    @case('feature-book')
        <svg width="56" height="56" viewBox="0 0 56 56" fill="none" aria-hidden="true">
            <rect width="56" height="56" rx="18" fill="url(#{{ $uid }}_fb)"/>
            <defs>
                <linearGradient id="{{ $uid }}_fb" x1="0" y1="0" x2="56" y2="56" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#EFF6FF"/><stop offset="100%" stop-color="#DBEAFE"/>
                </linearGradient>
            </defs>
            <rect x="1.5" y="1.5" width="53" height="53" rx="16.5" stroke="#BFDBFE" stroke-width="1.5"/>
            <path d="M14 18c4.5-2.2 10-1.2 14 2 4-3.2 9.5-4.2 14-2v21c-4.5-2.2-10-1.2-14 2-4-3.2-9.5-4.2-14-2V18z" fill="#2563EB"/>
            <path d="M28 20c4-3.2 9.5-4.2 14-2v21c-4.5-2.2-10-1.2-14 2V20z" fill="#60A5FA"/>
            <path d="M28 20v21" stroke="#FFFFFF" stroke-width="2"/>
        </svg>
        @break

    @case('feature-play')
        <svg width="56" height="56" viewBox="0 0 56 56" fill="none" aria-hidden="true">
            <rect width="56" height="56" rx="18" fill="url(#{{ $uid }}_fp)"/>
            <defs>
                <linearGradient id="{{ $uid }}_fp" x1="0" y1="0" x2="56" y2="56" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#F0FDF4"/><stop offset="100%" stop-color="#DCFCE7"/>
                </linearGradient>
            </defs>
            <rect x="1.5" y="1.5" width="53" height="53" rx="16.5" stroke="#BBF7D0" stroke-width="1.5"/>
            <circle cx="28" cy="28" r="15" fill="#16A34A"/>
            <circle cx="28" cy="26" r="13" fill="#22C55E"/>
            <polygon points="24,20 36,27 24,34" fill="#FFFFFF"/>
        </svg>
        @break

    @case('feature-code')
        <svg width="56" height="56" viewBox="0 0 56 56" fill="none" aria-hidden="true">
            <rect width="56" height="56" rx="18" fill="url(#{{ $uid }}_fc)"/>
            <defs>
                <linearGradient id="{{ $uid }}_fc" x1="0" y1="0" x2="56" y2="56" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FFFBEB"/><stop offset="100%" stop-color="#FEF3C7"/>
                </linearGradient>
            </defs>
            <rect x="1.5" y="1.5" width="53" height="53" rx="16.5" stroke="#FDE68A" stroke-width="1.5"/>
            <path d="M22 20l-8 8 8 8M34 20l8 8-8 8M30.5 17l-5 22" stroke="#EA580C" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @break

    @case('feature-gamepad')
        <svg width="56" height="56" viewBox="0 0 56 56" fill="none" aria-hidden="true">
            <rect width="56" height="56" rx="18" fill="url(#{{ $uid }}_fg)"/>
            <defs>
                <linearGradient id="{{ $uid }}_fg" x1="0" y1="0" x2="56" y2="56" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#F5F3FF"/><stop offset="100%" stop-color="#EDE9FE"/>
                </linearGradient>
            </defs>
            <rect x="1.5" y="1.5" width="53" height="53" rx="16.5" stroke="#DDD6FE" stroke-width="1.5"/>
            <rect x="12" y="19" width="32" height="19" rx="9.5" fill="#7C3AED"/>
            <path d="M20 25v7M16.5 28.5h7" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
            <circle cx="34" cy="26.5" r="2.2" fill="#FDE047"/>
            <circle cx="38.5" cy="30.5" r="2.2" fill="#67E8F9"/>
        </svg>
        @break

    {{-- ==================== ALGORITHM INTERACTIVE PREVIEWS ==================== --}}
    @case('algo-sorting')
        <svg class="pq-algo-svg-sort" viewBox="0 0 220 118" width="100%" height="104" fill="none" aria-hidden="true">
            <rect class="pq-sbar pq-sbar-1" x="28" y="46" width="30" height="56" rx="8" fill="#38BDF8"/>
            <rect class="pq-sbar pq-sbar-2" x="70" y="26" width="30" height="76" rx="8" fill="#3B82F6"/>
            <rect class="pq-sbar pq-sbar-3" x="112" y="12" width="30" height="90" rx="8" fill="#FBBF24"/>
            <rect class="pq-sbar pq-sbar-4" x="154" y="34" width="30" height="68" rx="8" fill="#F97316"/>
            <path d="M43 32c10-12 32-12 42 0" stroke="#2563EB" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="4 3"/>
        </svg>
        @break

    @case('algo-searching')
        <svg class="pq-algo-svg-search" viewBox="0 0 220 118" width="100%" height="104" fill="none" aria-hidden="true">
            <line x1="42" y1="60" x2="94" y2="28" stroke="#60A5FA" stroke-width="3"/>
            <line x1="42" y1="60" x2="94" y2="90" stroke="#60A5FA" stroke-width="3"/>
            <line x1="94" y1="28" x2="152" y2="58" stroke="#60A5FA" stroke-width="3"/>
            <line x1="94" y1="90" x2="152" y2="58" stroke="#60A5FA" stroke-width="3"/>
            <line x1="152" y1="58" x2="188" y2="30" stroke="#38BDF8" stroke-width="3"/>
            <circle cx="42" cy="60" r="10" fill="#3B82F6"/>
            <circle cx="94" cy="28" r="10" fill="#60A5FA"/>
            <circle cx="94" cy="90" r="10" fill="#93C5FD"/>
            <circle class="pq-search-pulse" cx="152" cy="58" r="14" fill="#2563EB" stroke="#BAE6FD" stroke-width="4.5"/>
            <circle cx="188" cy="30" r="9" fill="#22C55E"/>
        </svg>
        @break

    @case('algo-tree')
        <svg class="pq-algo-svg-tree" viewBox="0 0 220 118" width="100%" height="104" fill="none" aria-hidden="true">
            <line x1="110" y1="22" x2="64" y2="58" stroke="#6366F1" stroke-width="3"/>
            <line x1="110" y1="22" x2="156" y2="58" stroke="#6366F1" stroke-width="3"/>
            <line x1="64" y1="58" x2="40" y2="94" stroke="#818CF8" stroke-width="2.5"/>
            <line x1="64" y1="58" x2="88" y2="94" stroke="#818CF8" stroke-width="2.5"/>
            <line x1="156" y1="58" x2="132" y2="94" stroke="#818CF8" stroke-width="2.5"/>
            <line x1="156" y1="58" x2="180" y2="94" stroke="#818CF8" stroke-width="2.5"/>
            <circle cx="110" cy="22" r="12" fill="#4F46E5" stroke="#C7D2FE" stroke-width="3"/>
            <circle cx="64" cy="58" r="10" fill="#3B82F6"/>
            <circle cx="156" cy="58" r="10" fill="#3B82F6"/>
            <circle cx="40" cy="94" r="8" fill="#60A5FA"/>
            <circle cx="88" cy="94" r="8" fill="#60A5FA"/>
            <circle cx="132" cy="94" r="8" fill="#60A5FA"/>
            <circle cx="180" cy="94" r="8" fill="#38BDF8"/>
        </svg>
        @break

    {{-- ==================== GAMIFICATION & COMMUNITY ==================== --}}
    @case('gamification-robot')
        <svg class="pq-robot-breathe" viewBox="0 0 265 225" width="235" height="200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <ellipse cx="132" cy="200" rx="108" ry="14" fill="#93C5FD" fill-opacity="0.45"/>
            <rect x="24" y="160" width="22" height="24" rx="6" fill="#2563EB"/>
            <path d="M35 160c-7-14-15-22-17-32 10 2 16 12 17 32z" fill="#22C55E"/>
            <path d="M35 160c7-16 15-24 19-34-10 2-16 12-19 34z" fill="#16A34A"/>

            <g class="pq-float-slow">
                <g transform="translate(166 22) rotate(14)">
                    <rect width="56" height="36" rx="15" fill="#2563EB" stroke="#1D4ED8" stroke-width="2.5"/>
                    <line x1="16" y1="13" x2="16" y2="23" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                    <line x1="11" y1="18" x2="21" y2="18" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="39" cy="14" r="2.8" fill="#FBBF24"/>
                    <circle cx="45" cy="21" r="2.8" fill="#4ADE80"/>
                </g>
            </g>

            <g class="pq-float-delayed" transform="translate(182 108)">
                <path d="M12 10h36v20c0 12-8 20-18 20s-18-8-18-20V10z" fill="#FBBF24" stroke="#D97706" stroke-width="2.5"/>
                <path d="M12 16H4c0 10 4 16 10 16M48 16h8c0 10-4 16-10 16" stroke="#F59E0B" stroke-width="3" fill="none"/>
                <rect x="26" y="50" width="8" height="14" fill="#D97706"/>
                <rect x="16" y="64" width="28" height="8" rx="4" fill="#B45309"/>
            </g>

            <line x1="96" y1="54" x2="86" y2="34" stroke="#1D5BD6" stroke-width="4.5" stroke-linecap="round"/>
            <circle cx="85" cy="31" r="6.5" fill="#38BDF8" stroke="#1D5BD6" stroke-width="2.2"/>
            <line x1="140" y1="54" x2="150" y2="34" stroke="#1D5BD6" stroke-width="4.5" stroke-linecap="round"/>
            <circle cx="151" cy="31" r="6.5" fill="#38BDF8" stroke="#1D5BD6" stroke-width="2.2"/>

            <rect x="64" y="48" width="108" height="78" rx="32" fill="#FFFFFF" stroke="#93C5FD" stroke-width="3.5"/>
            <rect x="78" y="65" width="80" height="44" rx="18" fill="#0B1B3E" stroke="#38BDF8" stroke-width="2.5"/>
            <path d="M95 85c3-7 11-7 14 0M127 85c3-7 11-7 14 0" stroke="#67E8F9" stroke-width="4.5" stroke-linecap="round"/>
            <path d="M109 96c4 5 14 5 18 0" stroke="#67E8F9" stroke-width="3.5" stroke-linecap="round"/>

            <rect x="74" y="128" width="88" height="58" rx="25" fill="#EFF6FF" stroke="#93C5FD" stroke-width="3.5"/>
            <rect x="84" y="144" width="68" height="34" rx="15" fill="#2563EB" stroke="#1E40AF" stroke-width="2.5"/>
            <circle cx="102" cy="161" r="5" fill="#93C5FD"/>
            <circle cx="132" cy="157" r="3" fill="#FBBF24"/>
            <circle cx="139" cy="164" r="3" fill="#4ADE80"/>
        </svg>
        @break

    @case('community-trio')
        <svg viewBox="0 0 290 206" width="272" height="194" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect x="8" y="8" width="274" height="190" rx="24" fill="#EAF4FF" stroke="#CBE0FA" stroke-width="2"/>
            <g class="pq-float-slow">
                <rect x="38" y="22" width="58" height="30" rx="11" fill="#2563EB"/>
                <line x1="49" y1="33" x2="84" y2="33" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round"/>
                <line x1="49" y1="41" x2="72" y2="41" stroke="#BFDBFE" stroke-width="3" stroke-linecap="round"/>
            </g>
            <g class="pq-float-delayed">
                <rect x="116" y="16" width="60" height="32" rx="11" fill="#FFFFFF" stroke="#93C5FD" stroke-width="2"/>
                <line x1="127" y1="28" x2="164" y2="28" stroke="#2563EB" stroke-width="3" stroke-linecap="round"/>
                <line x1="127" y1="36" x2="152" y2="36" stroke="#93C5FD" stroke-width="3" stroke-linecap="round"/>
            </g>
            <g class="pq-float-slow">
                <rect x="192" y="26" width="54" height="28" rx="11" fill="#38BDF8"/>
                <circle cx="209" cy="40" r="3" fill="#FFFFFF"/><circle cx="219" cy="40" r="3" fill="#FFFFFF"/><circle cx="229" cy="40" r="3" fill="#FFFFFF"/>
            </g>
            <path d="M42 192c4-34 20-46 40-46s36 12 40 46H42z" fill="#2563EB"/>
            <circle cx="82" cy="116" r="24" fill="#FDE68A"/>
            <path d="M58 112c0-20 14-28 26-28 14 0 23 10 22 28-8-12-32-13-48 0z" fill="#1E293B"/>
            <circle cx="74" cy="116" r="2.5" fill="#1E293B"/><circle cx="90" cy="116" r="2.5" fill="#1E293B"/>
            <path d="M75 126c4 4 10 4 14 0" stroke="#B45309" stroke-width="2.5" stroke-linecap="round"/>

            <path d="M168 192c4-34 20-46 40-46s36 12 40 46h-80z" fill="#0EA5E9"/>
            <circle cx="208" cy="116" r="24" fill="#FED7AA"/>
            <path d="M184 112c0-20 12-28 24-28 14 0 24 10 24 28-10-12-34-13-48 0z" fill="#1E293B"/>
            <circle cx="199" cy="116" r="6" stroke="#1E293B" stroke-width="2" fill="#FFFFFF" fill-opacity="0.35"/>
            <circle cx="217" cy="116" r="6" stroke="#1E293B" stroke-width="2" fill="#FFFFFF" fill-opacity="0.35"/>
            <line x1="205" y1="116" x2="211" y2="116" stroke="#1E293B" stroke-width="2"/>
            <path d="M202 127c4 3 8 3 12 0" stroke="#9A3412" stroke-width="2.5" stroke-linecap="round"/>

            <path d="M114 110c0-26 16-34 31-34s31 8 31 34v40h-62v-40z" fill="#451A03"/>
            <path d="M104 192c5-34 20-44 41-44s36 10 41 44h-82z" fill="#F59E0B"/>
            <circle cx="145" cy="114" r="24" fill="#FDE68A"/>
            <path d="M121 108c6-18 42-18 48 0-12-10-36-10-48 0z" fill="#451A03"/>
            <circle cx="137" cy="114" r="2.5" fill="#1E293B"/><circle cx="153" cy="114" r="2.5" fill="#1E293B"/>
            <path d="M138 124c4 5 10 5 14 0" stroke="#B45309" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
        @break

    {{-- ==================== GAME TILES & ACHIEVEMENT ICONS ==================== --}}
    @case('game-trophy')
        <svg width="42" height="42" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <rect width="44" height="44" rx="13" fill="#FEF3C7"/>
            <path d="M13 11h18v10c0 5.5-4 9-9 9s-9-3.5-9-9V11z" fill="#F59E0B"/>
            <rect x="19.5" y="30" width="5" height="5" fill="#D97706"/>
            <rect x="15" y="34.5" width="14" height="3.5" rx="1.75" fill="#B45309"/>
        </svg>
        @break

    @case('game-maze')
        <svg width="42" height="42" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <rect width="44" height="44" rx="13" fill="#DBEAFE"/>
            <rect x="9" y="9" width="26" height="26" rx="6" stroke="#2563EB" stroke-width="2.8"/>
            <path d="M17 9v14h10v-7M17 29h12v6" stroke="#2563EB" stroke-width="2.8" stroke-linecap="round"/>
        </svg>
        @break

    @case('game-tree')
        <svg width="42" height="42" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <rect width="44" height="44" rx="13" fill="#DCFCE7"/>
            <rect x="20" y="25" width="4" height="11" rx="2" fill="#92400E"/>
            <circle cx="22" cy="18" r="9.5" fill="#22C55E"/>
            <circle cx="15" cy="21" r="5.5" fill="#4ADE80"/>
            <circle cx="29" cy="21" r="5.5" fill="#4ADE80"/>
        </svg>
        @break

    @case('game-detective')
        <svg width="42" height="42" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <rect width="44" height="44" rx="13" fill="#E0F2FE"/>
            <circle cx="19" cy="19" r="8.5" fill="#FFFFFF" stroke="#1D4ED8" stroke-width="3"/>
            <line x1="25" y1="25" x2="34" y2="34" stroke="#1E40AF" stroke-width="4" stroke-linecap="round"/>
        </svg>
        @break

    @case('game-min')
        <svg width="42" height="42" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <rect width="44" height="44" rx="13" fill="#FEF9C3"/>
            <path d="M22 8l4 8.2 9 1.3-6.5 6.3 1.5 9-8-4.2-8 4.2 1.5-9L9 17.5l9-1.3L22 8z" fill="#F59E0B"/>
        </svg>
        @break

    @case('game-merge')
        <svg width="42" height="42" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <rect width="44" height="44" rx="13" fill="#EDE9FE"/>
            <rect x="10" y="10" width="10" height="10" rx="3" fill="#3B82F6"/>
            <rect x="24" y="10" width="10" height="10" rx="3" fill="#10B981"/>
            <rect x="10" y="24" width="10" height="10" rx="3" fill="#F59E0B"/>
            <rect x="24" y="24" width="10" height="10" rx="3" fill="#8B5CF6"/>
        </svg>
        @break

    @case('ach-users')
        <svg width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true">
            <circle cx="18" cy="18" r="18" fill="#DBEAFE"/>
            <path d="M12 12h12v6c0 3.5-2.6 6-6 6s-6-2.5-6-6v-6z" fill="#F59E0B"/>
            <rect x="16" y="24" width="4" height="4" fill="#D97706"/>
            <rect x="13" y="27.5" width="10" height="2.5" rx="1.25" fill="#B45309"/>
        </svg>
        @break

    @case('ach-star')
        <svg width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true">
            <circle cx="18" cy="18" r="18" fill="#FEF3C7"/>
            <path d="M18 7l3.2 6.6 7.3 1.1-5.2 5.1 1.2 7.2L18 23.6 11.5 27l1.2-7.2-5.2-5.1 7.3-1.1L18 7z" fill="#F59E0B"/>
        </svg>
        @break

    @case('ach-xp')
        <svg width="36" height="36" viewBox="0 0 36 36" fill="none" aria-hidden="true">
            <circle cx="18" cy="18" r="18" fill="#E0F2FE"/>
            <rect x="9" y="19" width="4.5" height="8" rx="2" fill="#38BDF8"/>
            <rect x="15.8" y="14" width="4.5" height="13" rx="2" fill="#3B82F6"/>
            <rect x="22.5" y="9" width="4.5" height="18" rx="2" fill="#2563EB"/>
        </svg>
        @break

    @default
        {{-- Distinct Detailed Avatars for the 4 Team Members --}}
        @php
            $bg = match($art) {
                'team-1' => '#DBEAFE',
                'team-2' => '#E0F2FE',
                'team-3' => '#FEF3C7',
                default => '#DCFCE7',
            };
            $shirt = match($art) {
                'team-1' => '#2563EB',
                'team-2' => '#0284C7',
                'team-3' => '#D97706',
                default => '#059669',
            };
        @endphp
        <svg width="86" height="86" viewBox="0 0 88 88" fill="none" aria-hidden="true">
            <circle cx="44" cy="44" r="41" fill="{{ $bg }}" stroke="#FFFFFF" stroke-width="4"/>
            <path d="M18 78c4-18 13-25 26-25s22 7 26 25H18z" fill="{{ $shirt }}"/>
            <path d="M36 53l8 8 8-8" fill="#FFFFFF" fill-opacity="0.9"/>
            <circle cx="44" cy="35" r="16" fill="#FDE68A"/>
            @if ($art === 'team-1')
                <path d="M28 33c0-13 8-19 16-19s16 6 16 19c-5-7-27-7-32 0z" fill="#1E293B"/>
            @elseif ($art === 'team-2')
                <path d="M27 32c2-12 10-18 17-18 9 0 16 7 17 18-6-8-26-8-34 0z" fill="#0F172A"/>
                <circle cx="38" cy="36" r="4.8" stroke="#1E293B" stroke-width="1.8" fill="#FFFFFF" fill-opacity="0.25"/>
                <circle cx="50" cy="36" r="4.8" stroke="#1E293B" stroke-width="1.8" fill="#FFFFFF" fill-opacity="0.25"/>
                <line x1="42.8" y1="36" x2="45.2" y2="36" stroke="#1E293B" stroke-width="1.8"/>
            @elseif ($art === 'team-3')
                <path d="M28 31c1-11 9-17 16-17s15 6 16 17c-8-6-24-6-32 0z" fill="#334155"/>
            @else
                <path d="M28 33c0-13 7-19 16-19s16 6 16 19c-7-8-25-8-32 0z" fill="#1E293B"/>
            @endif
            @if ($art !== 'team-2')
                <circle cx="38" cy="36" r="2.2" fill="#1E293B"/>
                <circle cx="50" cy="36" r="2.2" fill="#1E293B"/>
            @endif
            <path d="M38 43c3.5 3.5 8.5 3.5 12 0" stroke="#B45309" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
@endswitch
