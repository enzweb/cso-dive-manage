@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Enregistrement rapide (retour)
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
    <form method="POST" action="{{ route('hardware/quickscancheckin') }}" accept-charset="UTF-8" class="form-horizontal" role="form" id="checkin-form">
        <!-- left column -->
        <div class="col-md-6">
            <div class="box box-default">
                <div class="box-header with-border">
                    <h2 class="box-title"> Retour rapide </h2>
                </div>
                <div class="box-body">
                    {{csrf_field()}}

                    <!-- Asset Search (by name) -->
                    <div class="form-group {{ $errors->has('asset_tag') ? 'error' : '' }}">
                        <label for="asset_tag" class="col-md-3 control-label" id="checkin_tag">Équipement</label>
                        <div class="col-md-9">
                            <div class="input-group col-md-11 required">
                                <input type="text" class="form-control" name="asset_tag" id="asset_tag" value="{{ old('asset_tag') }}" placeholder="Saisir le nom de l'équipement" required>

                            </div>
                            <div id="asset_suggestions" class="col-md-11" style="position: relative; z-index: 10;"></div>
                            {!! $errors->first('asset_tag', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="form-group {{ $errors->has('status_id') ? 'error' : '' }}">
                        <label for="status_id" class="col-md-3 control-label">Statut</label>
                        <div class="col-md-7">
                            <x-input.select
                                name="status_id"
                                id="status_id"
                                :options="$statusLabel_list"
                                style="width:100%"
                                aria-label="status_id"
                            />
                            {!! $errors->first('status_id', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                        </div>
                    </div>

                    <!-- Locations -->
                    @include ('partials.forms.edit.location-select', ['translated_name' => 'Emplacement', 'fieldname' => 'location_id'])

                    <!-- Note -->
                        <div class="form-group {{ $errors->has('note') ? 'error' : '' }}">
                            <label for="note" class="col-md-3 control-label">Notes</label>
                            <div class="col-md-8">
                                <textarea class="col-md-6 form-control" id="note" name="note">{{ old('note') }}</textarea>
                                {!! $errors->first('note', '<span class="alert-msg" aria-hidden="true"><i class="fas fa-times" aria-hidden="true"></i> :message</span>') !!}
                            </div>
                        </div>



                </div> <!--/.box-body-->
                <div class="box-footer">
                    <a class="btn btn-link" href="{{ route('hardware.index') }}"> Annuler</a>
                    <button type="submit" id="checkin_button" class="btn btn-primary pull-right"><x-icon type="checkmark" /> Valider le retour</button>
                </div>



            </div>



            </form>
        </div> <!--/.col-md-6-->

        <div class="col-md-6">
            <div class="box box-default" id="checkedin-div" style="display: none">
                <div class="box-header with-border">
                    <h2 class="box-title"> Statut du retour rapide (<span id="checkin-counter">0</span> équipements retournés) </h2>
                </div>
                <div class="box-body">

                    <table id="checkedin" class="table table-striped snipe-table">
                        <thead>
                        <tr>
                            <th>Actif</th>
                            <th>Modèle</th>
                            <th>Catégorie</th>
                            <th>Statut du retour</th>
                            <th></th>
                        </tr>
                        <tr id="checkin-loader" style="display: none;">
                            <td colspan="4">
                                <x-icon type="spinner" />  {{ trans('general.processing') }}...
                            </td>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


@stop


@section('moar_scripts')
    <script>

        var selectedResolvedTag = null;
        var selectedResolvedName = null; // pour afficher "Actif" (nom attribué)

        // Debounce helper
        function debounce(fn, delay) {
            var t; return function(){
                var ctx=this, args=arguments; clearTimeout(t); t=setTimeout(function(){ fn.apply(ctx,args); }, delay);
            };
        }

        // Simple HTML escape to avoid XSS when injecting into table
        function escapeHtml(str) {
            if (str == null) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Récupérer le nom de catégorie depuis différentes formes possibles du payload
        function extractCategory(payload) {
            if (!payload) return '';
            // Champs directs courants
            if (payload.category_name) return payload.category_name;
            if (payload.category) {
                if (typeof payload.category === 'string') return payload.category;
                if (payload.category && payload.category.name) return payload.category.name;
            }
            // Via model
            if (payload.model) {
                if (payload.model.category_name) return payload.model.category_name;
                if (payload.model.category) {
                    if (typeof payload.model.category === 'string') return payload.model.category;
                    if (payload.model.category && payload.model.category.name) return payload.model.category.name;
                }
            }
            return '';
        }

        // Render suggestions list
        function renderSuggestions(items){
            var $ctr = $('#asset_suggestions');
            if (!items || !items.length) { $ctr.empty(); return; }
            var $ul = $('<ul class="list-group" style="position:absolute; width:100%; max-height:220px; overflow:auto;"></ul>');
            items.forEach(function(it){
                var text = (it.name || '(sans nom)');
                var tag = it.asset_tag || '';
                var extra = it.model ? (' • ' + it.model.name) : '';
                var $li = $('<li class="list-group-item" style="cursor:pointer;"></li>');
                $li.text(text + ' [' + tag + ']' + extra);
                $li.on('mousedown', function(e){ // mousedown to fire before input blur
                    e.preventDefault();
                    selectedResolvedTag = tag;
                    selectedResolvedName = text;
                    $('input#asset_tag').val(text);
                    $ctr.empty();
                });
                $ul.append($li);
            });
            $ctr.empty().append($ul);
        }

        // Fetch suggestions for deployed/checked-out assets
        var fetchSuggestions = debounce(function(){
            var q = ($('input#asset_tag').val() || '').trim();
            selectedResolvedTag = null; // reset when editing text
            if (q.length < 2) { renderSuggestions([]); return; }
            $.ajax({
                url: "{{ route('web.api.assets.index') }}",
                type: 'GET',
                dataType: 'json',
                data: { search: q, limit: 200 },
                success: function(res){
                    var rows = (res && (res.rows || res.payload?.rows || res.data || res.assets || []));
                    if (!Array.isArray(rows)) { rows = []; }
                    // Only show checked-out assets and match by name OR asset_tag
                    var qlow = q.toLowerCase();
                    rows = rows.filter(function(r){
                        var assigned = (r.assigned_to != null) || (r.assignedTo != null);
                        var deployed = (r.status_label && (r.status_label.status_type || r.status_label.status_type) === 'deployed') || (r.status_label && (r.status_label.name||'').toLowerCase()==='deployed');
                        if (!assigned && !deployed) return false;
                        var nm = (r.name || '').toLowerCase();
                        var tg = (r.asset_tag || '').toLowerCase();
                        return nm.indexOf(qlow) !== -1 || tg.indexOf(qlow) !== -1;
                    });
                    if (rows.length === 0) {
                        // Fallback try with status=Deployed
                        $.ajax({
                            url: "{{ route('web.api.assets.index') }}",
                            type: 'GET',
                            dataType: 'json',
                            data: { search: q, status: 'Deployed', limit: 200 },
                            success: function(res2){
                                var rows2 = (res2 && (res2.rows || res2.payload?.rows || res2.data || res2.assets || []));
                                if (!Array.isArray(rows2)) { rows2 = []; }
                                var ql = q.toLowerCase();
                                rows2 = rows2.filter(function(r){
                                    var assigned = (r.assigned_to != null) || (r.assignedTo != null);
                                    var deployed = (r.status_label && (r.status_label.status_type || r.status_label.status_type) === 'deployed') || (r.status_label && (r.status_label.name||'').toLowerCase()==='deployed');
                                    if (!assigned && !deployed) return false;
                                    var nm = (r.name || '').toLowerCase();
                                    var tg = (r.asset_tag || '').toLowerCase();
                                    return nm.indexOf(ql) !== -1 || tg.indexOf(ql) !== -1;
                                });
                                renderSuggestions(rows2);
                            },
                            error: function(){ renderSuggestions([]); }
                        });
                        return;
                    }
                    renderSuggestions(rows);
                },
                error: function(){ renderSuggestions([]); }
            });
        }, 250);

        $('input#asset_tag').on('keyup input', fetchSuggestions);
        $('input#asset_tag').on('focus', function(){ fetchSuggestions(); });
        $('input#asset_tag').on('blur', function(){ setTimeout(function(){ $('#asset_suggestions').empty(); }, 150); });

        $("#checkin-form").submit(function (event) {
            $('#checkedin-div').show();
            $('#checkin-loader').show();

            event.preventDefault();

            var query = ($('input#asset_tag').val() || '').trim();
            if (!query) { $('#checkin-loader').hide(); return false; }

            // 1) Si l'utilisateur a sélectionné une suggestion, utiliser directement son tag
            if (selectedResolvedTag) {
                return submitCheckinWithTag(selectedResolvedTag);
            }

            // 1b) Sinon, rechercher un actif déployé (attribué) par nom ou tag
            $.ajax({
                url: "{{ route('web.api.assets.index') }}",
                type: 'GET',
                dataType: 'json',
                data: {
                    search: query,
                    limit: 200
                },
                success: function(res){
                    try {
                        var rows = (res && (res.rows || res.payload?.rows || res.data || res.assets || []));
                        if (!Array.isArray(rows)) { rows = []; }
                        // Filter only checked-out and match by name or tag
                        var qlow = query.toLowerCase();
                        rows = rows.filter(function(r){
                            var assigned = (r.assigned_to != null) || (r.assignedTo != null);
                            var deployed = (r.status_label && (r.status_label.status_type || r.status_label.status_type) === 'deployed') || (r.status_label && (r.status_label.name||'').toLowerCase()==='deployed');
                            if (!assigned && !deployed) return false;
                            var nm = (r.name || '').toLowerCase();
                            var tg = (r.asset_tag || '').toLowerCase();
                            return nm.indexOf(qlow) !== -1 || tg.indexOf(qlow) !== -1;
                        });
                        if (rows.length === 0) {
                            // Fallback with status=Deployed
                            $.ajax({
                                url: "{{ route('web.api.assets.index') }}",
                                type: 'GET',
                                dataType: 'json',
                                data: { search: query, status: 'Deployed', limit: 200 },
                                success: function(r2){
                                    var rowsF = (r2 && (r2.rows || r2.payload?.rows || r2.data || r2.assets || []));
                                    if (!Array.isArray(rowsF)) { rowsF = []; }
                                    var ql2 = query.toLowerCase();
                                    rowsF = rowsF.filter(function(r){
                                        var assigned = (r.assigned_to != null) || (r.assignedTo != null);
                                        var deployed = (r.status_label && (r.status_label.status_type || r.status_label.status_type) === 'deployed') || (r.status_label && (r.status_label.name||'').toLowerCase()==='deployed');
                                        if (!assigned && !deployed) return false;
                                        var nm = (r.name || '').toLowerCase();
                                        var tg = (r.asset_tag || '').toLowerCase();
                                        return nm.indexOf(ql2) !== -1 || tg.indexOf(ql2) !== -1;
                                    });
                                    if (rowsF.length === 0) {
                                        return handlecheckinFail({ messages: "Équipement introuvable ou non attribué (doit être 'dehors')." , payload: {} });
                                    }
                                    var exactF = rowsF.find(function(r){ return (r.asset_tag || '').toLowerCase() === ql2; });
                                    var firstF = exactF || rowsF[0];
                                    var tagF = firstF.asset_tag || '';
                                    if (!tagF) { return handlecheckinFail({ messages: "Aucun numéro d'inventaire associé à cet équipement.", payload: {} }); }
                                    submitCheckinWithTag(tagF);
                                },
                                error: function(){
                                    handlecheckinFail({ messages: "Erreur lors de la recherche de l'équipement.", payload: {} });
                                    $('#checkin-loader').hide();
                                }
                            });
                            return;
                        }
                        // Prefer exact tag match if provided, else first
                        var exact = rows.find(function(r){ return (r.asset_tag || '').toLowerCase() === qlow; });
                        var first = exact || rows[0];
                        var tag = first.asset_tag || '';
                        if (!tag) {
                            return handlecheckinFail({ messages: "Aucun numéro d'inventaire associé à cet équipement.", payload: {} });
                        }
                        submitCheckinWithTag(tag);
                    } catch(e) {
                        handlecheckinFail({ messages: "Erreur de traitement de la recherche.", payload: {} });
                        $('#checkin-loader').hide();
                    }
                },
                error: function(){
                    handlecheckinFail({ messages: "Erreur lors de la recherche de l'actif.", payload: {} });
                    $('#checkin-loader').hide();
                }
            });

            return false;
        });

        // Localisation simple de certains messages retournés par l'API
        function localizeMessage(msg) {
            if (!msg) return '';
            // Clé connue renvoyée parfois par l'API
            if (msg === 'admin/hardware/message.checkin.success') {
                return 'Retour enregistré avec succès';
            }
            return msg;
        }

        function submitCheckinWithTag(tag){
            // 2) Soumettre le check-in par TAG avec les autres champs du formulaire
            var formData = $('#checkin-form').serializeArray();
            // Remplacer/ajouter asset_tag dans la payload
            var found = false;
            for (var i=0;i<formData.length;i++){
                if (formData[i].name === 'asset_tag') { formData[i].value = tag; found = true; break; }
            }
            if (!found) { formData.push({ name: 'asset_tag', value: tag }); }

            $.ajax({
                url: "{{ route('web.api.asset.checkinbytag') }}",
                type : 'POST',
                headers: {
                    "X-Requested-With": 'XMLHttpRequest',
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                },
                dataType : 'json',
                data : formData,
                success : function (data) {
                    if (data.status == 'success') {
                        var actifName = ((data.payload.name || data.payload.asset_name || '') + '').trim();
                        var actifDisplay = actifName || (selectedResolvedName || '') || (data.payload.asset_tag || '');
                        var msg = localizeMessage(data.messages);
                        var category = extractCategory(data.payload);
                        $('#checkedin tbody').prepend("<tr class='success'><td>" + escapeHtml(actifDisplay) + "</td><td>" + escapeHtml(data.payload.model || '') + "</td><td>" + escapeHtml(category) + "</td><td>" + escapeHtml(msg) + "</td><td><i class='fas fa-check text-success'></i></td></tr>");

                        @if ($user?->enable_sounds)
                        var audio = new Audio('{{ config('app.url') }}/sounds/success.mp3');
                        audio.play()
                        @endif

                        incrementOnSuccess();
                    } else {
                        handlecheckinFail(data);
                    }
                    $('input#asset_tag').val('');
                    selectedResolvedTag = null;
                    selectedResolvedName = null;
                },
                error: function (data) {
                    handlecheckinFail(data);
                },
                complete: function() {
                    $('#checkin-loader').hide();
                }
            });
            return false;
        }

        function handlecheckinFail (data) {

            @if ($user?->enable_sounds)
            var audio = new Audio('{{ config('app.url') }}/sounds/error.mp3');
            audio.play()
            @endif

            var asset_tag = (data.payload && data.payload.asset_tag) ? data.payload.asset_tag : '';
            var model = (data.payload && data.payload.model) ? data.payload.model : '';
            var model_number = (data.payload && data.payload.model_number) ? data.payload.model_number : '';
            // Lors d'une erreur, on prend le nom saisi si on l'a (selectedResolvedName) ou la valeur de l'input
            var actifName = (data.payload && (data.payload.name || data.payload.asset_name)) ? (data.payload.name || data.payload.asset_name) : '';
            var actifInput = ($('input#asset_tag').val() || '').trim();
            var actifDisplay = (actifName || '').toString().trim() || (selectedResolvedName || '') || actifInput || asset_tag;
            var messages = localizeMessage(data.messages || '');
            var category = extractCategory(data.payload || {});
            $('#checkedin tbody').prepend("<tr class='danger'><td>" + escapeHtml(actifDisplay) + "</td><td>" + escapeHtml(model) + "</td><td>" + escapeHtml(category) + "</td><td>" + escapeHtml(messages) + "</td><td><i class='fas fa-times text-danger'></i></td></tr>");
        }

        function incrementOnSuccess() {
            var x = parseInt($('#checkin-counter').html());
            y = x + 1;
            $('#checkin-counter').html(y);
        }

        // --- Déclaration de défaut via le menu déroulant (comme checkout) ---
        (function defectOptionSetup(){
            function ensureDefectOption() {
                var $status = $('#status_id');
                if (!$status.length) return;
                if ($status.find('option[data-defect="1"]').length === 0) {
                    $status.append('<option value="defect_trigger" data-defect="1">Signaler un défaut…</option>');
                    try { $status.trigger('change.select2'); } catch(e) {}
                }
            }

            function bindDefectHandler() {
                var $status = $('#status_id');
                if (!$status.length) return;
                if ($status.data('defect-bound')) return;
                $status.data('defect-bound', true);

                var prevVal = $status.val();
                $status.on('focus.defect', function(){ prevVal = $(this).val(); ensureDefectOption(); });
                $status.on('select2:open.defect', function(){ ensureDefectOption(); });
                $status.on('change.defect', function(){
                    var $opt = $(this).find(':selected');
                    if ($opt.data('defect') === 1) {
                        $(this).val(prevVal).trigger('change');
                        var tag = ($('input#asset_tag').val()||'').trim();
                        if (!tag) {
                            alert('Veuillez d\'abord scanner ou saisir le numéro d\'inventaire.');
                            return;
                        }
                        // Ouvrir la fiche de l'actif par tag et déclencher la modale de défaut
                        var url = "{{ route('findbytag/hardware') }}" + "/" + encodeURIComponent(tag) + "?open_defect=1";
                        window.location.href = url;
                    }
                });
            }

            // Initialisation
            ensureDefectOption();
            bindDefectHandler();
            setTimeout(function(){ ensureDefectOption(); bindDefectHandler(); }, 300);
            $(document).on('ajaxComplete', function(){ ensureDefectOption(); bindDefectHandler(); });
        })();

        $("#checkin_tag").focus();

    </script>
@stop
