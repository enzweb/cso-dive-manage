@extends('layouts/default', [
    'helpText' => 'Les jeux de champs personnalisés permettent de regrouper et réutiliser des champs sur vos modèles.',
    'helpPosition' => 'right',
])


{{-- Page title --}}
@section('title')
  Gérer les champs personnalisés
@parent
@stop

@section('content')

@can('view', \App\Models\CustomFieldset::class)
<div class="row">
  <div class="col-md-12">
    <div class="box box-default">

      <div class="box-header with-border">
        <h2 class="box-title">Jeux de champs</h2>
        <div class="box-tools pull-right">
          @can('create', \App\Models\CustomFieldset::class)
          <a href="{{ route('fieldsets.create') }}" class="btn btn-sm btn-primary" data-tooltip="true" title="Créer un jeu de champs">Créer un jeu de champs</a>
          @endcan
        </div>
      </div><!-- /.box-header -->

      <div class="box-body">
        <table
                data-cookie-id-table="customFieldsetsTable"
                data-id-table="customFieldsetsTable"
                data-side-pagination="client"
                data-sort-order="asc"
                data-sort-name="name"
                id="customFieldsetTable"
                data-buttons="customFieldsetButtons"
                class="table table-striped snipe-table"
                data-export-options='{
                "fileName": "export-fieldsets-{{ date('Y-m-d') }}",
                "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                }'>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Nb. de champs</th>
              <th>Utilisé par les modèles</th>
              <th>Actions</th>
            </tr>
          </thead>

          @if(isset($custom_fieldsets))
          <tbody>
            @foreach($custom_fieldsets AS $fieldset)
            <tr>
              <td>
                {{ link_to_route("fieldsets.show",$fieldset->name,['fieldset' => $fieldset->id]) }}
              </td>
              <td>
                {{ $fieldset->fields->count() }}
              </td>
              <td>
                @foreach($fieldset->models as $model)
                  <a href="{{ route('models.show', $model->id) }}" class="label label-default">{{ $model->name }}{{ ($model->model_number) ? ' ('.$model->model_number.')' : '' }}</a>

                @endforeach
              </td>
              <td>

                <nobr>

                @can('update', $fieldset)

                  <a href="{{ route('fieldsets.show', ['fieldset' => $fieldset->id]) }}" data-tooltip="true" title="Voir / éditer le jeu de champs">
                    <button type="submit" class="btn btn-info btn-sm">
                      <i class="fa-regular fa-rectangle-list"></i>
                    </button>
                  </a>

                  <a href="{{ route('fieldsets.edit', $fieldset->id) }}" class="btn btn-warning btn-sm" data-tooltip="true" title="Mettre à jour">
                    <i class="fas fa-pencil-alt" aria-hidden="true"></i>
                    <span class="sr-only">Éditer</span>
                  </a>
                @endcan

                @can('delete', $fieldset)
                <form method="POST" action="{{ route('fieldsets.destroy', $fieldset->id) }}" accept-charset="UTF-8" style="display:inline-block">
                  {{ method_field('DELETE') }}
                  @csrf
                  @if($fieldset->models->count() > 0)
                  <button type="submit" class="btn btn-danger btn-sm disabled" data-tooltip="true" title="Ne peut pas être supprimé" disabled><i class="fas fa-trash"></i></button>
                  @else
                  <button type="submit" class="btn btn-danger btn-sm delete-asset" data-tooltip="true" title="Supprimer" data-toggle="modal" data-title="Supprimer" data-content="Êtes-vous sûr de vouloir supprimer : {{ $fieldset->name }} ?" data-icon="fa fa-trash" data-target="#dataConfirmModal" onClick="return false;"><i class="fas fa-trash"></i></button>
                  @endif
                </form>
                @endcan
                  </nobr>
              </td>
            </tr>
            @endforeach
          </tbody>
          @endif
        </table>
      </div><!-- /.box-body -->
    </div><!-- /.box.box-default -->

  </div> <!-- .col-md-12-->


