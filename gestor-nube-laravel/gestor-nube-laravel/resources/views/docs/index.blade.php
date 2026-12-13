@extends('layouts.app')

@section('title', 'Gestor de Documentos PDF · NubeBox')

@section('content')
    <div class="page-header">
        <h1>Gestor de Documentos PDF</h1>
        <p>Sube, consulta en una nueva pestaña, reemplaza o elimina tus documentos PDF.</p>
    </div>

    <section class="card" aria-labelledby="upload-doc-heading">
        <h2 id="upload-doc-heading">Subir nuevo documento PDF</h2>
        <form action="{{ route('docs.store') }}" method="POST" enctype="multipart/form-data" class="upload-form">
            @csrf

            <div class="form-group">
                <label for="title">Título</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Ej. Contrato de servicios 2026"
                    maxlength="255"
                    required
                >
            </div>

            <div class="form-group">
                <label for="doc">Archivo PDF</label>
                <input
                    type="file"
                    id="doc"
                    name="doc"
                    accept="application/pdf,.pdf"
                    required
                >
                <span class="hint">Solo formato PDF. Tamaño máximo: 10 MB.</span>
            </div>

            <button type="submit" class="btn btn-primary">Subir PDF</button>
        </form>
    </section>

    @if ($docs->isEmpty())
        <div class="empty-state">
            <p>Todavía no hay documentos PDF guardados. ¡Sube el primero usando el formulario superior!</p>
        </div>
    @else
        <section class="doc-list" aria-label="Listado de documentos PDF">
            @foreach ($docs as $doc)
                <article class="doc-item">
                    <div class="doc-top">
                        <div>
                            <a
                                href="{{ asset('storage/' . $doc->path) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="doc-link"
                                title="Abrir documento PDF en una nueva pestaña"
                            >
                                <span class="pdf-badge">PDF</span>
                                <span>{{ $doc->title }}</span>
                            </a>
                            <p class="item-meta">Subido el {{ $doc->created_at?->format('d/m/Y H:i') }}</p>
                        </div>

                        <div class="actions-row">
                            <a
                                href="{{ asset('storage/' . $doc->path) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-secondary btn-sm"
                            >
                                Abrir en nueva pestaña ↗
                            </a>

                            <form
                                action="{{ route('docs.destroy', $doc) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este documento PDF? Esta acción también borrará el archivo del servidor.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </div>
                    </div>

                    <details class="replace-box">
                        <summary>Reemplazar documento PDF</summary>
                        <form
                            action="{{ route('docs.update', $doc) }}"
                            method="POST"
                            enctype="multipart/form-data"
                            class="replace-form"
                        >
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="doc-title-{{ $doc->id }}">Título</label>
                                <input
                                    type="text"
                                    id="doc-title-{{ $doc->id }}"
                                    name="title"
                                    value="{{ $doc->title }}"
                                    maxlength="255"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="doc-file-{{ $doc->id }}">Nuevo archivo PDF</label>
                                <input
                                    type="file"
                                    id="doc-file-{{ $doc->id }}"
                                    name="doc"
                                    accept="application/pdf,.pdf"
                                    required
                                >
                            </div>

                            <div>
                                <button type="submit" class="btn btn-primary btn-sm">Guardar reemplazo</button>
                            </div>
                        </form>
                    </details>
                </article>
            @endforeach
        </section>
    @endif
@endsection
