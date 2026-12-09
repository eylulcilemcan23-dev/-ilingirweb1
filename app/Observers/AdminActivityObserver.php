<?php

namespace App\Observers;

use App\Models\AdminActivity;
use App\Models\CustomerReview;
use App\Models\FinanceEntry;
use App\Models\Service;
use App\Models\ServiceRegion;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AdminActivityObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'Oluşturuldu');
    }

    public function updated(Model $model): void
    {
        if ($model instanceof User) {
            if ($model->wasChanged('password')) {
                $this->record($model, 'Parola değiştirildi');
            }

            if ($model->wasChanged('app_authentication_secret')) {
                $this->record($model, $model->app_authentication_secret ? '2FA açıldı' : '2FA kapatıldı');
            }

            if ($model->wasChanged('app_authentication_recovery_codes') && filled($model->getPrevious()['app_authentication_recovery_codes'] ?? null)
                && filled($model->app_authentication_recovery_codes)) {
                $this->record($model, 'Kurtarma kodları yenilendi');
            }

            return;
        }

        $this->record($model, 'Güncellendi');
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'Silindi');
    }

    private function record(Model $model, string $action): void
    {
        $actor = auth()->user();
        if (! $actor instanceof User || ! $actor->is_admin) {
            return;
        }

        $label = match ($model::class) {
            Service::class => 'Hizmet',
            ServiceRegion::class => 'Hizmet bölgesi',
            CustomerReview::class => 'Müşteri yorumu',
            FinanceEntry::class => 'Finans hareketi',
            User::class => 'Yönetici hesabı',
            default => 'Site ayarları',
        };

        AdminActivity::create([
            'user_id' => $actor->getKey(),
            'action' => $action,
            'subject' => $label.' #'.$model->getKey(),
        ]);
    }
}
