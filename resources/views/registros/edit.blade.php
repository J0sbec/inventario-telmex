<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-black min-h-screen flex flex-col">

    @include('partials.navbar')

    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-2xl mx-auto mt-10">
        <h1 class="text-2xl font-bold text-center text-[#0071BC] mb-6">Editar Registro</h1>

        <a href="{{ route('registros.index') }}" class="text-white bg-gray-600 hover:bg-gray-700 font-bold py-2 px-4 rounded-md inline-block mb-6 text-center">
            Regresar
        </a>

        <form action="{{ route('registros.update', $registro->id) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div>
                <label for="articulo" class="font-semibold block mb-1">Artículo:</label>
                <input type="text" id="articulo" name="articulo" value="{{ $registro->articulo }}" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]" />
            </div>

            <div>
                <label for="id_marca" class="font-semibold block mb-1">Marca:</label>
                <select id="id_marca" name="id_marca" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]">
                    <option value="" disabled>Seleccione una marca</option>
                    @foreach($marcas as $marca)
                    <option value="{{ $marca->id }}" {{ $marca->id == $registro->id_marca ? 'selected' : '' }}>
                        {{ $marca->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="id_modelo" class="font-semibold block mb-1">Modelo:</label>
                <select id="id_modelo" name="id_modelo" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]">
                    <option value="" disabled>Seleccione un modelo</option>
                    @foreach($modelos as $modelo)
                    <option value="{{ $modelo->id }}" {{ $modelo->id == $registro->id_modelo ? 'selected' : '' }}>
                        {{ $modelo->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="num_serie" class="font-semibold block mb-1">Número de Serie:</label>
                <input type="text" id="num_serie" name="num_serie" value="{{ $registro->num_serie }}" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]" />
            </div>

            <div>
                <label for="id_estado" class="font-semibold block mb-1">Estado:</label>
                <select id="id_estado" name="id_estado" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]">
                    <option value="" disabled>Seleccione un estado</option>
                    @foreach($estados as $estado)
                    <option value="{{ $estado->id }}" {{ $estado->id == $registro->id_estado ? 'selected' : '' }}>
                        {{ $estado->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="id_location" class="font-semibold block mb-1">Ubicación:</label>
                <select id="id_location" name="id_location" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]">
                    <option value="" disabled>Seleccione una ubicación</option>
                    @foreach($locations as $location)
                    <option value="{{ $location->id }}" {{ $location->id == $registro->id_location ? 'selected' : '' }}>
                        {{ $location->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="cantidad" class="font-semibold block mb-1">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" value="{{ $registro->cantidad }}" min="1" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]" />
            </div>

            <div>
                <label for="observaciones" class="font-semibold block mb-1">Observaciones:</label>
                <textarea id="observaciones" name="observaciones" rows="3"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-[#0071BC]">{{ $registro->observaciones }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 mt-4">
                <button type="submit"
                    class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded-md w-full">
                    Actualizar
                </button>
                <a href="{{ route('registros.index') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md w-full text-center">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</body>

</html>
