<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;

class EquipmentController extends Controller
{
    /**
     * Daftar peralatan dalam bentuk JSON — wajib login (401 untuk tamu).
     */
    public function index(): AnonymousResourceCollection
    {
        abort_unless(Auth::check(), 401, 'Unauthenticated.');

        return EquipmentResource::collection(
            Equipment::with('category')->orderBy('code')->get(),
        );
    }
}
