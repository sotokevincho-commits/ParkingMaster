<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('layouts.parking')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña no son correctos.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: false);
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

<section class="login-container">
  <div class="login-card">
    <div class="brand-logo">
      <div class="logo-badge">R</div>
      <div class="logo-text">
        <span>PARKING</span>
        <small>MASTER</small>
      </div>
    </div>

    <h2>Iniciar Sesión</h2>
    <p class="subtitle">Ingresa tus credenciales para administrar el parqueadero</p>

    @if (session('status'))
      <p style="color: var(--success); font-size: 0.85rem; margin-bottom: 1rem;">
        {{ session('status') }}
      </p>
    @endif

    <form wire:submit="login">
      <!-- Correo Electrónico -->
      <div class="form-group">
        <label for="email">Correo Electrónico</label>
        <input
          wire:model="email"
          id="email"
          type="email"
          name="email"
          placeholder="operador@parkingmaster.com"
          required
          autofocus
          autocomplete="email"
        />
        @error('email')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <!-- Contraseña -->
      <div class="form-group">
        <div class="label-row">
          <label for="password">Contraseña</label>
          @if (Route::has('password.request'))
            <a class="auth-link" href="{{ route('password.request') }}">
              ¿Olvidaste tu contraseña?
            </a>
          @endif
        </div>
        <input
          wire:model="password"
          id="password"
          type="password"
          name="password"
          placeholder="••••••••"
          required
          autocomplete="current-password"
        />
        @error('password')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <!-- Recordarme -->
      <div class="remember-row">
        <input wire:model="remember" id="remember" type="checkbox" />
        <label for="remember">Mantener sesión iniciada</label>
      </div>

      <button type="submit" class="btn btn-primary btn-full" wire:loading.attr="disabled">
        <span wire:loading.remove>Ingresar al Sistema</span>
        <span wire:loading>Verificando...</span>
      </button>
    </form>

    @if (Route::has('register'))
      <div class="auth-footer">
        ¿No tienes cuenta?
        <a class="auth-link" href="{{ route('register') }}">Regístrate aquí</a>
      </div>
    @endif
  </div>
</section>