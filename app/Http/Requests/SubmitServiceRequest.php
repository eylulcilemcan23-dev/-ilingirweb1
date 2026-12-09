<?php

namespace App\Http\Requests;

use App\Services\ServiceIntake;
use Illuminate\Foundation\Http\FormRequest;

class SubmitServiceRequest extends FormRequest
{
    protected $errorBag = 'intake';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['phone' => ServiceIntake::normalizePhone($this->input('phone'))]);
    }

    public function rules(): array
    {
        return ServiceIntake::rules() + [
            'submission' => ['required', 'string', 'max:1024'],
            'privacy' => ['accepted'],
            'website' => ['prohibited'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'ad soyad', 'phone' => 'telefon', 'district' => 'ilçe', 'address' => 'açık adres',
            'service_id' => 'hizmet', 'description' => 'açıklama', 'privacy' => 'aydınlatma metni onayı',
            'latitude' => 'enlem', 'longitude' => 'boylam', 'submission' => 'form anahtarı',
        ];
    }
}
