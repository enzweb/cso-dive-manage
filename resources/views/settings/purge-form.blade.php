@extends('layouts/default')

{{-- Page title --}}
@section('title')
    Purger les éléments supprimés
    @parent
@stop

@section('header_right')
    <a href="{{ route('settings.index') }}" class="btn btn-default"> Retour</a>
@stop


{{-- Page content --}}
@section('content')

    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="box box-solid box-danger">
                <div class="box-header with-border">
                    <h2 class="box-title">
                        <x-icon type="warning"/>
                        Purge</h2>
                </div>
                <form method="POST" action="{{ route('settings.purge.save') }}" accept-charset="UTF-8" autocomplete="off" class="form-horizontal" role="form">
            <!-- CSRF Token -->
                {{csrf_field()}}
                <div class="box-body">
                    <p>Cette action supprimera définitivement les enregistrements marqués comme supprimés (soft delete). Saisissez <code>DELETE</code> pour confirmer, puis validez.</p>
                    <div class="col-md-3{{ $errors->has('confirm_purge') ? 'error' : '' }}">
                        <label for="confirm_purge">Confirmation de purge</label>
                    </div>
                    <div class="col-md-9{{ $errors->has('confirm_purge') ? 'error' : '' }}">
                        @if (config('app.lock_passwords')===true)
                            <input class="form-control" disabled="true" name="confirm_purge" type="text" id="confirm_purge" value="{{ old('confirm_purge') }}">
                        @else
                            <input class="form-control" name="confirm_purge" type="text" id="confirm_purge" value="{{ old('confirm_purge') }}">
                        @endif

                        @if (config('app.lock_passwords')===true)
                            <p class="text-warning"><i class="fas fa-lock"></i> Fonctionnalité désactivée</p>
                        @endif
                    </div>
                </div>
                <div class="box-footer text-right">
                    <button type="submit" class="btn btn-danger" {{ (config('app.lock_passwords')===true) ? ' disabled' : '' }}>Purger maintenant</button>
                </div> <!--/box-footer-->
                </form>
            </div> <!--/.box-solid-->
        </div><!-- /.col-md-8-->
    </div><!--/.row-->

@stop
