<?php

namespace App\Console\Commands;

use App\Support\LaunchReadiness;
use Illuminate\Console\Command;

class LaunchCheck extends Command
{
    protected $signature = 'cilingirweb:yayin-kontrol';

    protected $description = 'Üretim yayını öncesi güvenlik ve işletme bilgisi kontrollerini çalıştırır';

    public function handle(LaunchReadiness $readiness): int
    {
        $failed = 0;
        foreach ($readiness->checks() as $label => $passed) {
            $this->line(($passed ? '<info>[TAMAM]</info> ' : '<error>[EKSİK]</error> ').$label);
            $failed += $passed ? 0 : 1;
        }

        if ($failed > 0) {
            $this->error("$failed kontrol eksik. Üretim yayınına geçmeyin.");

            return self::FAILURE;
        }

        $this->info('Tüm yayın kontrolleri geçti.');

        return self::SUCCESS;
    }
}
