<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Coffee Shop')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-popup { font-family: inherit !important; border-radius: 1rem !important; }
        .swal2-title { font-size: 1.1rem !important; }
        .swal2-confirm { border-radius: 0.75rem !important; }
        .swal2-cancel  { border-radius: 0.75rem !important; }
        #toast-container { position: fixed; top: 1.25rem; right: 1.25rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.5rem; pointer-events: none; }
        .toast-item { pointer-events: all; min-width: 260px; max-width: 340px; padding: 0.875rem 1rem; border-radius: 0.875rem; display: flex; align-items: flex-start; gap: 0.625rem; box-shadow: 0 4px 20px rgba(0,0,0,0.12); font-size: 0.875rem; line-height: 1.4; animation: toastIn 0.3s ease; }
        .toast-item.toast-out { animation: toastOut 0.3s ease forwards; }
        .toast-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; }
        .toast-error   { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; }
        .toast-info    { background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; }
        .toast-warning { background:#fffbeb; border:1px solid #fde68a; color:#92400e; }
        .toast-icon { flex-shrink: 0; width: 1.125rem; height: 1.125rem; margin-top: 1px; }
        .toast-close { margin-left: auto; flex-shrink: 0; cursor: pointer; opacity: 0.5; line-height: 1; padding: 0 2px; font-size: 1rem; }
        .toast-close:hover { opacity: 1; }
        @keyframes toastIn  { from { opacity:0; transform:translateX(1.5rem); } to { opacity:1; transform:translateX(0); } }
        @keyframes toastOut { from { opacity:1; transform:translateX(0); } to { opacity:0; transform:translateX(1.5rem); } }
    </style>
</head>
<body class="bg-warm-white min-h-screen" x-data>
    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-lg border-b border-cream shadow-sm">
        <div class="max-w-lg mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('menu.index') }}" class="flex items-center gap-2 cursor-pointer">
                <div class="w-9 h-9 bg-espresso rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                    </svg>
                </div>
                <span class="font-bold text-espresso text-lg">Coffee Shop</span>
            </a>
            <a href="{{ route('cart.show') }}" class="relative cursor-pointer p-2 rounded-xl hover:bg-cream transition-colors duration-200">
                <svg class="w-6 h-6 text-espresso" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                @if(($cartCount ?? 0) > 0)
                    <span class="absolute -top-1 -right-1 bg-caramel text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        </div>
    </nav>

    {{-- Content --}}
    <main class="max-w-lg mx-auto px-4 pb-24">
        @yield('content')
    </main>

    {{-- Toast Container --}}
    <div id="toast-container"></div>

    @stack('scripts')

    <script>
    const TOAST_ICONS = {
        success: '<svg class="toast-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error:   '<svg class="toast-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        info:    '<svg class="toast-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        warning: '<svg class="toast-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>',
    };

    function showToast(message, type = 'success', duration = 3500) {
        const container = document.getElementById('toast-container');
        const el = document.createElement('div');
        el.className = `toast-item toast-${type}`;
        el.innerHTML = `${TOAST_ICONS[type] || TOAST_ICONS.info}<span style="flex:1">${message}</span><span class="toast-close" onclick="dismissToast(this.parentElement)">&#x2715;</span>`;
        container.appendChild(el);
        const timer = setTimeout(() => dismissToast(el), duration);
        el.dataset.timer = timer;
    }

    function dismissToast(el) {
        if (!el || el.classList.contains('toast-out')) return;
        clearTimeout(el.dataset.timer);
        el.classList.add('toast-out');
        setTimeout(() => el.remove(), 300);
    }

    function confirmAction(form, title, message, confirmText = 'ยืนยัน', confirmColor = '#3d1f0a') {
        Swal.fire({
            title: title,
            text: message,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: 'ยกเลิก',
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#6b7280',
            reverseButtons: true,
        }).then(result => { if (result.isConfirmed) form.submit(); });
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            showToast(@json(session('success')), 'success');
        @endif
        @if(session('error'))
            showToast(@json(session('error')), 'error', 5000);
        @endif
        @if(session('warning'))
            showToast(@json(session('warning')), 'warning', 5000);
        @endif
        @if(session('info'))
            showToast(@json(session('info')), 'info');
        @endif
    });
    </script>
</body>
</html>
