@extends('layouts/edit-form', [
    'createText' => 'Créer un accessoire',
    'updateText' => 'Mettre à jour l’accessoire',
    'helpPosition'  => 'right',
    'helpText' => 'Aide sur les accessoires',
    'formAction' => (isset($item->id)) ? route('accessories.update', ['accessory' => $item->id]) : route('accessories.store'),
    'index_route' => 'accessories.index',
    'options' => [
                'back' => 'Revenir à la page précédente',
                'index' => 'Revenir à la liste des accessoires',
                'item' => 'Aller à la fiche de l’accessoire',
               ]
])

{{-- Page content --}}
@section('inputFields')

@include ('partials.forms.edit.company-select', ['translated_name' => 'Entreprise', 'fieldname' => 'company_id'])
@include ('partials.forms.edit.name', ['translated_name' => 'Nom'])
@include ('partials.forms.edit.category-select', ['translated_name' => 'Catégorie', 'fieldname' => 'category_id', 'required' => 'true','category_type' => 'accessory'])
@include ('partials.forms.edit.supplier-select', ['translated_name' => 'Fournisseur', 'fieldname' => 'supplier_id'])
@include ('partials.forms.edit.manufacturer-select', ['translated_name' => 'Fabricant', 'fieldname' => 'manufacturer_id'])
@include ('partials.forms.edit.location-select', ['translated_name' => 'Emplacement', 'fieldname' => 'location_id'])
@include ('partials.forms.edit.model_number')
@include ('partials.forms.edit.order_number')
@include ('partials.forms.edit.datepicker', ['translated_name' => 'Date d’achat','fieldname' => 'purchase_date'])
@include ('partials.forms.edit.purchase_cost', ['currency_type' => $item->location->currency ?? null])
@include ('partials.forms.edit.quantity')
@include ('partials.forms.edit.minimum_quantity')
@include ('partials.forms.edit.notes')
@include ('partials.forms.edit.image-upload', ['image_path' => app('accessories_upload_path')])


@stop
