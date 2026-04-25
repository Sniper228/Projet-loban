<?php

namespace App\Http\Controllers\Api;

use App\Models\Pilote;
use Orion\Http\Controllers\Controller;

use Illuminate\Http\Request;

class PiloteController extends Controller
{
    protected $model = Pilote::class;
}
