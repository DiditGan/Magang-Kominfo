@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="page-header mb-4">
    <h1><i class="bx bx-cog"></i> Pengaturan Aplikasi</h1>
    <p class="text-muted">Kelola tampilan dan konfigurasi aplikasi</p>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bx bx-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bx bx-palette"></i> Template Desain</h5>
                <small class="text-muted">Pilih salah satu template tema yang tersedia</small>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($themes as $key => $theme)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="theme-card {{ $currentTheme == $key ? 'active' : '' }}">
                            <div class="theme-preview" style="background: linear-gradient(135deg, {{ $theme['primary'] }} 0%, rgba(255,255,255,0.3) 100%);"></div>
                            <div class="theme-info">
                                <h6 class="mb-1">{{ $theme['name'] }}</h6>
                                <div class="d-flex gap-2 mb-2">
                                    <div class="color-dot" style="background: {{ $theme['primary'] }}"></div>
                                    <div class="color-dot" style="background: {{ $theme['sidebar'] }}"></div>
                                </div>
                                <form action="{{ route('settings.apply-theme') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="theme" value="{{ $key }}">
                                    <button type="submit" class="btn btn-sm btn-outline-primary w-100" style="border-color: {{ $theme['primary'] }}; color: {{ $theme['primary'] }};">
                                        <i class="bx bx-check"></i> Terapkan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.theme-card {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    cursor: pointer;
}

.theme-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.theme-card.active {
    border-color: var(--primary-color);
    box-shadow: 0 4px 12px color-mix(in srgb, var(--primary-color) 30%, transparent);
}

.theme-card.active::before {
    content: '✓ Active';
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--primary-color);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    z-index: 1;
}

.theme-preview {
    height: 120px;
    /* PENTING: Jangan gunakan CSS variable di sini, gunakan inline style */
}

.theme-info {
    padding: 1rem;
    position: relative;
}

.color-dot {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.bg-purple {
    background-color: #6f42c1 !important;
}

/* Override button primary color untuk preview */
.theme-card .btn-outline-primary:hover {
    background-color: currentColor !important;
    color: #fff !important;
}
</style>
@endsection

@push('scripts')
<script>
// Auto reload after theme change
document.addEventListener('DOMContentLoaded', function() {
    const successAlert = document.querySelector('.alert-success');
    if (successAlert && successAlert.textContent.includes('Tema berhasil diterapkan')) {
        setTimeout(() => {
            location.reload();
        }, 1500);
    }
});
</script>
@endpush
