<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'color'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
    public function expenses(): HasMany { return $this->hasMany(Expense::class); }
}