<script setup>
/**
 * Grafik transparansi dana: dana terkumpul vs tersalur per program,
 * dan komposisi dana per kategori.
 */
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Chart, registerables } from 'chart.js';
import { rupiah, rupiahShort } from '../format';

Chart.register(...registerables);

const props = defineProps({
  programs: { type: Array, default: () => [] },
  categories: { type: Array, default: () => [] },
});

const barCanvas = ref(null);
const pieCanvas = ref(null);
const onlyActive = ref(false);
let bar = null;
let pie = null;

const shownPrograms = computed(() =>
  onlyActive.value ? props.programs.filter((p) => p.collected - p.distributed > 0) : props.programs
);

const shorten = (t) => (t.length > 22 ? t.slice(0, 21) + '…' : t);

function drawBar() {
  bar?.destroy();
  bar = new Chart(barCanvas.value, {
    type: 'bar',
    data: {
      labels: shownPrograms.value.map((p) => shorten(p.title)),
      datasets: [
        { label: 'Terkumpul', data: shownPrograms.value.map((p) => p.collected), backgroundColor: '#10b981', borderRadius: 6 },
        { label: 'Tersalur', data: shownPrograms.value.map((p) => p.distributed), backgroundColor: '#f59e0b', borderRadius: 6 },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 10 } },
        tooltip: {
          callbacks: {
            title: (items) => shownPrograms.value[items[0].dataIndex].title,
            label: (ctx) => `${ctx.dataset.label}: ${rupiah(ctx.parsed.y)}`,
          },
        },
      },
      scales: {
        x: { grid: { display: false } },
        y: { beginAtZero: true, ticks: { callback: (v) => rupiahShort(v) } },
      },
    },
  });
}

function drawPie() {
  pie?.destroy();
  pie = new Chart(pieCanvas.value, {
    type: 'doughnut',
    data: {
      labels: props.categories.map((c) => c.name),
      datasets: [{ data: props.categories.map((c) => c.collected), backgroundColor: props.categories.map((c) => c.color), borderWidth: 2 }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '62%',
      plugins: {
        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
        tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${rupiah(ctx.parsed)}` } },
      },
    },
  });
}

watch(onlyActive, drawBar);
onMounted(() => {
  drawBar();
  drawPie();
});
onBeforeUnmount(() => {
  bar?.destroy();
  pie?.destroy();
});
</script>

<template>
  <div class="grid gap-6 lg:grid-cols-3">
    <div class="card p-5 lg:col-span-2">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="font-semibold text-slate-800">Dana Terkumpul vs Tersalur per Program</h3>
        <label class="flex items-center gap-2 text-xs text-slate-600">
          <input v-model="onlyActive" type="checkbox" class="size-4 rounded border-slate-300" />
          Hanya yang masih memiliki saldo
        </label>
      </div>
      <div class="relative mt-4 h-80"><canvas ref="barCanvas"></canvas></div>
    </div>
    <div class="card p-5">
      <h3 class="font-semibold text-slate-800">Komposisi Dana per Kategori</h3>
      <div class="relative mt-4 h-80"><canvas ref="pieCanvas"></canvas></div>
    </div>
  </div>
</template>
