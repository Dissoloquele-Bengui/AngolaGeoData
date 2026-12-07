{{-- resources/views/components/table/card-view-item.blade.php --}}
@props([
    'title',
    'subtitle'   => null,
    'image'      => null,
    'imageAlt'   => null,
    'status'     => null,
    'fields'     => [],
    'showUrl'    => null,
    'editUrl'    => null,
    'deleteUrl'  => null,
    'itemId'     => null,
    'itemName'   => null,
    'canEdit'    => true,
    'canDelete'  => true,
])

<div class="ec-card">

    {{-- Faixa de status topo --}}
    @if($status)
        <div class="ec-card__status-bar ec-card__status-bar--{{ $status }}"></div>
    @endif

    {{-- Imagem --}}
    @if($image)
        <a href="{{ $showUrl ?? '#' }}" class="ec-card__image-wrap">
            <img
                src="{{ $image }}"
                alt="{{ $imageAlt ?? $title }}"
                class="ec-card__image"
            />
        </a>
    @else
        <div class="ec-card__image-placeholder">
            <span class="ec-card__initials">{{ strtoupper(substr($title, 0, 2)) }}</span>
        </div>
    @endif

    <div class="ec-card__body">

        {{-- Header --}}
        <div class="ec-card__header">
            <div class="ec-card__title-group">
                @if($showUrl)
                    <a href="{{ $showUrl }}" class="ec-card__title">{{ $title }}</a>
                @else
                    <span class="ec-card__title">{{ $title }}</span>
                @endif

                @if($subtitle)
                    <span class="ec-card__subtitle">{{ $subtitle }}</span>
                @endif
            </div>

            @if($status)
                <span class="ec-badge ec-badge--{{ $status }}">
                    {{ ucfirst(str_replace(['_', '-'], ' ', $status)) }}
                </span>
            @endif
        </div>

        {{-- Divider --}}
        <div class="ec-card__divider"></div>

        {{-- Campos --}}
        @if(count($fields))
            <ul class="ec-card__fields">
                @foreach($fields as $field)
                    @if($field['value'] ?? null)
                        <li class="ec-card__field">
                            <span class="ec-card__field-label">
                                @if($field['icon'] ?? null)
                                    <i class="{{ $field['icon'] }}"></i>
                                @endif
                                {{ $field['label'] }}
                            </span>
                            <span class="ec-card__field-value">{{ $field['value'] }}</span>
                        </li>
                    @endif
                @endforeach
            </ul>
        @endif

        @if($slot->isNotEmpty())
            <div class="ec-card__slot">{{ $slot }}</div>
        @endif

        {{-- Acções --}}
        <div class="ec-card__actions">
            @if($showUrl)
                <a href="{{ $showUrl }}" class="ec-btn ec-btn--ghost">
                    <i class="bx bx-show"></i>
                    <span>Ver</span>
                </a>
            @endif

            @if($editUrl && $canEdit)
                <a href="{{ $editUrl }}" class="ec-btn ec-btn--outline">
                    <i class="bx bx-edit-alt"></i>
                    <span>Editar</span>
                </a>
            @endif

            @if($deleteUrl && $canDelete)
                <button
                    type="button"
                    class="ec-btn ec-btn--danger"
                    data-bs-toggle="modal"
                    data-bs-target="#confirmDeleteModal"
                    data-action="{{ $deleteUrl }}"
                    data-item-id="{{ $itemId }}"
                    data-item-name="{{ $itemName }}"
                >
                    <i class="bx bx-trash"></i>
                </button>
            @endif
        </div>

    </div>
</div>

@once
@push('styles')
<style>
/* ── EC Card Component ───────────────────────────────────────── */
.ec-card {
    position: relative;
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.ec-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(105, 108, 255, 0.12);
    border-color: #c5c7ff;
}

