{{-- Dua sisi kartu loyalty (dipakai dua kali: kartu kecil di halaman & kartu besar di jendela detail). Semua ukuran memakai cqw supaya skalanya otomatis. --}}
<div class="lc-face lc-front">
    <img class="lc-watermark" src="{{ asset('images/Red Logo.png') }}" alt="" aria-hidden="true">
    <div class="lc-front-body">
        <div class="lc-title">LOYALTY CARD</div>
        <div class="lc-enjoy">{!! __('messages.loyalty_card_enjoy') !!}</div>
        <div class="lc-fields">
            <div class="lc-field"><span>{{ __('messages.loyalty_name') }}</span><i></i></div>
            <div class="lc-field"><span>{{ __('messages.loyalty_phone') }}</span><i></i></div>
        </div>
        <div class="lc-find">{{ __('messages.loyalty_find_us') }} - <b>{{ '@tabletales.kdr' }}</b></div>
    </div>
</div>
<div class="lc-face lc-back">
    <svg viewBox="0 0 640 400" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" font-family="Poppins, Arial, sans-serif">
<rect width="640" height="400" fill="#7A0F1F"/>
<path d="M 36 372 L 36 310 C 36 230 90 176 170 156 C 250 136 270 66 350 74 C 430 82 424 172 362 204 C 300 236 204 254 204 304 C 204 354 284 372 344 342 C 404 312 436 234 504 234 C 566 234 604 190 612 120 L 612 60" fill="none" stroke="#FDF8F0" stroke-width="62"/>
<path d="M 36 372 L 36 310 C 36 230 90 176 170 156 C 250 136 270 66 350 74 C 430 82 424 172 362 204 C 300 236 204 254 204 304 C 204 354 284 372 344 342 C 404 312 436 234 504 234 C 566 234 604 190 612 120 L 612 60" fill="none" stroke="#7A0F1F" stroke-width="62" stroke-dasharray="3 61" stroke-dashoffset="-20"/>
<text transform="translate(36.0 306.1) rotate(-90)" text-anchor="middle" font-size="15" font-weight="800" fill="#7A0F1F" letter-spacing="1.5">START</text>
<text transform="translate(178.8 158.5) rotate(-17.3)" text-anchor="middle" font-size="13" font-weight="800" fill="#7A0F1F" letter-spacing="1">{{ __('messages.loyalty_lets_go') }}</text>
<text transform="translate(612.0 100.6) rotate(90)" text-anchor="middle" font-size="14" font-weight="800" fill="#7A0F1F" letter-spacing="1.5">FINISH</text>
<g transform="translate(318.0 75.2) rotate(-10.8)" fill="none" stroke="#D9C5B6" stroke-width="3" stroke-linecap="round"><ellipse cx="-8" cy="-7" rx="5" ry="7" fill="#D9C5B6" stroke="none"/><path d="M-8 0 V16"/><path d="M8 -14 V16 M3 -14 V-4 M13 -14 V-4 M3 -4 Q8 1 13 -4"/></g>
<text transform="translate(308.6 26.1) rotate(-10.8)" text-anchor="middle" font-size="11.5" fill="#FDF8F0">{{ __('messages.loyalty_disc') }}</text>
<text transform="translate(306 296) rotate(-9)" text-anchor="middle" font-size="11.5" font-weight="600" fill="#FDF8F0">{{ __('messages.loyalty_almost') }}</text>
<g transform="translate(518.5 233.1) rotate(-14.9)" fill="#D9C5B6"><rect x="-17" y="-14" width="22" height="22" rx="4"/><rect x="0" y="-4" width="22" height="22" rx="4" fill="#CDB8A8"/><g fill="#FDF8F0"><circle cx="-11" cy="-8" r="1.8"/><circle cx="-6" cy="-3" r="1.8"/><circle cx="-1" cy="2" r="1.8" transform="translate(0 -6)"/><circle cx="6" cy="2" r="1.8"/><circle cx="16" cy="12" r="1.8"/><circle cx="11" cy="7" r="1.8"/></g></g>
<text transform="translate(512.8 185.5) rotate(-6.9)" text-anchor="middle" font-size="12" font-weight="700" fill="#FDF8F0" letter-spacing="1">HOORAAYY!</text>
<polygon points="86.0,225.5 90.3,234.7 100.3,235.9 92.9,242.7 94.8,252.7 86.0,247.7 77.2,252.7 79.2,242.7 71.8,235.9 81.8,234.7" fill="#7A0F1F" stroke="#FDF8F0" stroke-width="2.5" stroke-linejoin="round"/><text x="86.0" y="245.5" text-anchor="middle" font-size="15" font-weight="700" fill="#FDF8F0">1</text>
<polygon points="375.3,100.5 379.5,109.6 389.6,110.8 382.1,117.7 384.1,127.6 375.3,122.7 366.5,127.6 368.5,117.7 361.0,110.8 371.1,109.6" fill="#7A0F1F" stroke="#FDF8F0" stroke-width="2.5" stroke-linejoin="round"/><text x="375.3" y="120.5" text-anchor="middle" font-size="15" font-weight="700" fill="#FDF8F0">5</text>
<polygon points="619.3,179.3 623.8,189.1 634.5,190.4 626.6,197.7 628.7,208.3 619.3,203.0 609.9,208.3 612.0,197.7 604.0,190.4 614.7,189.1" fill="#7A0F1F" stroke="#FDF8F0" stroke-width="2.5" stroke-linejoin="round"/><text x="619.3" y="200.3" text-anchor="middle" font-size="15" font-weight="700" fill="#FDF8F0">10</text>


<image href="{{ asset('images/Cream Logo.png') }}" x="86" y="14" width="74" height="74" preserveAspectRatio="xMidYMid meet"/>
@php [$lcWord1, $lcWord2] = array_pad(explode(' ', __('messages.loyalty_collect'), 2), 2, ''); @endphp
<text font-size="13" font-weight="700" fill="#FDF8F0"><tspan x="80" y="330">{{ $lcWord1 }}</tspan><tspan x="80" y="345">{{ $lcWord2 }}</tspan></text>
<text x="80" y="361" font-size="8.5" fill="#FDF8F0" opacity=".85">{{ __('messages.loyalty_collect_sub') }}</text>
    </svg>
</div>