<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionerOffice extends Model
{
    protected $connection = 'companies';

    protected $table = 'comissoner_office';

    protected $fillable = [
        'comasaris_karyalaya_name',
        'comasaris_name',
        'commissioner_title',
        'gazette_number',
        'gazette_date',
        'appointed_date',
    ];

    protected function casts(): array
    {
        return [
            'gazette_date' => 'date',
            'appointed_date' => 'date',
        ];
    }
}
