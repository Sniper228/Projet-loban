<?php

namespace App\Models;

use App\Http\Traits\OnDeleteRelationsChecked;
use App\Interfaces\OnDeleteRelationsCheckable;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LegalDocumentType extends Model implements OnDeleteRelationsCheckable
{
    /** @use HasFactory<\Database\Factories\LegalDocumentTypeFactory> */
    use HasFactory, SoftDeletes, LogsActivity, HasUuids, OnDeleteRelationsChecked;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'code',
        'name',
    ];
    public function getRelationsMethods(): array
    {
        return [
            'legalDocuments'
        ];
    }
    public function legalDocuments(): HasMany
    {
        return $this->hasMany(LegalDocument::class);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

}
