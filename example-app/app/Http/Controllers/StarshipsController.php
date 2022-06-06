<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\Starship;


class StarshipsController extends Controller
{
    public function index(){
        $starships=Starship::all();
        return view("starships.index", ['starships' => $starships]);
    }
    public function starship1(){
        $starships=Starship::all();
        return view("starships.starship_1", ['starships' => $starships]);
    }

}
