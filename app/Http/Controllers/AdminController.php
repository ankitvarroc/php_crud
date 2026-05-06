<?php

namespace App\Http\Controllers;
use App\Models\Survey;
use Illuminate\Http\Request;


// class AdminController extends Controller
// {
//     public function index() {
//         $data = Survey::latest()->get();
//         return view('admin', compact('data'));
//     }
// }


class AdminController extends Controller
{
    public function index()
    {
        return "Admin working";
    }
}