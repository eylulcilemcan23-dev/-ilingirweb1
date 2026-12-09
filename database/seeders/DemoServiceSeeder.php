<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DemoServiceSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('Demo kayıtları üretim ortamında oluşturulamaz.');

            return;
        }

        $services = [
            ['ev-kapisi-acma', 'Ev Kapısı Açma', 'Anahtar içeride kaldığında veya kapı kilitlendiğinde kapı tipine uygun açma desteği.', 'Kapının ve kilit sisteminin durumu yerinde değerlendirilir. İşlem öncesinde erişim yetkisi doğrulanır ve uygun yöntem açıklanır.', 'door'],
            ['kilit-degistirme', 'Kilit Değiştirme', 'Yeni taşındığınızda veya kilidiniz arızalandığında uyumlu bir kilitle değişim.', 'Mevcut mekanizma ve kapı özellikleri incelenir. Uyumlu seçenekler, parça ve işçilik kapsamı belirlendikten sonra kilit değiştirilir.', 'lock'],
            ['kilit-gobegi-degistirme', 'Kilit Göbeği Değiştirme', 'Kayıp anahtar veya anahtar değişimi için kapınıza uyumlu yeni kilit göbeği.', 'Kapının göbek ölçüsü ve bağlantı tipi kontrol edilir. Yeni göbeğin çalışması, anahtar tesliminden önce kapı açık ve kapalıyken denenir.', 'key'],
            ['acil-cilingir', 'Acil Çilingir Hizmeti', 'Kilit veya kapı arızalarında günün her saati ulaşabileceğiniz servis seçeneği.', 'Konum, kapı tipi ve arıza bilgisi paylaşıldığında ekip uygunluğu değerlendirilir. Varış süresi ve işlem kapsamı görüşme sırasında netleşir.', 'clock'],
        ];

        foreach ($services as $position => [$slug, $title, $summary, $description, $icon]) {
            Service::firstOrCreate(compact('slug'), [
                ...compact('title', 'summary', 'description', 'icon', 'position'),
                'is_published' => true,
                'is_demo' => true,
            ]);
        }
    }
}
