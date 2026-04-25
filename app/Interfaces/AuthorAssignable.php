<?php
namespace App\Interfaces;


use Illuminate\Database\Eloquent\Relations\BelongsTo;

interface AuthorAssignable
{
    public function createdBy(): BelongsTo;
    public function updatedBy(): BelongsTo;
}
