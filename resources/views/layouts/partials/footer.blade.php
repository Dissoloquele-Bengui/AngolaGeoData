{{-- resources/views/layouts/partials/footer.blade.php --}}

<footer class="content-footer footer bg-footer-theme">
    <div class="container-xxl">
        <div class="footer-container d-flex align-items-center justify-content-between
                    py-4 flex-md-row flex-column">
            <div class="mb-2 mb-md-0 text-muted small">
                &copy; {{ date('Y') }}
                <a href="{{ config('app.url') }}" class="footer-link fw-medium" target="_blank">
                    {{ config('app.name') }}
                </a>
                — Todos os direitos reservados.
            </div>
            <div class="d-none d-lg-inline-block text-muted small">
                v{{ config('app.version', '1.0.0') }}
            </div>
        </div>
    </div>
</footer>
