<?php

namespace App\Models;

use App\Support\HiddenBanks;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankMaster extends Model
{
    use HasFactory;
    protected $table = 'bank_master';
    protected $fillable = [
        'bank_name',
        'branch_name',
        'contact_person',
        'address',
        'contact_number',
    ];
    /**
     * Banks that may be shown, i.e. not switched off in config/banks.php.
     */
    public static function visible(): Collection
    {
        return static::all()
            ->reject(fn (self $bank) => HiddenBanks::isHidden($bank->bank_name))
            ->values();
    }
    public function bankAccounts()
    {
        return $this->hasMany(BankAccounts::class, 'bank_master_id');
    }
}
