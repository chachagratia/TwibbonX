<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Photo;
use Illuminate\Support\Facades\Auth;

class CaptureController extends Controller
{
    /**
     * Simpan hasil capture Twibbon ke server + database
     */
    public function save(Request $request)
    {
        $request->validate([
            'image' => 'required'
        ]);

        $image = str_replace('data:image/png;base64,', '', $request->image);
        $image = str_replace(' ', '+', $image);

        $fileName = 'twibbon_' . time() . '.png';
        $path = public_path('uploads');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        try {
            // Simpan file ke server
            File::put($path . '/' . $fileName, base64_decode($image));

            // Simpan info ke database
            Photo::create([
                'user_id' => Auth::id(),
                'image_path' => 'uploads/' . $fileName,
                'taken_at' => now()
            ]);

            // Balikin response ke frontend
            return response()->json([
                'success' => true,
                'message' => 'Twibbon berhasil disimpan 💚',
                'image_url' => asset('uploads/' . $fileName)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }
}
