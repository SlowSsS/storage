<?php

namespace Tests\Feature;

use App\Models\Doc;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CloudFileManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_to_photos(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('photos.index'));
    }

    public function test_photos_crud_and_physical_file_cleanup(): void
    {
        Storage::fake('public');

        // Upload photo
        $firstImage = UploadedFile::fake()->image('playa.jpg', 400, 300);
        $response = $this->post(route('photos.store'), [
            'title' => 'Atardecer en la playa',
            'photo' => $firstImage,
        ]);

        $response->assertRedirect(route('photos.index'));
        $response->assertSessionHas('success');

        $photo = Photo::first();
        $this->assertNotNull($photo);
        $this->assertSame('Atardecer en la playa', $photo->title);
        $this->assertStringStartsWith('photos/', $photo->path);
        Storage::disk('public')->assertExists($photo->path);

        // Display photo on /photos
        $indexResponse = $this->get(route('photos.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Atardecer en la playa');
        $indexResponse->assertSee('storage/' . $photo->path);
        $indexResponse->assertSee(route('docs.index'));

        // Replace photo and verify old physical file is deleted
        $oldPath = $photo->path;
        $secondImage = UploadedFile::fake()->image('montana.png', 500, 400);
        $updateResponse = $this->put(route('photos.update', $photo), [
            'title' => 'Amanecer en la montaña',
            'photo' => $secondImage,
        ]);

        $updateResponse->assertRedirect(route('photos.index'));
        $updateResponse->assertSessionHas('success');

        $photo->refresh();
        $this->assertSame('Amanecer en la montaña', $photo->title);
        $this->assertNotSame($oldPath, $photo->path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($photo->path);

        // Delete photo and verify physical file is deleted
        $currentPath = $photo->path;
        $deleteResponse = $this->delete(route('photos.destroy', $photo));

        $deleteResponse->assertRedirect(route('photos.index'));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseCount('photos', 0);
        Storage::disk('public')->assertMissing($currentPath);
    }

    public function test_photos_validation_rejects_invalid_files_and_missing_fields(): void
    {
        Storage::fake('public');

        // Missing fields
        $this->post(route('photos.store'), [])
            ->assertSessionHasErrors(['title', 'photo']);

        // Non-image file (PDF)
        $pdf = UploadedFile::fake()->create('no-es-imagen.pdf', 100, 'application/pdf');
        $this->post(route('photos.store'), [
            'title' => 'Archivo incorrecto',
            'photo' => $pdf,
        ])->assertSessionHasErrors(['photo']);

        // Oversized image (> 5120 KB)
        $bigImage = UploadedFile::fake()->image('grande.jpg')->size(6000);
        $this->post(route('photos.store'), [
            'title' => 'Imagen muy grande',
            'photo' => $bigImage,
        ])->assertSessionHasErrors(['photo']);

        $this->assertDatabaseCount('photos', 0);
    }

    public function test_docs_crud_new_tab_link_and_physical_file_cleanup(): void
    {
        Storage::fake('public');

        // Upload PDF
        $firstPdf = UploadedFile::fake()->create('contrato.pdf', 200, 'application/pdf');
        $response = $this->post(route('docs.store'), [
            'title' => 'Contrato 2026',
            'doc' => $firstPdf,
        ]);

        $response->assertRedirect(route('docs.index'));
        $response->assertSessionHas('success');

        $doc = Doc::first();
        $this->assertNotNull($doc);
        $this->assertSame('Contrato 2026', $doc->title);
        $this->assertStringStartsWith('docs/', $doc->path);
        Storage::disk('public')->assertExists($doc->path);

        // List PDF on /docs with target="_blank"
        $indexResponse = $this->get(route('docs.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('Contrato 2026');
        $indexResponse->assertSee('storage/' . $doc->path);
        $indexResponse->assertSee('target="_blank"', false);
        $indexResponse->assertSee(route('photos.index'));

        // Replace PDF and verify old physical file is deleted
        $oldPath = $doc->path;
        $secondPdf = UploadedFile::fake()->create('contrato_v2.pdf', 250, 'application/pdf');
        $updateResponse = $this->put(route('docs.update', $doc), [
            'title' => 'Contrato 2026 v2',
            'doc' => $secondPdf,
        ]);

        $updateResponse->assertRedirect(route('docs.index'));
        $updateResponse->assertSessionHas('success');

        $doc->refresh();
        $this->assertSame('Contrato 2026 v2', $doc->title);
        $this->assertNotSame($oldPath, $doc->path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($doc->path);

        // Delete PDF and verify physical file is deleted
        $currentPath = $doc->path;
        $deleteResponse = $this->delete(route('docs.destroy', $doc));

        $deleteResponse->assertRedirect(route('docs.index'));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseCount('docs', 0);
        Storage::disk('public')->assertMissing($currentPath);
    }

    public function test_docs_validation_rejects_invalid_files_and_missing_fields(): void
    {
        Storage::fake('public');

        // Missing fields
        $this->post(route('docs.store'), [])
            ->assertSessionHasErrors(['title', 'doc']);

        // Non-PDF file (image)
        $image = UploadedFile::fake()->image('foto.png');
        $this->post(route('docs.store'), [
            'title' => 'Imagen en docs',
            'doc' => $image,
        ])->assertSessionHasErrors(['doc']);

        // Oversized PDF (> 10240 KB)
        $bigPdf = UploadedFile::fake()->create('enorme.pdf', 11000, 'application/pdf');
        $this->post(route('docs.store'), [
            'title' => 'PDF enorme',
            'doc' => $bigPdf,
        ])->assertSessionHasErrors(['doc']);

        $this->assertDatabaseCount('docs', 0);
    }
}
