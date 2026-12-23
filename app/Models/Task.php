<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\TaskStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = ['title', 'description','status', 'user_id', 'created_at', 'updated_at'];
    protected $casts = ['status' => TaskStatus::class];
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);   
    }
}
