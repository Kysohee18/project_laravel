<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Simulasi data headline
        $data = [
            'judul' => 'Selamat Datang di Portal IT',
            'deskripsi' => 'Ini adalah website statis pertama menggunakan Laravel 11.'
        ];
        return view('home', $data);
    }

    public function about()
    {
        // Simulasi data profil (Hardcoded)
        $mahasiswa = [
            'nama' => 'Shahky Yandhana Putra',
            'nim' => '20240140046',
            'jurusan' => 'Teknologi Informasi',
            'univ' => 'Universitas Muhammadiyah Yogyakarta',
            'skills' => ['Laravel', 'UI/UX', 'Competitive Programming']
        ];
        return view('about', ['user' => $mahasiswa]);
    }
}