<template>
  <div class="relative flex flex-col items-center select-none" :class="compact ? 'pt-1 pb-2' : 'pt-4 pb-3'">
    <!-- Kushk Watan Badge -->
    <div class="flex flex-col items-center" :class="compact ? 'scale-90' : 'scale-100'">
      <!-- Red pitched roof with white 7-pointed star -->
      <svg class="w-16 h-5 -mb-0.5 drop-shadow-[0_2px_6px_rgba(0,0,0,0.7)]" viewBox="0 0 80 24" fill="none">
        <path d="M40 2L76 22H4L40 2Z" fill="#C8282B" stroke="#E5BE67" stroke-width="1" />
        <polygon
          points="40,8.2 41.2,11.1 44.3,10.7 42.1,13 43.3,15.9 40,14.4 36.7,15.9 37.9,13 35.7,10.7 38.8,11.1"
          fill="#FFFFFF"
        />
      </svg>
      <!-- Green top box: كشك -->
      <div
        class="px-4 py-0.5 bg-[#0F6E3D] border border-[#E5BE67]/75 rounded-t-sm text-white font-extrabold text-[13px] leading-tight tracking-wide shadow-md min-w-[66px] text-center"
      >
        كشك
      </div>
      <!-- Black bottom box: وطن -->
      <div
        class="px-4 py-0.5 bg-[#0D0B09] border-x border-b border-[#E5BE67]/85 rounded-b-sm text-white font-extrabold text-[13px] leading-tight tracking-wide shadow-md min-w-[66px] text-center"
      >
        وطن
      </div>
    </div>

    <!-- Iman Calligraphy + English Wordmark -->
    <div class="flex flex-col items-center" :class="compact ? 'mt-2' : 'mt-4'">
      <div
        class="font-calligraphy font-bold gold-text-gradient drop-shadow-[0_4px_14px_rgba(212,175,55,0.35)] leading-none"
        :class="compact ? 'text-[44px]' : 'text-[56px]'"
      >
        إيمان
      </div>
      <div
        class="font-cinzel font-semibold tracking-[0.26em] text-[#E9C97A] drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]"
        :class="compact ? 'text-[15px] mt-1' : 'text-[18px] mt-1.5'"
      >
        IMAN
      </div>
      <div
        class="font-cinzel font-medium tracking-[0.34em] text-[#C8A24A]/90 uppercase"
        :class="compact ? 'text-[10px] mt-0.5' : 'text-[11px] mt-0.5'"
      >
        JORDANIAN
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  compact: {
    type: Boolean,
    default: false,
  },
});
</script>
