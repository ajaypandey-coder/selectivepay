<?php

namespace App\Http\Controllers;


use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File as FacadesFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class HomeController extends Controller
{
    /**
     * Home
     *
     * @return \Illuminate\Http\Response
     */
    public function home()
    {
        try {
            $data = [];
            return view('frontend.home.index', $data);
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }

    /**
     * Login 
     * 
     * @return \Illuminate\Http\Response
     */
    public function login()
    {
        if (Auth::guard()->check()) {
            return redirect()->route('dashboard');
        }
        return view('admin.login');
    }
}
