<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight hidden">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    {{-- STYLE INJECTION --}}
    <style>
        :root {
            --primary-green: #2E8B57;
            --primary-light: #3CB371;
            --primary-dark: #23865F;
        }
        .bg-shapes { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
        .shape-top-right { position: absolute; top: -10%; right: -5%; width: 50%; height: 50%; background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-green) 100%); border-bottom-left-radius: 50% 40%; opacity: 0.08; animation: float 8s ease-in-out infinite; }
        .shape-bottom-left { position: absolute; bottom: -10%; left: -5%; width: 50%; height: 50%; background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-dark) 100%); border-top-right-radius: 50% 40%; opacity: 0.08; animation: float 10s ease-in-out infinite reverse; }
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-20px) rotate(1deg); } }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
            border-radius: 1rem;
        }

        /* Toast Animation */
        .toast-enter { transform: translateY(-100%); opacity: 0; }
        .toast-enter-active { transform: translateY(0); opacity: 1; transition: all 0.5s ease; }
        .toast-exit { transform: translateY(0); opacity: 1; }
        .toast-exit-active { transform: translateY(-100%); opacity: 0; transition: all 0.5s ease; }
    </style>

    {{-- TOAST NOTIFICATION --}}
    <div x-data="{ 
            show: false, 
            message: '', 
            init() {
                @if(session('status') === 'profile-updated')
                    this.message = 'Profil berhasil diperbarui!';
                    this.show = true;
                @elseif(session('status') === 'password-updated')
                    this.message = 'Password berhasil diubah!';
                    this.show = true;
                @endif
                if(this.show) setTimeout(() => this.show = false, 5000);
            } 
        }" 
        x-show="show"
        x-transition:enter="toast-enter-active"
        x-transition:leave="toast-exit-active"
        class="fixed top-5 right-5 z-[100] flex items-center p-4 mb-4 w-full max-w-xs text-gray-500 bg-white rounded-lg shadow-xl border-l-4 border-emerald-500" 
        role="alert"
        style="display: none;">
        <div class="inline-flex flex-shrink-0 justify-center items-center w-8 h-8 text-emerald-500 bg-emerald-100 rounded-lg">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
        </div>
        <div class="ml-3 text-sm font-bold text-gray-800" x-text="message"></div>
        <button @click="show = false" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 inline-flex h-8 w-8">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </button>
    </div>

    <div class="bg-shapes">
        <div class="shape-top-right"></div>
        <div class="shape-bottom-left"></div>
    </div>

    <div class="py-12 relative z-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-800">Pengaturan Akun</h1>
                <p class="text-gray-500">Kelola informasi pribadi dan perbarui kata sandi Anda secara berkala.</p>
            </div>

            {{-- Informasi Profil --}}
            <div class="p-4 sm:p-8 glass-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password --}}
            <div class="p-4 sm:p-8 glass-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>