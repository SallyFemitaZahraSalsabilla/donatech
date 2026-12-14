<script setup>
/**
 * Dashboard statistik donasi (Vue 3 + Chart.js).
 * Data diambil dari endpoint JSON: GET /admin/api/statistik?days=30
 */
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Chart, registerables } from 'chart.js';
import { rupiah, rupiahShort } from '../format';

Chart.register(...registerables);

const props = defineProps({
  statsUrl: { type: String, required: true },
});

const days = ref(30);
const loading = ref(true);
const error = ref(null);
const data = ref(null);

// Filter tabel transaksi terbaru (dinamis tanpa reload halaman)
const search = ref('');
const statusFilter = ref('');

const canvas = ref(null);
let chart = null;

const cards = computed(() => {
  if (!data.value) return [];
  const c = data.value.cards;
  return [
    { label: 'Total Dana Masuk', value: rupiahShort(c.total_in), hint: `${rupiahShort(c.in_period)} dalam ${data.value.period} hari`, accent: 'bg-brand-600 text-white' },
    { label: 'Dana Tersalurkan', value: rupiahShort(c.total_out), hint: `Saldo ${rupiahShort(c.balance)}`, accent: 'bg-white' },
    { label: 'Jumlah Donatur', value: c.donors.toLocaleString('id-ID'), hint: `${c.pending} transaksi menunggu`, accent: 'bg-white' },
    { label: 'Program Aktif', value: c.active_programs, hint: `${c.beneficiaries} penerima aktif`, accent: 'bg-white' },
  ];
});

const filteredRecent = computed(() => {
  if (!data.value) return [];
  const q = search.value.trim().toLowerCase();
  return data.value.recent.filter((row) => {
    const matchText = !q || [row.order_id, row.donor, row.program].some((v) => v.toLowerCase().includes(q));
    const matchStatus = !statusFilter.value || row.status === statusFilter.value;
    return matchText && matchStatus;
  });
});

const statusClass = (status) =>
  ({
    paid: 'bg-emerald-100 text-emerald-700',
    pending: 'bg-amber-100 text-amber-700',
    failed: 'bg-rose-100 text-rose-700',
    expired: 'bg-slate-200 text-slate-600',
  })[status] ?? 'bg-slate-100 text-slate-600';

async function load() {
  loading.value = true;
  error.value = null;
  try {
    const res = await fetch(`${props.statsUrl}?days=${days.value}`, {
      headers: { Accept: 'application/json' },
      credentials: 'same-origin',
    });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    data.value = await res.json();
    await nextTick();
    renderChart();
  } catch (e) {
    error.value = 'Gagal memuat data statistik. ' + e.message;
  } finally {
    loading.value = false;
  }
}

function renderChart() {
  if (!canvas.value || !data.value) return;
  const { labels, in: masuk, out: keluar } = data.value.chart;

  if (chart) chart.destroy();
  chart = new Chart(canvas.value, {
    type: 'line',
    data: {
      labels,
      datasets: [
        {
          label: 'Dana Masuk',
          data: masuk,
          borderColor: '#0a8f6a',
          backgroundColor: 'rgba(16,185,129,.12)',
          fill: true,
          tension: 0.35,
          pointRadius: 2,
        },
        {
          label: 'Dana Tersalur',
          data: keluar,
          borderColor: '#f59e0b',
          backgroundColor: 'rgba(245,158,11,.10)',
          fill: true,
          tension: 0.35,
          pointRadius: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { position: 'top', align: 'end', labels: { boxWidth: 12, usePointStyle: true } },
        tooltip: { callbacks: { label: (ctx) => `${ctx.dataset.label}: ${rupiah(ctx.parsed.y)}` } },
      },
      scales: {
        x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } },
        y: { beginAtZero: true, ticks: { callback: (v) => rupiahShort(v) } },
      },
    },
  });
}

watch(days, load);
onMounted(load);
onBeforeUnmount(() => chart?.destroy());
</script>

