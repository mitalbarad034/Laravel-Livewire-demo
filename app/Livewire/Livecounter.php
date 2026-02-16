<?php

namespace App\Livewire;

use Livewire\Component;

class Livecounter extends Component
{
    
    public $count = 0; // Initialize count property
    public function increment()
    {
        $this->count++;
    }
    public function decrement()
    {
        $this->count--;
    }
    public function resetCount()
    {
        $this->count = 0;
    }
    public function mount()
    {
        $this->count = 0; // Initialize count to 0
    }

    public function render()
    {
        return view('livewire.livecounter');
    }
}