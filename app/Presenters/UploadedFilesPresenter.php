<?php

namespace App\Presenters;

/**
 * Class AccessoryPresenter
 */
class UploadedFilesPresenter extends Presenter
{
    /**
     * Json Column Layout for bootstrap table
     *
     * @return string
     */
    public static function dataTableLayout()
    {

        $layout = [
            [
                'field' => 'id',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'ID',
                'visible' => false,
            ],
            [
                'field' => 'icon',
                'searchable' => false,
                'sortable' => false,
                'switchable' => false,
                'title' => 'Type',
                'visible' => true,
                'formatter' => 'iconFormatter',
            ],
            [
                'field' => 'image',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Image',
                'visible' => true,
                'formatter' => 'filePreviewFormatter',
            ],
            [
                'field' => 'filename',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Nom du fichier',
                'visible' => true,
                'formatter' => 'fileNameFormatter',
            ],
            [
                'field' => 'download',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Télécharger',
                'visible' => true,
                'formatter' => 'fileDownloadButtonsFormatter',
            ],
            [
                'field' => 'note',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Notes',
                'visible' => true,
            ],
            [
                'field' => 'created_by',
                'searchable' => true,
                'sortable' => true,
                'title' => 'Créé par',
                'visible' => true,
                'formatter' => 'usersLinkObjFormatter',
            ],
            [
                'field' => 'created_at',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Créé le',
                'visible' => true,
                'formatter' => 'dateDisplayFormatter',
            ], [
                'field' => 'available_actions',
                'searchable' => false,
                'sortable' => false,
                'switchable' => false,
                'title' => 'Actions',
                'visible' => true,
                'formatter' => 'deleteUploadFormatter',
            ],
        ];

        return json_encode($layout);
    }

}