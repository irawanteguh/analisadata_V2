<?php

namespace App\Modules\WelcomePage\Controllers;

use App\Controllers\BaseController;

class Welcomepage extends BaseController
{
    public function index(): string
    {
        $contents = view('App\Modules\WelcomePage\Views\v_welcomepage');

        return view('Template/light-aside', ['contents' => $contents]);
    }
}
