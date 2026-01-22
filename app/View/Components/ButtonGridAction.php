<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ButtonGridAction extends Component
{
    /**
     * Create a new component instance.
     */
    public $gridTarget;
    public $buttonList;
    public $type;
    public $classComponent;

    public function __construct(
        $buttonList = '',
        $gridTarget = 'gridContainer',
        $classComponent = 'gridContainer',
        $type = 'button'
    )
    {
        $this->buttonList = $buttonList;
        $this->gridTarget = $gridTarget;
        $this->classComponent = $classComponent;
        $this->type = $type;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.button-grid-action');
    }
}
