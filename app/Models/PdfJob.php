<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PdfJob extends Model
{
    protected $table = 'pdf_jobs';

    protected $fillable = ['job', 'source', 'output', 'pages'];

    protected $casts = [];
}
