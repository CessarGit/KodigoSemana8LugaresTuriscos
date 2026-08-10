<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $lugar['nombre'] }} - Turismo El Salvador</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans">
    <div class="max-w-3xl mx-auto p-6">
        <a href="{{ route('lugares.index') }}" class="text-blue-600 hover:underline mb-4 inline-block">&larr; Volver al catálogo</a>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <img src="{{ $lugar['imagen'] }}" alt="{{ $lugar['nombre'] }}" class="w-full h-64 object-cover">
            <div class="p-6">
                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $lugar['categoria'] }}</span>
                <h1 class="text-3xl font-bold my-2">{{ $lugar['nombre'] }}</h1>
                <p class="text-sm text-gray-500 mb-4">Ubicación: {{ $lugar['departamento'] }}, El Salvador</p>
                <p class="text-sm text-gray-500 mb-4">Precio: {{ $lugar['Precio'] }}</p>
                <p class="text-gray-700 leading-relaxed">{{ $lugar['descripcion'] }}</p>
            </div>
        </div>
    </div>
</body>
</html>