<?php

return [
    'name' => env('SITE_NAME', 'CilingirWeb'),
    'logo' => env('SITE_LOGO'),
    'phone' => env('SITE_PHONE'),
    'whatsapp' => env('SITE_WHATSAPP'),
    'navy' => env('SITE_NAVY', '#0b1424'),
    'gold' => env('SITE_GOLD', '#e7b760'),
    'demo' => (bool) env('SITE_DEMO', true),
    // Üretimde varsayılan olarak her yönetici için iki aşamalı doğrulama zorunludur.
    'admin_mfa_required' => in_array(env('ADMIN_MFA_REQUIRED'), [null, ''], true)
        ? env('APP_ENV') === 'production'
        : filter_var(env('ADMIN_MFA_REQUIRED'), FILTER_VALIDATE_BOOL),
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
    'google_analytics_id' => env('GOOGLE_ANALYTICS_ID'),
    'service_images' => [
        'ev-kapisi-acma' => 'ev-kapisi-acma.webp',
        'kilit-degistirme' => 'kilit-degistirme.webp',
        'kilit-gobegi-degistirme' => 'kilit-gobegi-degistirme.webp',
        'acil-cilingir' => 'acil-cilingir.webp',
    ],
    'regions' => [
        'Kadıköy' => 'Anadolu Yakası',
        'Üsküdar' => 'Anadolu Yakası',
        'Ataşehir' => 'Anadolu Yakası',
        'Beşiktaş' => 'Avrupa Yakası',
        'Şişli' => 'Avrupa Yakası',
        'Kağıthane' => 'Avrupa Yakası',
    ],
    'questions' => [
        'Gece veya hafta sonu çilingir çağırabilir miyim?' => 'Acil servis için görüşme sırasında konumunuzu ve kapınızın durumunu iletin. Ekip uygunluğu ve varış süresi telefon görüşmesinde netleşir.',
        'Çilingir hizmetinin ücreti nasıl belirlenir?' => 'Ücret, kapı ve kilit türüne, yapılacak işleme ve varsa gereken parçaya göre değişir. İşlem başlamadan önce fiyatı ve kapsamı teyit edin.',
        'Kapıyı açtırmak için ne göstermem gerekir?' => 'Kapıya erişim yetkiniz doğrulanmalıdır. Yanınızda kimlik veya adrese ilişkin uygun bir belge bulundurun.',
        'Kilit göbeği değişince eski anahtar çalışır mı?' => 'Yeni göbeğe farklı bir anahtar takımı eşlik eder. Göbek değiştirildiğinde eski anahtar yeni mekanizmayı açmaz.',
    ],
];
