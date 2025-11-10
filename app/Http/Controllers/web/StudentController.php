<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function show(string $id)
    {
        return view('admin.students.show');
    }
    public function index()
    {
        return view('admin.students.list');
    }

    public function create()
    {
        return view('admin.users.create');   
    }

    public function edit(string $id)
    {
        return view('admin.users.edit');
    }


}
