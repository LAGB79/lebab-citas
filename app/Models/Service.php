<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Permitimos el llenado de estos campos desde el formulario
    protected $fillable = ['name', 'description', 'duration_minutes'];
}