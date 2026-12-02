<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Menú Principal</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center pt-16 px-4 text-[#003366] font-sans">

  <!-- Navbar -->
  <div class="fixed top-0 left-0 right-0 h-12 bg-[#0071BC] text-white flex justify-between items-center px-6 font-bold shadow z-50">
    <div class="text-sm">Bienvenido, {{ session('usuario.nombre', 'Usuario') }}</div>
    <form action="{{ route('logout') }}" method="POST" class="m-0">
      @csrf
      <button type="submit"
        class="bg-[#005a9c] hover:bg-[#003f6d] text-white px-4 py-1 rounded-md font-bold transition">
        Cerrar sesión
      </button>
    </form>
  </div>

  <!-- Contenido principal -->
  <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-5xl mt-6">
    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 rounded-md px-4 py-2 mb-4">
        <ul class="list-disc list-inside text-sm">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <h1 class="text-center text-3xl font-bold text-[#0071BC] mb-10">Menú Principal</h1>

    <div class="flex flex-col gap-5">

      @php
        $secciones = [
          ['📄 Registros', 'Consulta y gestión de registros', 'registros'],
          ['📍 Ubicaciones', 'Administrar zonas físicas', 'locations'],
          ['🏷️ Marcas', 'Catálogo de fabricantes', 'marcas'],
          ['📦 Modelos', 'Modelos vinculados a marcas', 'modelos'],
          ['👤 Usuarios', 'Administración de usuarios', 'usuarios'],
          ['🔁 Préstamos', 'Gestión y control de préstamos', 'prestamos'],
        ];
      @endphp

      @foreach ($secciones as [$titulo, $desc, $ruta])
        <div>
          <div onclick="toggleMenu(this)" class="bg-[#0071BC] text-white px-6 py-4 rounded-lg font-bold text-lg flex justify-between items-center cursor-pointer hover:bg-[#005a9c] transition">
            <span>{{ $titulo }}</span>
            <span class="text-sm font-normal text-[#d0e4f7] ml-4">{{ $desc }}</span>
          </div>
          <div class="submenu overflow-hidden max-h-0 opacity-0 scale-y-0 origin-top transition-all duration-300 ease-in-out bg-blue-50 rounded-b-lg flex flex-col px-6">
            <a href="{{ route($ruta . '.index') }}" class="text-[#0071BC] font-bold py-2 hover:underline">🔍 Ver {{ $ruta }}</a>
            <a href="{{ route($ruta . '.create') }}" class="text-[#0071BC] font-bold py-2 hover:underline">➕ Crear {{ rtrim($ruta, 's') }}</a>
          </div>
        </div>
      @endforeach

    </div>
  </div>

  <script>
    function toggleMenu(clicked) {
      document.querySelectorAll('.submenu').forEach((el) => {
        if (el.previousElementSibling !== clicked) {
          el.classList.remove('max-h-[200px]', 'opacity-100', 'scale-y-100', 'py-4');
          el.classList.add('max-h-0', 'opacity-0', 'scale-y-0');
        }
      });

      const submenu = clicked.nextElementSibling;
      submenu.classList.toggle('max-h-0');
      submenu.classList.toggle('opacity-0');
      submenu.classList.toggle('scale-y-0');
      submenu.classList.toggle('max-h-[200px]');
      submenu.classList.toggle('opacity-100');
      submenu.classList.toggle('scale-y-100');
      submenu.classList.toggle('py-4');
    }
  </script>

</body>
</html>
