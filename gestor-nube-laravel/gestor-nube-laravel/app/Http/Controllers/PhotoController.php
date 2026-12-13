<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PhotoController extends Controller
{
    /**
     * Muestra la galería de imágenes.
     */
    public function index(): View
    {
        try {
            $photos = Photo::latest()->get();

            return view('photos.index', compact('photos'));
        } catch (\Throwable $e) {
            Log::error('Error al listar las imágenes: ' . $e->getMessage());
            session()->flash('error', 'No se pudieron cargar las imágenes. Inténtalo de nuevo más tarde.');

            return view('photos.index', ['photos' => collect()]);
        }
    }

    /**
     * Sube una nueva imagen al disco public/photos y guarda el registro en BD.
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            ], [
                'title.required' => 'El título de la imagen es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'photo.required' => 'Debes seleccionar una imagen para subir.',
                'photo.image' => 'El archivo seleccionado debe ser una imagen válida.',
                'photo.mimes' => 'La imagen debe estar en formato JPG, JPEG, PNG, GIF o WEBP.',
                'photo.max' => 'La imagen no puede superar los 5 MB.',
            ]);

            $path = $request->file('photo')->store('photos', 'public');

            try {
                Photo::create([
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
                ->route('photos.index')
                ->with('success', 'Imagen subida correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Error al subir la imagen: ' . $e->getMessage());

            return redirect()
                ->route('photos.index')
                ->with('error', 'Ocurrió un error al subir la imagen. Inténtalo de nuevo.');
        }
    }

    /**
     * Reemplaza una imagen existente y elimina el archivo físico anterior.
     */
    public function update(Request $request, Photo $photo): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'title' => ['sometimes', 'required', 'string', 'max:255'],
                'photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            ], [
                'title.required' => 'El título de la imagen es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'photo.required' => 'Debes seleccionar la nueva imagen para reemplazar la actual.',
                'photo.image' => 'El archivo seleccionado debe ser una imagen válida.',
                'photo.mimes' => 'La imagen debe estar en formato JPG, JPEG, PNG, GIF o WEBP.',
                'photo.max' => 'La imagen no puede superar los 5 MB.',
            ]);

            $oldPath = $photo->path;
            $newPath = $request->file('photo')->store('photos', 'public');

            try {
                $photo->update([
                    'title' => $validated['title'] ?? $photo->title,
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
                ->route('photos.index')
                ->with('success', 'Imagen reemplazada correctamente.');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Error al reemplazar la imagen: ' . $e->getMessage());

            return redirect()
                ->route('photos.index')
                ->with('error', 'Ocurrió un error al reemplazar la imagen. Inténtalo de nuevo.');
        }
    }

    /**
     * Elimina el registro de la imagen y su archivo físico en el servidor.
     */
    public function destroy(Photo $photo): RedirectResponse
    {
        try {
            $path = $photo->path;

            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            $photo->delete();

            return redirect()
                ->route('photos.index')
                ->with('success', 'Imagen eliminada correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error al eliminar la imagen: ' . $e->getMessage());

            return redirect()
                ->route('photos.index')
                ->with('error', 'Ocurrió un error al eliminar la imagen. Inténtalo de nuevo.');
        }
    }
}
