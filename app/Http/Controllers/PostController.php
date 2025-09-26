<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        return "este es el controlador de todos los post";
    }

    public function show($variable){
        return "Hola que tal, esta es la pagina de {$variable}";
    }
}
