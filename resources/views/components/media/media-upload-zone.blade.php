@props([
    'url',
    'galleryId'   => null,
    'multiple'    => true,
    'maxFiles'    => 10,
    'maxSize'     => 10,
    'accept'      => 'image/*',
    'class'       => '',
    'uploadId'    => 'upload-zone-' . uniqid(),
])

<div class="filepond-sneat-wrapper {{ $class }}">
    <input
        type="file"
        id="{{ $uploadId }}"
        @if($multiple) multiple @endif
    />
</div>

<style>
/* ── Container e Zona de Drop ─────────────────────────────────────── */
.filepond-sneat-wrapper .filepond--root {
    font-family: inherit;
    margin-bottom: 0;
}

.filepond-sneat-wrapper .filepond--panel-root {
    background-color: transparent;
    border: 2px dashed #d9dee3;
    border-radius: 0.375rem;
}

/* ── Estilo dos Cards (Previews) ──────────────────────────────────── */
.filepond-sneat-wrapper .filepond--item {
    width: calc(25% - 0.5rem); /* Garante 4 colunas sem quebrar o motor do FilePond */
}

/* Painel de fundo do card */
.filepond-sneat-wrapper .filepond--item-panel {
    background-color: #fff !important;
    border: 1px solid #d9dee3;
    border-radius: 0.375rem !important;
    box-shadow: 0 2px 4px rgba(67, 89, 113, 0.08) !important;
}

/* Ajuste das bordas da imagem de preview */
.filepond-sneat-wrapper .filepond--image-preview-wrapper {
    border-radius: 0.375rem !important;
}

/* ── Botões e Feedback Visual ─────────────────────────────────────── */
.filepond-sneat-wrapper .filepond--file-action-button {
    background-color: #696cff !important; /* Primary Sneat */
    cursor: pointer;
}

/* Status de Sucesso */
.filepond-sneat-wrapper [data-filepond-item-state='processing-complete'] .filepond--item-panel {
    border-color: #71dd37 !important;
}

/* ── Dark Mode ────────────────────────────────────────────────────── */
[data-bs-theme="dark"] .filepond-sneat-wrapper .filepond--panel-root {
    border-color: #434968;
}

[data-bs-theme="dark"] .filepond-sneat-wrapper .filepond--item-panel {
    background-color: #2b2c40 !important;
    border-color: #434968;
}

/* Responsividade Básica */
@media (max-width: 768px) {
    .filepond-sneat-wrapper .filepond--item {
        width: calc(50% - 0.5rem);
    }
}
/* 1. Definir a largura do item (4 colunas) */
.filepond-sneat-wrapper .filepond--item {
    width: calc(25% - 0.5rem);
}

/* 2. Forçar o container de ficheiro a ter altura e não esconder o preview */
.filepond-sneat-wrapper .filepond--file {
    height: 200px;
    display: flex;
    flex-direction: column;
}

/* 3. RETIRAR o texto de cima da imagem e colocá-lo em baixo */
.filepond-sneat-wrapper .filepond--file-info {
    position: relative !important;
    transform: none !important; /* Remove o posicionamento absoluto do FilePond */
    margin-top: auto;
    padding: 8px !important;
    background: rgba(255, 255, 255, 0);
    border-top: 1px solid #d9dee3;
    width: 100%;
}

/* 4. Garantir que a imagem de preview ocupe o espaço correto */
.filepond-sneat-wrapper .filepond--image-preview-wrapper {
    flex: 1;
    margin-bottom: 0 !important;
}

/* 5. Estilizar o painel para parecer um card do Sneat */
.filepond-sneat-wrapper .filepond--item-panel {
    background-color: #ffffff !important;
    border: 1px solid #d9dee3 !important;
    border-radius: 0.375rem !important;
    box-shadow: 0 2px 4px rgba(67, 89, 113, 0.1) !important;
}

/* Ajuste das cores de texto para leitura */
.filepond-sneat-wrapper .filepond--file-info-main {
    color: #435971 !important; /* Cor do texto Sneat */
    font-weight: 600;
}

.filepond-sneat-wrapper .filepond--file-info-sub {
    color: #a1acb8 !important;
}

/* Corrigir o botão de fechar que costuma fugir */
.filepond-sneat-wrapper .filepond--file-action-button {
    margin: 5px !important;
}
</style>

<script>
(function initFilePond() {
    if (typeof FilePond === 'undefined') {
        setTimeout(initFilePond, 100);
        return;
    }
    const el = document.getElementById('{{ $uploadId }}');
    if (!el) return;

    FilePond.registerPlugin(
        FilePondPluginImagePreview,
        FilePondPluginFileValidateType,
        FilePondPluginFileValidateSize,
    );

    const pond = FilePond.create(el, {
        server: {
            process: {
                url: '{{ $url }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                onload: (response) => {
                    try {
                        const data = JSON.parse(response);
                        const galleryId = '{{ $galleryId }}';
                        if (galleryId && data.html) {
                            const grid = document.getElementById(galleryId + '-grid');
                            if (grid) grid.insertAdjacentHTML('beforeend', data.html);
                        }
                        if (typeof showToast === 'function') showToast('Carregado!', 'success');
                    } catch (e) {
                        console.error("Erro no parse da resposta", e);
                    }
                    return response;
                }
            }
        },
        // --- Configurações de Layout que evitam quebras de CSS ---
        allowImagePreview: true,
        styleLoadIndicatorPosition: 'center bottom',
        styleProgressIndicatorPosition: 'center center',
        styleButtonRemoveItemPosition: 'right top',
        allowImagePreview: true,
        
        imagePreviewHeight: 250,      // Altura generosa para o preview
        imagePreviewMinHeight: 200,
        imagePreviewMaxHeight: 300,
        
        // Rácio vertical (1 de largura para 1.3 de altura)
        stylePanelLayout: 'compact',
        
        styleItemPanelAspectRatio: '16:9', // Formato wide para combinar com os teus prints
        // Garante que o botão de remover não tape a imagem
        allowMultiple: {{ $multiple ? 'true' : 'false' }},
        maxFiles: {{ $maxFiles }},
        maxFileSize: '{{ $maxSize }}MB',
        acceptedFileTypes: ['{{ $accept }}'],

        labelIdle: `
            <div class="d-flex flex-column align-items-center gap-1">
                <i class="bx bx-upload fs-3 text-primary"></i>
                <span class="fw-medium text-body">Upload de ficheiros</span>
                <span class="text-muted small" style="font-size: 0.75rem">Máx. {{ $maxSize }}MB</span>
            </div>
        `,
        // Tradução básica
        labelFileProcessing: 'A enviar...',
        labelFileProcessingComplete: 'Concluído',
        labelTapToCancel: 'Clique para cancelar',
        labelTapToRetry: 'Tentar de novo',
        labelTapToUndo: 'Remover',
    });
})();
</script>