<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FormListContainer extends Component
{
    /**
     * Create a new component instance.
     */
    public $formContent;
    public $listContent;
    public $detailContent;
    public $gridTarget;
    public function __construct(
        $formContent = '',
        $listContent = '',
        $detailContent = '',
        $gridTarget = 'gridContainer'
    )
    {
        $this->formContent = $formContent;
        $this->listContent = $listContent;
        $this->detailContent = $detailContent;
        $this->gridTarget = $gridTarget;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.form-list-container');
    }
}
