@extends('layouts/default')

@section('title')
Éditer l'inspection #{{ $inspection->id }}
@parent
@stop

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="box box-default">
      <div class="box-header with-border">
        <h3 class="box-title">Modifier une inspection</h3>
      </div>
      <form method="POST" action="{{ route('inspections.update', $inspection->id) }}">
        @csrf
        @method('PUT')
        <div class="box-body">
          <div class="row" style="gap: 10px; align-items: flex-start;">
            <div class="col-md-2">
              <label for="location_id">Lieu</label>
              <select id="location_id" name="location_id" class="form-control">
                <option value="">--</option>
                @foreach($locations as $id => $name)
                  <option value="{{ $id }}" @selected(old('location_id', $inspection->location_id)==$id)>{{ $name }}</option>
                @endforeach
              </select>
              @error('location_id')<span class="text-danger small">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-2">
              <label for="date">Date</label>
              <input type="datetime-local" id="date" name="date" class="form-control" value="{{ old('date', optional($inspection->date)->format('Y-m-d\TH:i')) }}" required>
              @error('date')<span class="text-danger small">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-3">
              <label>Personnes</label>
              <div class="form-group" style="max-height: 220px; overflow:auto; border:1px solid #ddd; padding:8px; border-radius:4px;">
                @foreach($users as $u)
                  <div class="chk">
                    <label>
                      <input type="checkbox" name="user_ids[]" value="{{ $u->id }}" @checked(collect(old('user_ids', $selectedUsers))->contains($u->id))>
                      <span class="chk-text">{{ $u->last_name }} {{ $u->first_name }}</span>
                    </label>
                  </div>
                @endforeach
              </div>
              @error('user_ids')<span class="text-danger small">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-3">
              <label>Équipements</label>
              <div id="assets-list" class="form-group" style="max-height: 220px; overflow:auto; border:1px solid #ddd; padding:8px; border-radius:4px;">
                @foreach($assets as $a)
                  <div class="chk asset-item" data-category="{{ optional($a->model)->category_id }}">
                    <label>
                      <input type="checkbox" name="asset_ids[]" value="{{ $a->id }}" @checked(collect(old('asset_ids', $selectedAssets))->contains($a->id))>
                      <span class="chk-text">{{ $a->name ?? $a->asset_tag }}</span>
                    </label>
                  </div>
                @endforeach
              </div>
              <small class="text-muted">La catégorie choisie filtre les équipements listés.</small>
              @error('asset_ids')<span class="text-danger small">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-2">
              <label for="category_id">Catégorie</label>
              <select id="category_id" name="category_id" class="form-control">
                <option value="">--</option>
                @foreach($categories as $id => $name)
                  <option value="{{ $id }}" @selected(old('category_id', $inspection->category_id)==$id)>{{ $name }}</option>
                @endforeach
              </select>
              @error('category_id')<span class="text-danger small">{{ $message }}</span>@enderror
            </div>

            <div class="col-md-3">
              <label>Type</label>
              <div>
                @php $typeValue = old('type', $inspection->type); @endphp
                <div class="chk">
                  <label>
                    <input type="checkbox" class="type-exclusive" value="requalification" @checked($typeValue==='requalification')>
                    <span class="chk-text">Requalification</span>
                  </label>
                </div>
                <div class="chk">
                  <label>
                    <input type="checkbox" class="type-exclusive" value="visuelle" @checked($typeValue==='visuelle')>
                    <span class="chk-text">Inspection visuelle</span>
                  </label>
                </div>
                <input type="hidden" name="type" id="type_hidden" value="{{ $typeValue }}">
              </div>
              @error('type')<span class="text-danger small">{{ $message }}</span>@enderror
            </div>

          </div>

          <div class="row" style="margin-top:15px;">
            <div class="col-md-12">
              <label for="notes">Notes</label>
              <textarea id="notes" name="notes" class="form-control" rows="2">{{ old('notes', $inspection->notes) }}</textarea>
            </div>
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Enregistrer</button>
          <a href="{{ route('inspections.index') }}" class="btn btn-default">Annuler</a>
        </div>
      </form>
    </div>
  </div>
</div>
@stop

@section('moar_scripts')
<style>
  /* Custom inline checkbox row to avoid Bootstrap .checkbox padding/absolute positioning */
  .chk { margin: 4px 0; }
  .chk label { display: inline-flex; align-items: center; gap: 6px; margin: 0; padding: 0; }
  .chk input[type="checkbox"] { position: static; margin: 0; }
  .chk .chk-text { white-space: nowrap; font-weight: normal; color: inherit; }
</style>
<script>
  (function(){
    const categorySelect = document.getElementById('category_id');
    const assets = document.querySelectorAll('#assets-list .asset-item');
    const typeBoxes = document.querySelectorAll('.type-exclusive');
    const typeHidden = document.getElementById('type_hidden');

    function filterAssets(){
      const cat = categorySelect.value || '';
      assets.forEach(el => {
        const match = !cat || (String(el.getAttribute('data-category')) === String(cat));
        el.style.display = match ? '' : 'none';
      });
    }

    function updateTypeExclusive(ev){
      if(!ev.target.checked) return;
      typeBoxes.forEach(box => { if (box !== ev.target) box.checked = false; });
      typeHidden.value = ev.target.value;
    }

    if(categorySelect){
      categorySelect.addEventListener('change', filterAssets);
      filterAssets();
    }
    typeBoxes.forEach(b => b.addEventListener('change', updateTypeExclusive));

    if(!Array.from(typeBoxes).some(b=>b.checked)){
      const def = document.querySelector('.type-exclusive[value="requalification"]');
      if(def){ def.checked = true; typeHidden.value = 'requalification'; }
    }
  })();
  </script>
@stop
