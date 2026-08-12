<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new class extends Component {
    public LoginForm $form;

    /**
     * Memaksa penggunaan layout guest agar halaman login 
     * tidak muncul di dalam sidebar dashboard.
     */
    public function rendering($view, $data)
    {
        $view->layout('layouts.guest');
    }

    /**
     * Menangani permintaan autentikasi masuk.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6 bg-[#0f1713] relative overflow-hidden selection:bg-emerald-500 selection:text-white font-sans">

    <!-- Background glowing ambient lights -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[60%] h-[60%] bg-emerald-600/15 rounded-full blur-[130px] animate-pulse"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[60%] h-[60%] bg-teal-600/15 rounded-full blur-[130px] animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <!-- Login Card Container -->
    <div class="w-full max-w-md my-auto px-6 sm:px-8 py-8 sm:py-10 bg-[#1e2f25]/90 backdrop-blur-xl border border-white/10 shadow-[0_25px_60px_rgba(0,0,0,0.7)] rounded-3xl z-10 relative">

        <!-- Header logo & title -->
        <div class="text-center mb-8">
            <div class="inline-block p-3.5 bg-white/95 rounded-2xl shadow-lg mb-4 transition-transform hover:scale-105 duration-300">
                <img src="{{ asset('img/logo-kejaksaan.png') }}" class="h-16 sm:h-20 w-auto mx-auto drop-shadow-md" alt="Logo Kejaksaan">
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight uppercase italic">
                SI-INTEL<span class="text-emerald-400 not-italic ml-1">LIZZ</span>
            </h1>
            <div class="flex items-center justify-center gap-3 mt-2">
                <span class="h-px w-8 bg-white/10"></span>
                <p class="text-[11px] text-emerald-400 font-bold uppercase tracking-[0.25em]">Secure Access Terminal</p>
                <span class="h-px w-8 bg-white/10"></span>
            </div>
        </div>

        <x-auth-session-status class="mb-6" :status="session('status')" />

        <form wire:submit="login" x-data="{ showPassword: false }" class="space-y-6">
            <!-- NIP Input -->
            <div class="space-y-1.5">
                <label for="nip" class="block text-xs font-bold text-emerald-300 uppercase tracking-wider ml-1">Credential ID (NIP)</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-400 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <input wire:model="form.nip" id="nip" type="text" required autofocus
                        class="block w-full pl-11 pr-4 py-3.5 bg-[#14231b] border border-white/15 text-slate-100 rounded-xl focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition-all placeholder-slate-400 text-sm font-semibold tracking-wider"
                        placeholder="Masukkan NIP">
                </div>
                <x-input-error :messages="$errors->get('form.nip')" class="mt-1.5 text-xs font-bold text-rose-400 uppercase tracking-wide" />
            </div>

            <!-- Password Input with Toggle Eye Icon -->
            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-bold text-emerald-300 uppercase tracking-wider ml-1">System Access Password</label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-emerald-400 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input wire:model="form.password" id="password" :type="showPassword ? 'text' : 'password'" required
                        class="block w-full pl-11 pr-11 py-3.5 bg-[#14231b] border border-white/15 text-slate-100 rounded-xl focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition-all placeholder-slate-400 text-sm font-semibold tracking-wider"
                        placeholder="••••••••••••">
                    <!-- Toggle Eye Button -->
                    <button type="button" @click="showPassword = !showPassword" 
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-emerald-400 focus:outline-none transition-colors"
                        title="Tampilkan / Sembunyikan Password">
                        <template x-if="!showPassword">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </template>
                        <template x-if="showPassword">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.007 10.007 0 014.122-.976c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m-6.18-6.18a3 3 0 004.243 4.243m-4.243-4.243L3 3l18 18"/>
                            </svg>
                        </template>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('form.password')" class="mt-1.5 text-xs font-bold text-rose-400 uppercase tracking-wide" />
            </div>

            <!-- Remember session -->
            <div class="flex items-center justify-between px-1">
                <label class="inline-flex items-center cursor-pointer group">
                    <input id="remember" type="checkbox" class="w-4 h-4 rounded bg-[#14231b] border-white/20 text-emerald-600 focus:ring-emerald-500/30 focus:ring-offset-0 transition-all cursor-pointer" name="remember">
                    <span class="ms-2.5 text-xs font-bold text-slate-300 group-hover:text-emerald-400 transition-colors uppercase tracking-wider">Ingat Sesi Saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full relative flex items-center justify-center py-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl shadow-lg shadow-emerald-600/30 transition-all active:scale-[0.98] group overflow-hidden border border-emerald-400/30 font-black text-xs sm:text-sm uppercase tracking-[0.25em]">
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/15 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>

                    <span wire:loading.remove wire:target="login" class="flex items-center gap-2.5 relative z-10">
                        <span>Authorize System</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </span>

                    <span wire:loading wire:target="login" class="flex items-center relative z-10">
                        <svg class="animate-spin -ml-1 mr-2.5 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Verifying...</span>
                    </span>
                </button>
            </div>
        </form>

        <!-- Footer credit -->
        <div class="mt-8 text-center border-t border-white/10 pt-6">
            <p class="text-xs text-slate-300 font-bold uppercase tracking-wider">
                KEJAKSAAN NEGERI BANJARMASIN
            </p>
            <p class="text-[9px] text-slate-400 font-semibold uppercase tracking-widest mt-1">
                INTERNAL USE ONLY • SECURE ENVIRONMENT
            </p>
        </div>
    </div>
</div>