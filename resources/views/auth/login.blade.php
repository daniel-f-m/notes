<x-layouts.app title="Iniciar sesión">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow px-6 py-6">
        <h1 class="text-xl font-semibold mb-4">Iniciar sesión</h1>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-md border border-gray-300 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Contraseña</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="w-full rounded-md border border-gray-300 p-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500"
            >
                Entrar
            </button>
        </form>

        <div class="mt-6 rounded-md bg-gray-50 border border-gray-200 px-4 py-3 text-xs text-gray-600 space-y-1">
            <p class="font-medium text-gray-700">Usuarios de demo (password: <code>password</code>)</p>
            <p><code>agent@example.com</code> — puede agregar notas</p>
            <p><code>viewer@example.com</code> — solo lectura</p>
        </div>
    </div>
</x-layouts.app>
