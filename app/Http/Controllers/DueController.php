<?php

namespace App\Http\Controllers;

use App\Models\Due;

class DueController extends Controller
{
    public function index(){
        $dues = Due::latest()->paginate(100);
        return view('dues.index', compact('dues'));
    }
}
