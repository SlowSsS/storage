<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DocController extends Controller
{
    /**
     * Muestra el listado de documentos PDF.
     */
    public function index(): View
    {
        try {
            $docs = Doc::latest()->get();

            return view('docs.index', compact('docs'));
        } catch (\Throwable $e) {
            Log::error('Error al listar los documentos: ' . $e->getMessage());
            session()->flash('error', 'No se pudieron cargar los documentos. Inténtalo de nuevo más tarde.');

            return view('docs.index', ['docs' => collect()]);
        }
    }

    /**
     * Sube un nuevo archivo PDF al disco public/docs y guarda el registro en BD.
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'doc' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
            ], [
                'title.required' => 'El título del documento es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'doc.required' => 'Debes seleccionar un archivo PDF para subir.',
                'doc.file' => 'El archivo subido no es válido.',
                'doc.mimes' => 'Solo se permiten archivos en formato PDF.',
                'doc.mimetypes' => 'El archivo debe tener un tipo MIME válido de PDF.',
                'doc.max' => 'El documento PDF no puede superar los 10 MB.',
            ]);

            $path = $request->file('doc')->store('docs', 'public');

            try {
                Doc::create([
                    'title' => $validated['title'],
                    'path' => $path,
                ]);
            } catch (\Throwable $dbException) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }

                throw $dbException;
            }

            return redirect()
                ->route('docs.index')
                ->with('success', 'Documento PDF subido correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Error al subir el documento: ' . $e->getMessage());

            return redirect()
                ->route('docs.index')
                ->with('error', 'Ocurrió un error al subir el documento. Inténtalo de nuevo.');
        }
    }

    /**
     * Reemplaza un documento PDF existente y elimina el archivo físico anterior.
     */
    public function update(Request $request, Doc $doc): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'title' => ['sometimes', 'required', 'string', 'max:255'],
                'doc' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:10240'],
            ], [
                'title.required' => 'El título del documento es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'doc.required' => 'Debes seleccionar un nuevo archivo PDF para reemplazar el actual.',
                'doc.file' => 'El archivo subido no es válido.',
                'doc.mimes' => 'Solo se permiten archivos en formato PDF.',
                'doc.mimetypes' => 'El archivo debe tener un tipo MIME válido de PDF.',
                'doc.max' => 'El documento PDF no puede superar los 10 MB.',
            ]);

            $oldPath = $doc->path;
            $newPath = $request->file('doc')->store('docs', 'public');

            try {
                $doc->update([
                    'title' => $validated['title'] ?? $doc->title,
                    'path' => $newPath,
                ]);
            } catch (\Throwable $dbException) {
                if ($newPath && Storage::disk('public')->exists($newPath)) {
                    Storage::disk('public')->delete($newPath);
                }

                throw $dbException;
            }

            if ($oldPath && $oldPath !== $newPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            return redirect()
                ->route('docs.index')
                ->with('success', 'Documento PDF reemplazado correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Error al reemplazar el documento: ' . $e->getMessage());

            return redirect()
                ->route('docs.index')
                ->with('error', 'Ocurrió un error al reemplazar el documento. Inténtalo de nuevo.');
        }
    }

    /**
     * Elimina el registro del documento y su archivo físico en el servidor.
     */
    public function destroy(Doc $doc): RedirectResponse
    {
        try {
            $path = $doc->path;

            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            $doc->delete();

            return redirect()
                ->route('docs.index')
                ->with('success', 'Documento PDF eliminado correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error al eliminar el documento: ' . $e->getMessage());

            return redirect()
                ->route('docs.index')
                ->with('error', 'Ocurrió un error al eliminar el documento. Inténtalo de nuevo.');
        }
    }
}
