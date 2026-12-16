<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DfarmEmbedController extends Controller
{
    /**
     * Gateway masuk dari DFarm ke /arealproduksi_repl via signed link (HMAC-SHA256).
     * Merender langsung agar tetap berhasil di iframe lintas-origin meski cookie SameSite dibatasi.
     */
    public function enterArealProduksi(Request $request): Response
    {
        $this->validateAndInitEmbedSession($request);

        $response = app()->call([app(ArealProduksiReplController::class), 'index'], ['request' => $request]);

        return $this->applyEmbedHeaders($response);
    }

    /**
     * Gateway masuk dari DFarm ke /profil-regional via signed link (HMAC-SHA256).
     */
    public function enterProfilRegional(Request $request): Response
    {
        $this->validateAndInitEmbedSession($request);

        $response = app()->call([app(ProfilRegionalController::class), 'index'], ['request' => $request]);

        return $this->applyEmbedHeaders($response);
    }

    /**
     * Validasi parameter token DFarm (uid, reg, exp, sig) dan simpan scope di request + session.
     */
    private function validateAndInitEmbedSession(Request $request): void
    {
        $secret = (string) config('dfarm.secret', '');
        if ($secret === '') {
            abort(503, 'Konfigurasi DFARM_EMBED_SECRET belum diatur di server.');
        }

        $uid = trim((string) $request->query('uid', ''));
        $regRaw = trim((string) $request->query('reg', ''));
        $expRaw = trim((string) $request->query('exp', ''));
        $sig = strtolower(trim((string) $request->query('sig', '')));

        if ($uid === '' || $regRaw === '' || !ctype_digit($expRaw) || $sig === '') {
            abort(403, 'Parameter token DFarm tidak lengkap.');
        }

        $exp = (int) $expRaw;
        $now = time();
        $maxTtl = max(30, (int) config('dfarm.ttl', 300));

        if ($exp < $now || ($exp - $now) > $maxTtl) {
            abort(403, 'Token akses DFarm sudah kedaluwarsa. Silakan muat ulang halaman di DFarm.');
        }

        $payload = "{$uid}|{$regRaw}|{$expRaw}";
        $expectedSig = hash_hmac('sha256', $payload, $secret);

        if (!hash_equals($expectedSig, $sig)) {
            abort(403, 'Signature token DFarm tidak valid.');
        }

        $normalizedReg = $this->normalizeRegionalParam($regRaw);
        if ($normalizedReg === false) {
            abort(403, 'Parameter regional DFarm tidak dikenali.');
        }

        $request->attributes->set('dfarm_embed', true);
        $request->attributes->set('dfarm_regional', $normalizedReg);

        $request->session()->put([
            'dfarm_embed' => true,
            'dfarm_uid' => $uid,
            'dfarm_regional' => $normalizedReg, // null = HO (semua regional), '1'..'8' = Regional tertentu
            'dfarm_embed_at' => $now,
        ]);
    }

    private function applyEmbedHeaders($result): Response
    {
        $response = $result instanceof Response ? $result : response($result);
        $ancestors = trim((string) config('dfarm.frame_ancestors', "'self'"));
        $response->headers->set('Content-Security-Policy', "frame-ancestors {$ancestors};");
        $response->headers->remove('X-Frame-Options');

        return $response;
    }

    /**
     * Normalisasi parameter reg dari DFarm:
     * - 'HO' / 'ALL' => null (akses semua regional)
     * - '1'..'8' atau 'R2'/'REG2'/'REGIONAL2' => '1'..'8'
     * - selain itu => false (ditolak)
     */
    private function normalizeRegionalParam(string $regRaw)
    {
        $upper = strtoupper(trim($regRaw));

        if (in_array($upper, ['HO', 'ALL', 'PUSAT'], true)) {
            return null;
        }

        if (preg_match('/^(?:REGIONAL|REG|R)?\s*([1-8])$/', $upper, $m)) {
            return $m[1];
        }

        return false;
    }
}
