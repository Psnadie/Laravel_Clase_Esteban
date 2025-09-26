<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

##Aqui se crean los contradores, estos son clases abstractas que contienen solo metodos
class Home extends Controller
{
    public function index() {
        return "Hola Mundo desde un controlador";
    }
}
