<?php
namespace App\Http\Traits;

use App\Interfaces\OnDeleteRelationsCheckable;



trait OnDeleteRelationsChecked
{
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::deleting(function (OnDeleteRelationsCheckable $model) {
            $relationMethods = $model->getRelationsMethods();

            foreach ($relationMethods as $relationMethod) {
                if ($model->$relationMethod()->count() > 0) {
                    abort(400, "Impossible de supprimer ce " . strtolower(class_basename($model)) . " car il est lié à d'autres éléments (" . $relationMethod . ")");
                }
            }
        });
    }
}
