<?php

namespace App\Http\Controllers;

use App\Models\Artifact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Schema::hasTable('artifacts')) {
            $artifacts = collect([]);
        } else {
            $artifacts = Artifact::all();
        }
        
        return view('admin.dashboard', compact('artifacts'));
    }

    public function createArtifact()
    {
        return view('admin.create-artifact');
    }

    public function storeArtifact(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:Upacara Spiritual,Kirab Pusaka,Kirab Kebo Bule',
            'title' => 'required|string|max:255',
            'description' => 'required',
            'philosophy' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|mimes:mp4,mov,avi,mkv|max:102400',
        ]);

        $data = [
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'philosophy' => $validated['philosophy'] ?? null,
        ];

        // Upload gambar - simpan path
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('artifacts/images', 'public');
            $data['image_path'] = $imagePath;  // simpan path
        }

        // Upload video - simpan path
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('artifacts/videos', 'public');
            $data['video_path'] = $videoPath;  // simpan path
        }

        Artifact::create($data);
        return redirect()->route('admin.dashboard')->with('success', 'Artefak berhasil ditambahkan');
    }

    public function editArtifact($id)
    {
        $artifact = Artifact::findOrFail($id);
        return view('admin.edit-artifact', compact('artifact'));
    }

    public function updateArtifact(Request $request, $id)
    {
        $artifact = Artifact::findOrFail($id);
        
        $validated = $request->validate([
            'category' => 'required|in:Upacara Spiritual,Kirab Pusaka,Kirab Kebo Bule',
            'title' => 'required|string|max:255',
            'description' => 'required',
            'philosophy' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|mimes:mp4,mov,avi,mkv|max:102400',
        ]);

        $data = [
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'philosophy' => $validated['philosophy'] ?? null,
        ];

        // Upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($artifact->image_path) {
                Storage::disk('public')->delete($artifact->image_path);
            }
            $imagePath = $request->file('image')->store('artifacts/images', 'public');
            $data['image_path'] = $imagePath;
        }

        // Upload video baru
        if ($request->hasFile('video')) {
            // Hapus video lama
            if ($artifact->video_path) {
                Storage::disk('public')->delete($artifact->video_path);
            }
            $videoPath = $request->file('video')->store('artifacts/videos', 'public');
            $data['video_path'] = $videoPath;
        }

        $artifact->update($data);
        return redirect()->route('admin.dashboard')->with('success', 'Artefak berhasil diupdate');
    }

    public function deleteArtifact($id)
    {
        $artifact = Artifact::findOrFail($id);
        
        // Hapus file gambar dan video
        if ($artifact->image_path) {
            Storage::disk('public')->delete($artifact->image_path);
        }
        if ($artifact->video_path) {
            Storage::disk('public')->delete($artifact->video_path);
        }
        
        $artifact->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Artefak berhasil dihapus');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}