<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\NfcTag;
use Illuminate\Http\Request;

class NfcBridgeController extends Controller
{
    // Public page reached from PWA redirect. Renders with main layout.
    public function __invoke(Request $request)
    {
        $uid = strtoupper((string) $request->query('uid', ''));
        $tag = null;
        $asset = null;
        if ($uid !== '') {
            // Variantes de l'UID: sans séparateurs et avec ':' tous les 2 caractères
            $uidNoSep = strtoupper(preg_replace('/[^0-9A-F]/', '', $uid));
            $uidColon = implode(':', str_split($uidNoSep, 2));
            $candidates = array_values(array_unique(array_filter([
                $uid,
                $uidNoSep,
                $uidColon,
            ])));

            $tag = NfcTag::with('asset')
                ->whereIn('uid', $candidates)
                ->first();
            $asset = $tag?->asset;

            // Si pas trouvé, tenter une recherche plus souple: comparer REPLACE(UPPER(uid), ':','')
            if (!$tag) {
                $tag = NfcTag::with('asset')
                    ->whereRaw("REPLACE(UPPER(uid), ':', '') = ?", [$uidNoSep])
                    ->first();
                $asset = $tag?->asset;
            }
        }

        // Préparer une liste simple d'actifs sans tag (limite pour éviter lourdeur)
        $unassignedAssets = Asset::with(['model', 'assetstatus'])
            ->whereDoesntHave('nfcTag')
            ->orderBy('name')
            ->limit(200)
            ->get(['id','name','asset_tag','model_id','status_id','assigned_to']);

        // Flags d'aide pour la vue
        $isCheckedOut = false;
        $canCheckout = false;
        if ($asset) {
            // Utiliser les helpers du modèle s'ils existent pour une détection fiable
            if (method_exists($asset, 'checkedOutToUser')) {
                $isCheckedOut = (bool) $asset->checkedOutToUser();
            } else {
                $isCheckedOut = !empty($asset->assigned_to);
            }
            if (method_exists($asset, 'availableForCheckout')) {
                $canCheckout = (bool) $asset->availableForCheckout();
            }
        }

        // Redirection automatique vers le flux approprié si le tag est déjà associé
        // Activée par défaut; peut être désactivée via ?flow=0
        $autoFlow = filter_var($request->query('flow', '1'), FILTER_VALIDATE_BOOLEAN);
        if ($autoFlow && $asset) {
            if ($isCheckedOut) {
                // Déjà sorti -> rediriger vers check-in
                return redirect()->to(route('hardware.checkin.create', $asset));
            } else {
                // Sinon, rediriger vers check-out (l'écran gérera les règles d'éligibilité et l'auth)
                return redirect()->to(route('hardware.checkout.create', $asset));
            }
        }

        return view('nfc.bridge', [
            'uid' => $uid,
            'tag' => $tag,
            'asset' => $asset,
            'unassignedAssets' => $unassignedAssets,
            'isCheckedOut' => $isCheckedOut,
            'canCheckout' => $canCheckout,
        ]);
    }
}
