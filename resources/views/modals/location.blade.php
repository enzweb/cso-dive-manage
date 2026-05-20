{{-- See snipeit_modals.js for what powers this --}}
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            <h2 class="modal-title">Créer un emplacement</h2>
        </div>
        <div class="modal-body">
            <form action="{{ route('api.locations.store') }}" onsubmit="return false">
                <div class="alert alert-danger" id="modal_error_msg" style="display:none"></div>
                
                <!-- Nom -->
                <div class="form-group row" style="margin-bottom: 15px;">
                    <div class="col-md-4 col-xs-12">
                        <label for="name" class="col-form-label">Nom</label>
                    </div>
                    <div class="col-md-8 col-xs-12">
                        <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" style="width: 100%;">
                    </div>
                </div>

                @if (($snipeSettings->scope_locations_fmcs == '1') && ($user->company))
                    <input type="hidden" name="company_id" id='modal-company' value='{{ $user->company->id }}' class="form-control">
                @else
                <!-- Société -->
                <div class="form-group row" style="margin-bottom: 15px;">
                    <div class="col-md-4 col-xs-12">
                        <label for="company_select" class="col-form-label">Société</label>
                    </div>
                    <div class="col-md-8 col-xs-12">
                        @include ('partials.forms.edit.company-select', [
                            'translated_name' => 'Société',
                            'fieldname' => 'company_id',
                            'item' => new \App\Models\Location(),
                            'style' => 'width: 100%'
                        ])
                    </div>
                </div>
                @endif

                <!-- Ville -->
                <div class="form-group row" style="margin-bottom: 15px;">
                    <div class="col-md-4 col-xs-12">
                        <label for="modal-city" class="col-form-label">Ville</label>
                    </div>
                    <div class="col-md-8 col-xs-12">
                        <input type='text' name="city" id='modal-city' class="form-control" style="width: 100%;">
                    </div>
                </div>

                <!-- Pays -->
                <div class="form-group row" style="margin-bottom: 15px;">
                    <div class="col-md-4 col-xs-12">
                        <label for="modal-country" class="col-form-label">Pays</label>
                    </div>
                    <div class="col-md-8 col-xs-12">
                        {!! Form::countries('country', old('country'), 'select2 form-control', "modal-country") !!}
                    </div>
                </div>
            </form>
        </div>
        @include('modals.partials.footer')
    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
