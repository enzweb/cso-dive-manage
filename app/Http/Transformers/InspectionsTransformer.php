<?php

namespace App\Http\Transformers;

use App\Helpers\Helper;
use App\Models\Inspection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;

class InspectionsTransformer
{
    public function transformInspections(Collection $inspections, $total)
    {
        $array = [];
        foreach ($inspections as $inspection) {
            $array[] = self::transformInspection($inspection);
        }

        return (new DatatablesTransformer)->transformDatatables($array, $total);
    }

    public function transformInspection(Inspection $inspection)
    {
        $personnes = $inspection->users
            ? $inspection->users->map(function ($u) {
                $last = $u->last_name ?? '';
                $first = $u->first_name ?? '';
                return trim($last.' '.$first);
            })->filter()->values()->implode(', ')
            : null;

        $actifs = $inspection->assets
            ? $inspection->assets->map(function ($a) {
                return $a->name ?: $a->asset_tag;
            })->filter()->values()->implode(', ')
            : null;

        $array = [
            'id' => $inspection->id,
            'date' => $inspection->date ? Helper::getFormattedDateObject($inspection->date, 'datetime') : null,
            'location' => $inspection->location ? ['id' => $inspection->location->id, 'name' => e($inspection->location->name)] : null,
            'category' => $inspection->category ? ['id' => $inspection->category->id, 'name' => e($inspection->category->name)] : null,
            'personnes' => $personnes ?: null,
            'actifs' => $actifs ?: null,
            'notes' => $inspection->notes ? Helper::parseEscapedMarkedownInline($inspection->notes) : null,
            'type' => $inspection->type ?: null,
        ];

        $array['available_actions'] = [
            'update' => Gate::allows('update', Inspection::class),
            'delete' => Gate::allows('delete', Inspection::class),
            'clone' => false,
        ];

        return $array;
    }
}
