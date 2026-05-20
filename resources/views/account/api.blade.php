@extends('layouts/default')
{{-- Page title --}}
@section('title')
    {{ 'Clés API personnelles' }}
    @parent
@stop
{{-- Page content --}}
@section('content')
        <div class="row">
            <div class="col-md-8">

                 @if (!config('app.lock_passwords'))
                    <livewire:personal-access-tokens />
                 @else
                     <p class="help-block">{{ 'Fonction désactivée' }}</p>
                @endif
            </div>
            <div class="col-md-4">
                <div class="alert alert-warning"><i class="fas fa-exclamation-triangle faa-pulse animated"></i>
                    {{ 'Gardez vos clés API secrètes. Elles permettent d\'accéder à l\'API.' }}
                </div>

                <p>{{ 'URL de base de l\'API' }}<br>
                    <code>{{ url('/api/v1') }}</code></p>

                <p>{{ 'Durée d\'expiration des jetons API :' }}
                    <strong>{{ config('passport.expiration_years') }} {{ 'ans' }} </strong>.</p>


                <p>{{ 'Voir la documentation de l\'API pour plus d\'informations.' }}</p>
            </div>
        </div>

@stop

@section('moar_scripts')
@endsection

