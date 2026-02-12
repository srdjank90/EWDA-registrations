<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Tinymce extends Component
{
    public $name;
    public $value;
    public $config;

    /**
     * Create a new component instance.
     */
    public function __construct($name, $value = '', $config = [])
    {
        $this->name = $name;
        $this->value = $value;
        $this->config = json_encode(array_merge([
            'selector' => "#{$name}",
            'license_key'=> 'gpl',
            'plugins' => 'lists code fontsize link',
            'toolbar' => 'blocks fontsize | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist | link code | undo redo ',
            'menubar' => false,
            'height' => 700,
            'font_size_formats' => '10px 12px 14px 16px 18px 24px 36px 48px 72px',
            'content_style' => 'body { font-size: 14px; } p {line-height:1}' // Postavlja osnovni font size
        ], $config));
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.tinymce');
    }
}
