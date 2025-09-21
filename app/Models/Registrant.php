<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registrant extends Model
{
    use HasFactory;

    protected $table = 'registrants';

    protected $fillable = [
        'email',
        'first_name',
        'dob',
        'is_company',
        'nip',
        'company_name',
    ];

    protected $casts = [
        'is_company' => 'boolean',
        'dob' => 'date',
    ];
}

