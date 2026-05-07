<?php

namespace App\Http\Controllers;

use App\Models\Artifact;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // HAPUS constructor ini:
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    
    public function index()
    {
        return view('home');
    }

    public function deskripsiUmum()
    {
        return view('deskripsi-umum');
    }

    public function arsipDigital($category)
    {
        if (!Schema::hasTable('artifacts')) {
            return view('arsip-digital', [
                'artifacts' => collect([]),
                'category' => $category
            ]);
        }
        
        $artifacts = Artifact::where('category', $category)->get();
        return view('arsip-digital', compact('artifacts', 'category'));
    }

    public function showDetail($id)
    {
        if (!Schema::hasTable('artifacts')) {
            abort(404, 'Konten belum tersedia');
        }
        
        $artifact = Artifact::findOrFail($id);
        return view('artifact-detail', compact('artifact'));
    }
}