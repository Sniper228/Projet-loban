<?php
namespace App\Http\Traits;


use App\Models\User;
use App\Interfaces\AuthorAssignable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait AuthorAssigned
{
    protected static function booted()
    {
        static::creating(function (AuthorAssignable $model) {
            $model->created_by = Auth::id();
            $model->updated_by = Auth::id();
        });

        static::updating(function (AuthorAssignable $model) {
            $model->updated_by = Auth::id();
        });
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeCreatedBy($query, $userId): Builder
    {
        return $query->where('created_by', $userId);
    }

    public function scopeNotCreatedBy($query, $userId): Builder
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('created_by', '!=', $userId)
                ->orWhereNull('created_by');
        });
    }

    public function scopeUpdatedBy($query, $userId): Builder
    {
        return $query->where('created_by', $userId);
    }

    public function scopeNotUpdatedBy($query, $userId): Builder
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('updated_by', '!=', $userId)
                ->orWhereNull('updated_by');
        });
    }
}
