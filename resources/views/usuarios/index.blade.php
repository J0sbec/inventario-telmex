<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Listado de Usuarios</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  @include('partials.navbar')

  <main class="flex-grow flex justify-center px-4 py-6">
    <div class="bg-white rounded-xl shadow-md p-6 w-full max-w-4xl">

      @if($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 mb-4 rounded">
        {{ $errors->first() }}
      </div>
      @endif

      <h1 class="text-3xl font-bold text-center text-[#0071BC] mb-6">Listado de Usuarios</h1>

      <div class="flex flex-wrap justify-center gap-4 mb-6">
        <a href="{{ route('index') }}"
           class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded transition">
          Regresar al menú
        </a>

        @if(Session::get('usuario')['rol'] === 'Administrador')
        <a href="{{ route('usuarios.create') }}"
           class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded transition">
          Crear nuevo usuario
        </a>
        @endif
      </div>

      <div class="overflow-x-auto rounded">
        <table class="w-full table-auto border-collapse text-sm">
          <thead>
            <tr class="bg-[#0071BC] text-white text-center">
              <th class="py-2 px-3 w-1/6">ID</th>
              <th class="py-2 px-3 w-2/3">Nombre</th>
              <th class="py-2 px-3 w-1/6">Rol</th>
              @if(Session::get('usuario')['rol'] === 'Administrador')
              <th class="py-2 px-3 w-1/4">Acciones</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @foreach($usuarios as $usuario)
            <tr class="border-b hover:bg-gray-50 text-center">
              <td class="py-2 px-3">{{ $usuario->id }}</td>
              <td class="py-2 px-3">{{ $usuario->nombre }}</td>
              <td class="py-2 px-3">{{ $usuario->rol->nombre ?? 'N/A' }}</td>
              @if(Session::get('usuario')['rol'] === 'Administrador')
              <td class="py-2 px-3 flex flex-col sm:flex-row justify-center items-center gap-2">
                <a href="{{ route('usuarios.edit', $usuario->id) }}"
                   class="text-blue-600 hover:underline font-semibold">
                  Editar
                </a>
                <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST"
                      onsubmit="return confirm('¿Estás seguro de eliminar este usuario?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          class="bg-red-600 hover:bg-red-800 text-white font-bold py-1 px-3 rounded">
                    Borrar
                  </button>
                </form>
              </td>
              @endif
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

    </div>
  </main>
  
</body>
</html>
