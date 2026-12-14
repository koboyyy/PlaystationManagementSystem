<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Class Controller
 * 
 * Base controller untuk aplikasi Playstation Management System.
 * Menyediakan fungsionalitas dasar otorisasi dan validasi request.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}

