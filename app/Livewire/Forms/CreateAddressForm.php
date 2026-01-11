<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

class CreateAddressForm extends Form
{
    public $type ='';
    public $description ='';
    public $district ='';
    public $reference ='';
    public $receiver = 1;
    public $recerver_infor = [];
    public $default =false;

}
