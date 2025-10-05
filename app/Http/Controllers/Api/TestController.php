<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/test",
     *     tags={"Test"},
     *     summary="Contoh endpoint test",
     *     description="Mengembalikan pesan sukses",
     *     @OA\Response(
     *         response=200,
     *         description="Sukses"
     *     )
     * )
     */
    public function index()
    {
        return response()->json(['message' => 'Hello Swagger!']);
    }
}
