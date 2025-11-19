<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Closure;
use Illuminate\Contracts\View\View;

class Locale extends Component
{
    public $lang;

    /**
     * Crea una nuova istanza del componente.
     */
    public function __construct($lang)
    {
        $this->lang = $lang;
    }

    
    public function render(): View|Closure|string
    {
        return view('components.locale');
    }
}
