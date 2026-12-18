<template>
  <div class="pointer-events-none relative w-full h-[76px] overflow-hidden shrink-0">
    <!-- Subtle warm gold horizon glow -->
    <div
      class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#C89B3C]/22 via-[#8A6721]/10 to-transparent"
    ></div>

    <!-- Flowing Jordanian Flag Ribbon with 7-pointed star -->
    <svg
      class="absolute inset-0 w-full h-full"
      viewBox="0 0 400 76"
      preserveAspectRatio="none"
      fill="none"
      aria-hidden="true"
    >
      <defs>
        <linearGradient id="goldRibbon" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0%" stop-color="#D4AF37" stop-opacity="0.15" />
          <stop offset="45%" stop-color="#F5DA93" stop-opacity="0.85" />
          <stop offset="100%" stop-color="#C89B3C" stop-opacity="0.5" />
        </linearGradient>
      </defs>

      <!-- Subtle architectural skyline silhouettes on the left -->
      <path
        d="M8 76V52H24V46H42V54H64V42H82V50H104V56H126V76H8Z"
        fill="#D4AF37"
        fill-opacity="0.14"
      />
      <rect x="16" y="56" width="4" height="10" fill="#090807" fill-opacity="0.55" />
      <rect x="30" y="50" width="4" height="14" fill="#090807" fill-opacity="0.55" />
      <rect x="70" y="47" width="5" height="16" fill="#090807" fill-opacity="0.55" />

      <!-- Flowing Jordanian Flag Ribbon across the bottom -->
      <!-- Black band (top) with subtle gold top edge so it reads against dark background -->
      <path
        d="M0 64 C115 62 240 42 400 12 L400 31 C250 56 125 70 0 70 Z"
        fill="#141312"
      />
      <!-- White band (middle) -->
      <path
        d="M0 70 C125 70 250 56 400 31 L400 52 C258 69 132 75 0 74 Z"
        fill="#F5F2EB"
        fill-opacity="0.95"
      />
      <!-- Green band (bottom) -->
      <path
        d="M0 74 C132 75 258 69 400 52 L400 76 L0 76 Z"
        fill="#007A3D"
      />

      <!-- Golden light swoosh tracing the top edge of the ribbon -->
      <path
        d="M0 64 C115 62 240 42 400 12"
        stroke="url(#goldRibbon)"
        stroke-width="2"
        fill="none"
      />

      <!-- Red chevron triangle on the right -->
      <path d="M400 12 L292 48 L400 76 Z" fill="#CE1126" />

      <!-- Crisp 7-pointed Jordanian white star inside the red triangle -->
      <polygon
        points="366,35 368.1,40.4 373.8,39.2 369.9,43.6 373.4,48.2 367.7,46.7 366,52.2 364.3,46.7 358.6,48.2 362.1,43.6 358.2,39.2 363.9,40.4"
        fill="#FFFFFF"
      />
    </svg>
  </div>
</template>

<script setup>
</script>
