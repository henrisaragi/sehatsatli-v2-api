<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\TarikDataRequest;
use App\Http\Resources\TarikDataReportResource;
use App\Models\User;
use App\Services\TarikDataService;
use Illuminate\Http\JsonResponse;

class TarikDataController extends Controller
{
    public function __construct(private readonly TarikDataService $tarikDataService) {}

    /**
     * Tarik data laporan lama untuk sehatsatli-v4.
     *
     * - `email` diisi → hanya laporan milik user dengan email tsb (404 jika email tidak terdaftar).
     * - `all=1`       → seluruh laporan (dipakai v4 untuk role direktorat-ksg / super-admin).
     */
    public function index(TarikDataRequest $request): JsonResponse
    {
        $user = null;

        if (! $request->boolean('all')) {
            $user = User::where('email', $request->input('email'))->first();

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'registered' => false,
                    'message' => 'Email tidak terdaftar di SehatSatli v2',
                ], 404);
            }
        }

        $reports = $this->tarikDataService->paginateReports(
            $user,
            $request->input('search'),
            (int) $request->input('per_page', 20),
        );

        return response()->json([
            'success' => true,
            'registered' => true,
            'data' => TarikDataReportResource::collection($reports->items()),
            'meta' => [
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'per_page' => $reports->perPage(),
                'total' => $reports->total(),
            ],
        ]);
    }
}
