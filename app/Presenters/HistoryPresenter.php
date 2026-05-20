<?php

namespace App\Presenters;

/**
 * Class AccessoryPresenter
 */
class HistoryPresenter extends Presenter
{
    /**
     * Json Column Layout for bootstrap table
     * @return string
     */
    public static function dataTableLayout($serial = false)
    {
        $extra = [];
        $layout_start = [
            [
                'id' => 'id',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => trans('general.id'),
                'visible' => false,
                'class' => 'hidden-xs',
            ],
            [
                'field' => 'icon',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Icône',
                'visible' => true,
                'class' => 'hidden-xs',
                'formatter' => 'iconFormatter',
            ],
            [
                'field' => 'created_at',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Créé à',
                'visible' => true,
                'formatter' => 'dateDisplayFormatter',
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
                'field' => 'action_date',
                'searchable' => false,
                'sortable' => true,
                'title' => 'Date de l\'action',
                'visible' => false,
                'formatter' => 'dateDisplayFormatter',
            ],
            [
                'field' => 'action_type',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Action',
                'visible' => true,
            ],
            [
                'field' => 'item',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Item',
                'visible' => true,
                'formatter' => 'polymorphicItemFormatter',
            ],
        ];


        if ($serial) {
            $extra =  [
                [
                'field' => 'item.serial',
                'title' => 'Numéro de série',
                'visible' => false,
            ]
            ];
        }

        $layout_end = [
            [
                'field' => 'target',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Cible',
                'visible' => true,
                'formatter' => 'polymorphicItemFormatter',
            ],
            [
                'field' => 'file',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Fichier',
                'visible' => true,
                'formatter' => 'fileNameFormatter',
            ],
            [
                'field' => 'file_download',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Télécharger',
                'visible' => true,
                'formatter' => 'fileDownloadButtonsFormatter',
            ],
            [
                'field' => 'note',
                'searchable' => true,
                'sortable' => true,
                'visible' => true,
                'title' => 'Notes',
                'formatter' => 'notesFormatter'
            ],
            [
                'field' => 'signature_file',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Signature',
                'visible' => false,
                'formatter' => 'imageFormatter',
            ],
            [
                'field' => 'log_meta',
                'searchable' => false,
                'sortable' => false,
                'visible' => true,
                'title' => 'Changements',
                'formatter' => 'changeLogFormatter',
            ],
            [
                'field' => 'remote_ip',
                'searchable' => true,
                'sortable' => true,
                'visible' => false,
                'title' => 'IP de connexion',
            ],
            [
                'field' => 'user_agent',
                'searchable' => true,
                'sortable' => true,
                'visible' => false,
                'title' => 'Agent utilisateur',
            ],
            [
                'field' => 'action_source',
                'searchable' => true,
                'sortable' => true,
                'visible' => false,
                'title' => 'Source de l\'action',
            ],
        ];

        $merged = array_merge($layout_start, $extra, $layout_end);
        return json_encode($merged);
    }

}