/* Faixa de cor no topo por status */
.ec-card__status-bar {
    height: 3px;
    width: 100%;
    flex-shrink: 0;
}
.ec-card__status-bar--active,
.ec-card__status-bar--approved,
.ec-card__status-bar--completed { background: linear-gradient(90deg, #71dd37, #28c76f); }
.ec-card__status-bar--draft,
.ec-card__status-bar--pending   { background: linear-gradient(90deg, #ffab00, #ffd166); }
.ec-card__status-bar--discontinued,
.ec-card__status-bar--cancelled,
.ec-card__status-bar--rejected  { background: linear-gradient(90deg, #ff3e1d, #ff6f61); }
.ec-card__status-bar--inactive  { background: linear-gradient(90deg, #a8aaae, #c4c6d0); }

/* Imagem */
.ec-card__image-wrap {
    display: block;
    height: 160px;
    overflow: hidden;
    flex-shrink: 0;
}
.ec-card__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
}
.ec-card:hover .ec-card__image {
    transform: scale(1.04);
}

/* Placeholder quando não há imagem */
.ec-card__image-placeholder {
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 0 1.25rem;
    padding-top: 1.25rem;
    flex-shrink: 0;
}
.ec-card__initials {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: linear-gradient(135deg, #696cff 0%, #a855f7 100%);
    color: #fff;
    font-size: 0.875rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* Body */
.ec-card__body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 1rem 1.25rem 1.25rem;
    gap: 0;
}

/* Header */
.ec-card__header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
}
.ec-card__title-group {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.ec-card__title {
    font-size: 0.9375rem;
    font-weight: 600;
    color: #566a7f;
    text-decoration: none;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
    transition: color 0.15s;
}
.ec-card__title:hover {
    color: #696cff;
}
.ec-card__subtitle {
    font-size: 0.78rem;
    color: #a1acb8;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Divider */
.ec-card__divider {
    height: 1px;
    background: #f0f2f5;
    margin-bottom: 0.75rem;
}

/* Badge status */
.ec-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.55rem;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.3px;
    white-space: nowrap;
    flex-shrink: 0;
}
.ec-badge--active,
.ec-badge--approved,
.ec-badge--completed {
    background: #e8faf0;
    color: #28c76f;
}
.ec-badge--draft,
.ec-badge--pending {
    background: #fff8e6;
    color: #ffab00;
}
.ec-badge--discontinued,
.ec-badge--cancelled,
.ec-badge--rejected {
    background: #ffe9e6;
    color: #ff3e1d;
}
.ec-badge--inactive {
    background: #f2f2f3;
    color: #a8aaae;
}

/* Campos */
.ec-card__fields {
    list-style: none;
    padding: 0;
    margin: 0 0 0.75rem;
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
    flex: 1;
}
.ec-card__field {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    font-size: 0.8rem;
}
.ec-card__field-label {
    color: #a1acb8;
    display: flex;
    align-items: center;
    gap: 0.3rem;
    white-space: nowrap;
}
.ec-card__field-label i {
    font-size: 0.85rem;
}
.ec-card__field-value {
    font-weight: 600;
    color: #566a7f;
    text-align: right;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 60%;
}

/* Slot */
.ec-card__slot {
    margin-bottom: 0.75rem;
}

/* Acções */
.ec-card__actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding-top: 0.75rem;
    border-top: 1px solid #f0f2f5;
    margin-top: auto;
}

.ec-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.35rem 0.75rem;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 500;
    border: 1.5px solid transparent;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.ec-btn i { font-size: 0.9rem; }

.ec-btn--ghost {
    background: #f0f1ff;
    color: #696cff;
    border-color: #f0f1ff;
    flex: 1;
    justify-content: center;
}
.ec-btn--ghost:hover {
    background: #696cff;
    color: #fff;
    border-color: #696cff;
}

.ec-btn--outline {
    background: transparent;
    color: #7983bb;
    border-color: #dfe3e7;
    flex: 1;
    justify-content: center;
}
.ec-btn--outline:hover {
    background: #f5f5f9;
    border-color: #c4c6d0;
    color: #566a7f;
}

.ec-btn--danger {
    background: transparent;
    color: #ff3e1d;
    border-color: #ffd0ca;
    padding: 0.35rem 0.6rem;
    flex-shrink: 0;
}
.ec-btn--danger:hover {
    background: #ff3e1d;
    color: #fff;
    border-color: #ff3e1d;
}

/* ── Grid wrapper (usar na view index_cards.blade.php) ──────── */
.ec-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.25rem;
    padding: 0.25rem 0;
}

@media (max-width: 576px) {
    .ec-cards-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
}
</style>
@endpush
@endonce