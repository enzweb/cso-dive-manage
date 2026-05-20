<?php

namespace App\Presenters;

/**
 * Class CategoryPresenter
 */
class CategoryPresenter extends Presenter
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
                'title' => 'Id',
                'visible' => false,
            ], [
                'field' => 'name',
                'searchable' => true,
                'sortable' => true,
                'switchable' => false,
                'title' => 'Nom',
                'visible' => true,
                'formatter' => 'categoriesLinkFormatter',
            ], [
                'field' => 'image',
                'searchable' => false,
                'sortable' => true,
                'title' => 'Image',
                'visible' => true,
                'formatter' => 'imageFormatter',
            ], [
                'field' => 'category_type',
                'searchable' => true,
                'sortable' => true,
                'title' => 'Type',
                'visible' => true,
            ], [
                'field' => 'item_count',
                'searchable' => false,
                'sortable' => true,
                'title' => 'Quantité',
                'visible' => true,
            ], [
                'field' => 'has_eula',
                'searchable' => false,
                'sortable' => false,
                'title' => 'Texte CLUF',
                'visible' => false,
                'formatter' => 'trueFalseFormatter',
            ], [
                'field' => 'checkin_email',
                'searchable' => false,
                'sortable' => true,
                'class' => 'css-envelope',
                'title' => 'Envoyer un email',
                'visible' => true,
                'formatter' => 'trueFalseFormatter',
            ], [
                'field' => 'require_acceptance',
                'searchable' => false,
                'sortable' => true,
                'title' => 'Acceptation requise',
                'visible' => true,
                'formatter' => 'trueFalseFormatter',
            ], [
                'field' => 'use_default_eula',
                'searchable' => false,
                'sortable' => true,
                'title' => 'Utiliser le CLUF par défaut',
                'visible' => true,
                'formatter' => 'trueFalseFormatter',
            ], [
                'field' => 'notes',
                'searchable' => true,
                'sortable' => true,
                'visible' => false,
                'title' => 'Notes',
            ], [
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
                'formatter' => 'categoriesActionsFormatter',
                'printIgnore' => true,
            ],
        ];

        return json_encode($layout);
    }

    /**
     * Link to this categories name
     * @return string
     */
    public function nameUrl()
    {
        return (string) link_to_route('categories.show', $this->name, $this->id);
    }

    /**
     * Url to view this item.
     * @return string
     */
    public function viewUrl()
    {
        return route('categories.show', $this->id);
    }
}
