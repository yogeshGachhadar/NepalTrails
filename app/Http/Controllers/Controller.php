<?php

namespace App\Http\Controllers;
use App\Models\Package;

abstract class Controller
{
    public function index()
    {
        // Fetch latest or featured packages
        $packages = Package::latest()->take(4)->get();

        return view('homepage', compact('packages'));
    }

}
