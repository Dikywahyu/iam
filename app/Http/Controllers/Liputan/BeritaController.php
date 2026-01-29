<?php

namespace App\Http\Controllers\Liputan;

use App\Http\Controllers\Controller;
use App\Models\Liputan\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewBeritaPost;
use Illuminate\Support\Facades\Notification;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Berita::with(['user'])->latest();

        if ($user && $user->hasRole('Super Admin|PSIK')) {
        } else {
            $query->where('user_id', $user->id);
        }

        $berita = $query->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar postingan berhasil dimuat',
            'data' => $berita
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'keywords' => 'nullable|string',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();
        $imagePath = null;
        $originalTitle = $validatedData['title'];
        $slug = Str::slug($originalTitle);
        $originalSlug = $slug;
        $count = 1;


        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time() . '_' . $slug . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/liputan/berita';
            $image->move(public_path($directory), $fileName);
            $imagePath = $directory . '/' . $fileName;
        }

        $berita = Berita::create([
            'title' => $originalTitle,
            'keywords' => $validatedData['keywords'],
            'description' => $validatedData['description'],
            'content' => $validatedData['content'],
            'image_path' => $imagePath,
            'user_id' => $user->id, // Mengambil user id dari user yang sedang login 
        ]);

        $usersWithPermission = \App\Models\User::permission('Liputan')->get();
        Notification::send($usersWithPermission, new NewBeritaPost($berita));

        return response()->json([
            'status' => 'success',
            'message' => 'Postingan berhasil ditambahkan',
            'data' => $berita
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($hashid)
    {
        $berita = Berita::with(['rubric', 'user', 'comments'])->findByHashid($hashid);

        if (!$berita) {
            return response()->json([
                'status' => 'error',
                'message' => 'Postingan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail postingan berhasil diambil',
            'data' => $berita
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($hashid)
    {
        $berita = Berita::findByHashid($hashid);

        if (!$berita) {
            return response()->json([
                'status' => 'error',
                'message' => 'Postingan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail postingan berhasil diambil',
            'data' => $berita
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $hashid)
    {
        $berita = Berita::findByHashid($hashid);

        if (!$berita) {
            return response()->json([
                'status' => 'error',
                'message' => 'Postingan tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'keywords' => 'nullable|string',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();
        $slug = Str::slug($validatedData['title']);
        $originalSlug = $slug;
        $count = 1;



        $dataToUpdate = [
            'title' => $validatedData['title'],
            'keywords' => $validatedData['keywords'],
            'description' => $validatedData['description'],
            'content' => $validatedData['content'],
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($berita->image_path && File::exists(public_path($berita->image_path))) {
                File::delete(public_path($berita->image_path));
            }

            // Upload gambar baru
            $image = $request->file('image');
            $fileName = time() . '_' . $slug . '.' . $image->getClientOriginalExtension();
            $directory = 'uploads/images/liputan/berita';
            $image->move(public_path($directory), $fileName);
            $dataToUpdate['image_path'] = $directory . '/' . $fileName;
        }

        $berita->update($dataToUpdate);

        return response()->json([
            'status' => 'success',
            'message' => 'Postingan berhasil diperbarui',
            'data' => $berita
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($hashid)
    {
        $berita = Berita::findByHashid($hashid);

        if (!$berita) {
            return response()->json([
                'status' => 'error',
                'message' => 'Postingan tidak ditemukan'
            ], 404);
        }

        // Delete the physical image file before deleting the database entry
        if ($berita->image_path && File::exists(public_path($berita->image_path))) {
            File::delete(public_path($berita->image_path));
        }

        $berita->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Postingan berhasil dihapus'
        ], 200);
    }
}
