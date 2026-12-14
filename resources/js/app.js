/**
 * DONATECH - JavaScript utama.
 *
 * Tampilan dibuat dengan Blade. Vue hanya dipakai untuk satu komponen kecil:
 * tombol hapus dengan kotak konfirmasi (ConfirmDelete.vue).
 *
 * Cara pakai di Blade:
 *   @include('partials.delete-button', ['action' => route('...destroy', $data), 'name' => $data->nama])
 */
import { createApp } from 'vue';
import ConfirmDelete from './components/ConfirmDelete.vue';

document.querySelectorAll('[data-vue="confirm-delete"]').forEach((el) => {
  const props = JSON.parse(el.dataset.props);
  createApp(ConfirmDelete, props).mount(el);
});
