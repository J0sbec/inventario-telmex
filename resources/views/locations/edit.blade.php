<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Editar Zona</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen text-black">
  @include('partials.navbar')

  <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md mx-auto mt-10">
    <h1 class="text-2xl font-bold text-center text-[#0071BC] mb-6">Editar Zona</h1>

    <form action="{{ route('locations.update', $location->id) }}" method="POST" class="flex flex-col gap-4">
      @csrf
      @method('PUT')

      <div>
        <label for="nombre" class="block font-semibold mb-1">Nombre:</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $location->nombre) }}" required
          class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-[#0071BC]" />
      </div>

      <div>
        <label for="piso" class="block font-semibold mb-1">Piso:</label>
        <input type="text" name="piso" id="piso" value="{{ old('piso', $location->piso) }}" required maxlength="2"
          class="w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-[#0071BC]" />
      </div>

      <div class="flex flex-col sm:flex-row gap-4 mt-4">
        <button type="submit"
          class="bg-[#0071BC] hover:bg-[#005c9d] text-white font-bold py-2 px-4 rounded-md w-full">Actualizar</button>
        <a href="{{ route('locations.index') }}"
          class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-md w-full text-center">Cancelar</a>
      </div>
    </form>
  </div>
</body>

</html>
