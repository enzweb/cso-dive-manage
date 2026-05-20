<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Transformers\InspectionsTransformer;
use App\Models\Inspection;
use Illuminate\Http\Request;

class InspectionsController extends Controller
{
    /**
     * Display a listing of inspections for bootstrap-table
     */
    public function index(Request $request)
    {
        $this->authorize('view', Inspection::class);

        // Columns sortable directly
        $allowed_columns = [
            'id',
            'date',
            'type',
            'notes',
            'created_at',
        ];

        $inspections = Inspection::select('inspections.*')
            ->with(['location', 'category', 'users', 'assets']);

        // Search
        if ($request->filled('search')) {
            $term = $request->input('search');
            $inspections = $inspections->where(function ($q) use ($term) {
                $q->where('inspections.type', 'like', "%{$term}%")
                  ->orWhere('inspections.notes', 'like', "%{$term}%")
                  ->orWhereDate('inspections.date', $term)
                  ->orWhereHas('location', function ($qq) use ($term) {
                      $qq->where('name', 'like', "%{$term}%");
                  })
                  ->orWhereHas('category', function ($qq) use ($term) {
                      $qq->where('name', 'like', "%{$term}%");
                  })
                  ->orWhereHas('users', function ($qq) use ($term) {
                      $qq->where('first_name', 'like', "%{$term}%")
                         ->orWhere('last_name', 'like', "%{$term}%");
                  })
                  ->orWhereHas('assets', function ($qq) use ($term) {
                      $qq->where('name', 'like', "%{$term}%")
                         ->orWhere('asset_tag', 'like', "%{$term}%");
                  });
            });
        }

        // Pagination params
        $total = (clone $inspections)->count();
        $offset = abs((int) $request->input('offset', 0));
        if ($offset > $total) { $offset = $total; }
        $limit = app('api_limit_value');

        // Sorting
        $order = $request->input('order') === 'asc' ? 'asc' : 'desc';
        $sort_override = $request->input('sort');
        $column_sort = in_array($sort_override, $allowed_columns) ? $sort_override : 'date';

        switch ($sort_override) {
            case 'location':
                $inspections = $inspections
                    ->leftJoin('locations', 'inspections.location_id', '=', 'locations.id')
                    ->orderBy('locations.name', $order)
                    ->select('inspections.*');
                break;
            case 'category':
                $inspections = $inspections
                    ->leftJoin('categories', 'inspections.category_id', '=', 'categories.id')
                    ->orderBy('categories.name', $order)
                    ->select('inspections.*');
                break;
            default:
                $inspections = $inspections->orderBy($column_sort, $order);
        }

        $inspections = $inspections->skip($offset)->take($limit)->get();

        return (new InspectionsTransformer)->transformInspections($inspections, $total);
    }
}
