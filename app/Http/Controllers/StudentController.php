<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = [
        [
            'name' => 'Muhamad Nizar Rahman',
            'major' => 'Sistem Informasi Kota Cerdas',
            'age' => 24,
            'courses' => ['Web Programming', 'Database Systems', 'Mobile App Development'],
        ],
        [
            'name' => 'Alya Putri',
            'major' => 'Teknologi Informasi',
            'age' => 21,
            'courses' => ['Network Security', 'Cloud Computing', 'Data Science'],
        ],
    ];

    return view('students.index', compact('students'));
    }
}

