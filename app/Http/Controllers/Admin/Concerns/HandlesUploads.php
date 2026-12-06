<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

trait HandlesUploads
{
    /**
     * Move an uploaded image directly into the public folder and return its
     * relative path (e.g. uploads/2026/12/abc123.jpg).
     */
    protected function uploadImage(Request $request, string $field, ?string $old = null): ?string
    {
        /** @var UploadedFile|null $file */
        $file = $request->file($field);

        if (! $file) {
            return $old;
        }

        $this->deleteImage($old);

        $relativeDir = 'uploads/'.date('Y/m');
        $directory = public_path($relativeDir);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $name = $file->hashName();
        $file->move($directory, $name);

        return $relativeDir.'/'.$name;
    }

    protected function deleteImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/')) {
            return;
        }

        $fullPath = public_path($path);

        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
