<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MediaController extends Controller
{
    /**
     * Upload an image or document and return its public URL.
     * Used by the admin MediaField component for every content image / CV.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:6144'],
            'folder' => ['required', 'string', 'in:avatars,hero,projects,blog,settings,documents'],
        ]);

        $file = $validated['file'];
        $folder = $validated['folder'];

        $allowed = $folder === 'documents'
            ? ['pdf', 'doc', 'docx']
            : ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        $extension = strtolower($file->getClientOriginalExtension() ?: (string) $file->extension());

        if (! in_array($extension, $allowed, true)) {
            throw ValidationException::withMessages([
                'file' => $folder === 'documents'
                    ? 'Only PDF, DOC or DOCX files are allowed.'
                    : 'Only JPG, PNG, WebP or GIF images are allowed.',
            ]);
        }

        $path = $file->store('uploads/'.$folder, 'public');

        return response()->json([
            'url' => '/storage/'.ltrim($path, '/'),
            'name' => $file->getClientOriginalName(),
        ]);
    }
}
