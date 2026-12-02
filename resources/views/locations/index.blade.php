<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Ubicaciones</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    @include('partials.navbar')

    <main class="flex-grow flex justify-center px-4 pt-6 pb-10">
        <div class="bg-white rounded-xl shadow-md p-6 w-full max-w-4xl">
            <h1 class="text-3xl font-bold text-center text-[#0071BC] mb-8">Lista de Ubicaciones</h1>

            <div class="flex flex-wrap justify-center gap-4 mb-6">
                <a href="{{ route('index') }}" class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded">Regresar al menú</a>
                @if(Session::get('usuario')['rol'] === 'Administrador')
                <a href="{{ route('locations.create') }}" class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded">Crear nueva ubicación</a>
                @endif
            </div>

            <form method="GET" action="{{ url()->current() }}" class="flex flex-wrap justify-center gap-4 mb-6">
                <input type="text" name="buscar" placeholder="Buscar..." value="{{ request('buscar') }}" class="px-4 py-2 w-full sm:w-64 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button type="submit" class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded">Buscar</button>
            </form>

            <table class="min-w-full table-auto border-collapse text-sm md:text-base">
                <thead class="bg-[#0071BC] text-white text-center">
                    <tr>
                        <th class="py-3 px-4">Zona</th>
                        <th class="py-3 px-4">Piso</th>
                        @if(Session::get('usuario')['rol'] === 'Administrador')
                        <th class="py-3 px-4">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($locations as $location)
                    <tr class="text-center border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-2 px-3">{{ $location->nombre }}</td>
                        <td class="py-2 px-3">{{ $location->piso }}</td>
                        @if(Session::get('usuario')['rol'] === 'Administrador')
                        <td class="py-2 px-3">
                            <div class="flex flex-col items-center gap-2 md:flex-row md:justify-center">
                                <a href="{{ route('locations.edit', $location->id) }}" class="text-blue-700 hover:underline font-semibold">Editar</a>
                                <form action="{{ route('locations.destroy', $location->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta ubicación?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-800 text-white px-3 py-1 rounded text-sm font-bold">Borrar</button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
