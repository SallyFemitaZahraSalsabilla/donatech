<script setup>
/**
 * Form donasi + pembayaran Midtrans Snap.
 * 1. Kirim data donasi ke Laravel (POST /donasi/{slug})
 * 2. Laravel membalas snap_token
 * 3. Popup pembayaran Midtrans dibuka dengan window.snap.pay(token)
 */
import { computed, onMounted, reactive, ref } from 'vue';
import { csrfToken, rupiah } from '../format';

const props = defineProps({
  checkoutUrl: { type: String, required: true },
  midtransEnabled: { type: Boolean, default: false },
  clientKey: { type: String, default: '' },
  snapJsUrl: { type: String, default: '' },
  isLoggedIn: { type: Boolean, default: false },
  userName: { type: String, default: '' },
  userEmail: { type: String, default: '' },
  loginUrl: { type: String, default: '/login' },
});

const presets = [25000, 50000, 100000, 250000, 500000, 1000000];

const form = reactive({
  amount: 100000,
  donor_name: '',
  donor_email: '',
  message: '',
  is_anonymous: false,
});

const custom = ref('');
const submitting = ref(false);
const errors = ref({});
const generalError = ref('');

const finalAmount = computed(() => {
  const c = parseInt(String(custom.value).replace(/\D/g, ''), 10);
  return Number.isFinite(c) && c > 0 ? c : form.amount;
});

function pickPreset(value) {
  form.amount = value;
  custom.value = '';
}

function onCustomInput(e) {
  const digits = e.target.value.replace(/\D/g, '');
  custom.value = digits ? new Intl.NumberFormat('id-ID').format(Number(digits)) : '';
}

// Muat script Snap Midtrans sekali saja.
onMounted(() => {
  if (!props.midtransEnabled || !props.snapJsUrl || document.getElementById('midtrans-snap')) return;
  const s = document.createElement('script');
  s.id = 'midtrans-snap';
  s.src = props.snapJsUrl;
  s.setAttribute('data-client-key', props.clientKey);
  document.head.appendChild(s);
});

async function submit() {
  errors.value = {};
  generalError.value = '';

  if (finalAmount.value < 10000) {
    errors.value.amount = ['Minimal donasi Rp10.000.'];
    return;
  }

  submitting.value = true;
  try {
    const res = await fetch(props.checkoutUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrfToken(),
      },
      credentials: 'same-origin',
      body: JSON.stringify({ ...form, amount: finalAmount.value }),
    });

    const json = await res.json().catch(() => ({}));

    if (res.status === 422) {
      errors.value = json.errors ?? {};
      generalError.value = json.message ?? 'Periksa kembali data yang diisi.';
      return;
    }
    if (!res.ok) {
      generalError.value = json.message ?? 'Terjadi kesalahan. Silakan coba lagi.';
      return;
    }

    if (json.mode === 'midtrans' && window.snap) {
      window.snap.pay(json.snap_token, {
        onSuccess: () => (window.location.href = json.redirect_url),
        onPending: () => (window.location.href = json.redirect_url),
        onError: () => (window.location.href = json.redirect_url),
        onClose: () => (window.location.href = json.redirect_url),
      });
    } else {
      window.location.href = json.redirect_url;
    }
  } catch (e) {
    generalError.value = 'Tidak dapat terhubung ke server.';
  } finally {
    submitting.value = false;
  }
}
</script>

<template>
  <form class="space-y-5" @submit.prevent="submit">
    <div>
      <p class="form-label">Pilih nominal donasi</p>
      <div class="grid grid-cols-3 gap-2">
        <button
          v-for="p in presets"
          :key="p"
          type="button"
          class="rounded-lg border px-2 py-2.5 text-sm font-semibold transition"
          :class="!custom && form.amount === p ? 'border-brand-600 bg-brand-50 text-brand-700' : 'border-slate-200 text-slate-600 hover:border-brand-300'"
          @click="pickPreset(p)"
        >
          {{ rupiah(p).replace('Rp', 'Rp ') }}
        </button>
      </div>
      <div class="relative mt-3">
        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-slate-500">Rp</span>
        <input :value="custom" type="text" inputmode="numeric" placeholder="Nominal lainnya" class="form-input pl-9" @input="onCustomInput" />
      </div>
      <p v-if="errors.amount" class="form-error">{{ errors.amount[0] }}</p>
    </div>

    <template v-if="!isLoggedIn">
      <div>
        <label class="form-label" for="donor_name">Nama lengkap</label>
        <input id="donor_name" v-model="form.donor_name" type="text" class="form-input" required maxlength="100" />
        <p v-if="errors.donor_name" class="form-error">{{ errors.donor_name[0] }}</p>
      </div>
      <div>
        <label class="form-label" for="donor_email">Email</label>
        <input id="donor_email" v-model="form.donor_email" type="email" class="form-input" required maxlength="150" />
        <p v-if="errors.donor_email" class="form-error">{{ errors.donor_email[0] }}</p>
        <p class="mt-1 text-xs text-slate-500">
          Punya akun? <a :href="loginUrl" class="font-medium text-brand-700 hover:underline">Login</a> agar donasi tercatat di riwayat Anda.
        </p>
      </div>
    </template>
    <div v-else class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600">
      Berdonasi sebagai <strong>{{ userName }}</strong> ({{ userEmail }})
    </div>

    <div>
      <label class="form-label" for="message">Pesan / doa (opsional)</label>
      <textarea id="message" v-model="form.message" rows="2" maxlength="500" class="form-input"></textarea>
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-600">
      <input v-model="form.is_anonymous" type="checkbox" class="size-4 rounded border-slate-300 text-brand-600" />
      Sembunyikan nama saya (tampil sebagai "Hamba Allah")
    </label>

    <p v-if="generalError" class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ generalError }}</p>

    <button type="submit" class="btn btn-primary w-full py-3 text-base" :disabled="submitting">
      <span v-if="submitting">Memproses...</span>
      <span v-else>Donasi {{ rupiah(finalAmount) }}</span>
    </button>

    <p class="text-center text-xs text-slate-500">
      <template v-if="midtransEnabled">Pembayaran aman melalui Midtrans (QRIS, GoPay, VA Bank, kartu).</template>
      <template v-else>Mode transfer manual: instruksi pembayaran ditampilkan setelah Anda menekan tombol donasi.</template>
    </p>
  </form>
</template>
