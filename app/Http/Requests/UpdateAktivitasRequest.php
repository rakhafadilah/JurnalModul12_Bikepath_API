<?php

namespace App\Http\Requests;

class UpdateAktivitasRequest extends StoreAktivitasRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'remove_bukti' => 'nullable|boolean',
        ]);
    }
}
