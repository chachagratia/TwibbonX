<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class PhotoController extends Controller
{
    // READ - List Foto
    public function index(Request $request)
    {
        $query = Photo::where('user_id', Auth::id());

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('image_path', 'like', "%$search%");
        }

        $photos = $query->orderBy('created_at', 'desc')->paginate(6);

        return view('photos.index', compact('photos'));
    }
    // UPDATE Caption
public function update(Request $request, $id)
{
    $request->validate([
        'caption' => 'nullable|string|max:255',
    ]);

    $photo = Photo::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $photo->update([
        'caption' => $request->caption,
    ]);

    return redirect()->back()->with('success', 'Caption berhasil diupdate ✏️');
}


    // DELETE Foto
    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);

        // Hapus file fisik
        if (file_exists(public_path($photo->image_path))) {
            unlink(public_path($photo->image_path));
        }

        // Hapus dari database
        $photo->delete();

        return redirect()->back()->with('success', 'Foto berhasil dihapus 🗑️💚');
    }
}
