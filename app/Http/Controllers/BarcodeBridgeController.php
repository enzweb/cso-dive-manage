<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class BarcodeBridgeController extends Controller
{
    // Page passerelle code-barres: recherche par code et propose check-in/out
    public function __invoke(Request $request)
    {
        $codeRaw = (string) $request->query('code', '');
        $code = trim($codeRaw);

        $asset = null;
        if ($code !== '') {
            // Tentative 1: asset_tag exact
            $asset = Asset::with(['model', 'assetstatus'])->where('asset_tag', $code)->first();
            // Tentative 2: serial exact si non trouvé
            if (!$asset) {
                $asset = Asset::with(['model', 'assetstatus'])->where('serial', $code)->first();
            }
        }

        $isCheckedOut = false;
        $canCheckout = false;
        if ($asset) {
            if (method_exists($asset, 'checkedOutToUser')) {
                $isCheckedOut = (bool) $asset->checkedOutToUser();
            } else {
                $isCheckedOut = !empty($asset->assigned_to);
            }
            if (method_exists($asset, 'availableForCheckout')) {
                $canCheckout = (bool) $asset->availableForCheckout();
            }
        }

        // Flux auto: ?flow=1 (par défaut) -> rediriger directement vers checkin/checkout
        $autoFlow = filter_var($request->query('flow', '1'), FILTER_VALIDATE_BOOLEAN);
        if ($autoFlow && $asset) {
            if ($isCheckedOut) {
                return redirect()->to(route('hardware.checkin.create', $asset));
            }
            return redirect()->to(route('hardware.checkout.create', $asset));
        }

        return view('barcode.bridge', [
            'code' => $code,
            'asset' => $asset,
            'isCheckedOut' => $isCheckedOut,
            'canCheckout' => $canCheckout,
        ]);
    }
}
