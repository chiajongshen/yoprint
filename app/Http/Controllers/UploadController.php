<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    // Show upload form and product list
    public function index()
    {
        $uploads = Upload::latest()->get();
        $products = Product::latest()->get();
        return view('uploads.index', compact('uploads', 'products'));
    }

    // Handle upload
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:51200', // max 5MB
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads', 'public');

        Upload::create([
            'filename' => $path,
            'status' => 'completed',
        ]);

        return redirect()->back()->with('success', 'File uploaded successfully!');
    }
}