<?php

namespace App\Http\Requests;

class UpdateJalurRequest extends StoreJalurRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'remove_foto' => 'nullable|boolean',
        ]);
    }
}
