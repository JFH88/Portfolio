<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SkillCard extends Component
{
    public $imageURL;
    public $skillName;

    /**
     * Create a new component instance.
     */
    public function __construct($imageURL, $skillName)
    {
        $this->imageURL = $imageURL;
        $this->skillName = $skillName;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.skill-card');
    }
}
