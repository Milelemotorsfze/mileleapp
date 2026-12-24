<?php

namespace App\Support;

/**
 * Banks switched off in config/banks.php: still stored, but never displayed.
 */
class HiddenBanks
{
    /**
     * Accepts a bank name ("RAK BANK") or a quotation bank slug ("rak-usd").
     */
    public static function isHidden(?string $bank): bool
    {
        // A config cache built before banks.php existed has no such key; read the file then.
        $hiddenBanks = config('banks.hidden') ?? (require config_path('banks.php'))['hidden'];

        foreach ($hiddenBanks as $hidden) {
            if (preg_match('/\b'.preg_quote($hidden, '/').'(bank)?\b/i', (string) $bank)) {
                return true;
            }
        }

        return false;
    }
}
