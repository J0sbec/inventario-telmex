<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Realizar Préstamo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-black min-h-screen flex flex-col">
    @include('partials.navbar')

    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-xl mx-auto mt-10">
        <h1 class="text-2xl font-bold text-center text-[#0071BC] mb-6">Realizar Préstamo</h1>

        <form action="{{ route('prestamos.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            <div>
                <label for="id_articulo" class="font-semibold block mb-1">Seleccionar artículo:</label>
                <select id="id_articulo" name="id_articulo" required
                    class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-[#0071BC]">
                    <option value="" disabled selected>-- Selecciona un artículo --</option>
                    @foreach($articulos as $articulo)
                        <option value="{{ $articulo->id }}">
                            {{ $articulo->articulo }} - {{ $articulo->num_serie }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="persona_a_prestar" class="font-semibold block mb-1">Nombre de la persona a prestar:</label>
                <input type="text" id="persona_a_prestar" name="persona_a_prestar" required
                    class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-[#0071BC]" />
            </div>

            <div class="flex flex-col sm:flex-row gap-4 mt-4">
                <button type="submit"
                    class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded-md w-full">
                    Guardar Préstamo
                </button>
                <a href="{{ route('prestamos.index') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md w-full text-center">
                    Regresar
                </a>
            </div>
        </form>
    </div>
</body>

</html>
