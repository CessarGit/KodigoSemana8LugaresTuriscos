<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Turismo El Salvador</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans">
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-3xl font-bold text-center text-blue-900 mb-8">Descubre El Salvador</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($lugares as $lugar)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <img src="{{ $lugar['imagen'] }}" alt="{{ $lugar['nombre'] }}" class="w-full h-48 object-cover">
                    <div class="p-5">
                        <span class="text-xs font-bold text-blue-600 uppercase">{{ $lugar['departamento'] }}</span>
                        <h2 class="text-xl font-bold mt-1 mb-2">{{ $lugar['nombre'] }}</h2>
                        <p class="text-slate-600 text-sm mb-4">{{ Str::limit($lugar['descripcion'], 90) }}</p>
                        <a href="{{ route('lugares.show', $lugar['slug']) }}" 
                           class="inline-block bg-blue-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-blue-700">
                           Ver detalle
                        </a>
                    </div>
                </div>
            @empty
                <p class="col-span-3 text-center">No hay lugares turísticos disponibles.</p>
            @endforelse
        </div>
    </div>
</body>
</html>