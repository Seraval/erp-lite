<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function __invoke(Request $request)
    {
        return ApiResponse::success([
            'user' => $request->user(),
            'permissions' => $request->user()->role->permissions(),
        ]);
    }
}
