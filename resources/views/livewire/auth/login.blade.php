<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login()
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

  return $this->redirectIntended(
        default: route('dashboard'));   
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div>
    <!-- Fondo -->
    <div 
        style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: url('/images/fondo-uniguajira.jpg') no-repeat center center;
            background-size: cover;
            z-index: -1;
        "
    ></div>

    <!-- Card principal -->
    <div class="bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 bg-opacity-90 dark:bg-opacity-90 backdrop-blur-md p-6 rounded-xl shadow-lg max-w-md mx-auto mt-16">
        
        <div class="flex flex-col gap-6">
            <x-auth-header 
                :title="__('Iniciar sesión')" 
                :description="__('Ingrese su correo institucional y contraseña para acceder')" 
            />

            <!-- Session Status -->
            <x-auth-session-status class="text-center" :status="session('status')" />

            <form wire:submit="login" class="flex flex-col gap-6">
                <!-- Email -->
                <flux:input
                    wire:model="email"
                    :label="__('Email ')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="ej:@uniguajira.edu.co"
                />

                <!-- Contraseña -->
                <div class="relative">
                    <flux:input
                        wire:model="password"
                        :label="__('Contraseña')"
                        type="password"
                        required
                        autocomplete="current-password"
                        :placeholder="__('password')"
                    />
                </div>

                <!-- Recordarme -->
                <flux:checkbox wire:model="remember" :label="__('Recordarme')" />

                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">
                        {{ __('Ingresar') }}
                    </flux:button>
                </div>
            </form>

            <x-auth-header 
                :title="__('')" 
                :description="__('Al ingresar, acepta las políticas de uso del sistema de planificación de actividades.')" 
            />
        </div>

        <!-- Script Livewire -->
        <script>
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('redirect', (event) => {
                    window.location.href = event.url;
                });
            });
        </script>
    </div>
</div>

