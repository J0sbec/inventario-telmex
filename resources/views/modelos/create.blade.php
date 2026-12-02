<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Crear Modelo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-black min-h-screen flex flex-col">
    @include('partials.navbar')

    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md mx-auto mt-10">
        <h1 class="text-2xl font-bold text-center text-[#0071BC] mb-6">Crear Modelo</h1>

        <form action="{{ route('modelos.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            <div>
                <label for="nombre" class="font-semibold block mb-1">Nombre del modelo:</label>
                <input type="text" name="nombre" id="nombre" required
                    class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-[#0071BC]" />
            </div>

            <div class="flex flex-col sm:flex-row gap-4 mt-4">
                <button type="submit"
                    class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded-md w-full">
                    Guardar
                </button>
                <a href="{{ route('modelos.index') }}"
                    class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md w-full text-center">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</body>

</html>
