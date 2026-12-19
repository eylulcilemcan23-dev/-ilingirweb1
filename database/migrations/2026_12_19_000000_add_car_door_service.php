<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('services')->where('slug', 'oto-kapi-acma')->exists()) {
            return;
        }
        DB::table('services')->where('position', '>=', 2)->increment('position');
        DB::table('services')->insert([
            'slug' => 'oto-kapi-acma',
            'title' => 'Oto Kapı Açma ve Araç Çilingiri',
            'summary' => "Anahtar araçta mı kaldı? Antalya'da 7/24 araç kapısını hasarsız açıyoruz.",
            'description' => "Anahtarınız araçta kaldıysa, kilitlendiyse ya da kumanda çalışmıyorsa endişelenmeyin. Antalya genelinde 7/24 yerinize geliyor, aracınızın kapısını camına ve boyasına zarar vermeden, özel ekipmanla açıyoruz.\n\n"
                ."- Binek, ticari ve hafif ticari araçlar\n- Hasarsız kapı açma, cam ve fitile zarar yok\n- Bagaj açma\n- Gece, hafta sonu ve bayram dahil 7/24 hizmet\n- Ortalama 20-40 dakikada yerinizdeyiz\n\n"
                .'Güvenliğiniz için kapı açıldıktan sonra araç ruhsatı ve kimlik kontrolü yapılır; araç sahibi olmayan kişilere hizmet verilmez.',
            'icon' => 'car',
            'position' => 2,
            'is_published' => true,
            'is_demo' => false,
            'price' => 'Konuma ve araca göre, arayın',
            'seo_title' => 'Antalya Oto Çilingir 7/24 | Araç Kapısı Açma | Kilit Ustası',
            'seo_description' => "Antalya'da anahtar araçta mı kaldı? 7/24 oto çilingir: araç ve bagaj kapısını hasarsız açıyoruz. Hemen arayın.",
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('services')->where('slug', 'oto-kapi-acma')->delete();
    }
};
