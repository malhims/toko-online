<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ImageHelper;

class UserController extends Controller
{
    /**
     * Tampilkan data user
     */
    public function index()
    {
        $user = User::orderBy('updated_at', 'desc')->get();

        return view('backend.v_user.index', [
            'judul' => 'Data User',
            'index' => $user
        ]);
    }

    /**
     * Tampilkan form tambah user
     */
    public function create()
    {
        return view('backend.v_user.create', [
            'judul' => 'Tambah User',
        ]);
    }

    /**
     * Simpan data user
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|max:255|email|unique:user',
            'role' => 'required',
            'hp' => 'required|min:10|max:13',
            'password' => 'required|min:4|confirmed',
            'foto' => 'image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ], [
            'foto.image' => 'Format gambar harus jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar maksimal 1024 KB.',
        ]);

        $validatedData['status'] = 0;

        /**
         * Upload Foto
         */
        if ($request->file('foto')) {

            $file = $request->file('foto');

            $extension = $file->getClientOriginalExtension();

            $originalFileName =
                date('YmdHis') . '_' . uniqid() . '.' . $extension;

            $directory = 'storage/img-user/';

            ImageHelper::uploadAndResize(
                $file,
                $directory,
                $originalFileName,
                385,
                400
            );

            $validatedData['foto'] = $originalFileName;
        }

        /**
         * Validasi password
         */
        $password = $request->input('password');

        $pattern =
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/';

        if (preg_match($pattern, $password)) {

            $validatedData['password'] =
                Hash::make($validatedData['password']);

            User::create($validatedData);

            return redirect()
                ->route('backend.user.index')
                ->with('success', 'Data berhasil tersimpan');
        } else {

            return redirect()
                ->back()
                ->withErrors([
                    'password' =>
                    'Password harus terdiri dari huruf besar, huruf kecil, angka, dan simbol.'
                ])
                ->withInput();
        }
    }
}
