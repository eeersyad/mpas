<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AksesPengguna extends Model
{
    protected $table = 'akses_pengguna';

    protected $primaryKey = 'aku_id';

    protected $fillable = [
        'usr_id',
        'aku_kebenaran',
        'aku_dibenarkan',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'aku_dibenarkan' => 'boolean',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usr_id', 'usr_id');
    }
}
