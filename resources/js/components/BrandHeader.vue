<template>
  <!-- Mini horizontal logo variant for Admin header -->
  <div v-if="variant === 'mini'" class="inline-flex items-center gap-2.5 select-none">
    <div class="flex flex-col items-center shrink-0">
      <svg class="w-9 h-3 -mb-0.5 drop-shadow-[0_1px_3px_rgba(0,0,0,0.7)]" viewBox="0 0 80 24" fill="none">
        <path d="M40 2L76 22H4L40 2Z" fill="#C8282B" stroke="#E5BE67" stroke-width="1.4" />
        <polygon
          points="40,8.2 41.2,11.1 44.3,10.7 42.1,13 43.3,15.9 40,14.4 36.7,15.9 37.9,13 35.7,10.7 38.8,11.1"
          fill="#FFFFFF"
        />
      </svg>
      <div
        class="px-2 py-[1px] bg-[#0F6E3D] border border-[#E5BE67]/80 rounded-t-[2px] text-white font-extrabold text-[8px] leading-tight min-w-[36px] text-center"
      >
        كشك
      </div>
      <div
        class="px-2 py-[1px] bg-[#0D0B09] border-x border-b border-[#E5BE67]/85 rounded-b-[2px] text-white font-extrabold text-[8px] leading-tight min-w-[36px] text-center"
      >
        وطن
      </div>
    </div>
    <div class="flex flex-col leading-none">
      <span class="font-calligraphy font-bold gold-text-gradient text-[24px] leading-none">
        إيمان
      </span>
      <span class="font-cinzel font-semibold tracking-[0.22em] text-[#E9C97A] text-[8px] mt-0.5">
        IMAN
      </span>
    </div>
  </div>

  <!-- Standard / Compact stacked survey logo -->
  <div v-else class="relative flex flex-col items-center select-none" :class="compact ? 'pt-0 pb-1' : 'pt-2 pb-1'">
    <!-- Kushk Watan Badge -->
    <div class="flex flex-col items-center" :class="compact ? 'scale-[0.78] -my-1' : 'scale-100'">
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
    <div class="flex flex-col items-center" :class="compact ? 'mt-0.5' : 'mt-3'">
      <div
        class="font-calligraphy font-bold gold-text-gradient drop-shadow-[0_4px_14px_rgba(212,175,55,0.35)] leading-none"
        :class="compact ? 'text-[36px]' : 'text-[52px]'"
      >
        إيمان
      </div>
      <div
        class="font-cinzel font-semibold tracking-[0.26em] text-[#E9C97A] drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]"
        :class="compact ? 'text-[13px] mt-0.5' : 'text-[17px] mt-1'"
      >
        IMAN
      </div>
      <div
        class="font-cinzel font-medium tracking-[0.34em] text-[#C8A24A]/90 uppercase"
        :class="compact ? 'text-[9px]' : 'text-[11px] mt-0.5'"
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
  variant: {
    type: String,
    default: 'stacked',
  },
});
</script>
