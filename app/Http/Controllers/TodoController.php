<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        $kegiatan = [
            ['kegiatan' => 'Belajar Pemrograman', 'waktu' => '08:00'],
            ['kegiatan' => 'Olahraga', 'waktu' => '10:00'],
            ['kegiatan' => 'Mengerjakan Tugas Kuliah', 'waktu' => '14:00'],
        ];

        return view('todo.index', compact('kegiatan'));
    }
}
