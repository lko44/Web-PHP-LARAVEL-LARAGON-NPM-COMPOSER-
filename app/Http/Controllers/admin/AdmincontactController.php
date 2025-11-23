<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdmincontactController extends Controller
{
    public function index()
    {
        return view(
            'components.admin.contact',
            ['title' => 'Contact']
        );
    }
}
