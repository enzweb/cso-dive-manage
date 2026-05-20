<?php

namespace App\Presenters;
use App\Helpers\IconHelper;

/**
 * Class CompanyPresenter
 */
class CompanyPresenter extends Presenter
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
                'formatter' => 'companiesLinkFormatter',
            ], [
                'field' => 'phone',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Téléphone',
                'visible' => false,
                'formatter'    => 'phoneFormatter',
            ], [
                'field' => 'fax',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Fax',
                'visible' => false,
                'formatter'    => 'phoneFormatter',
            ], [
                'field' => 'email',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'E-mail',
                'visible' => true,
				'formatter' => 'emailFormatter',
            ], [
                'field' => 'image',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Image',
                'visible' => true,
                'formatter' => 'imageFormatter',
            ], [
                'field' => 'users_count',
                'searchable' => false,
                'sortable' => true,
                'title' => '<i class="'.IconHelper::icon('users').'"></i>',
                'visible' => true,

            ], [
                'field' => 'assets_count',
                'searchable' => false,
                'sortable' => true,
                'title' => '<i class="'.IconHelper::icon('assets').'"></i>',
                'visible' => true,

            ], [
                'field' => 'accessories_count',
                'searchable' => false,
                'sortable' => true,
                'title' => '<i class="'.IconHelper::icon('accessories').'"></i>',
                'visible' => true,
            ], [
                'field' => 'consumables_count',
                'searchable' => false,
                'sortable' => true,
                'title' => '<i class="'.IconHelper::icon('consumables').'"></i>',
                'visible' => true,
            ], [
                'field' => 'components_count',
                'searchable' => false,
                'sortable' => true,
                'title' => '<i class="'.IconHelper::icon('components').'"></i>',
                'visible' => true,
            ], [
                'field' => 'inspections_count',
                'searchable' => false,
                'sortable' => true,
                'title' => '<i class="'.IconHelper::icon('licenses').'"></i>',
                'visible' => true,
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
                'visible' => true,
                'formatter' => 'companiesActionsFormatter',
                'printIgnore' => true,
            ],
        ];

        return json_encode($layout);
    }

    /**
     * Link to this companies name
     * @return string
     */
    public function nameUrl()
    {
        return (string) link_to_route('companies.show', $this->name, $this->id);
    }

    /**
     * Url to view this item.
     * @return string
     */
    public function viewUrl()
    {
        return route('companies.show', $this->id);
    }
}
