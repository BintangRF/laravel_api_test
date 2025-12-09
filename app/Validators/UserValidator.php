<?php

namespace App\Validators;

use Illuminate\Validation\Rule;
use App\Helpers\ValidatorHelper;

class UserValidator
{
    public static function store($data)
    {
        return ValidatorHelper::make($data, [
            'name'  => ['required','string','max:255', Rule::unique('users','name')],
            'email' => ['required','string','email','max:255', Rule::unique('users','email')],
        ], [
            'email.unique' => 'Email sudah terdaftar, silahkan pilih email lain.',
        ]);
    }

    public static function update($data, $id)
    {
        return ValidatorHelper::make($data, [
            'name'  => ['required','string','max:255', Rule::unique('users','name')->ignore($id)],
            'email' => ['required','string','email','max:255', Rule::unique('users','email')->ignore($id)],
        ], [
            'name.unique'  => 'Nama sudah digunakan.',
            'email.unique' => 'Email sudah terdaftar, silahkan pilih email lain.',
        ]);
    }
}

