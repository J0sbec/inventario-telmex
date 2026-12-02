<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Listado de Registros</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/exportarExcel.js') }}"></script>

</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    @include('partials.navbar')

    <main class="flex-grow flex justify-center px-4 pt-6 pb-10">
        <div class="bg-white rounded-xl shadow-md p-6 w-[95vw] max-w-full">

            <h1 class="text-3xl font-bold text-center text-[#0071BC] mb-8">Listado de Registros</h1>

            <!-- Botones de navegación -->
            <div class="flex flex-wrap justify-center gap-4 mb-6">
                <a href="{{ route('index') }}"
                    class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded transition">
                    Regresar al menú
                </a>

                @if(Session::get('usuario')['rol'] === 'Administrador')
                <a href="{{ route('registros.create') }}"
                    class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded transition">
                    Crear nuevo registro
                </a>
                @endif
            </div>

            <button onclick="exportTableToExcel('tabla-registros')"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition">
                Exportar a Excel
            </button>



            <!-- Formulario de búsqueda -->
            <form method="GET" action="{{ route('registros.index') }}" class="flex flex-wrap justify-center gap-4 mb-6">
                <input type="text" name="buscar" placeholder="Buscar registro..." value="{{ request('buscar') }}"
                    class="px-4 py-2 w-full sm:w-64 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
                <button type="submit"
                    class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded transition">
                    Buscar
                </button>
            </form>

            @if($registros->isEmpty())
            <div class="text-center text-red-600 font-bold">No se encontraron registros.</div>
            @else
            <div class="rounded-md">
                <table id="tabla-registros" class="w-full table-fixed border-collapse text-sm md:text-base">
                    <thead>
                        <tr class="bg-[#0071BC] text-white text-center text-sm md:text-base">
                            <th class="py-3 px-2 w-[4%]">ID</th>
                            <th class="py-3 px-2 w-[14%]">Artículo</th>
                            <th class="py-3 px-2 w-[10%]">Marca</th>
                            <th class="py-3 px-2 w-[10%]">Modelo</th>
                            <th class="py-3 px-2 w-[18%]">Número de Serie</th>
                            <th class="py-3 px-2 w-[10%]">Estado</th>
                            <th class="py-3 px-2 w-[12%]">Ubicación</th>
                            <th class="py-3 px-2 w-[6%]">Cantidad</th>
                            <th class="py-3 px-2 w-[8%]">Observaciones</th>
                            @if(Session::get('usuario')['rol'] === 'Administrador')
                            <th class="py-3 px-2 w-[8%]">Acciones</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($registros as $registro)
                        <tr class="text-center border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-2 px-3">{{ $registro->id }}</td>
                            <td class="py-2 px-3">{{ $registro->articulo }}</td>
                            <td class="py-2 px-3">{{ $registro->marca->nombre ?? 'N/A' }}</td>
                            <td class="py-2 px-3">{{ $registro->modelo->nombre ?? 'N/A' }}</td>
                            <td class="py-2 px-3">{{ $registro->num_serie }}</td>
                            <td class="py-2 px-3">{{ $registro->estado->nombre ?? 'N/A' }}</td>
                            <td class="py-2 px-3">{{ $registro->location->nombre ?? 'N/A' }}</td>
                            <td class="py-2 px-3">{{ $registro->cantidad }}</td>
                            <td class="py-2 px-3">{{ $registro->observaciones }}</td>
                            @if(Session::get('usuario')['rol'] === 'Administrador')
                            <td class="py-2 px-3">
                                <div class="flex flex-col items-center gap-2 md:flex-row md:justify-center">
                                    <a href="{{ route('registros.edit', $registro->id) }}"
                                        class="text-blue-700 hover:underline font-semibold">
                                        Editar
                                    </a>
                                    <form action="{{ route('registros.destroy', $registro->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Estás seguro de eliminar este registro?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-800 text-white px-3 py-1 rounded text-sm font-bold">
                                            Borrar
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </main>

</body>


</html>