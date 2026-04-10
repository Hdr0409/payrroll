<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{

    public $title = "Counter website";
    public $deskripsi = "ini adalah website dengan background putih dan teks hitam";
    public $counter = 0;
    public $todo;
    public $showtodo;
    public $liveword;
    

    public function render()
    {
        return view('livewire.counter');
    }

    public function increment(){
        $this->counter++;
    }

    public function decrement(){
        $this->counter--;
    }

    public function clear(){
        $this->counter = 0;
    }

    public function savetodo(){
        $this->showtodo = $this->todo;
    }
}
