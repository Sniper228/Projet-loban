<?php

namespace App\Models;

use App\Http\Traits\OnDeleteRelationsChecked;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LegalDocument extends Model implements OnDeleteRelationsCheckable
{
    /** @use HasFactory<\Database\Factories\LegalDocumentFactory> */
    use HasFactory, LogsActivity, SoftDeletes, HasUuids , OnDeleteRelationsChecked;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'legal_document_type_id',
        'version',
        'content',
        'summary_changes',
        'is_active',
        'effective_date',
    ];

    protected $casts = [
        'effective_date' => 'datetime',
        'is_active' => 'boolean',
    ];
    public function getRelationsMethods(): array
    {
        return [
            'acceptances'
        ];
    }
    public function legalDocumentType(): BelongsTo
    {
        return $this->belongsTo(LegalDocumentType::class);
    }
    public static function getActiveVersion($type)
    {
        return static::where('legal_document_type_id', $type)
            ->where('is_active', true)
            //  ->where('effective_date', '<=', now())
            ->orderBy('effective_date', 'desc')
            ->first();
    }

    public static function getAllVersions($type)
    {
        return static::where('legal_document_type_id', $type)
            ->orderBy('effective_date', 'desc')
            ->get();
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function activate()
    {
        DB::transaction(function () {
            static::where('legal_document_type_id', $this->type)->update(['is_active' => false]);
            $this->update(['is_active' => true]);
        });
    }

    public function acceptances()
    {
        return $this->hasMany(UserLegalAcceptance::class);
    }
}
