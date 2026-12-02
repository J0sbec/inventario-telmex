<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de Préstamos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    @include('partials.navbar')

    <main class="flex-grow flex justify-center px-4 pt-6 pb-10">
        <div class="bg-white rounded-xl shadow-md p-6 w-full max-w-7xl">
            <h1 class="text-3xl font-bold text-center text-[#0071BC] mb-8">Lista de Préstamos</h1>

            <div class="flex flex-wrap justify-center gap-4 mb-6">
                <a href="{{ route('index') }}" class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded">Regresar al menú</a>
                @if(Session::get('usuario')['rol'] === 'Administrador')
                <a href="{{ route('prestamos.create') }}" class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded">Registrar nuevo préstamo</a>
                @endif
            </div>

            @if(session('success'))
            <p class="text-green-600 text-center font-bold">{{ session('success') }}</p>
            @endif

            <form method="GET" action="{{ url()->current() }}" class="flex flex-wrap justify-center gap-4 mb-6">
                <input type="text" name="buscar" placeholder="Buscar..." value="{{ request('buscar') }}" class="px-4 py-2 w-full sm:w-64 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <button type="submit" class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded">Buscar</button>
            </form>

            <table class="min-w-full table-auto border-collapse text-sm md:text-base">
                <thead class="bg-[#0071BC] text-white text-center">
                    <tr>
                        <th class="py-3 px-4">Artículo</th>
                        <th class="py-3 px-4">Número de Serie</th>
                        <th class="py-3 px-4">Persona</th>
                        <th class="py-3 px-4">Fecha de Préstamo</th>
                        <th class="py-3 px-4">Fecha de Devolución</th>
                        @if(Session::get('usuario')['rol'] === 'Administrador')
                        <th class="py-3 px-4">Acción</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($prestamos as $prestamo)
                    <tr class="text-center border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-2 px-3">{{ $prestamo->articulo->articulo }}</td>
                        <td class="py-2 px-3">{{ $prestamo->articulo->num_serie }}</td>
                        <td class="py-2 px-3">{{ $prestamo->persona_a_prestar }}</td>
                        <td class="py-2 px-3">{{ $prestamo->created_at->format('Y-m-d') }}</td>
                        <td class="py-2 px-3">
                            @if($prestamo->fecha_devolucion)
                            {{ $prestamo->fecha_devolucion }}
                            @else
                            <em class="text-gray-500">Pendiente</em>
                            @endif
                        </td>
                        @if(Session::get('usuario')['rol'] === 'Administrador')
                        <td class="py-2 px-3">
                            @if(!$prestamo->fecha_devolucion)
                            <form action="{{ route('prestamos.devolver', $prestamo->id) }}" method="POST" onsubmit="return confirm('¿Confirmas la devolución de este artículo?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-green-600 hover:bg-green-800 text-white px-3 py-1 rounded text-sm font-bold">Devolver</button>
                            </form>
                            @else
                            <form action="{{ route('prestamos.destroy', $prestamo->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este préstamo devuelto?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-800 text-white px-3 py-1 rounded text-sm font-bold">Eliminar</button>
                            </form>
                            @endif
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
