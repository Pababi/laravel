<?php

namespace App\Http\Controllers;

use App\UseCase\Greeting\Handler;

class GreetingController
{
        public function greeting():string
        {
            $useCase = new  Handler();
            return $useCase->greeting();
        }
}
