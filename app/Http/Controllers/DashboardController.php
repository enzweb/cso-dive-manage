<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\RedirectResponse;
use \Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Session;
use App\Services\CheckinMessageAnalyzer;


/**
 * This controller handles all actions related to the Admin Dashboard
 * for the Snipe-IT Asset Management application.
 *
 * @author A. Gianotto <snipe@snipe.net>
 * @version v1.0
 */
class DashboardController extends Controller
{
    /**
     * Check authorization and display admin dashboard, otherwise display
     * the user's checked-out assets.
     *
     * @author [A. Gianotto] [<snipe@snipe.net>]
     * @since [v1.0]
     */
    public function index() : View | RedirectResponse
    {
        // Show the page
        if (auth()->user()->hasAccess('admin')) {
            $asset_stats = null;

            $counts['asset'] = \App\Models\Asset::count();
            $counts['accessory'] = \App\Models\Accessory::count();
            $counts['license'] = \App\Models\License::assetcount();
            $counts['consumable'] = \App\Models\Consumable::count();
            $counts['component'] = \App\Models\Component::count();
            $counts['user'] = \App\Models\Company::scopeCompanyables(auth()->user())->count();
            $counts['grand_total'] = $counts['asset'] + $counts['accessory'] + $counts['license'] + $counts['consumable'];

            // Récupérer les messages de retour matériel récents avec défaillances (exclure les défauts traités)
            $checkin_messages = \App\Models\Actionlog::with(['adminuser', 'item', 'target'])
                ->where(function($query) {
                    $query->where('action_type', 'checkin from')
                          ->orWhere('action_type', 'defect_declaration');
                })
                ->whereNotNull('note')
                ->where('note', '!=', '')
                ->where('note', 'not like', '[RÉSOLU]%')
                ->where('note', 'not like', '[NON RÉPARABLE]%')
                ->where('note', 'not like', '[SUPPRIMÉ]%')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Enrichir les messages avec l'analyse de gravité et type d'équipement
            foreach ($checkin_messages as $message) {
                $message->severity = CheckinMessageAnalyzer::analyzeSeverity($message->note);
                $message->equipment_type = CheckinMessageAnalyzer::analyzeEquipmentType($message->note);
                $message->severity_color = CheckinMessageAnalyzer::getSeverityColor($message->severity);
                $message->severity_icon = CheckinMessageAnalyzer::getSeverityIcon($message->severity);
                $message->severity_label = CheckinMessageAnalyzer::getSeverityLabel($message->severity);
                $message->equipment_type_label = CheckinMessageAnalyzer::getEquipmentTypeLabel($message->equipment_type);
                $message->pure_description = CheckinMessageAnalyzer::extractPureDescription($message->note);
            }

            // Trier par gravité (critique en premier)
            $checkin_messages = $checkin_messages->sortBy(function($message) {
                $priority = ['critique' => 1, 'important' => 2, 'mineur' => 3];
                return $priority[$message->severity] ?? 4;
            });

            if ((! file_exists(storage_path().'/oauth-private.key')) || (! file_exists(storage_path().'/oauth-public.key'))) {
                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('passport:install', ['--no-interaction' => true]);
            }

            return view('dashboard')
                ->with('asset_stats', $asset_stats)
                ->with('counts', $counts)
                ->with('checkin_messages', $checkin_messages);
        } else {
            Session::reflash();

            // Redirect to the profile page
            return redirect()->intended('account/view-assets');
        }
    }
}