<template>
  <div class="space-y-6">
    <!-- Pilihan periode -->
    <div class="flex flex-wrap items-center justify-between gap-3">
      <p class="text-sm text-slate-500">
        <span v-if="data">Diperbarui {{ data.generated_at }} WIB</span>
        <span v-else>Memuat data...</span>
      </p>
      <div class="inline-flex rounded-lg border border-slate-200 bg-white p-1 text-sm">
        <button
          v-for="d in [7, 30, 90]"
          :key="d"
          type="button"
          class="rounded-md px-3 py-1.5 font-medium transition"
          :class="days === d ? 'bg-brand-600 text-white' : 'text-slate-600 hover:bg-slate-100'"
          @click="days = d"
        >
          {{ d }} hari
        </button>
      </div>
    </div>

    <div v-if="error" class="rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ error }}</div>

    <!-- Kartu statistik -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
      <template v-if="data">
        <div v-for="card in cards" :key="card.label" class="rounded-xl border border-slate-200 p-5 shadow-sm" :class="card.accent">
          <p class="text-sm font-medium opacity-80">{{ card.label }}</p>
          <p class="mt-2 text-2xl font-bold tracking-tight">{{ card.value }}</p>
          <p class="mt-1 text-xs opacity-70">{{ card.hint }}</p>
        </div>
      </template>
      <template v-else>
        <div v-for="i in 4" :key="i" class="h-28 animate-pulse rounded-xl bg-slate-200/70"></div>
      </template>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
      <!-- Grafik -->
      <div class="card p-5 xl:col-span-2">
        <h3 class="font-semibold text-slate-800">Grafik Dana Masuk & Tersalur</h3>
        <p class="text-xs text-slate-500">Per hari, {{ days }} hari terakhir</p>
        <div class="relative mt-4 h-72">
          <canvas ref="canvas"></canvas>
          <div v-if="loading" class="absolute inset-0 flex items-center justify-center bg-white/60 text-sm text-slate-500">Memuat grafik...</div>
        </div>
      </div>

      <!-- Progress program -->
      <div class="card p-5">
        <h3 class="font-semibold text-slate-800">Capaian Program Teratas</h3>
        <div v-if="data" class="mt-4 space-y-5">
          <a v-for="p in data.programs" :key="p.id" :href="p.url" class="block group">
            <div class="flex items-start justify-between gap-2">
              <p class="text-sm font-medium text-slate-700 group-hover:text-brand-700">{{ p.title }}</p>
              <span class="text-xs font-semibold text-brand-700">{{ p.progress }}%</span>
            </div>
            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
              <div class="h-full rounded-full bg-brand-500 transition-all duration-700" :style="{ width: p.progress + '%' }"></div>
            </div>
            <p class="mt-1 text-xs text-slate-500">{{ rupiah(p.collected) }} / {{ rupiah(p.target) }}</p>
          </a>
          <p v-if="!data.programs.length" class="text-sm text-slate-500">Belum ada program.</p>
        </div>
      </div>
    </div>

    <!-- Tabel transaksi interaktif -->
    <div class="card">
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
        <div>
          <h3 class="font-semibold text-slate-800">Transaksi Terbaru</h3>
          <p class="text-xs text-slate-500">Filter langsung tanpa memuat ulang halaman</p>
        </div>
        <div class="flex flex-wrap gap-2">
          <input v-model="search" type="search" placeholder="Cari order / donatur / program..." class="form-input w-64" />
          <select v-model="statusFilter" class="form-input w-40">
            <option value="">Semua status</option>
            <option value="paid">Berhasil</option>
            <option value="pending">Menunggu</option>
            <option value="failed">Gagal</option>
            <option value="expired">Kedaluwarsa</option>
          </select>
        </div>
      </div>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Donatur</th>
              <th>Program</th>
              <th class="text-right">Nominal</th>
              <th>Metode</th>
              <th>Status</th>
              <th>Waktu</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="row in filteredRecent" :key="row.id">
              <td class="font-mono text-xs">
                <a v-if="row.url" :href="row.url" class="text-brand-700 hover:underline">{{ row.order_id }}</a>
                <span v-else>{{ row.order_id }}</span>
              </td>
              <td>{{ row.donor }}</td>
              <td class="max-w-56 truncate">{{ row.program }}</td>
              <td class="text-right font-semibold">{{ rupiah(row.amount) }}</td>
              <td class="text-xs">{{ row.method }}</td>
              <td><span class="badge" :class="statusClass(row.status)">{{ row.status_label }}</span></td>
              <td class="text-xs whitespace-nowrap text-slate-500">{{ row.date }}</td>
            </tr>
            <tr v-if="data && !filteredRecent.length">
              <td colspan="7" class="py-8 text-center text-slate-500">Tidak ada transaksi yang cocok.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>
