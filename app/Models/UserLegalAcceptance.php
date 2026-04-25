<?php

namespace App\Models;

use App\Models\User;
use App\Models\LegalDocument;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserLegalAcceptance extends Model
{
    /** @use HasFactory<\Database\Factories\UserLegalAcceptanceFactory> */

    use HasUuids,HasFactory, LogsActivity, SoftDeletes;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'user_id',
        'legal_document_id',
        'ip_address',
        'accepted_at',
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function legalDocument()
    {
        return $this->belongsTo(LegalDocument::class);
    }

    public static function hasAcceptedLatestVersion($userId, $type)
    {
        $latestDocument = LegalDocument::getActiveVersion($type);

        if (!$latestDocument) {
            return true;
        }

        return static::where('user_id', $userId)
            ->where('legal_document_id', $latestDocument->id)
            ->exists();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public static function recordAcceptance($userId, $documentId, $ipAddress = null)
    {
        return static::create([
            'user_id' => $userId,
            'legal_document_id' => $documentId,
            'ip_address' => $ipAddress ?? request()->ip(),
            'accepted_at' => now(),
        ]);
    }
}
