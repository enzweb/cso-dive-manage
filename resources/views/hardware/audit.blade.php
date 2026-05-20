@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Équipements > ({{ $asset->asset_tag }}) - {{ $asset->name ?? (($asset->model && $asset->model->name) ? $asset->model->name : '') }} > Audit
    @parent
@stop

{{-- Page content --}}
@section('content')

    <style>

        .input-group {
            padding-left: 0px !important;
        }
    </style>

    <div class="row">
        <!-- left column -->
        <div class="col-md-8 col-md-offset-2">
            <div class="box box-default">

                <form method="POST" action="{{ route('asset.audit.store', $asset) }}" accept-charset="UTF-8" class="form-horizontal" enctype="multipart/form-data">

                    <div class="box-header with-border">
                        <h2 class="box-title"> Étiquette {{ $asset->asset_tag }}</h2>
                        <div class="pull-right">
                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#createDefectModal">
                                <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                                Déclarer un défaut
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                    {{csrf_field()}}

                        <!-- Asset model -->
                            <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-sm-3 control-label">
                                    Modèle
                                </label>
                                <div class="col-md-8">
                                    <p class="form-control-static">
                                        @if (($asset->model) && ($asset->model->name))
                                            {{ $asset->model->name }}
                                        @else
                                            <span class="text-danger text-bold">
                                              <x-icon type="warning" />
                                              Modèle invalide
        
                                            </span>
                                            Merci de corriger le modèle de cet équipement.
                                            <a href="{{ route('hardware.edit', $asset->id) }}">
                                                <strong>Modifier</strong>
                                            </a>
                                        @endif
                                    </p>
                                </div>
                            </div>


                    <!-- Asset Name -->

                        @if ($asset->name)
                        <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                            <label for="name" class="col-sm-3 control-label">
                                Nom
                            </label>
                            <div class="col-md-8">
                                <p class="form-control-static">{{ $asset->name }}</p>
                            </div>
                        </div>
                        @endif

                        <!-- Locations -->
                    @include ('partials.forms.edit.location-select', ['translated_name' => 'Localisation', 'fieldname' => 'location_id'])

                    <!-- Update location -->
                        <div class="form-group">

                            <div class="col-md-8 col-md-offset-3">
                                <label class="form-control">
                                    <input type="checkbox" value="1" name="update_location" {{ old('update_location') == '1' ? ' checked="checked"' : '' }}> Mettre à jour la localisation de l’équipement
                                </label>
                                <p class="help-block">Cochez pour mettre à jour la localisation lors de cet audit.</p>
                            </div>

                        </div>


                        <!-- Show last audit date -->
                        <div class="form-group">
                            <label class="control-label col-md-3">
                                Dernier audit
                            </label>
                            <div class="col-md-8">

                                <p class="form-control-static">
                                    @if ($asset->last_audit_date)
                                        {{ Helper::getFormattedDateObject($asset->last_audit_date, 'datetime', false) }}
                                    @else
                                        Aucun
                                    @endif
                                </p>
                            </div>
                        </div>


                        <!-- Next Audit -->
                        <div class="form-group{{ $errors->has('next_audit_date') ? ' has-error' : '' }}">
                            <label for="next_audit_date" class="col-sm-3 control-label">
                                Prochaine date d’audit
                            </label>
                            <div class="col-md-8">
                                <div class="input-group date col-md-5" data-provide="datepicker" data-date-format="yyyy-mm-dd" data-date-clear-btn="true">
                                    <input type="text" class="form-control" placeholder="Prochaine date d’audit" name="next_audit_date" id="next_audit_date" value="{{ old('next_audit_date', $next_audit_date) }}">
                                    <span class="input-group-addon"><x-icon type="calendar" /></span>
                                </div>
                                {!! $errors->first('next_audit_date', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                                 <p class="help-block">Optionnel. Permet de planifier le prochain audit.</p>
                            </div>
                        </div>


                        <!-- Note -->
                        <div class="form-group{{ $errors->has('note') ? ' has-error' : '' }}">
                            <label for="note" class="col-sm-3 control-label">
                                Notes
                            </label>
                            <div class="col-md-8">
                                <textarea class="col-md-6 form-control" id="note" name="note">{{ old('note', $asset->note) }}</textarea>
                                {!! $errors->first('note', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                            </div>
                        </div>

                        <!-- Audit Image -->
                        @include ('partials.forms.edit.image-upload', ['help_text' => 'Ajoutez des images liées à l’audit (optionnel).'])

                        <!-- Custom fields -->
                        @include("models/custom_fields_form", [
                                'model' => $asset->model,
                                'show_custom_fields_type' => 'audit'
                        ])


                    </div> <!--/.box-body-->

                    <x-redirect_submit_options
                            index_route="hardware.index"
                            :button_label="'Audit'"
                            :disabled_select="!$asset->model"
                            :options="[
                                'index' => 'Revenir à la liste des équipements',
                                'item' => 'Voir la fiche de l’équipement',
                                'other_redirect' => 'Audits à effectuer'
                               ]"
                    />

                </form>
            </div>
        </div> <!--/.col-md-7-->
    </div>

    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="box box-warning">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fas fa-exclamation-triangle"></i> Défauts ouverts pour cet équipement</h3>
                    <div class="pull-right">
                        <button type="button" id="defects-refresh" class="btn btn-default btn-xs" title="Rafraîchir" aria-label="Rafraîchir la liste des défauts">
                            <i class="fas fa-sync-alt"></i> Rafraîchir
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div id="defects-empty" class="text-muted" style="display:none;">Aucun défaut ouvert pour le moment.</div>
                    <div class="table-responsive">
                        <table class="table table-striped" id="defects-table" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th style="width:140px;">Date</th>
                                    <th style="width:120px;">Gravité</th>
                                    <th style="width:160px;">Catégorie</th>
                                    <th>Message de défaillance</th>
                                    <th style="width:160px;">Déclaré par</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function(init){
            function ready(fn){
                if (window.jQuery) { jQuery(fn); return; }
                // jQuery pas encore chargé: réessayer brièvement
                setTimeout(function(){ ready(fn); }, 50);
            }
            ready(init);
        })(function(){
            var url = '{{ route('defects.by-asset', ['assetId' => $asset->id]) }}';

            function renderRows(rows){
                var $tbody = $('#defects-table tbody');
                $tbody.empty();
                if (!rows || !rows.length){
                    $('#defects-empty').show();
                    $('#defects-table').hide();
                    return;
                }
                $('#defects-empty').hide();
                $('#defects-table').show();
                rows.forEach(function(row){
                    var sevRaw = (row.severity || '').toString();
                    var sevLc = sevRaw.toLowerCase();
                    var sev = sevRaw ? sevRaw.charAt(0).toUpperCase() + sevRaw.slice(1).toLowerCase() : '';
                    var cat = row.category ? row.category.charAt(0).toUpperCase() + row.category.slice(1) : '';
                    var user = row.user && row.user.name ? row.user.name : '';

                    var sevBg = '';
                    if (sevLc === 'mineur' || sevLc === 'minor') {
                        sevBg = '#f1c40f'; // jaune
                    } else if (sevLc === 'important') {
                        sevBg = '#ff9800'; // orange
                    } else if (sevLc === 'critique' || sevLc === 'critical') {
                        sevBg = '#e74c3c'; // rouge
                    }
                    var sevStyle = 'display:inline-block;min-width:100px;font-weight:normal;';
                    var sevSpan;
                    if (sevBg) {
                        sevStyle += 'background-color:'+sevBg+';color:#fff;';
                        sevSpan = '<span class="label" style="'+sevStyle+'" title="Gravité: '+$('<div>').text(sev).html()+'">'+ $('<div>').text(sev).html() +'</span>';
                    } else {
                        sevSpan = '<span class="label label-default" style="'+sevStyle+'" title="Gravité: '+$('<div>').text(sev).html()+'">'+ $('<div>').text(sev).html() +'</span>';
                    }

                    var tr = '<tr>'+
                                '<td><span class="label label-default" style="display:inline-block;min-width:120px;font-weight:normal;">'+ (row.created_at || '') +'</span></td>'+
                                '<td>'+ sevSpan +'</td>'+
                                '<td><span class="label label-info" style="display:inline-block;min-width:140px;font-weight:normal;">'+ cat +'</span></td>'+
                                '<td style="white-space:normal;">'+ $('<div>').text(row.note || '').html() +'</td>'+
                                '<td>'+ $('<div>').text(user).html() +'</td>'+
                              '</tr>';
                    $('#defects-table tbody').append(tr);
                });
            }

            function loadDefects(){
                $.getJSON(url)
                    .done(function(data, status, xhr){
                        try { console.log('Defects API:', xhr.status, data); } catch(e){}
                        var rows = (data && data.rows) ? data.rows : [];
                        renderRows(rows);
                    })
                    .fail(function(xhr){
                        try { console.error('Defects API error', xhr.status, xhr.responseText); } catch(e){}
                        $('#defects-empty').text('Impossible de charger les défauts.').show();
                        $('#defects-table').hide();
                    });
            }

            $('#defects-refresh').on('click', loadDefects);
            loadDefects();

            // Callback utilisée par le modal partagé modals.add-defect
            window.defectCreatedCallback = function(resp){
                try { $('#createDefectModal').modal('hide'); } catch(e){}
                loadDefects();
            };

            // Écoute aussi l'événement DOM émis par le modal partagé
            try {
                window.addEventListener('defect:created', function(){
                    try { $('#createDefectModal').modal('hide'); } catch(e){}
                    loadDefects();
                });
            } catch (e) {}
        });
    </script>
    {{-- Modal partagé: déclaration de défaut identique à la page de détail --}}
    @include ('modals.add-defect', ['id' => $asset->id])

    @stop
