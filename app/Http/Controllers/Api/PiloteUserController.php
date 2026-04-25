<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pilote;
use Illuminate\Http\Request;

class PiloteUserController extends Controller
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Pilote::class; 

    /**
     * Name of the relationship as it is defined on the Post model
     */
    protected $relation = 'user';
}