</div> <!-- .row-->
@endcan
@can('view', \App\Models\CustomField::class)
<div class="row">
  <div class="col-md-12">
    <div class="box box-default">
      <div class="box-header with-border">
        <h2 class="box-title">Champs personnalisés</h2>
        <div class="box-tools pull-right">
          @can('create', \App\Models\CustomField::class)
          <a href="{{ route('fields.create') }}" class="btn btn-sm btn-primary" data-tooltip="true" title="Créer un champ">Créer un champ</a>
          @endcan
        </div>

      </div><!-- /.box-header -->
      <div class="box-body">

        <table
                data-cookie-id-table="customFieldsTable"
                data-id-table="customFieldsTable"
                data-side-pagination="client"
                data-sort-order="asc"
                data-sort-name="name"
                id="customFieldsTable"
                data-buttons="customFieldButtons"
                class="table table-striped snipe-table"
                data-export-options='{
                "fileName": "export-fields-{{ date('Y-m-d') }}",
                "ignoreColumn": ["actions","image","change","checkbox","checkincheckout","icon"]
                }'>
          <thead>
            <tr>
              <th data-sortable="true" data-searchable="true">Nom</th>
              <th data-sortable="true" data-searchable="true">Texte d’aide</th>
              <th data-sortable="true" data-visible="false">Colonne BD</th>
              <th data-sortable="true" data-searchable="true">Format</th>
              <th data-sortable="true" data-tooltip="Chiffré"><i
                        class="fa fa-lock" aria-hidden="true"></i>
                <span class="hidden-xs hidden-sm hidden-md hidden-lg">Chiffré</span>
              </th>
              <th data-sortable="true" class="text-center"
                  data-tooltip="Afficher dans la liste"><i class="fa fa-list"
                                                                                                      aria-hidden="true"></i>
                <span class="hidden-xs hidden-sm hidden-md hidden-lg">Afficher dans la liste</span>
              </th>
              <th data-visible="false" data-sortable="true" class="text-center"
                  data-tooltip="Afficher dans la fiche utilisateur"><i
                        class="fa fa-eye"
                        aria-hidden="true"><span
                          class="sr-only">Afficher dans la fiche utilisateur</span></i>
              </th>
              <th data-sortable="true" data-searchable="false" class="text-center"
                  data-tooltip="Inclure dans l’e-mail"><i
                        class="fa fa-envelope" aria-hidden="true"><span
                          class="sr-only">Inclure dans l’e-mail</span></i></th>

              <th data-sortable="true" data-searchable="false" class="text-center"
                  data-tooltip="Afficher dans la liste réservable"><i
                        class="fa fa-laptop fa-fw" aria-hidden="true"><span
                          class="sr-only">Afficher dans la liste réservable</span></i>
              </th>

              <th data-sortable="true" data-searchable="false" class="text-center"
                  data-tooltip="Unique"><i
                        class="fa-solid fa-fingerprint"><span
                          class="sr-only">Unique</span></i></th>


              <th data-sortable="true" data-visible="false" data-searchable="false" class="text-center"
                  data-tooltip="Afficher lors du retour (check-in)">
                <x-icon type="checkin" />
                <span class="sr-only">
                    Afficher lors du retour (check-in)
                  </span>
              </th>

              <th data-sortable="true" data-visible="false" data-searchable="false" class="text-center"
                  data-tooltip="Afficher lors de la sortie (check-out)">
                <x-icon type="checkout" />
                <span class="sr-only">
                    Afficher lors de la sortie (check-out)
                  </span>
              </th>

              <th data-sortable="true" data-visible="false" data-searchable="false" class="text-center"
                  data-tooltip="Afficher lors de l’audit">
                <x-icon type="audit" />
                <span class="sr-only">
                    Afficher lors de l’audit
                  </span>
              </th>


              <th data-sortable="true" data-searchable="true" class="text-center">Type de champ</th>


              <th data-searchable="true">Jeux de champs</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($custom_fields as $field)
            <tr>
              <td>{{ $field->name }}</td>
              <td>{{ $field->help_text }}</td>
              <td>
                 <code>{{ $field->convertUnicodeDbSlug() }}</code>
                @if ($field->convertUnicodeDbSlug()!=$field->db_column)
                  <br><i class="fas fa-exclamation-triangle text-danger"></i>
                  {!! trans('admin/custom_fields/general.db_convert_warning',['db_column' => $field->db_column, 'expected' => $field->convertUnicodeDbSlug()]) !!}
                @endif
              </td>
              <td>{{ $field->format }}</td>
              <td class="text-center">{!!  ($field->field_encrypted=='1' ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>') !!}</td>
              <td class="text-center">{!!  ($field->show_in_listview=='1' ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>') !!}</td>
              <td class="text-center">{!!  ($field->display_in_user_view=='1' ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>') !!}</td>
              <td class="text-center">{!! ($field->show_in_email=='1') ? '<i class="fas fa-check text-success" aria-hidden="true"><span class="sr-only">Oui</span></i>' : '<i class="fas fa-times text-danger" aria-hidden="true"><span class="sr-only">Non</span></i>'  !!}</td>
              <td class="text-center">{!! ($field->show_in_requestable_list=='1') ? '<i class="fas fa-check text-success" aria-hidden="true"><span class="sr-only">Oui</span></i>' : '<i class="fas fa-times text-danger" aria-hidden="true"><span class="sr-only">Non</span></i>'  !!}</td>
              <td class="text-center">{!! ($field->is_unique=='1') ? '<i class="fas fa-check text-success" aria-hidden="true"><span class="sr-only">Oui</span></i>' : '<i class="fas fa-times text-danger" aria-hidden="true"><span class="sr-only">Non</span></i>'  !!}</td>
              <td class="text-center">{!! ($field->display_checkin=='1') ? '<i class="fas fa-check text-success" aria-hidden="true"><span class="sr-only">Oui</span></i>' : '<i class="fas fa-times text-danger" aria-hidden="true"><span class="sr-only">Non</span></i>'  !!}</td>
              <td class="text-center">{!! ($field->display_checkout=='1') ? '<i class="fas fa-check text-success" aria-hidden="true"><span class="sr-only">Oui</span></i>' : '<i class="fas fa-times text-danger" aria-hidden="true"><span class="sr-only">Non</span></i>'  !!}</td>
              <td class="text-center">{!! ($field->display_audit=='1') ? '<i class="fas fa-check text-success" aria-hidden="true"><span class="sr-only">Oui</span></i>' : '<i class="fas fa-times text-danger" aria-hidden="true"><span class="sr-only">Non</span></i>'  !!}</td>
              <td>{{ $field->element }}</td>
              <td>
                @foreach($field->fieldset as $fieldset)
                  <a href="{{ route('fieldsets.show', $fieldset->id) }}" class="label label-default">{{ $fieldset->name }}</a>
                @endforeach
              </td>
              <td>
                <nobr>
                  <form method="POST" action="{{ route('fields.destroy', $field->id) }}" accept-charset="UTF-8" style="display:inline-block">
                    {{ method_field('DELETE') }}
                    @csrf
                  @can('update', $field)
                    <a href="{{ route('fields.edit', $field->id) }}" class="btn btn-warning btn-sm" data-tooltip="true" title="Mettre à jour">
                      <i class="fas fa-pencil-alt" aria-hidden="true"></i>
                      <span class="sr-only">Éditer</span>
                    </a>
                @endcan

                @can('delete', $field)

                  @if($field->fieldset->count()>0)
                    <button type="submit" class="btn btn-danger btn-sm disabled" data-tooltip="true" title="Ne peut pas être supprimé" disabled>
                      <i class="fas fa-trash" aria-hidden="true"></i>
                      <span class="sr-only">{{ trans('button.delete') }}</span></button>
                  @else
                    <button type="submit" class="btn btn-danger btn-sm delete-asset" data-tooltip="true" title="Supprimer" data-toggle="modal" data-title="Supprimer" data-content="Êtes-vous sûr de vouloir supprimer : {{ $field->name }} ?" data-target="#dataConfirmModal" data-icon="fa fa-trash" onClick="return false;">
                      <i class="fas fa-trash" aria-hidden="true"></i>
                      <span class="sr-only">{{ trans('button.delete') }}</span>
                    </button>
                  @endif

                @endcan
                  </form>
                </nobr>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div><!-- /.box-body -->
    </div><!-- /.box -->
  </div> <!-- /.col-md-9-->
</div>
@endcan

@stop
@section('moar_scripts')
  @include ('partials.bootstrap-table')
  <script>
    $(function () {
      $('th').each(function (index, raw_element) {
        var element = $(raw_element);
        if (element.data('tooltip')) {
          element.tooltip({container: 'body', title: element.data('tooltip')})
        }
      });
    })
  </script>
@stop
