<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    // Fields that are mass assignable
    protected $fillable = [
        'title',
        'description',
        'user_id',  // For relationship with User model
        'created_by',  // For manual creator name input
    ];

    /**
     * Get the user that owns the post.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the creator of the post (alias for user relationship).
     */
    public function creator(): BelongsTo
    {
        return $this->user();
    }
} 
