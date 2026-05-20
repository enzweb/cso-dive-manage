<?php

namespace App\Presenters;

use App\Helpers\Helper;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Class UserPresenter
 */
class UserPresenter extends Presenter
{
    /**
     * Json Column Layout for bootstrap table
     * @return string
     */
    public static function dataTableLayout()
    {
        $layout = [
            [
                'field' => 'checkbox',
                'checkbox' => true,
                'titleTooltip' => 'Tout sélectionner/aucun',
                'printIgnore' => true,
            ],
            [
                'field' => 'id',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'ID',
                'visible' => false,
            ],
            [
                'field' => 'avatar',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Avatar',
                'visible' => false,
                'formatter' => 'imageFormatter',
            ],
            [
                'field' => 'company',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Société',
                'visible' => false,
                'formatter' => 'companiesLinkObjFormatter',
            ],
            [
                'field' => 'name',
                'searchable' => true,
                'sortable' => true,
                'title' => 'Nom',
                'visible' => true,
                'formatter' => 'usersLinkFormatter',
            ],

            [
                'field' => 'first_name',
                'searchable' => true,
                'sortable' => true,
                'title' => 'Prénom',
                'visible' => false,
                'formatter' => 'usersLinkFormatter',
            ],

            [
                'field' => 'last_name',
                'searchable' => true,
                'sortable' => true,
                'title' => 'Nom',
                'visible' => false,
                'formatter' => 'usersLinkFormatter',
            ],
            [
                'field' => 'jobtitle',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Fonction',
                'visible' => true,
                'formatter' => 'usersLinkFormatter',
            ],
            [
                'field' => 'vip',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'VIP',
                'visible' => false,
                'formatter' => 'trueFalseFormatter',
            ],
            [
                'field' => 'remote',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Distant',
                'visible' => false,
                'formatter' => 'trueFalseFormatter',
            ],
            [
                'field' => 'email',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Email',
                'visible' => true,
                'formatter' => 'emailFormatter',
            ],
            [
                'field' => 'phone',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Téléphone',
                'visible' => true,
                'formatter'    => 'phoneFormatter',
            ],
            [
                'field' => 'website',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Site web',
                'visible' => false,
                'formatter'    => 'externalLinkFormatter',
            ],
            [
                'field' => 'address',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Adresse',
                'visible' => false,
            ],
            [
                'field' => 'city',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Ville',
                'visible' => false,
            ],
            [
                'field' => 'state',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'État/Région',
                'visible' => false,
            ],
            [
                'field' => 'country',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Pays',
                'visible' => false,
            ],
            [
                'field' => 'zip',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Code postal',
                'visible' => false,
            ],
            [
                'field' => 'username',
                'searchable' => true,
                'sortable' => true,
                'switchable' => false,
                'title' => 'Nom d\'utilisateur',
                'visible' => true,
                'formatter' => 'usernameRoleLinkFormatter',
            ],
            [
                'field' => 'employee_num',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Numéro d\'employé',
                'visible' => false,
            ],
            [
                'field' => 'locale',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Langue',
                'visible' => false,
            ],
            [
                'field' => 'department',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Département',
                'visible' => true,
                'formatter' => 'departmentsLinkObjFormatter',
            ],
            [
                'field' => 'department_manager',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Responsable du département',
                'visible' => true,
                'formatter' => 'usersLinkObjFormatter',
            ],
            [
                'field' => 'location',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Emplacement',
                'visible' => true,
                'formatter' => 'locationsLinkObjFormatter',
            ],
            [
                'field' => 'manager',
                'searchable' => true,
                'sortable' => true,
                'title' => 'Responsable',
                'visible' => true,
                'formatter' => 'usersLinkObjFormatter',
            ],
            [
                'field' => 'assets_count',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'escape' => true,
                'class' => 'css-barcode',
                'title' => 'Actifs',
                'visible' => true,
                'formatter' => 'linkNumberToUserAssetsFormatter',
            ],
            [
                'field' => 'accessories_count',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'class' => 'css-accessory',
                'title' => 'Accessoires',
                'visible' => true,
                'formatter' => 'linkNumberToUserAccessoriesFormatter',
            ],
            [
                'field' => 'consumables_count',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'class' => 'css-consumable',
                'title' => 'Consommables',
                'visible' => true,
                'formatter' => 'linkNumberToUserConsumablesFormatter',
            ],
            [
                'field' => 'manages_users_count',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'class' => 'css-users',
                'title' => 'Utilisateurs gérés',
                'visible' => true,
                'formatter' => 'linkNumberToUserManagedUsersFormatter',
            ],
            [
                'field' => 'manages_locations_count',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'class' => 'css-location',
                'title' => 'Emplacements gérés',
                'visible' => true,
                'formatter' => 'linkNumberToUserManagedLocationsFormatter',
            ],
            [
                'field' => 'notes',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Notes',
                'visible' => true,
            ],
            [
                'field' => 'groups',
                'searchable' => false,
                'sortable' => false,
                'switchable' => true,
                'title' => 'Groupes',
                'visible' => true,
                'formatter' => 'groupsFormatter',
            ],
            [
                'field' => 'ldap_import',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'LDAP activé',
                'visible' => false,
                'formatter' => 'trueFalseFormatter',
            ],
            [
                'field' => 'two_factor_enrolled',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => '2FA activé',
                'visible' => false,
                'formatter' => 'trueFalseFormatter',
            ],
            [
                'field' => 'two_factor_optin',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => '2FA actif',
                'visible' => false,
                'formatter' => 'trueFalseFormatter',
            ],
            [
                'field' => 'activated',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Connexion activée',
                'visible' => true,
                'formatter' => 'trueFalseFormatter',
            ],
            [
                'field' => 'autoassign_licenses',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Attribution automatique des licences',
                'visible' => false,
                'formatter' => 'trueFalseFormatter',
            ],
            [
                'field' => 'created_by',
                'searchable' => false,
                'sortable' => true,
                'title' => 'Créé par',
                'visible' => false,
                'formatter' => 'usersLinkObjFormatter',
            ],
            [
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
            ],
            [
                'field' => 'start_date',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Date de début',
                'visible' => false,
                'formatter' => 'dateDisplayFormatter',
            ],
            [
                'field' => 'end_date',
                'searchable' => true,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Date de fin',
                'visible' => false,
                'formatter' => 'dateDisplayFormatter',
            ],
            [
                'field' => 'last_login',
                'searchable' => false,
                'sortable' => true,
                'switchable' => true,
                'title' => 'Dernière connexion',
                'visible' => false,
                'formatter' => 'dateDisplayFormatter',
            ],
            [
                'field' => 'actions',
                'searchable' => false,
                'sortable' => false,
                'switchable' => false,
                'title' => 'Actions',
                'visible' => true,
                'formatter' => 'usersActionsFormatter',
                'printIgnore' => true,
            ],
        ];

        return json_encode($layout);
    }

