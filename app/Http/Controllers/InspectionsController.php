<?php

namespace App\Http\Controllers;

use App\Models\Inspection;
use App\Models\Category;
use App\Models\Location;
use App\Models\Asset;
use App\Models\User;
use Illuminate\Http\Request;

class InspectionsController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Inspection::class);
        $inspections = Inspection::with(['location', 'category', 'users', 'assets'])->orderByDesc('date')->paginate(25);
        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        $this->authorize('create', Inspection::class);
        $locations = Location::orderBy('name')->pluck('name', 'id');
        $categories = Category::orderBy('name')->pluck('name', 'id');
        $assets = Asset::with('model')->orderBy('asset_tag')->get(['id','asset_tag','name','model_id']);
        $users = User::orderBy('last_name')->get(['id','first_name','last_name']);

        return view('inspections.create', compact('locations', 'categories', 'assets', 'users'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Inspection::class);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'type' => ['required', 'in:requalification,visuelle'],
            'notes' => ['nullable', 'string'],
            'asset_ids' => ['array'],
            'asset_ids.*' => ['exists:assets,id'],
            'user_ids' => ['array'],
            'user_ids.*' => ['exists:users,id'],
        ]);

        $inspection = Inspection::create([
            'date' => $validated['date'],
            'location_id' => $validated['location_id'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $inspection->assets()->sync($validated['asset_ids'] ?? []);
        $inspection->users()->sync($validated['user_ids'] ?? []);

        // TODO: Brancher sur le fil d'historique principal
        \Log::info('Inspection créée', ['inspection_id' => $inspection->id]);

        return redirect()->route('inspections.index')->with('success', 'Inspection créée.');
    }

    public function edit($id)
    {
        $this->authorize('update', Inspection::class);
        $inspection = Inspection::with(['assets','users'])->findOrFail($id);

        $locations = Location::orderBy('name')->pluck('name', 'id');
        $categories = Category::orderBy('name')->pluck('name', 'id');
        $assets = Asset::with('model')->orderBy('asset_tag')->get(['id','asset_tag','name','model_id']);
        $users = User::orderBy('last_name')->get(['id','first_name','last_name']);

        $selectedAssets = $inspection->assets->pluck('id')->toArray();
        $selectedUsers = $inspection->users->pluck('id')->toArray();

        return view('inspections.edit', compact('inspection','locations','categories','assets','users','selectedAssets','selectedUsers'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('update', Inspection::class);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'type' => ['required', 'in:requalification,visuelle'],
            'notes' => ['nullable', 'string'],
            'asset_ids' => ['array'],
            'asset_ids.*' => ['exists:assets,id'],
            'user_ids' => ['array'],
            'user_ids.*' => ['exists:users,id'],
        ]);

        $inspection = Inspection::findOrFail($id);
        $inspection->update([
            'date' => $validated['date'],
            'location_id' => $validated['location_id'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'type' => $validated['type'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $inspection->assets()->sync($validated['asset_ids'] ?? []);
        $inspection->users()->sync($validated['user_ids'] ?? []);

        // TODO: Brancher sur le fil d'historique principal
        \Log::info('Inspection mise à jour', ['inspection_id' => $inspection->id]);

        return redirect()->route('inspections.index')->with('success', 'Inspection mise à jour.');
    }

    public function destroy($id)
    {
        $this->authorize('delete', Inspection::class);
        $inspection = Inspection::findOrFail($id);
        $inspection->assets()->detach();
        $inspection->users()->detach();
        $inspection->delete();

        // TODO: Brancher sur le fil d'historique principal
        \Log::info('Inspection supprimée', ['inspection_id' => $id]);

        return redirect()->route('inspections.index')->with('success', 'Inspection supprimée.');
    }
}
