<?php

namespace App\Services;

use App\Enums\ServiceStatus;
use App\Models\Customer;
use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\SiteSetting;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\DatabaseNotification;
use Filament\Notifications\Notification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ServiceIntake
{
    public static function normalizePhone(mixed $phone): ?string
    {
        if (! is_string($phone) || strlen($phone) > 32 || ! preg_match('/^\+?[0-9 ().-]+$/D', $phone)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '+') || str_starts_with($digits, '00')) {
            return '+'.(str_starts_with($phone, '+') ? $digits : substr($digits, 2));
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return '+'.(strlen($digits) === 10 ? '90'.$digits : $digits);
    }

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^\+[1-9][0-9]{7,14}$/D'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'service_id' => ['required', 'integer'],
            'description' => ['nullable', 'string', 'max:2000'],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90', 'decimal:0,6'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180', 'decimal:0,6'],
        ];
    }

    public function create(array $data, ?User $actor = null, ?string $key = null): ServiceRequest
    {
        if ($actor) {
            abort_unless($actor->is_admin, 403);
        }

        $data['phone'] = self::normalizePhone($data['phone'] ?? null);
        $data = Validator::make($data, self::rules())->validate();
        $fingerprint = $actor ? null : hash_hmac('sha256', json_encode(
            [$data['name'], $data['phone'], $data['district'], $data['address'], (int) $data['service_id'], $data['description'] ?? null],
            JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE,
        ), config('app.key'));

        return DB::transaction(function () use ($data, $actor, $key, $fingerprint) {
            $settings = SiteSetting::query()->lockForUpdate()->findOrFail(1);
            if ($key && ($previous = ServiceRequest::where('submission_key', $key)->first())) {
                return $previous;
            }
            if (! data_get($settings->data, 'service_active', true)) {
                throw ValidationException::withMessages(['service_id' => 'Servis şu anda yeni talep kabul etmiyor.']);
            }
            if ($fingerprint && ($previous = ServiceRequest::where('fingerprint', $fingerprint)
                ->where('created_at', '>=', now()->subMinutes(2))->latest('id')->first())) {
                return $previous;
            }

            $service = Service::visibleOnSite()->find($data['service_id']);
            if (! $service) {
                throw ValidationException::withMessages(['service_id' => 'Yayında olan bir hizmet seçin.']);
            }

            $customer = Customer::firstOrCreate(['phone' => $data['phone']], Arr::only($data, ['name', 'district', 'address']));
            $request = ServiceRequest::create([
                ...$data,
                'number' => (string) Str::ulid(),
                'customer_id' => $customer->id,
                'service_title' => $service->title,
                'source' => $actor ? 'phone' : 'web',
                'status' => ServiceStatus::New,
                'submission_key' => $key,
                'fingerprint' => $fingerprint,
                'privacy_acknowledged_at' => $actor ? null : now(),
            ]);
            $request->events()->create(['status' => ServiceStatus::New, 'user_id' => $actor?->id]);

            $this->notify($request, $actor);

            return $request;
        }, attempts: 3);
    }

    private function notify(ServiceRequest $request, ?User $actor): void
    {
        $message = Notification::make()->title('Yeni servis talebi')
            ->body('Talep '.$request->number)
            ->actions([Action::make('review')->label('Talebi Aç')
                ->url(route('filament.admin.resources.servis-talepleri.view', $request, absolute: false))->markAsRead()])
            ->getDatabaseMessage();

        foreach (User::where('is_admin', true)->when($actor, fn ($query) => $query->whereKeyNot($actor->id))->cursor() as $admin) {
            $admin->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => DatabaseNotification::class,
                'data' => $message,
            ]);
        }

        $to = array_values(array_filter(array_map('trim', explode(',', (string) (config('mail.notify_to') ?: 'sahinaslann650@gmail.com'))), fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL)));
        $to = $to ?: User::where('is_admin', true)->pluck('email')->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))->values()->all();
        if ($to === [] || config('mail.default') === 'log') {
            return;
        }
        $lines = array_filter([
            'Talep no: '.$request->number,
            'Ad: '.$request->name,
            'Telefon: '.$request->phone,
            $request->service_title ? 'Hizmet: '.$request->service_title : null,
            $request->district ? 'İlçe: '.$request->district : null,
            $request->address ? 'Adres: '.$request->address : null,
            $request->description ? 'Açıklama: '.$request->description : null,
            '',
            'Panel: '.route('filament.admin.resources.servis-talepleri.view', $request),
        ], fn ($l) => $l !== null);
        $body = "Yeni servis talebi geldi.\n\n".implode("\n", $lines);
        $subject = 'Yeni servis talebi · '.$request->number;
        dispatch(function () use ($to, $body, $subject) {
            try {
                Mail::raw($body, fn ($m) => $m->to($to)->subject($subject));
            } catch (\Throwable $e) {
                Log::warning('E-posta gönderilemedi: '.$e->getMessage());
            }
        })->afterResponse();
    }
}
