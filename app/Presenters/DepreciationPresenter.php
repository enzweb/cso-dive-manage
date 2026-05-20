<?php

namespace App\Presenters;

/**
 * Class DepreciationPresenter
 */
class DepreciationPresenter extends Presenter
{
    /**
     * Json Column Layout for bootstrap table
     * @return string
     */
    public static function dataTableLayout()
    {
        $layout = [
            [
                'field' => 'id',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'ID',
                'visible' => false,
            ], [
                'field' => 'name',
                'searchable' => true,
                'sortable' => true,
                'switchable' => false,
                'title' => 'Nom',
                'visible' => true,
                'formatter' => 'depreciationsLinkFormatter',
            ],

            [
                'field' => 'months',
                'searchable' => true,
                'sortable' => true,
                'title' =>  'Durée (mois)',
                'visible' => true,
            ],

            [
                "field" => 'depreciation_min',
                "searchable" => false,
                "sortable" => true,
                "title" => 'Dépréciation minimale',
                "visible" => true,
            ],
            [
                'field' => 'assets_count',
                'searchable' => false,
                'sortable' => true,
                'title' =>  'Actifs',
                'visible' => true,
            ],
            [
                'field' => 'models_count',
                'searchable' => false,
                'sortable' => true,
                'title' =>  'Modèles d’actifs',
                'visible' => true,
            ], [
                'field' => 'licenses_count',
                'searchable' => false,
                'sortable' => true,
                'title' =>  'Licences',
                'visible' => true,
            ],[
                'field' => 'created_by',
                'searchable' => false,
                'sortable' => true,
                'title' => 'Créé par',
                'visible' => false,
                'formatter' => 'usersLinkObjFormatter',
            ], [
                'field' => 'created_at',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Créé le',
                'visible' => false,
                'formatter' => 'dateDisplayFormatter',
            ], [
                'field' => 'updated_at',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Mis à jour le',
                'visible' => false,
                'formatter' => 'dateDisplayFormatter',
            ], [
                'field' => 'actions',
                'searchable' => false,
                'sortable' => false,
                'switchable' => false,
                'title' => 'Actions',
                'visible' => true,
                'formatter' => 'depreciationsActionsFormatter',
                'printIgnore' => true,
            ],
        ];

        return json_encode($layout);
    }
}
