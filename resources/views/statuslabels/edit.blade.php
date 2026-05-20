@extends('layouts/edit-form', [
    'createText' => 'Créer un libellé d\'état' ,
    'updateText' => 'Mettre à jour le libellé d\'état',
    'helpTitle' => 'À propos des libellés d\'état',
    'helpText' => 'Les libellés d\'état définissent l\'état opérationnel d\'un actif (En service, En réparation, Retiré, etc.). Définissez le type, la couleur pour les graphiques, et les options de navigation et par défaut.',
    'formAction' => (isset($item->id)) ? route('statuslabels.update', ['statuslabel' => $item->id]) : route('statuslabels.store'),
])

{{-- Page content --}}
@section('content')
<style>
    .input-group-addon {
        width: 30px;
    }
</style>

@parent
@stop

@section('inputFields')

@include ('partials.forms.edit.name', ['translated_name' => 'Nom'])

<!-- Label type -->
<div class="form-group{{ $errors->has('statuslabel_types') ? ' has-error' : '' }}">
    <label for="statuslabel_types" class="col-md-3 control-label">
        Type de statut
    </label>
    <div class="col-md-7 required">
        <x-input.select
            name="statuslabel_types"
            :options="$statuslabel_types"
            :selected="$item->getStatuslabelType()"
            style="width: 100%; min-width:400px"
            aria-label="statuslabel_types"
        />
        {!! $errors->first('statuslabel_types', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
    </div>
</div>

<!-- Chart color -->
<div class="form-group{{ $errors->has('color') ? ' has-error' : '' }}">
    <label for="color" class="col-md-3 control-label">Couleur</label>
    <div class="col-md-9">
        <div class="input-group color">
            <input class="form-control col-md-10" maxlength="20" name="color" type="text" id="color" value="{{ old('color', $item->color) }}">
            <div class="input-group-addon"><i></i></div>
        </div><!-- /.input group -->
        {!! $errors->first('color', '<span class="alert-msg" aria-hidden="true">:message</span>') !!}
    </div>
</div>

@include ('partials.forms.edit.notes')

<!-- Show in Nav -->
<div class="form-group{{ $errors->has('notes') ? ' has-error' : '' }}">
    <div class="col-md-9 col-md-offset-3">
        <label class="form-control">
            <input type="checkbox" value="1" name="show_in_nav" id="show_in_nav" {{ old('show_in_nav', $item->show_in_nav) == '1' ? ' checked="checked"' : '' }}> Afficher dans la navigation
        </label>
    </div>
</div>

<!-- Set as Default -->
<div class="form-group{{ $errors->has('default_label') ? ' has-error' : '' }}">

    <div class="col-md-9 col-md-offset-3">
        <label class="form-control">
            <input type="checkbox" value="1" name="default_label" id="default_label" {{ old('default_label', $item->default_label) == '1' ? ' checked="checked"' : '' }}>
             Libellé par défaut
        </label>
        <p class="help-block"> Ce libellé sera appliqué par défaut aux nouveaux équipements, si pertinent.</p>
    </div>
</div>

@stop

@section('moar_scripts')
    <!-- bootstrap color picker -->
    <script nonce="{{ csrf_token() }}">

        $(function() {
            $('.color').colorpicker({
                color: `{{ old('color', $item->color) ?: '#AA3399' }}`,
                format: 'hex'
            });
        });

    </script>

@stop
