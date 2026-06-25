<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class ChuckController extends Controller
{
    public function index()
    {
        $response = Http::get("https://api.chucknorris.io/jokes/random");

        $piada = $response->json();

        return view("chuck.index", compact("piada"));
    }
}
