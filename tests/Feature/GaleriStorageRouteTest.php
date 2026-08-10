<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriStorageRouteTest extends TestCase
{
    public function test_storage_galeri_route_serves_existing_image(): void
    {
        $source = storage_path('app/public/galeri/1780576581.jpg');
        $content = file_get_contents($source);

        Storage::disk('public')->put('galeri/test-image.jpg', $content);

        $response = $this->get('/galeri/foto/test-image.jpg');

        $response->assertOk();
        $response->assertHeader('content-type', 'image/jpeg');
    }

    public function test_logo_route_serves_logo_from_public_folder(): void
    {
        $this->assertFileExists(public_path('logo-tk.png'));

        $response = $this->get('/logo/logo-tk.png');

        $response->assertOk();
        $response->assertHeader('content-type', 'image/png');
    }
}
