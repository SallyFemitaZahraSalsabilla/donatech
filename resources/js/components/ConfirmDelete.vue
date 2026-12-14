<script setup>
/**
 * Tombol hapus + kotak konfirmasi.
 * Saat tombol diklik, muncul kotak "Yakin ingin menghapus?".
 * Jika dipilih "Ya, hapus", form DELETE dikirim ke Laravel.
 */
import { ref } from 'vue';

defineProps({
  action: String, // URL tujuan, contoh: /admin/categories/1
  name: String, // nama data yang akan dihapus
});

const open = ref(false);
const token = document.querySelector('meta[name="csrf-token"]').content;
</script>

<template>
  <button type="button" class="btn btn-sm btn-danger" @click="open = true">Hapus</button>

  <div v-if="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-sm rounded bg-white p-5">
      <p class="font-semibold">Hapus data?</p>
      <p class="mt-2 text-sm text-gray-600">
        Yakin ingin menghapus <strong>{{ name }}</strong>? Data yang dihapus tidak bisa dikembalikan.
      </p>
      <form :action="action" method="POST" class="mt-4 flex justify-end gap-2">
        <input type="hidden" name="_token" :value="token" />
        <input type="hidden" name="_method" value="DELETE" />
        <button type="button" class="btn btn-secondary" @click="open = false">Batal</button>
        <button type="submit" class="btn btn-danger">Ya, hapus</button>
      </form>
    </div>
  </div>
</template>
