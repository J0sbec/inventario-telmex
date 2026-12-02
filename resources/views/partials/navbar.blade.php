<nav class="bg-[#0071BC] text-white px-6 py-3 shadow-md flex flex-wrap justify-between items-center">
    <div class="flex items-center space-x-2 text-lg font-semibold">
        <a href="{{ route('index') }}" class="hover:text-blue-200 transition">
            🏠 Menú Principal
        </a>
    </div>

    <div class="flex flex-wrap gap-4 justify-end mt-2 sm:mt-0 text-sm sm:text-base">
        <a href="{{ route('registros.index') }}" class="hover:text-blue-200 font-medium transition">
            📄 Registros
        </a>
        <a href="{{ route('locations.index') }}" class="hover:text-blue-200 font-medium transition">
            📍 Ubicaciones
        </a>
        <a href="{{ route('marcas.index') }}" class="hover:text-blue-200 font-medium transition">
            🏷️ Marcas
        </a>
        <a href="{{ route('modelos.index') }}" class="hover:text-blue-200 font-medium transition">
            📦 Modelos
        </a>
        <a href="{{ route('usuarios.index') }}" class="hover:text-blue-200 font-medium transition">
            👤 Usuarios
        </a>
        <a href="{{ route('prestamos.index') }}" class="hover:text-blue-200 font-medium transition">
            📚 Préstamos
        </a>
    </div>
</nav>
