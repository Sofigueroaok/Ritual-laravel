<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RITUAL — Cosmetica Natural</title>

</head>
<body>

<x-layout>
    <x-slot:title>RITUAL — Cosmetica Natural</x-slot:title>

    {{-- 1. Presentación de la marca --}}
    <section class="card-ritual section" style="text-align: center; padding: 3rem 1.5rem;">
        <div>
            <span class="badge-category">Botánica & Autocuidado </span>
            <h1>Transformá tu rutina diaria en un ritual sagrado</h1>
            <p style="max-width: 680px; margin-inline: auto;">
                En <strong>RITUAL</strong> creamos boxes mensuales de <strong>skincare, cuidado corporal y capilar</strong> elaboradas con extractos herbales, aceites esenciales puros, inspirada en la naturaleza y la magia lunar.
            </p>
            <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('boxes.index') }}" class="btn btn-primary">Ver Boxes</a>
                <a href="{{ route('posts.index') }}" class="btn btn-outline-green">Blog</a>
            </div>
        </div>
    </section>

    {{-- 2. Sección Productos Destacados --}}
    <section class="section">
        <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
            <h2>Boxes Destacadas</h2>
            <a href="{{ route('boxes.index') }}">Ver catálogo completo →</a>
        </div>

        <div class="grid-boxes">
            @foreach ($boxesDestacadas as $box)
                <article class="card-ritual">
                    <div>
                        <span class="badge-category">{{ $box->categoria }}</span>
                        <h3>{{ $box->nombre }}</h3>
                        <p>{{ $box->descripcion }}</p>
                    </div>
                    <div>
                        <div class="price-tag">${{ number_format($box->precio, 0, ',', '.') }}</div>
                        <a href="{{ route('boxes.show', $box->id) }}" class="btn btn-outline-green">Ver detalle de la box</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 3. Sección Blog / Novedades --}}
    <section class="section">
        <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
            <h2>Novedades del Grimorio</h2>
            <a href="{{ route('posts.index') }}">Ver todos los artículos →</a>
        </div>

        <div class="grid-boxes">
            @foreach ($ultimosPosts as $post)
                <article class="card-ritual">
                    <div>
                        <span class="badge-category">{{ $post->categoria }}</span>
                        <h3>
                            <a href="{{ route('posts.show', $post->slug) }}">{{ $post->titulo }}</a>
                        </h3>
                        <p style="font-size: 0.85rem; color: var(--color-text-muted);">
                            Por {{ $post->autor }} • {{ $post->created_at->format('d/m/Y') }}
                        </p>
                        <p>{{ $post->resumen }}</p>
                    </div>
                    <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-outline-green">Leer nota completa</a>
                </article>
            @endforeach
        </div>
    </section>
</x-layout>

</body>
</html>