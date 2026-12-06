<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AksesPeranan extends Model
{
    protected $table = 'akses_peranan';

    protected $primaryKey = 'akp_id';

    protected $fillable = [
        'akp_peranan',
        'akp_kebenaran',
        'updated_by',
    ];
}
