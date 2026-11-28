<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionerOffice extends Model
{
    protected $connection = 'companies';

    protected $table = 'comissoner_office';

    protected $fillable = [
        'commissioner_name',
        'commissioner_title',
    ];
}
