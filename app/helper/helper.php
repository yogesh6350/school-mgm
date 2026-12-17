<?php
use App\Models\Page;


if (! function_exists('getPage')) {
    function getPage() {
        $pages = Page::where('status', 1)->get();
        return $pages;
    }
}



?>