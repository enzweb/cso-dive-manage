<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Actionlog;
use App\Models\Asset;
use App\Models\NfcTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class NfcTagsController extends Controller
{
    // GET /api/v1/nfc-tags/{uid}
    public function show(string $uid)
    {
        $uid = strtoupper($uid);
        $tag = NfcTag::with('asset')->where('uid', $uid)->first();
        if (!$tag) {
            return response()->json(['status' => 'error', 'message' => 'Tag NFC introuvable', 'payload' => null], 404);
        }
        // légère mise à jour last_seen_at (sans log pour densité de scans)
        $tag->forceFill(['last_seen_at' => now()])->save();

        return response()->json(['status' => 'success', 'message' => 'OK', 'payload' => $tag]);
    }

    // GET /api/v1/assets/lookup-by-nfc/{uid}
    public function lookupAsset(string $uid)
    {
        $uid = strtoupper($uid);
        $tag = NfcTag::with('asset')->where('uid', $uid)->first();
        if (!$tag || !$tag->asset) {
            return response()->json(['status' => 'error', 'message' => 'Aucun actif associé à ce tag', 'payload' => null], 404);
        }
        $tag->forceFill(['last_seen_at' => now()])->save();
        return response()->json(['status' => 'success', 'message' => 'OK', 'payload' => $tag->asset]);
    }

    // POST /api/v1/nfc-tags
    public function store(Request $request)
    {
        $data = $request->all();
        $data['uid'] = strtoupper($data['uid'] ?? '');

        $validator = Validator::make($data, [
            'uid' => ['required','string','max:64','regex:/^[0-9A-F]+$/'],
            'asset_id' => ['required','integer','exists:assets,id'],
            'label' => ['nullable','string','max:255'],
        ], [
            'uid.regex' => 'Le UID doit être en hexadécimal (A-F, 0-9) en majuscules.'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validation échouée', 'errors' => $validator->errors()], 422);
        }

        $asset = Asset::find($data['asset_id']);

        return DB::transaction(function () use ($data, $asset) {
            // Empêcher plusieurs tags pour le même actif (contrainte unique déjà côté DB)
            if ($asset->nfcTag) {
                return response()->json(['status' => 'error', 'message' => 'Cet actif possède déjà un tag NFC'], 409);
            }

            // Si le tag existe déjà, peut-être le réassigner
            $tag = NfcTag::where('uid', $data['uid'])->first();
            $actionType = 'nfc_enrolled';

            if ($tag) {
                if ($tag->asset_id && (int)$tag->asset_id !== (int)$asset->id) {
                    // Tag déjà lié à un autre actif
                    return response()->json(['status' => 'error', 'message' => 'Ce tag NFC est déjà associé à un autre actif'], 409);
                }
                $tag->fill([
                    'asset_id' => $asset->id,
                    'label' => $data['label'] ?? $tag->label,
                    'updated_by' => auth()->id(),
                ])->save();
                $actionType = 'nfc_reassigned';
            } else {
                $tag = NfcTag::create([
                    'uid' => $data['uid'],
                    'asset_id' => $asset->id,
                    'label' => $data['label'] ?? null,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                    'last_seen_at' => now(),
                ]);
            }

            // Log
            $log = new Actionlog();
            $log->item_id = $asset->id;
            $log->item_type = Asset::class;
            $log->created_by = auth()->id();
            $log->note = 'NFC UID '.$tag->uid.($tag->label ? ' ('.$tag->label.')' : '');
            $log->logaction($actionType);

            return response()->json(['status' => 'success', 'message' => 'Tag enregistré', 'payload' => $tag], 201);
        });
    }

    // PUT /api/v1/nfc-tags/{uid}
    public function update(Request $request, string $uid)
    {
        $uid = strtoupper($uid);
        $tag = NfcTag::where('uid', $uid)->first();
        if (!$tag) {
            return response()->json(['status' => 'error', 'message' => 'Tag NFC introuvable', 'payload' => null], 404);
        }

        $data = $request->all();
        if (isset($data['asset_id'])) {
            $asset = Asset::find($data['asset_id']);
            if (!$asset) {
                return response()->json(['status' => 'error', 'message' => 'Actif introuvable', 'payload' => null], 422);
            }
            if ($asset->nfcTag && $asset->nfcTag->uid !== $tag->uid) {
                return response()->json(['status' => 'error', 'message' => 'Cet actif possède déjà un autre tag NFC'], 409);
            }
        }

        return DB::transaction(function () use ($tag, $data) {
            $previousAssetId = $tag->asset_id;
            $tag->fill([
                'asset_id' => $data['asset_id'] ?? $tag->asset_id,
                'label' => $data['label'] ?? $tag->label,
                'updated_by' => auth()->id(),
            ])->save();

            $actionType = ($previousAssetId && $previousAssetId !== $tag->asset_id) ? 'nfc_reassigned' : 'nfc_enrolled';

            if ($tag->asset_id) {
                $log = new Actionlog();
                $log->item_id = $tag->asset_id;
                $log->item_type = Asset::class;
                $log->created_by = auth()->id();
                $log->note = 'NFC UID '.$tag->uid.($tag->label ? ' ('.$tag->label.')' : '');
                $log->logaction($actionType);
            }

            return response()->json(['status' => 'success', 'message' => 'Tag mis à jour', 'payload' => $tag]);
        });
    }

    // PATCH /api/v1/nfc-tags/{uid}/unlink
    public function unlink(string $uid)
    {
        $uid = strtoupper($uid);
        $tag = NfcTag::where('uid', $uid)->first();
        if (!$tag) {
            return response()->json(['status' => 'error', 'message' => 'Tag NFC introuvable', 'payload' => null], 404);
        }
        if (!$tag->asset_id) {
            return response()->json(['status' => 'error', 'message' => 'Ce tag n\'est associé à aucun actif', 'payload' => null], 409);
        }

        return DB::transaction(function () use ($tag) {
            $assetId = $tag->asset_id;
            $tag->forceFill(['asset_id' => null, 'updated_by' => auth()->id()])->save();

            // Log
            $log = new Actionlog();
            $log->item_id = $assetId;
            $log->item_type = Asset::class;
            $log->created_by = auth()->id();
            $log->note = 'NFC UID '.$tag->uid.($tag->label ? ' ('.$tag->label.')' : '');
            $log->logaction('nfc_unlinked');

            return response()->json(['status' => 'success', 'message' => 'Tag dissocié']);
        });
    }

    // DELETE /api/v1/nfc-tags/{uid}
    public function destroy(string $uid)
    {
        $uid = strtoupper($uid);
        $tag = NfcTag::where('uid', $uid)->first();
        if (!$tag) {
            return response()->json(['status' => 'error', 'message' => 'Tag NFC introuvable', 'payload' => null], 404);
        }

        return DB::transaction(function () use ($tag) {
            $assetId = $tag->asset_id;
            $note = 'NFC UID '.$tag->uid.($tag->label ? ' ('.$tag->label.')' : '');
            $tag->delete();

            if ($assetId) {
                $log = new Actionlog();
                $log->item_id = $assetId;
                $log->item_type = Asset::class;
                $log->created_by = auth()->id();
                $log->note = $note;
                $log->logaction('nfc_deleted');
            }

            return response()->json(['status' => 'success', 'message' => 'Tag supprimé']);
        });
    }
}
