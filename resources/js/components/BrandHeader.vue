<template>
  <!-- Mini horizontal logo variant for Admin header -->
  <div v-if="variant === 'mini'" class="inline-flex items-center gap-3 select-none">
    <img
      src="/images/kushk-watan-logo.png?v=2"
      alt="كشك وطن"
      class="h-9 sm:h-10 w-auto object-contain shrink-0 drop-shadow-[0_2px_8px_rgba(229,190,103,0.2)]"
      draggable="false"
    />
    <img
      src="/images/iman-jordanian-logo.png?v=2"
      alt="إيمان - IMAN JORDANIAN"
      class="h-11 sm:h-12 w-auto object-contain shrink-0 drop-shadow-[0_2px_10px_rgba(212,175,55,0.3)]"
      draggable="false"
    />
  </div>

  <!-- Standard / Compact stacked survey logo -->
  <div
    v-else
    class="relative flex flex-col items-center select-none"
    :class="compact ? 'pt-0 pb-0.5' : 'pt-1 pb-1'"
  >
    <!-- Official Kushk Watan Logo -->
    <img
      src="/images/kushk-watan-logo.png?v=2"
      alt="كشك وطن"
      class="h-auto object-contain"
      :class="
        compact
          ? 'w-[64px] drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]'
          : 'w-[104px] sm:w-[112px] drop-shadow-[0_4px_14px_rgba(0,0,0,0.85)]'
      "
      draggable="false"
    />

    <!-- Official Iman Jordanian Gold Crown Logo -->
    <img
      src="/images/iman-jordanian-logo.png?v=2"
      alt="إيمان - IMAN JORDANIAN"
      class="h-auto object-contain"
      :class="
        compact
          ? 'mt-1 w-[78px] drop-shadow-[0_4px_14px_rgba(212,175,55,0.28)]'
          : 'mt-2.5 w-[132px] sm:w-[144px] drop-shadow-[0_6px_20px_rgba(212,175,55,0.32)]'
      "
      draggable="false"
    />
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
