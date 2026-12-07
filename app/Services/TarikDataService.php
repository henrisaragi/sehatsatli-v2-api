<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\GeneralReportSource;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class TarikDataService
{
    /**
     * Laporan aktif non-training, terbaru dulu. Tanpa $user = seluruh laporan,
     * dengan $user = hanya laporan milik user tersebut (kolom user_id).
     */
    public function paginateReports(?User $user, ?string $search, int $perPage): LengthAwarePaginator
    {
        return GeneralReportSource::query()
            // `location` adalah kolom sekaligus nama relasi; atribut menang, jadi pakai relasi `locations`.
            ->with(['user:id,name,email', 'upt:id,name', 'specieses:id,name,latin_name', 'locations', 'verification.disease:id,name'])
            ->where('status', 1)
            ->where(fn (Builder $query) => $query->where('training', 0)->orWhereNull('training'))
            ->when($user, fn (Builder $query) => $query->where('user_id', $user->id))
            ->when($search, fn (Builder $query) => $query->where(fn (Builder $inner) => $inner
                ->where('report_code', 'like', "%{$search}%")
                ->orWhere('species_name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")))
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->paginate($perPage);
    }
}
