{{-- resources/views/components/table/pagination.blade.php --}}
{{--
    Uso:
        <x-table.pagination :paginator="$items" />

    O Laravel renderiza automaticamente a paginação Bootstrap 5
    via vendor/pagination/bootstrap-5.blade.php
    Publica com: php artisan vendor:publish --tag=laravel-pagination
--}}
@props([
    'paginator',
    'showInfo' => true,
])

@if($paginator->hasPages())
    <div class="d-flex flex-column flex-md-row align-items-center
                justify-content-between gap-3 mt-4">

        @if($showInfo)
            <p class="text-muted small mb-0">
                A mostrar
                <strong>{{ $paginator->firstItem() }}</strong>
                a
                <strong>{{ $paginator->lastItem() }}</strong>
                de
                <strong>{{ $paginator->total() }}</strong>
                registos
            </p>
        @endif

        <nav aria-label="Paginação">
            {{ $paginator->links('vendor.pagination.bootstrap-5') }}
        </nav>

    </div>
@endif
