<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Detail extends Component
{
    /**
     * Create a new component instance.
     */
    public $title;
    public $infoText;
    public $helperText;
    public $type;
    public $contentDetail;

    public function __construct(
        $title = '',
        $infoText = '',
        $helperText = '',
        $contentDetail = '',
    )
    {
        $this->title = $title;
        $this->infoText = $infoText;
        $this->helperText = $helperText;
        $this->contentDetail = $contentDetail;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.detail');
    }
}
