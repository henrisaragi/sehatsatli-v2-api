<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\GeneralReportSource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin GeneralReportSource
 */
class TarikDataReportResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'report_code' => $this->report_code,
            'report_date' => $this->report_date,
            'species_name' => $this->specieses->name ?? $this->species_name,
            'species_latin_name' => $this->specieses->latin_name ?? null,
            'protected' => (bool) $this->protected,
            'dead' => $this->dead,
            'live' => $this->live,
            'description' => $this->description,
            'upt_name' => $this->upt->name ?? null,
            'location_name' => $this->locations->location_name ?? null,
            'latitude' => $this->locations->latitude ?? null,
            'longitude' => $this->locations->longitude ?? null,
            'disease_name' => $this->verification->disease->name ?? null,
            'reporter_name' => $this->user->name ?? null,
            'reporter_email' => $this->user->email ?? null,
        ];
    }
}
