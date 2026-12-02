<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupJob extends Model
{
    protected $table = 'backup_jobs';

    protected $fillable = ['job', 'target', 'ok', 'ran_on'];

    protected $casts = ['ok' => 'boolean', 'ran_on' => 'date'];
}
