<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use Illuminate\Support\Str;

class Input extends Component
{
    /**
     * Create a new component instance.
     */
    public $id;
    public $placeholder;
    public $title;
    public $required;
    public $infoText;
    public $helperText;
    public $type;
    public $inputclass;
    public $parentclass;
    public $accept;
    public $div;
    public $customAttribute;
    public $dataList;

    public function __construct(
        $id = '',
        $placeholder = '',
        $title = '',
        $required = false,
        $infoText = '',
        $helperText = '',
        $type = '',
        $inputclass = '',
        $parentclass = '',
        $accept = '',
        $div = '',
        $customAttribute = '',
        $dataList = [],
    )
    {
        $this->id = $id;
        $this->placeholder = $placeholder;
        $this->title = $title ? $title : Str::headline($id);
        $this->required = $required;
        $this->infoText = $infoText;
        $this->helperText = $helperText;
        $this->type = $type;
        $this->inputclass = $inputclass;
        $this->parentclass = $parentclass;
        $this->accept = $accept;
        $this->div = $div;
        $this->dataList = $dataList;
        $this->customAttribute = $customAttribute;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.input');
    }
}
