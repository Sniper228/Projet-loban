<?php
namespace App\Http\Traits;



trait HasUniqueCode
{
    /**
     * Boot du trait
     */
    protected static function bootHasUniqueCode()
    {
        static::creating(function ($model) {
            if (empty($model->code)) {
                $model->code = $model->generateUniqueCode();
            }
        });
    }

    /**
     * Génère un code unique avec préfixe
     */
    public function generateUniqueCode()
    {
        $prefix = $this->getCodePrefix();

        do {
            $code = $prefix . '-' . $this->generateRandomCode();
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /**
     * Génère la partie aléatoire du code
     */
    protected function generateRandomCode($length = 6)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $code;
    }

    /**
     * Obtient le préfixe du code (à définir dans chaque modèle)
     */
    abstract public function getCodePrefix();
}
