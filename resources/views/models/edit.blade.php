@extends('layouts/edit-form', [
    'createText' => 'Créer un modèle' ,
    'updateText' => 'Mettre à jour le modèle',
    'topSubmit' => true,
    'helpPosition' => 'right',
    'helpText' => 'Renseignez les informations du modèle d\'actif. Vous pouvez définir la catégorie, le fabricant, l\'amortissement, la quantité minimale, la fin de vie (EOL), et joindre une image.',
    'formAction' => (isset($item->id)) ? route('models.update', ['model' => $item->id]) : route('models.store'),
])

{{-- Page content --}}
@section('inputFields')
@include ('partials.forms.edit.name', ['translated_name' => 'Nom', 'required' => 'true'])
@include ('partials.forms.edit.category-select', ['translated_name' => 'Catégorie', 'fieldname' => 'category_id', 'required' => 'true', 'category_type' => 'asset'])
@include ('partials.forms.edit.manufacturer-select', ['translated_name' => 'Fabricant', 'fieldname' => 'manufacturer_id'])
@include ('partials.forms.edit.model_number')
@include ('partials.forms.edit.depreciation')
@include ('partials.forms.edit.minimum_quantity')

<!-- EOL -->

<div class="form-group {{ $errors->has('eol') ? ' has-error' : '' }}">
    <label for="eol" class="col-md-3 control-label">Fin de vie (EOL)</label>
    <div class="col-md-3 col-sm-4 col-xs-7">
        <div class="input-group">
            <input class="form-control" type="text" name="eol" id="eol" value="{{ old('eol', isset($item->eol)) ? $item->eol : ''  }}" />
            <span class="input-group-addon">
                mois
            </span>
        </div>
    </div>
    <div class="col-md-9 col-md-offset-3">
        {!! $errors->first('eol', '<span class="alert-msg" aria-hidden="true"><br><i class="fas fa-times"></i> :message</span>') !!}
    </div>
</div>

<!-- Custom Fieldset -->
<!-- If $item->id is null we are cloning the model and we need the $model_id variable -->
@livewire('custom-field-set-default-values-for-model', ["model_id" => $item->id ?? $model_id ?? null])

@include ('partials.forms.edit.notes')
@include ('partials.forms.edit.requestable', ['requestable_text' => 'Peut être demandé'])
@include ('partials.forms.edit.image-upload', ['image_path' => app('models_upload_path')])


@stop
