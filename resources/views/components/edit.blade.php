@extends('layouts/edit-form', [
    'createText' => 'Créer un composant' ,
    'updateText' => 'Mettre à jour le composant',
    'helpPosition'  => 'right',
    'helpText' => 'Aide: gestion des composants',
    'formAction' => (isset($item->id)) ? route('components.update', ['component' => $item->id]) : route('components.store'),
    'index_route' => 'components.index',
    'options' => [
                'back' => 'Revenir à la page précédente',
                'index' => 'Revenir à la liste des composants',
                'item' => 'Aller à la fiche du composant',
               ]

])

{{-- Page content --}}
@section('inputFields')

@include ('partials.forms.edit.name', ['translated_name' => 'Nom'])
@include ('partials.forms.edit.category-select', ['translated_name' => 'Catégorie', 'fieldname' => 'category_id','category_type' => 'component'])
@include ('partials.forms.edit.quantity')
@include ('partials.forms.edit.minimum_quantity')
@include ('partials.forms.edit.serial', ['fieldname' => 'serial'])
@include ('partials.forms.edit.manufacturer-select', ['translated_name' => 'Fabricant', 'fieldname' => 'manufacturer_id'])
@include ('partials.forms.edit.model_number')
@include ('partials.forms.edit.company-select', ['translated_name' => 'Entreprise', 'fieldname' => 'company_id'])
@include ('partials.forms.edit.location-select', ['translated_name' => 'Emplacement', 'fieldname' => 'location_id'])
@include ('partials.forms.edit.supplier-select', ['translated_name' => 'Fournisseur', 'fieldname' => 'supplier_id'])
@include ('partials.forms.edit.order_number')
@include ('partials.forms.edit.datepicker', ['translated_name' => 'Date d’achat','fieldname' => 'purchase_date'])
@include ('partials.forms.edit.purchase_cost')
@include ('partials.forms.edit.notes')
@include ('partials.forms.edit.image-upload', ['image_path' => app('components_upload_path')])


@stop
