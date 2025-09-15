<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Rule;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactUsForm extends Form
{
    #[Rule('required|email|max:225')]
    public $email;
    #[Rule('required|min:3|max:225')]
    public $subject;
    #[Rule('required|min:3|max:225')]
    public $message;

    public function sendEmail(){
        sleep(3);
    }
}
