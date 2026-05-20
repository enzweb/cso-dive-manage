<?php

namespace App\Presenters;

class InspectionPresenter extends Presenter
{
    /**
     * Json Column Layout for bootstrap-table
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
                'printIgnore' => true,
            ], [
                'field' => 'date',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Date',
                'formatter' => 'dateDisplayFormatter',
            ], [
                'field' => 'location',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Lieu',
                'formatter' => 'locationsLinkObjFormatter',
            ], [
                'field' => 'personnes',
                'searchable' => true,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Personnes',
            ], [
                'field' => 'actifs',
                'searchable' => true,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Actifs',
            ], [
                'field' => 'notes',
                'searchable' => true,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Notes',
                'formatter' => 'notesFormatter',
                'visible' => false,
            ], [
                'field' => 'type',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Type',
            ], [
                'field' => 'category',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Catégorie',
                'formatter' => 'categoriesLinkObjFormatter',
            ], [
                'field' => 'available_actions',
                'searchable' => false,
                'sortable' => false,
                'switchable' => false,
                'title' => 'Actions',
                'formatter' => 'inspectionsActionsFormatter',
                'printIgnore' => true,
            ],
        ];

        return json_encode($layout);
    }
}
