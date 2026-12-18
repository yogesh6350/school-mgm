<?php
use App\Models\Page;


if (! function_exists('getPage')) {
    function getPage($placement = 'header') {

        $placements = $placement === 'footer' ? ['footer', 'both'] : ['standalone', 'both', 'header'];

        $pages = Page::where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->whereIn('placement', $placements)
            ->get();

        return $pages;
    }
}



?>