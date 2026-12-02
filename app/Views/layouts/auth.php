<?php
/**
 * Authentication Layout Shell
 * 
 * @var string $content Injected view content
 * @var string|null $title Document title
 */
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <?php $this->include('layouts/components/head', ['title' => $title ?? null]); ?>
</head>
<body class="relative min-h-full flex flex-col justify-center bg-slate-50 text-slate-800 antialiased selection:bg-rose-100 selection:text-rose-900 overflow-x-hidden">
    <!-- Floating Academic Icons & Ambient Orbs (Auth Outer Background) -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
        <div class="auth-orb absolute -top-32 -left-32 w-96 h-96 rounded-full bg-[#7B3046]/12 blur-3xl"></div>
        <div class="auth-orb absolute -bottom-32 -right-32 w-[28rem] h-[28rem] rounded-full bg-[#0C9DD5]/12 blur-3xl" style="animation-delay:-6s;"></div>

        <!-- Graduation Cap (Top Left) -->
        <svg class="auth-float-icon text-[#7B3046]" style="left:5%; top:12%; width:48px; height:48px; opacity:0.16; animation-duration:15s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
        </svg>

        <!-- Open Book (Bottom Left) -->
        <svg class="auth-float-icon text-[#0C9DD5]" style="left:7%; bottom:14%; width:44px; height:44px; opacity:0.18; animation-duration:18s; animation-delay:-4s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
        </svg>

        <!-- Atom (Top Right) -->
        <svg class="auth-float-icon text-[#0C9DD5]" style="right:6%; top:14%; width:46px; height:46px; opacity:0.18; animation-duration:17s; animation-delay:-2s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="1"/><path d="M20.2 20.2c2.04-2.03.02-7.36-4.5-11.9-4.54-4.52-9.87-6.54-11.9-4.5-2.04 2.03-.02 7.36 4.5 11.9 4.54 4.52 9.87 6.54 11.9 4.5Z"/><path d="M15.7 15.7c4.52-4.54 6.54-9.87 4.5-11.9-2.03-2.04-7.36-.02-11.9 4.5-4.52 4.54-6.54 9.87-4.5 11.9 2.03 2.04 7.36.02 11.9-4.5Z"/>
        </svg>

        <!-- Pencil (Bottom Right) -->
        <svg class="auth-float-icon text-[#7B3046]" style="right:7%; bottom:16%; width:40px; height:40px; opacity:0.16; animation-duration:16s; animation-delay:-7s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/>
        </svg>

        <!-- Globe (Top Center-Left) -->
        <svg class="auth-float-icon hidden md:block text-[#7B3046]" style="left:26%; top:5%; width:38px; height:38px; opacity:0.14; animation-duration:21s; animation-delay:-9s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>
        </svg>

        <!-- Award / Medal (Bottom Center-Right) -->
        <svg class="auth-float-icon hidden md:block text-[#0C9DD5]" style="right:24%; bottom:5%; width:40px; height:40px; opacity:0.16; animation-duration:19s; animation-delay:-5s;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
        </svg>

        <!-- Subtle floating motes -->
        <span class="auth-mote" style="left:14%; top:46%; width:10px; height:10px; background:rgba(12,157,213,0.22); animation-duration:14s;"></span>
        <span class="auth-mote" style="right:13%; top:48%; width:12px; height:12px; background:rgba(123,48,70,0.18); animation-duration:16s; animation-delay:-3s;"></span>
    </div>

    <style>
        @keyframes auth-mote-drift {
            0%, 100% { transform: translate3d(0, 0, 0) rotate(0deg); }
            33% { transform: translate3d(14px, -22px, 0) rotate(6deg); }
            66% { transform: translate3d(-12px, -34px, 0) rotate(-6deg); }
        }
        .auth-mote, .auth-float-icon {
            position: absolute;
            animation: auth-mote-drift 17s ease-in-out infinite;
            will-change: transform;
        }
        .auth-mote { border-radius: 9999px; }
        @keyframes auth-orb-breathe {
            0%, 100% { transform: scale(1) translate3d(0, 0, 0); opacity: 0.22; }
            50% { transform: scale(1.12) translate3d(8px, -8px, 0); opacity: 0.32; }
        }
        .auth-orb {
            animation: auth-orb-breathe 12s ease-in-out infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .auth-mote, .auth-float-icon, .auth-orb { animation: none !important; }
        }
    </style>

    <!-- Skip to content accessibility helper -->
    <a href="#main-content" 
       class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-[#7B3046] text-white px-4 py-2 rounded-full z-50 focus:ring-2 focus:ring-offset-2 focus:ring-[#7B3046] text-xs font-semibold shadow-lg">
        Skip to main content
    </a>

    <?php if (!empty($wideLayout)): ?>
        <!-- Modern Wide Responsive Container (e.g. Split-Screen Hero Cards) -->
        <main id="main-content" class="relative z-10 w-full flex-1 flex flex-col justify-center py-6 sm:py-10 px-4 sm:px-6 lg:px-8 focus:outline-none" tabindex="-1">
            <!-- Global Flash Alerts -->
            <div class="mx-auto w-full max-w-5xl mb-4">
                <?php if (has_flash('success')): ?>
                    <div class="mb-3">
                        <?php $this->include('components/alert', ['type' => 'success', 'message' => e(flash('success')), 'dismissible' => true]); ?>
                    </div>
                <?php endif; ?>

                <?php if (has_flash('error')): ?>
                    <div class="mb-3">
                        <?php $this->include('components/alert', ['type' => 'error', 'message' => e(flash('error')), 'dismissible' => true]); ?>
                    </div>
                <?php endif; ?>

                <?php if (has_flash('warning')): ?>
                    <div class="mb-3">
                        <?php $this->include('components/alert', ['type' => 'warning', 'message' => e(flash('warning')), 'dismissible' => true]); ?>
                    </div>
                <?php endif; ?>
            </div>

            <?= $content ?? '' ?>
        </main>
    <?php else: ?>
        <!-- Standard Centered Card Shell for Simpler Password Reset & Single Forms -->
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center pt-8">
            <a href="/" class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white p-2.5 shadow-sm ring-1 ring-slate-200 hover:scale-105 transition-transform duration-200 mb-4">
                <img src="/assets/img/logo.png" alt="Claret International School Crest" class="w-full h-full object-contain">
            </a>
            <h1 class="font-serif text-2xl font-bold tracking-tight text-slate-900 leading-tight">Claret International School</h1>
            <p class="text-xs font-semibold uppercase tracking-wider text-rose-700 mt-1">Institutional Portal</p>
        </div>

        <main id="main-content" class="relative z-10 mt-6 sm:mx-auto sm:w-full sm:max-w-md px-4 sm:px-0 focus:outline-none" tabindex="-1">
            <!-- Global Flash Alerts -->
            <?php if (has_flash('success')): ?>
                <div class="mb-4">
                    <?php $this->include('components/alert', ['type' => 'success', 'message' => e(flash('success')), 'dismissible' => true]); ?>
                </div>
            <?php endif; ?>

            <?php if (has_flash('error')): ?>
                <div class="mb-4">
                    <?php $this->include('components/alert', ['type' => 'error', 'message' => e(flash('error')), 'dismissible' => true]); ?>
                </div>
            <?php endif; ?>

            <?php if (has_flash('warning')): ?>
                <div class="mb-4">
                    <?php $this->include('components/alert', ['type' => 'warning', 'message' => e(flash('warning')), 'dismissible' => true]); ?>
                </div>
            <?php endif; ?>

            <!-- Form Card Wrapper -->
            <div class="bg-white py-8 px-6 shadow-xl shadow-slate-200/50 border border-slate-200/80 rounded-2xl sm:px-10">
                <?= $content ?? '' ?>
            </div>
        </main>

        <footer class="mt-8 mb-6 text-center text-xs text-slate-500">
            &copy; <?= date('Y') ?> Claret International School LMS. All rights reserved.
        </footer>
    <?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
            initUniversalPasswordToggles();
        });

        function initUniversalPasswordToggles() {
            document.querySelectorAll('input[type="password"]').forEach(input => {
                if (input.dataset.toggleInitialized) return;
                input.dataset.toggleInitialized = 'true';
                if (input.nextElementSibling && (input.nextElementSibling.id === 'toggle-password-btn' || input.nextElementSibling.classList.contains('lms-password-toggle-btn'))) {
                    return;
                }
                if (input.parentElement && input.parentElement.querySelector('#toggle-password-btn, .lms-password-toggle-btn')) {
                    return;
                }
                const parent = input.parentElement;
                if (!parent.classList.contains('relative')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative w-full';
                    parent.insertBefore(wrapper, input);
                    wrapper.appendChild(input);
                }
                input.classList.add('pr-11');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'lms-password-toggle-btn absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer';
                btn.setAttribute('aria-label', 'Toggle password visibility');
                btn.innerHTML = '<svg class="eye-open w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg><svg class="eye-closed w-4 h-4 hidden text-[#7B3046]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>';
                input.parentElement.appendChild(btn);
            });
        }

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.lms-password-toggle-btn');
            if (!btn) return;
            e.preventDefault();
            const container = btn.closest('.relative') || btn.parentElement;
            const input = container.querySelector('input');
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');
            if (eyeOpen && eyeClosed) {
                if (isPassword) {
                    eyeOpen.classList.add('hidden');
                    eyeClosed.classList.remove('hidden');
                } else {
                    eyeOpen.classList.remove('hidden');
                    eyeClosed.classList.add('hidden');
                }
            }
        });
    </script>
</body>
</html>
