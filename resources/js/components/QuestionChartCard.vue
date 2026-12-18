<template>
  <div class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 p-5 flex flex-col justify-between shadow-lg">
    <div>
      <div class="flex items-start justify-between gap-3 mb-4">
        <div class="flex items-center gap-2.5">
          <span
            class="w-7 h-7 rounded-lg bg-[#D4AF37]/15 border border-[#C8A24A]/40 text-[#F5DA93] text-xs font-extrabold flex items-center justify-center shrink-0"
          >
            {{ question.order }}
          </span>
          <h3 class="text-sm sm:text-base font-bold text-white leading-snug">
            {{ question.text }}
          </h3>
        </div>
        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[#1C160C] text-[#D8BE82] shrink-0">
          {{ chartType === 'doughnut' ? 'نسب مئوية' : 'توزيع الإجابات' }}
        </span>
      </div>

      <!-- Chart Container -->
      <div class="h-56 relative">
        <Doughnut v-if="chartType === 'doughnut'" :data="chartData" :options="doughnutOptions" />
        <Bar v-else :data="chartData" :options="barOptions" />
      </div>
    </div>

    <!-- Compact Breakdown Legend -->
    <div class="mt-4 pt-3 border-t border-[#C8A24A]/15 space-y-1.5">
      <div
        v-for="(opt, idx) in question.options"
        :key="opt.id"
        class="flex items-center justify-between text-xs"
      >
        <div class="flex items-center gap-2 min-w-0">
          <span
            class="w-2.5 h-2.5 rounded-full shrink-0"
            :style="{ backgroundColor: PALETTE[idx % PALETTE.length] }"
          ></span>
          <span class="text-[#E6DEC8] truncate">{{ opt.label }}</span>
        </div>
        <div class="flex items-center gap-2 shrink-0 tabular-nums">
          <span class="font-bold text-[#F5DA93]">{{ opt.count }}</span>
          <span class="text-[#9E8E6D] w-11 text-left">({{ opt.percentage }}%)</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  ArcElement,
  CategoryScale,
  LinearScale,
} from 'chart.js';
import { Bar, Doughnut } from 'vue-chartjs';

ChartJS.register(Title, Tooltip, Legend, BarElement, ArcElement, CategoryScale, LinearScale);

const props = defineProps({
  question: {
    type: Object,
    required: true,
  },
  chartType: {
    type: String,
    default: 'bar',
  },
});

const PALETTE = [
  '#E5BE67',
  '#C49334',
  '#2F8F63',
  '#A6782E',
  '#F5DA93',
  '#7D5B24',
];

const chartData = computed(() => ({
  labels: props.question.options.map((o) => o.label),
  datasets: [
    {
      label: 'عدد الإجابات',
      data: props.question.options.map((o) => o.count),
      backgroundColor: props.question.options.map((_, i) => PALETTE[i % PALETTE.length]),
      borderColor: '#0E0B08',
      borderWidth: props.chartType === 'doughnut' ? 2 : 0,
      borderRadius: props.chartType === 'bar' ? 8 : 0,
      maxBarThickness: 28,
    },
  ],
}));

const barOptions = {
  responsive: true,
  maintainAspectRatio: false,
  indexAxis: 'y',
  plugins: {
    legend: { display: false },
    tooltip: {
      rtl: true,
      backgroundColor: '#1A140B',
      titleColor: '#F5DA93',
      bodyColor: '#FFFFFF',
      borderColor: 'rgba(200, 162, 74, 0.4)',
      borderWidth: 1,
      padding: 10,
      titleFont: { family: 'Cairo' },
      bodyFont: { family: 'Cairo' },
    },
  },
  scales: {
    x: {
      beginAtZero: true,
      ticks: {
        precision: 0,
        color: '#9C8B68',
        font: { family: 'Cairo', size: 11 },
      },
      grid: { color: 'rgba(200, 162, 74, 0.08)' },
    },
    y: {
      ticks: {
        color: '#E5DCC5',
        font: { family: 'Cairo', size: 11, weight: '600' },
      },
      grid: { display: false },
    },
  },
};

const doughnutOptions = {
  responsive: true,
  maintainAspectRatio: false,
  cutout: '62%',
  plugins: {
    legend: { display: false },
    tooltip: {
      rtl: true,
      backgroundColor: '#1A140B',
      titleColor: '#F5DA93',
      bodyColor: '#FFFFFF',
      borderColor: 'rgba(200, 162, 74, 0.4)',
      borderWidth: 1,
      padding: 10,
      titleFont: { family: 'Cairo' },
      bodyFont: { family: 'Cairo' },
    },
  },
};
</script>
