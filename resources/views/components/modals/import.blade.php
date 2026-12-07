{{-- resources/views/components/modals/import.blade.php --}}
{{--
    Modal de importação com upload de ficheiro.
    Após submit redirige para a página de preview (import/preview).

    Uso:
        <x-modals.import :uploadUrl="route('users.import.upload')" />
        <x-modals.import
            :uploadUrl="route('users.import.upload')"
            :formats="['xlsx', 'csv']"
            :maxSize="5"
        />
--}}
@props([
    'uploadUrl',
    'formats'  => ['xlsx', 'csv'],
    'maxSize'  => 10,       {{-- MB --}}
    'modalId'  => 'importModal',
])

@php
    $formatList  = implode(', ', array_map('strtoupper', $formats));
    $acceptTypes = implode(',', array_map(fn($f) => match($f) {
        'xlsx'  => '.xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'xls'   => '.xls,application/vnd.ms-excel',
        'csv'   => '.csv,text/csv',
        default => '.' . $f,
    }, $formats));
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="icon-base bx bx-import me-2 text-primary"></i>
                    Importar dados
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <form
                action="{{ $uploadUrl }}"
                method="POST"
                enctype="multipart/form-data"
                id="import-form-{{ $modalId }}"
            >
                @csrf

                <div class="modal-body">

                    {{-- Instruções --}}
                    <div class="alert alert-info d-flex gap-2 mb-4">
                        <i class="icon-base bx bx-info-circle flex-shrink-0 mt-1"></i>
                        <div class="small">
                            Carregue um ficheiro <strong>{{ $formatList }}</strong> com os dados a importar.
                            Tamanho máximo: <strong>{{ $maxSize }}MB</strong>.
                            Use o botão <em>Template</em> para descarregar o modelo correcto.
                        </div>
                    </div>

                    {{-- Dropzone de upload --}}
                    <div
                        id="import-dropzone-{{ $modalId }}"
                        class="dropzone border border-dashed rounded p-4 text-center"
                        style="cursor:pointer; border-color: var(--bs-primary) !important;"
                    >
                        <input
                            type="file"
                            name="file"
                            id="import-file-{{ $modalId }}"
                            accept="{{ $acceptTypes }}"
                            class="d-none"
                            required
                        />
                        <div id="dropzone-placeholder-{{ $modalId }}">
                            <i class="icon-base bx bx-cloud-upload bx-lg text-primary mb-2 d-block"></i>
                            <p class="mb-1 fw-medium">Arraste o ficheiro para aqui</p>
                            <p class="text-muted small mb-2">ou</p>
                            <button
                                type="button"
                                class="btn btn-outline-primary btn-sm"
                                onclick="document.getElementById('import-file-{{ $modalId }}').click()"
                            >
                                Escolher ficheiro
                            </button>
                            <p class="text-muted small mt-2 mb-0">
                                Formatos aceites: {{ $formatList }} · Máx. {{ $maxSize }}MB
                            </p>
                        </div>
                        <div id="dropzone-preview-{{ $modalId }}" class="d-none">
                            <i class="icon-base bx bxs-file-doc bx-lg text-success mb-2 d-block"></i>
                            <p class="mb-1 fw-medium" id="dropzone-filename-{{ $modalId }}"></p>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary mt-1"
                                onclick="clearImportFile('{{ $modalId }}')"
                            >
                                <i class="icon-base bx bx-x me-1"></i> Remover
                            </button>
                        </div>
                    </div>

                    {{-- Erros de validação --}}
                    @error('file')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button
                        type="submit"
                        id="import-submit-{{ $modalId }}"
                        class="btn btn-primary"
                        disabled
                    >
                        <i class="icon-base bx bx-upload me-1"></i>
                        Carregar e pré-visualizar
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const modalId  = '{{ $modalId }}';
    const fileInput = document.getElementById('import-file-' + modalId);
    const dropzone  = document.getElementById('import-dropzone-' + modalId);
    const submitBtn = document.getElementById('import-submit-' + modalId);

    if (!fileInput) return;

    function handleFile(file) {
        if (!file) return;
        document.getElementById('dropzone-placeholder-' + modalId).classList.add('d-none');
        document.getElementById('dropzone-preview-' + modalId).classList.remove('d-none');
        document.getElementById('dropzone-filename-' + modalId).textContent = file.name;
        submitBtn.disabled = false;
    }

    fileInput.addEventListener('change', function () {
        handleFile(this.files[0]);
    });

    // Drag and drop
    dropzone.addEventListener('dragover', function (e) {
        e.preventDefault();
        this.classList.add('border-primary', 'bg-label-primary');
    });
    dropzone.addEventListener('dragleave', function () {
        this.classList.remove('bg-label-primary');
    });
    dropzone.addEventListener('drop', function (e) {
        e.preventDefault();
        this.classList.remove('bg-label-primary');
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
            handleFile(file);
        }
    });
})();

function clearImportFile(modalId) {
    const fileInput = document.getElementById('import-file-' + modalId);
    const submitBtn = document.getElementById('import-submit-' + modalId);
    fileInput.value = '';
    document.getElementById('dropzone-placeholder-' + modalId).classList.remove('d-none');
    document.getElementById('dropzone-preview-' + modalId).classList.add('d-none');
    submitBtn.disabled = true;
}
</script>
@endpush
