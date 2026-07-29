<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function overview()
    {
        return view('admin.guide.overview');
    }

    public function destination()
    {
        return view('admin.guide.destination');
    }

    public function ticket()
    {
        return view('admin.guide.ticket');
    }

    public function affiliate()
    {
        return view('admin.guide.affiliate');
    }

    public function setting()
    {
        return view('admin.guide.setting');
    }
}
