<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Support\SiteContent;
use App\Support\SiteImage;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;

class ManageSite extends Page
{
    protected static ?string $slug = 'site-ayarlari';

    protected static ?string $title = 'Site Ayarları';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.pages.manage-site';

    public array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::findOrFail(1);
        // Hiç kaydedilmemiş ayarlar formda kapalı görünüp yanlışlıkla kaydedilmesin.
        $this->form->fill(['service_active' => true, 'fx_intro' => true, 'fx_wa_bubble' => true, ...($settings->data ?? [])]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->model(SiteSetting::findOrFail(1))->statePath('data')->components([
            Tabs::make('Site ayarları')->tabs([
                Tabs\Tab::make('İşletme')->schema([
                    Section::make('İşletme ve çalışma saatleri')->columns(2)->schema([
                        TextInput::make('name')->label('İşletme adı')->placeholder(config('site.name'))->maxLength(100),
                        TextInput::make('hours')->label('Çalışma saatleri')->maxLength(160),
                        TextInput::make('phone')->label('Telefon')->helperText('Örnek: +905521736507')->tel()->regex('/^\+?[1-9][0-9]{6,14}$/D')->maxLength(16),
                        TextInput::make('phone2')->label('İkinci telefon (isteğe bağlı)')->helperText('Örnek: +905434080709')->tel()->regex('/^\+?[1-9][0-9]{6,14}$/D')->maxLength(16),
                        TextInput::make('whatsapp')->label('WhatsApp')->tel()->regex('/^\+?[1-9][0-9]{6,14}$/D')->maxLength(16),
                        TextInput::make('whatsapp_message')->label('WhatsApp hazır mesajı')->placeholder('Merhaba, çilingir hizmeti için yazıyorum.')->helperText('Ziyaretçi WhatsApp düğmesine basınca mesaj kutusunda hazır gelir. Boş bırakılırsa bu örnek kullanılır.')->maxLength(200)->columnSpanFull(),
                        TextInput::make('email')->label('E-posta')->email()->maxLength(190),
                        TextInput::make('experience')->label('Deneyim (yıl)')->numeric()->minValue(1)->maxValue(99),
                        TextInput::make('tagline')->label('Logo altı kısa slogan')->placeholder('Örn: Kapı · Kilit · Oto Anahtar')->maxLength(60),
                        Toggle::make('service_active')->label('Servis aktif')->default(true),
                        Toggle::make('fx_intro')->label('Açılış animasyonu (anahtar deliği)')->default(true)->helperText('Ziyaretçi siteye ilk girdiğinde bir kez oynar.'),
                        Toggle::make('fx_wa_bubble')->label('WhatsApp balonu')->default(true)->helperText('Sitede 20 saniye kalan ziyaretçiye "Kapıda mı kaldınız?" balonu gösterir.'),
                        TextInput::make('wa_bubble_text')->label('WhatsApp balonu yazısı')->placeholder('Kapıda mı kaldınız? 👋')->maxLength(60),
                        Toggle::make('maintenance')->label('Bakım modu (siteyi ziyaretçilere kapat)')
                            ->helperText('Açıkken ziyaretçiler yalnızca bakım sayfasını görür; arama ve WhatsApp butonları çalışır. Siz panele girişliyken siteyi normal görürsünüz.')->live()->columnSpanFull(),
                        TextInput::make('maintenance_title')->label('Bakım sayfası başlığı')->placeholder('Sitemiz kısa bir bakımda')->maxLength(90)->visible(fn ($get) => (bool) $get('maintenance')),
                        Textarea::make('maintenance_text')->label('Bakım sayfası açıklaması')->placeholder('Size daha iyi hizmet verebilmek için çalışıyoruz…')->maxLength(400)->rows(3)->visible(fn ($get) => (bool) $get('maintenance')),
                        Repeater::make('socials')->label('Sosyal medya')->defaultItems(0)->maxItems(10)->schema([
                            TextInput::make('label')->label('Platform adı')->required()->maxLength(60),
                            TextInput::make('url')->label('Bağlantı')->required()->rule('url:https')->maxLength(240),
                        ])->columns(2)->columnSpanFull(),
                    ]),
                ]),
                Tabs\Tab::make('Görünüm')->columns(2)->schema([
                    SiteImage::settingField('logo', 'Logo')->helperText('Sol üstte görünür. Arka planı şeffaf PNG en iyisi; menü lacivert olduğu için yazısı açık renk olmalı.'),
                    Toggle::make('logo_full')->label('Logo işletme adını içeriyor (yanındaki yazılı adı gizle)')->helperText('Geniş, yazılı logolar için açın. Kare/simge logolar için kapalı bırakın.'),
                    SiteImage::settingField('favicon', 'Sekme simgesi (favicon)')->helperText('Tarayıcı sekmesinde görünen küçük simge.'),
                    TextInput::make('navy')->label('Lacivert ana renk')->placeholder(config('site.navy'))->regex('/^#[0-9a-fA-F]{6}$/D'),
                    TextInput::make('gold')->label('Altın vurgu rengi')->placeholder(config('site.gold'))->regex('/^#[0-9a-fA-F]{6}$/D'),
                    SiteImage::settingField('cover', 'Ana sayfa kapak görseli')->helperText('Ana sayfada sağdaki büyük fotoğraf. Boş bırakılırsa varsayılan kapı görseli kullanılır. Yatay resim önerilir.')->columnSpanFull(),
                    SiteImage::settingField('slides', 'Ana sayfa slayt resimleri')->multiple()->reorderable()->maxFiles(8)->panelLayout('grid')
                        ->preventFilePathTampering(allowFilePathUsing: fn (string $file, SiteSetting $record) => in_array($file, (array) data_get($record->data, 'slides', []), true))
                        ->helperText('Ana sayfadaki resim alanında 4 saniyede bir değişir, fare üstüne gelince durur. Sürükleyerek sırasını değiştirebilirsiniz. Boş bırakılırsa kapak görseli ve hizmet resimleri döner.')->columnSpanFull(),
                ]),
                Tabs\Tab::make('İçerik')->schema([
                    TextInput::make('badge')->label('Başlık üstü etiket')->placeholder('Güvenilir çilingir hizmeti')->maxLength(60),
                    TextInput::make('headline')->label('Ana sayfa başlığı (beyaz kısım)')->maxLength(100),
                    TextInput::make('headline_accent')->label('Başlığın vurgulu (sarı) kısmı')->maxLength(100),
                    TextInput::make('headline_end')->label('Başlığın devamı (beyaz)')->maxLength(100),
                    Textarea::make('intro')->label('Ana sayfa açıklaması')->maxLength(300),
                    TextInput::make('cta_title')->label('Arama şeridi başlığı')->placeholder('7/24 Hizmet, Bir Telefon Kadar Yakın')->maxLength(80),
                    TextInput::make('cta_text')->label('Arama şeridi açıklaması')->placeholder('Kapıda kaldığınızda veya kilidiniz bozulduğunda hemen arayın.')->maxLength(160),
                    Textarea::make('about')->label('Hakkımızda')->maxLength(10000),
                    Textarea::make('privacy')->label('Gizlilik ve KVKK aydınlatma metni')->maxLength(15000)->rows(10)
                        ->helperText('Demo kapatıldığında bu metin en az 200 karakter olmadan servis formu ve arama motoru indekslemesi açılmaz.'),
                    Textarea::make('footer')->label('Alt bilgi içeriği')->maxLength(300),
                    Repeater::make('questions')->label('Sıkça sorulan sorular')->defaultItems(0)->maxItems(30)->schema([
                        TextInput::make('question')->label('Soru')->required()->maxLength(200),
                        Textarea::make('answer')->label('Cevap')->required()->maxLength(2000),
                    ]),
                ]),
                Tabs\Tab::make('SEO')->schema([
                    Toggle::make('indexable')->label('Arama motoru indekslemesine izin ver')->default(true)
                        ->helperText('Demo modunda veya nihai KVKK metni girilmeden indeksleme kapalıdır. Robots.txt ve sitemap bu ayarı takip eder.'),
                    Section::make('Google araçları')->columns(2)->schema([
                        TextInput::make('google_site_verification')->label('Search Console doğrulama kodu')
                            ->helperText('Yalnızca meta etiketindeki content değerini girin.')
                            ->regex('/^[A-Za-z0-9_-]{10,100}$/D')->maxLength(100),
                        TextInput::make('google_analytics_id')->label('Google Analytics ölçüm kimliği (isteğe bağlı)')
                            ->helperText('Örnek: G-XXXXXXX. Ziyaretçi onay vermeden yüklenmez; demo modunda kapalıdır.')
                            ->regex('/^G-[A-Z0-9]{4,15}$/D')->maxLength(20),
                    ]),
                    ...array_map(
                        fn ($key, $label) => Section::make($label)->schema([
                            TextInput::make("seo.$key.title")->label('Sayfa başlığı')->maxLength(100),
                            TextInput::make("seo.$key.description")->label('Meta açıklaması')->maxLength(200),
                            SiteImage::settingField("seo.$key.image", 'Paylaşım görseli'),
                        ])->collapsible()->collapsed(),
                        array_keys(SiteContent::PAGES),
                        SiteContent::PAGES,
                    ),
                ]),
            ])->columnSpanFull(),
        ]);
    }

    public function save(): void
    {
        DB::transaction(function () {
            $settings = SiteSetting::query()->lockForUpdate()->findOrFail(1);
            $settings->update(['data' => $this->form->getState()]);
        });

        Notification::make()->title('Site ayarları kaydedildi')->success()->send();
    }
}
