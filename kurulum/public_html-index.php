<?php

/*
 * YALNIZCA belge kökü (public_html) değiştirilemeyen hostingler içindir.
 * Kullanım: cilingirweb/public içindeki TÜM dosyaları (.htaccess dahil) public_html içine kopyalayın,
 * ardından public_html/index.php dosyasını bu dosyayla değiştirin.
 * Uygulama klasörü public_html ile aynı seviyede "cilingirweb" adıyla durmalıdır:
 *   /home/HESAP/cilingirweb      (uygulama)
 *   /home/HESAP/public_html      (bu dosya ve public içeriği)
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appPath = dirname(__DIR__).'/cilingirweb';

if (file_exists($maintenance = $appPath.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $appPath.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
