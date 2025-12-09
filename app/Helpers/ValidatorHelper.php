<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Validator;

class ValidatorHelper
{
    public static function make($data, $rules, $custom = [])
    {
        // messages global
        $globalMessages = config('validation.messages');

        // Merge messages: custom > global
        $messages = array_merge($globalMessages, $custom);

        return Validator::make($data, $rules, $messages);
    }
}
