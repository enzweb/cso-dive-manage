<?php

namespace App\Presenters;

/**
 * Class LabelPresenter
 */
class LabelPresenter extends Presenter
{
    /**
     * Json Column Layout for bootstrap table
     * @return string
     */
    public static function dataTableLayout()
    {
        $layout = [
            [
                'field' => 'radio',
                'radio' => true,
                'formatter' => 'labelRadioFormatter'
            ], [
                'field' => 'name',
                'searchable' => true,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Nom',
                'visible' => true,
            ], [
                'field' => 'size',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Taille',
                'visible' => true,
                'formatter' => 'labelSizeFormatter'
            ], [
                'field' => 'labels_per_page',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Étiquettes par page',
                'visible' => true,
                'formatter' => 'labelPerPageFormatter'
            ], [
                'field' => 'support_fields',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Champs',
                'visible' => true
            ], [
                'field' => 'support_asset_tag',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => "Étiquette d’actif",
                'visible' => true,
                'formatter' => 'trueFalseFormatter'
            ], [
                'field' => 'support_1d_barcode',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Code‑barres 1D',
                'visible' => true,
                'formatter' => 'trueFalseFormatter'
            ], [
                'field' => 'support_2d_barcode',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Code‑barres 2D',
                'visible' => true,
                'formatter' => 'trueFalseFormatter'
            ], [
                'field' => 'support_logo',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Logo',
                'visible' => true,
                'formatter' => 'trueFalseFormatter'
            ], [
                'field' => 'support_title',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Titre',
                'visible' => true,
                'formatter' => 'trueFalseFormatter'
            ]
        ];

        return json_encode($layout);
    }
}
