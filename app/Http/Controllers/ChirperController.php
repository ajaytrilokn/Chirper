<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChirperController extends Controller
{
    public function welcome()
    {
        // $welcome = 'Welcome to Chirper!';
        // $description = 'This is a simple microblogging platform built with Laravel.';
        // return view('welcome', compact('welcome', 'description'));

        return view('welcome');
    }

    public function about()
    {
        
            return view('about');
        }
    
}
