<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaController extends Controller
{
    public function show(Media $media)
    {
        if (!Auth::check()) {
            abort(403, 'Accès refusé');
        }

        $disk = $media->disk;
        $path = $media->getPath();

        if (!Storage::disk($disk)->exists($media->getPathRelativeToRoot())) {
            abort(404, 'Fichier introuvable');
        }

        return response()->file($path, [
            'Content-Type' => $media->mime_type,
            'Content-Disposition' => 'inline; filename="' . $media->file_name . '"',
        ]);
    }
}
