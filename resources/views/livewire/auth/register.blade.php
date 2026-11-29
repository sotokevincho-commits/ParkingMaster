<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.parking')] class extends Component {
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: false);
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

    <h2>Crear Cuenta</h2>
    <p class="subtitle">Registra un operador para administrar el parqueadero</p>

    <form wire:submit="register">
      <!-- Nombre Completo -->
      <div class="form-group">
        <label for="name">Nombre Completo</label>
        <input
          wire:model="name"
          id="name"
          type="text"
          name="name"
          placeholder="Ej: Kevin Soto"
          required
          autofocus
          autocomplete="name"
        />
        @error('name')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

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
          autocomplete="email"
        />
        @error('email')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <!-- Contraseña -->
      <div class="form-group">
        <label for="password">Contraseña</label>
        <input
          wire:model="password"
          id="password"
          type="password"
          name="password"
          placeholder="Mínimo 8 caracteres"
          required
          autocomplete="new-password"
        />
        @error('password')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <!-- Confirmar Contraseña -->
      <div class="form-group">
        <label for="password_confirmation">Confirmar Contraseña</label>
        <input
          wire:model="password_confirmation"
          id="password_confirmation"
          type="password"
          name="password_confirmation"
          placeholder="Repite tu contraseña"
          required
          autocomplete="new-password"
        />
        @error('password_confirmation')
          <span class="error-text">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary btn-full" wire:loading.attr="disabled">
        <span wire:loading.remove>Registrar Cuenta</span>
        <span wire:loading>Creando cuenta...</span>
      </button>
    </form>

    @if (Route::has('login'))
      <div class="auth-footer">
        ¿Ya tienes una cuenta?
        <a class="auth-link" href="{{ route('login') }}">Inicia sesión aquí</a>
      </div>
    @endif
  </div>
</section>