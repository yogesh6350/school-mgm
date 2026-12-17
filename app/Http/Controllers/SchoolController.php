<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function school() {
        $pages = Page::all();
        // dd($pages);
        return view('school.school', compact('pages'));
    }

    public function pageView($slug) {
        $page = Page::where('slug', $slug)->first();
        
        return view('school.page-view', compact('page'));
    }

    public function contact() {
        return view('school.contact');
    }
}
