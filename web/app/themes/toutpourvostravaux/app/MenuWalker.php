<?php

namespace App;

use Walker_Nav_Menu;

class MenuWalker extends Walker_Nav_Menu
{
    public function start_lvl(&$output, $depth = 0, $args = [])
    {
        $output .= "<ul class='dropdown-menu level-$depth'>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = [], $id = 0)
    {
        $classes = implode(' ', $item->classes);
        $output .= "<li class='{$classes} nav-item'><a href='{$item->url}' class='nav-link'>{$item->title}</a>";
    }

    public function end_el(&$output, $item, $depth = 0, $args = [])
    {
        $output .= "</li>\n";
    }
}
