{{--
    Tombol hapus dengan kotak konfirmasi (komponen Vue: resources/js/components/ConfirmDelete.vue).
    Contoh: @include('partials.delete-button', ['action' => route('admin.programs.destroy', $program), 'name' => $program->title])
--}}
<span data-vue="confirm-delete" data-props="{{ json_encode(['action' => $action, 'name' => $name]) }}"></span>
