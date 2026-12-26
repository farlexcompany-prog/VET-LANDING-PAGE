<?php
declare(strict_types=1);

/**
 * Renders the exact Farlex Animal Health inline SVG wordmark.
 */
function render_farlex_logo(string $variant = 'header'): string
{
    if ($variant === 'footer') {
        return <<<'SVG'
<div class="bg-white rounded-xl px-3.5 py-2 inline-flex items-center">
    <svg class="h-7 w-auto" viewBox="0 0 380 95" xmlns="http://www.w3.org/2000/svg" aria-label="Farlex Animal Health Logo">
        <text x="8" y="58" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="60" letter-spacing="2" fill="#064e3b">FARLEX</text>
        <path d="M68 56 Q95 28 128 36 Q102 39 80 57 Z" fill="#d4af37"/>
        <text x="14" y="84" font-family="'Inter', sans-serif" font-weight="700" font-size="18.5" letter-spacing="8.5" fill="#064e3b">ANIMAL HEALTH</text>
    </svg>
</div>
SVG;
    }

    return <<<'SVG'
<svg class="h-11 sm:h-12 w-auto" viewBox="0 0 380 95" xmlns="http://www.w3.org/2000/svg" aria-label="Farlex Animal Health Logo">
    <defs>
        <linearGradient id="farlexGreen" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#056b4c"/>
            <stop offset="100%" stop-color="#023d2b"/>
        </linearGradient>
        <linearGradient id="farlexGold" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#b8860b"/>
            <stop offset="50%" stop-color="#e5c158"/>
            <stop offset="100%" stop-color="#d4af37"/>
        </linearGradient>
    </defs>
    <!-- Wordmark -->
    <text x="8" y="58" font-family="'Plus Jakarta Sans', sans-serif" font-weight="800" font-size="60" letter-spacing="2" fill="url(#farlexGreen)">FARLEX</text>
    <!-- Golden Swoosh Accent across A -->
    <path d="M68 56 Q95 28 128 36 Q102 39 80 57 Z" fill="url(#farlexGold)"/>
    <!-- Tagline -->
    <text x="14" y="84" font-family="'Inter', sans-serif" font-weight="700" font-size="18.5" letter-spacing="8.5" fill="#034e37">ANIMAL HEALTH</text>
</svg>
SVG;
}
