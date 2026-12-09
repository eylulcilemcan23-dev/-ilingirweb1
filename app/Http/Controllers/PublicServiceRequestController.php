<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitServiceRequest;
use App\Services\ServiceIntake;
use App\Support\LaunchReadiness;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicServiceRequestController
{
    public static function formToken(): string
    {
        return Crypt::encryptString(Str::uuid().'|'.session()->token());
    }

    public function store(SubmitServiceRequest $request, ServiceIntake $intake, LaunchReadiness $readiness): RedirectResponse
    {
        abort_unless($readiness->canCollectPersonalData(), 503);

        try {
            [$key, $sessionToken] = array_pad(explode('|', Crypt::decryptString($request->validated('submission')), 2), 2, '');
            if (! Str::isUuid($key) || ! hash_equals($request->session()->token(), $sessionToken)) {
                throw new DecryptException;
            }
        } catch (DecryptException) {
            throw ValidationException::withMessages(['submission' => 'Formun oturumu değişti. Sayfayı yenileyip tekrar deneyin.'])->errorBag('intake');
        }

        try {
            $record = $intake->create($request->validated(), key: $key);
        } catch (ValidationException $exception) {
            throw $exception->errorBag('intake');
        }

        return redirect()->route('site.request.receipt', status: 303)->with('receipt', [
            'number' => $record->number,
            'date' => $record->created_at->format('d.m.Y H:i'),
        ]);
    }

    public function receipt()
    {
        $receipt = session('receipt');

        return $receipt ? response()->view('site.receipt', compact('receipt'))->header('Cache-Control', 'private, no-store')
            : redirect()->route('site.contact');
    }
}
