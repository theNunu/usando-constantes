<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si sigue la convención)
    protected $table = 'articles';

    // Nombre de la clave primaria (tal como la definiste en la migración)
    protected $primaryKey = 'article_id';

    // Si la PK es autoincrement (true por defecto, lo dejamos explícito)
    public $incrementing = true;

    // Tipo de la PK
    protected $keyType = 'int';

    // Timestamps (created_at, updated_at)
    public $timestamps = true;

    // Campos que pueden hacerse mass-assignment (usado por Article::create($data))
    protected $fillable = [
        'title',
        'description',
        'year',
        'month',

        'type_id',
        'code_section',
    ];

    // Casts útiles
    protected $casts = [
        'article_id' => 'integer',
        'type_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
