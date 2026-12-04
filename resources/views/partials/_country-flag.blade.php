@php
    $countryName = trim((string) ($country ?? ''));
    $key = strtolower($countryName);

    $isoCodes = [
        'italy' => 'it',
        'uk' => 'gb',
        'united kingdom' => 'gb',
        'great britain' => 'gb',
        'australia' => 'au',
        'korea' => 'kr',
        'south korea' => 'kr',
        'sri lanka' => 'lk',
        'usa' => 'us',
        'united states' => 'us',
        'japan' => 'jp',
        'india' => 'in',
        'germany' => 'de',
        'france' => 'fr',
        'spain' => 'es',
        'switzerland' => 'ch',
        'thailand' => 'th',
        'malaysia' => 'my',
        'singapore' => 'sg',
        'uae' => 'ae',
        'canada' => 'ca',
        'new zealand' => 'nz',
        'china' => 'cn',
        'indonesia' => 'id',
        'vietnam' => 'vn',
        'netherlands' => 'nl',
        'belgium' => 'be',
        'turkey' => 'tr',
    ];

    $iso = $isoCodes[$key] ?? null;
    $sizeClass = $size ?? 'w-3.5 h-2.5';
@endphp

@if ($key === 'italy')
    <span class="{{ $sizeClass }} rounded-[2px] overflow-hidden flex border border-gray-200 dark:border-white/20 shrink-0">
        <span class="flex-1" style="background:#009246;"></span>
        <span class="flex-1 bg-white"></span>
        <span class="flex-1" style="background:#C8102E;"></span>
    </span>
@elseif (in_array($key, ['uk', 'united kingdom', 'great britain'], true))
    <svg class="{{ $sizeClass }} rounded-[2px] border border-gray-200 dark:border-white/20 shrink-0" viewBox="0 0 60 30">
        <rect width="60" height="30" fill="#012169" />
        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6" />
        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="2" />
        <path d="M30,0 V30 M0,15 H60" stroke="#fff" stroke-width="10" />
        <path d="M30,0 V30 M0,15 H60" stroke="#C8102E" stroke-width="6" />
    </svg>
@elseif ($key === 'australia')
    <svg class="{{ $sizeClass }} rounded-[2px] border border-gray-200 dark:border-white/20 shrink-0" viewBox="0 0 60 30">
        <rect width="60" height="30" fill="#00008B" />
        <path d="M0,0 L30,15 M30,0 L0,15" stroke="#fff" stroke-width="3.2" />
        <path d="M0,0 L30,15 M30,0 L0,15" stroke="#FF0000" stroke-width="1.2" />
        <path d="M15,0 V15 M0,7.5 H30" stroke="#fff" stroke-width="5" />
        <path d="M15,0 V15 M0,7.5 H30" stroke="#FF0000" stroke-width="3" />
        <circle cx="15" cy="22" r="2.3" fill="#fff" />
        <circle cx="45" cy="7" r="1.4" fill="#fff" />
        <circle cx="51" cy="13" r="1.4" fill="#fff" />
        <circle cx="40" cy="14" r="1.4" fill="#fff" />
        <circle cx="45" cy="23" r="1.6" fill="#fff" />
        <circle cx="48" cy="17" r="1" fill="#fff" />
    </svg>
@elseif (in_array($key, ['korea', 'south korea'], true))
    <svg class="{{ $sizeClass }} rounded-[2px] border border-gray-200 dark:border-white/20 shrink-0" viewBox="0 0 60 40">
        <rect width="60" height="40" fill="#fff" />
        <circle cx="30" cy="20" r="8" fill="#CD2E3A" />
        <path d="M22,20 A4,4 0 0,0 30,20 A4,4 0 0,1 38,20 A8,8 0 0,1 22,20 Z" fill="#0047A0" />
        <g stroke="#000" stroke-width="1.8">
            <line x1="11" y1="9" x2="17" y2="5" />
            <line x1="12.5" y1="11.5" x2="18.5" y2="7.5" />
            <line x1="14" y1="14" x2="20" y2="10" />
            <line x1="43" y1="5" x2="49" y2="9" />
            <line x1="41.5" y1="7.5" x2="47.5" y2="11.5" />
            <line x1="40" y1="10" x2="46" y2="14" />
            <line x1="11" y1="31" x2="17" y2="35" />
            <line x1="12.5" y1="28.5" x2="18.5" y2="32.5" />
            <line x1="14" y1="26" x2="20" y2="30" />
            <line x1="43" y1="35" x2="49" y2="31" />
            <line x1="41.5" y1="32.5" x2="47.5" y2="28.5" />
            <line x1="40" y1="30" x2="46" y2="26" />
        </g>
    </svg>
@elseif ($key === 'sri lanka')
    <svg class="{{ $sizeClass }} rounded-[2px] border border-gray-200 dark:border-white/20 shrink-0" viewBox="0 0 60 30">
        <rect width="60" height="30" fill="#FFBE29" />
        <rect x="2" y="2" width="8" height="26" fill="#00534E" />
        <rect x="10" y="2" width="8" height="26" fill="#EB7400" />
        <rect x="20" y="2" width="38" height="26" fill="#8D153A" />
        <circle cx="39" cy="15" r="6.5" fill="#FFBE29" />
        <circle cx="39" cy="15" r="4" fill="#8D153A" />
    </svg>
@elseif ($iso)
    <img src="https://flagcdn.com/w40/{{ $iso }}.png" alt="{{ $countryName }} flag"
        class="{{ $sizeClass }} rounded-[2px] object-cover border border-gray-200 dark:border-white/20 shrink-0"
        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');" />
    <svg class="hidden {{ $sizeClass }} text-gray-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m-8.485 6h16.97M3.515 15h16.97" />
    </svg>
@else
    <svg class="{{ $sizeClass }} text-gray-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m-8.485 6h16.97M3.515 15h16.97" />
    </svg>
@endif
