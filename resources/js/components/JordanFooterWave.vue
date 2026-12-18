<template>
  <div class="pointer-events-none relative w-full h-16 overflow-hidden shrink-0">
    <!-- Subtle warm gold horizon glow -->
    <div
      class="absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#C89B3C]/22 via-[#8A6721]/10 to-transparent"
    ></div>

    <!-- Flowing Jordanian Flag Ribbon sweeping from bottom-right -->
    <svg
      class="absolute inset-0 w-full h-full"
      viewBox="0 0 400 72"
      preserveAspectRatio="none"
      fill="none"
    >
      <defs>
        <linearGradient id="goldRibbon" x1="0" y1="0" x2="1" y2="0">
          <stop offset="0%" stop-color="#D4AF37" stop-opacity="0" />
          <stop offset="45%" stop-color="#F5DA93" stop-opacity="0.7" />
          <stop offset="100%" stop-color="#C89B3C" stop-opacity="0.2" />
        </linearGradient>
      </defs>

      <!-- Subtle architectural skyline silhouettes on the left -->
      <path
        d="M12 72V50H28V44H46V52H68V40H86V48H108V54H132V72H12Z"
        fill="#D4AF37"
        fill-opacity="0.14"
      />
      <rect x="20" y="54" width="4" height="10" fill="#090807" fill-opacity="0.55" />
      <rect x="34" y="48" width="4" height="14" fill="#090807" fill-opacity="0.55" />
      <rect x="74" y="45" width="5" height="16" fill="#090807" fill-opacity="0.55" />

      <!-- Golden light swoosh -->
      <path
        d="M0 64 Q140 52 260 32 T400 10"
        stroke="url(#goldRibbon)"
        stroke-width="2"
        fill="none"
      />

      <!-- Jordanian Flag Wave (bottom-right) -->
      <!-- Black band -->
      <path d="M185 72 C245 64 315 36 400 16 L400 32 C325 48 258 67 210 72 Z" fill="#0E0D0C" />
      <!-- White band -->
      <path d="M210 72 C258 67 325 48 400 32 L400 49 C335 61 275 70 238 72 Z" fill="#F4F1EA" fill-opacity="0.92" />
      <!-- Green band -->
      <path d="M238 72 C275 70 335 61 400 49 L400 72 Z" fill="#007A3D" />
      <!-- Red chevron triangle on right edge -->
      <path d="M400 16 L312 52 L400 72 Z" fill="#CE1126" />
      <!-- 7-pointed white star -->
      <polygon
        points="372,40 373.8,44.4 378.5,43.8 375.1,47.2 377,51.6 372,49.4 367,51.6 368.9,47.2 365.5,43.8 370.2,44.4"
        fill="#FFFFFF"
      />
    </svg>
  </div>
</template>

<script setup>
</script>
