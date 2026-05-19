<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function destroy(Attachment $attachment)
    {
        if (Storage::disk('public')->exists($attachment->filepath)) {

            Storage::disk('public')->delete($attachment->filepath);

        }

        $attachment->delete();

        return back()->with('success', 'Archivo eliminado correctamente');
    }
}