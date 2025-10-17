<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayoutConfiguration;

class LayoutController extends Controller
{
    /**
     * Display the layout builder interface
     */
    public function index()
    {
        return view('layout-builder');
    }
}
