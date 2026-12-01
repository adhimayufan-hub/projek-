<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index() {
        return view('home'); // Pastikan Anda sudah membuat file resources/views/home.blade.php
    }
}