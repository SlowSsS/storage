@extends('layouts.app')

@section('title', 'Galería de Imágenes · NubeBox')

@section('content')
    <div class="page-header">
        <h1>Galería de Imágenes</h1>
        <p>Sube, visualiza, reemplaza o elimina tus imágenes almacenadas en la nube.</p>
    </div>

    <section class="card" aria-labelledby="upload-photo-heading">
        <h2 id="upload-photo-heading">Subir nueva imagen</h2>
        <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data" class="upload-form">
            @csrf

            <div class="form-group">
                <label for="title">Título</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Ej. Vacaciones en la playa"
                    maxlength="255"
                    required
                >
            </div>

            <div class="form-group">
                <label for="photo">Archivo de imagen</label>
                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                    required
                >
                <span class="hint">Formatos permitidos: JPG, JPEG, PNG, GIF, WEBP. Máx. 5 MB.</span>
            </div>

            <button type="submit" class="btn btn-primary">Subir imagen</button>
        </form>
    </section>

    @if ($photos->isEmpty())
        <div class="empty-state">
            <p>Todavía no hay imágenes en tu galería. ¡Sube la primera usando el formulario superior!</p>
        </div>
    @else
        <section class="photo-grid" aria-label="Listado de imágenes">
            @foreach ($photos as $photo)
                <article class="photo-card">
                    <div class="photo-preview">
                        <img
                            src="{{ asset('storage/' . $photo->path) }}"
                            alt="{{ $photo->title }}"
                            loading="lazy"
                        >
                    </div>

                    <div class="photo-body">
                        <div>
                            <h3 class="item-title">{{ $photo->title }}</h3>
                            <p class="item-meta">Subida el {{ $photo->created_at?->format('d/m/Y H:i') }}</p>
                        </div>

                        <div class="actions-row">
                            <a href="{{ asset('storage/' . $photo->path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                Ver tamaño completo
                            </a>

                            <form
                                action="{{ route('photos.destroy', $photo) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar esta imagen? Esta acción también borrará el archivo del servidor.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </div>

                        <details class="replace-box">
                            <summary>Reemplazar imagen</summary>
                            <form
                                action="{{ route('photos.update', $photo) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="replace-form"
                            >
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="title-{{ $photo->id }}">Título</label>
                                    <input
                                        type="text"
                                        id="title-{{ $photo->id }}"
                                        name="title"
                                        value="{{ $photo->title }}"
                                        maxlength="255"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="photo-{{ $photo->id }}">Nueva imagen</label>
                                    <input
                                        type="file"
                                        id="photo-{{ $photo->id }}"
                                        name="photo"
                                        accept="image/jpeg,image/png,image/gif,image/webp"
                                        required
                                    >
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm">Guardar reemplazo</button>
                            </form>
                        </details>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endsection
