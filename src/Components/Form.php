<?php

namespace Seblhaire\Formsbootstrap\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use Seblhaire\Formsbootstrap\Facades\FormFacade;

class Form extends Component
{
    public string $csrf;
    public string $action;

    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $id,
        public string $routename,
        public string $ajaxcallback,
        public array $additionalElements = [],
        public string $varname = 'formbs_form_defaults',
        public array $options = [],
        public string $method = 'post', 
    )
    {
        $this->csrf = csrf_token();
        $this->action = route($this->routename);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('formsbootstrap::components.form');
    }
}
