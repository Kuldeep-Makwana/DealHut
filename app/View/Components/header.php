<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class header extends Component
{
    public $cartCount;

    public function __construct()
    {
        $this->cartCount = 0;

        if (session()->has('cart') && !empty(session('cart'))) {
            $this->cartCount = collect(session('cart'))->sum('quantity');
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.header');
    }
}
