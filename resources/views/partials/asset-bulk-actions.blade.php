<div id="{{ (isset($id_divname)) ? $id_divname : 'assetsBulkEditToolbar' }}" style="min-width:400px">
    <form
    method="POST"
    action="{{ route('hardware/bulkedit') }}"
    accept-charset="UTF-8"
    class="form-inline"
    id="{{ (isset($id_formname)) ? $id_formname : 'assetsBulkForm' }}"
>
    @csrf

    {{-- The sort and order will only be used if the cookie is actually empty (like on first-use) --}}
    <input name="sort" type="hidden" value="assets.id">
    <input name="order" type="hidden" value="asc">
    <label for="bulk_actions">
        <span class="sr-only">
            Actions groupées
        </span>
    </label>
    <select name="bulk_actions" class="form-control select2" aria-label="bulk_actions" style="min-width: 350px !important;">
        @if ((isset($status)) && ($status == 'Deleted'))
            @can('delete', \App\Models\Asset::class)
                <option value="restore">Restaurer</option>
            @endcan
        @else

            @can('update', \App\Models\Asset::class)
                <option value="edit">Modifier</option>
                <option value="maintenance">Ajouter une maintenance</option>
            @endcan

            @if((!isset($status)) || (($status != 'Deployed') && ($status != 'Archived')))
                @can('checkout', \App\Models\Asset::class)
                    <option value="checkout">Retrait groupé</option>
                @endcan
            @endif

            @can('delete', \App\Models\Asset::class)
                <option value="delete">Supprimer</option>
            @endcan

            <option value="labels" {{$snipeSettings->shortcuts_enabled == 1 ? "accesskey=l" : ''}}>Générer des étiquettes</option>
        @endif
    </select>

    <button class="btn btn-primary" id="{{ (isset($id_button)) ? $id_button : 'bulkAssetEditButton' }}" disabled>Aller</button>
    </form>
</div>
