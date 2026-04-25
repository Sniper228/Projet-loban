<?php

namespace App\Rules;

use App\Models\Wallet;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueWalletOwner implements ValidationRule
{
    protected ?int $ignoreId;

    public function __construct(?int $ignoreId = null)
    {
        $this->ignoreId = $ignoreId;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Si la valeur est vide, on passe la validation
        if (empty($value) || !is_array($value)) {
            return;
        }

        // Récupérer le type et l'ID du propriétaire
        $ownerableType = $value['ownable_type'] ?? null;
        $ownerableId = $value['ownable_id'] ?? null;

        if (!$ownerableType || !$ownerableId) {
            return;
        }

        // Construire la requête pour vérifier l'unicité
        $query = Wallet::where('ownerable_type', $ownerableType)
                      ->where('ownerable_id', $ownerableId);

        // Ignorer le wallet actuel en cas de modification
        if ($this->ignoreId) {
            $query->where('id', '!=', $this->ignoreId);
        }

        // Si un wallet existe déjà, échouer la validation
        if ($query->exists()) {
            $fail('Un wallet existe déjà pour cette ressource.');
        }
    }
}