    public function emailLink()
    {
        if ($this->email) {
            return '<a href="mailto:'.$this->email.'">'.$this->email.'</a><a href="mailto:'.$this->email.'" class="hidden-xs hidden-sm"><i class="far fa-envelope"></i></a>';
        }

        return '';
    }

    /**
     * Returns the user full name, it simply concatenates
     * the user first and last name.
     *
     * @return string
     */
    public function fullName()
    {
        return html_entity_decode($this->first_name.' '.$this->last_name, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    /**
     * Standard accessor.
     * @TODO Remove presenter::fullName() entirely?
     * @return string
     */
    public function name()
    {
        return $this->fullName();
    }



    /**
     * Returns the user Gravatar image url.
     *
     * @return string
     */
    public function gravatar()
    {

        // User's specific avatar
        if ($this->avatar) {

            // Check if it's a google avatar or some external avatar
            if ($this->isAvatarExternal()) {
                return $this->avatar;
            }

            // Otherwise assume it's an uploaded image
            return Storage::disk('public')->url('avatars/'.e($this->avatar));
        }


        // If the default is system default
        if (Setting::getSettings()->default_avatar == 'default.png') {
            return Storage::disk('public')->url('default.png');
        }

        // If there is a custom default avatar
        if (Setting::getSettings()->default_avatar != '') {
            return Storage::disk('public')->url('avatars/'.e(Setting::getSettings()->default_avatar));
        }

        // If there is no default and no custom avatar, check for gravatar
        if ((Setting::getSettings()->load_remote == '1') && (Setting::getSettings()->default_avatar == '')) {

            if ($this->model->gravatar != '') {
                $gravatar = md5(strtolower(trim($this->model->gravatar)));
                return '//gravatar.com/avatar/'.$gravatar;

            } elseif ($this->email != '') {
                $gravatar = md5(strtolower(trim($this->email)));
                return '//gravatar.com/avatar/'.$gravatar;
            }
        }

        return false;
    }

    /**
     * Formatted url for use in tables.
     * @return string
     */
    public function nameUrl()
    {
        return (string) link_to_route('users.show', $this->getFullNameAttribute(), $this->id);
    }

    /**
     * Url to view this item.
     * @return string
     */
    public function viewUrl()
    {
        return route('users.show', $this->id);
    }

    public function glyph()
    {
        return '<x-icon type="user"/>';
    }
}
