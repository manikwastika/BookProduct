<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $with = ['User', 'Category'];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function Category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // #[Scope]
    protected function ScopeFilter(Builder $query, array $filters): void
    {
        $query->when($filters['search'] ?? false, function($query, $search){
            return $query->where('nama_produk', 'like', '%' . $search . '%');
        });

        $query->when($filters['category'] ?? false, function($query, $category){
            return $query->whereHas('Category', fn (Builder $query) => $query->where('slug', $category));
        });

        $query->when($filters['author'] ?? false, function($query, $author){
            return $query->whereHas('User', fn ($query) => $query->where('id', $author));
        });
    }
}
