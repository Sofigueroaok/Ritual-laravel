<x-layout>
    <x-slot:title> Iniciar sesión </x-slot:title>

    <h1 class="mb-3">Ingresa a tu Perfil</h1>

    <form action="{{ route('auth.authenticate') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Iniciar sesión</button>
    </form>
</x-layout>