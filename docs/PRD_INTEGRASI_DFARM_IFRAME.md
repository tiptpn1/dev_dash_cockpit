# PRD & Spesifikasi Teknis Integrasi Iframe Cockpit (AGRINAV) ke DFarm

## 1. Tujuan
Menampilkan dua halaman dashboard Cockpit (`AGRINAV`) langsung di dalam aplikasi **DFarm** menggunakan `<iframe>` tanpa memerlukan login ulang atau integrasi SSO penuh, serta mendukung pembatasan data berdasarkan peran user (**HO** vs **Regional**).

Halaman yang dibagikan:
1. **Areal, Produksi & Produktivitas** (`/arealproduksi_repl`)
2. **Profil Regional** (`/profil-regional`)

---

## 2. Arsitektur & Alur Kerja

Integrasi menggunakan **Signed Gateway Link (HMAC-SHA256)** berumur pendek agar URL tidak dapat dipalsukan atau dimodifikasi oleh user di sisi browser.

```mermaid
sequenceDiagram
    actor User
    participant DFarm as DFarm Backend
    participant Browser as Browser (Iframe DFarm)
    participant Cockpit as Cockpit (AGRINAV)

    User->>DFarm: Buka menu Areal & Produksi / Profil Regional
    DFarm->>DFarm: Hitung exp & sig = HMAC-SHA256("{uid}|{reg}|{exp}", SECRET)
    DFarm-->>Browser: Render <iframe src="https://agrinav.ptpn1.co.id/dfarm-embed/...?uid=...&reg=...&exp=...&sig=...">
    Browser->>Cockpit: GET /dfarm-embed/... (dengan token)
    Cockpit->>Cockpit: Validasi exp & hitung ulang HMAC-SHA256
    alt Token Valid
        Cockpit->>Cockpit: Simpan scope (dfarm_embed, dfarm_regional) di session
        Cockpit-->>Browser: Redirect ke /arealproduksi_repl atau /profil-regional (mode tanpa sidebar)
    else Token Invalid / Kedaluwarsa
        Cockpit-->>Browser: HTTP 403 Forbidden
    end
```

---

## 3. Konfigurasi Environment (`.env`)

Kedua aplikasi (**DFarm** dan **Cockpit**) wajib menyimpan `DFARM_EMBED_SECRET` yang **sama persis**.

```env
# Diset sama di DFarm & Cockpit (kirimkan nilai asli lewat jalur aman, JANGAN di-commit ke Git)
DFARM_EMBED_SECRET=<isi_dengan_64_karakter_random_yang_disepakati>

# Konfigurasi di sisi Cockpit
DFARM_EMBED_TTL=300
DFARM_FRAME_ANCESTORS='self'
```

> [!IMPORTANT]
> Jika domain/subdomain DFarm berbeda dengan `agrinav.ptpn1.co.id` (misal `dfarm.ptpn1.co.id`), isi `DFARM_FRAME_ANCESTORS` di `.env` Cockpit menjadi:
> `DFARM_FRAME_ANCESTORS="'self' https://dfarm.ptpn1.co.id"`

---

## 4. Spesifikasi Endpoint Gateway

### Endpoint
| Halaman Tujuan | URL Gateway (`src` Iframe) |
| :--- | :--- |
| Areal, Produksi & Produktivitas | `https://agrinav.ptpn1.co.id/dfarm-embed/arealproduksi_repl?uid={uid}&reg={reg}&exp={exp}&sig={sig}` |
| Profil Regional | `https://agrinav.ptpn1.co.id/dfarm-embed/profil-regional?uid={uid}&reg={reg}&exp={exp}&sig={sig}` |

### Parameter Query
| Parameter | Tipe | Wajib | Keterangan |
| :--- | :--- | :--- | :--- |
| `uid` | String | Ya | ID / NIK / username user di DFarm (tidak boleh kosong). |
| `reg` | String | Ya | Penentu scope user: `'HO'` / `'ALL'` (akses semua regional) atau kode regional `'1'`–`'8'` (bisa juga `'R2'`, `'REG2'`, `'REGIONAL2'`). Pada `/arealproduksi_repl`, user Regional otomatis terkunci hanya ke regional tersebut. |
| `exp` | Integer | Ya | Unix timestamp kedaluwarsa (dalam **detik**), disarankan `waktu_sekarang + 120`. Batas maksimal selisih server adalah `300` detik (`DFARM_EMBED_TTL`). |
| `sig` | String | Ya | Hasil **HMAC-SHA256** (format **hex lowercase**, 64 karakter) dari payload `"{uid}\|{reg}\|{exp}"` menggunakan `DFARM_EMBED_SECRET`. |

### Aturan Pembentukan Signature (`sig`)
1. Gabungkan nilai mentah (sebelum URL-encoding) dengan pemisah pipe (`|`):
   ```text
   {uid}|{reg}|{exp}
   ```
   - Contoh User HO: `10001234|HO|1797386845`
   - Contoh User Regional 5: `20005678|5|1797386845`
2. Hitung `HMAC-SHA256` dengan kunci `DFARM_EMBED_SECRET`, output **hex lowercase**.
3. Encode `uid` dan `reg` menggunakan URL-encoding saat menyusun query string URL.

---

## 5. Contoh Implementasi di Backend DFarm

### Go
```go
func buildDfarmEmbedURL(path, uid, reg string) string {
	secret := os.Getenv("DFARM_EMBED_SECRET")
	exp := time.Now().Unix() + 120

	payload := fmt.Sprintf("%s|%s|%d", uid, reg, exp)
	mac := hmac.New(sha256.New, []byte(secret))
	mac.Write([]byte(payload))
	sig := hex.EncodeToString(mac.Sum(nil))

	return fmt.Sprintf(
		"https://agrinav.ptpn1.co.id%s?uid=%s&reg=%s&exp=%d&sig=%s",
		path,
		url.QueryEscape(uid),
		url.QueryEscape(reg),
		exp,
		sig,
	)
}
```

### Node.js
```js
const crypto = require('crypto');

function buildDfarmEmbedUrl(path, uid, reg) {
  const exp = Math.floor(Date.now() / 1000) + 120;
  const payload = `${uid}|${reg}|${exp}`;
  const sig = crypto
    .createHmac('sha256', process.env.DFARM_EMBED_SECRET)
    .update(payload)
    .digest('hex');

  const params = new URLSearchParams({ uid, reg, exp: String(exp), sig });
  return `https://agrinav.ptpn1.co.id${path}?${params.toString()}`;
}
```

### Python
```python
import hmac, hashlib, time, os
from urllib.parse import urlencode

def build_dfarm_embed_url(path: str, uid: str, reg: str) -> str:
    exp = int(time.time()) + 120
    payload = f"{uid}|{reg}|{exp}".encode()
    sig = hmac.new(os.environ["DFARM_EMBED_SECRET"].encode(), payload, hashlib.sha256).hexdigest()
    query = urlencode({"uid": uid, "reg": reg, "exp": exp, "sig": sig})
    return f"https://agrinav.ptpn1.co.id{path}?{query}"
```

### PHP
```php
function buildDfarmEmbedUrl(string $path, string $uid, string $reg): string
{
    $exp = time() + 120;
    $payload = "{$uid}|{$reg}|{$exp}";
    $sig = hash_hmac('sha256', $payload, getenv('DFARM_EMBED_SECRET'));

    return 'https://agrinav.ptpn1.co.id' . $path . '?' . http_build_query([
        'uid' => $uid,
        'reg' => $reg,
        'exp' => $exp,
        'sig' => $sig,
    ]);
}
```

---

## 6. Keamanan & Pembatasan Akses

1. **Signing Wajib di Backend:** Proses pembuatan `sig` dilarang dilakukan di JavaScript frontend/browser agar `DFARM_EMBED_SECRET` tidak bocor.
2. **Least Privilege:** Sesi yang berasal dari gateway DFarm (`dfarm_embed`) **hanya** diizinkan mengakses:
   - `/arealproduksi_repl` (+ export Excel Regional & Kebun)
   - `/profil-regional` (+ export Excel & endpoint rincian karyawan)
   Menu Cockpit lain (HRIS, BPA, User Management, CRUD Profil Regional Table, dll.) tetap diblokir jika tidak login via Cockpit.
3. **Anti-Tampering & Anti-Replay:** Perubahan nilai `uid`, `reg`, atau `exp` di browser akan membuat `sig` tidak cocok (`403`). Token yang melewati `exp` otomatis ditolak (`403`).
4. **Iframe Security:** Cockpit menghapus `X-Frame-Options` pada sesi embed dan menggantinya dengan header `Content-Security-Policy: frame-ancestors ...`.
5. **Tampilan Iframe:** Saat diakses dari DFarm, sidebar dan topbar Cockpit otomatis disembunyikan (`layouts.embed`). Disarankan `<iframe>` di DFarm memakai `width="100%"` dan tinggi minimal `800px` (atau `100vh`).

---

## 7. Checklist Acceptance Test (UAT)

- [ ] **User HO (`reg=HO`)** membuka `/dfarm-embed/arealproduksi_repl`: tampil tanpa sidebar Cockpit, seluruh regional bisa dipilih, filter & Export Excel berjalan.
- [ ] **User Regional (`reg=5`)** membuka `/dfarm-embed/arealproduksi_repl`: hanya Regional 5 yang tampil dan terkunci, Export Excel hanya berisi Regional 5.
- [ ] **User membuka `/dfarm-embed/profil-regional`**: tampil tanpa sidebar Cockpit, tab & modal rincian karyawan serta Export Excel berjalan.
- [ ] **Tamper test**: mengubah `reg=5` menjadi `reg=HO` di URL mengembalikan HTTP `403`.
- [ ] **Expired test**: membuka URL dengan `exp` yang sudah lewat mengembalikan HTTP `403`.
- [ ] **Scope isolation**: sesi `dfarm_embed` tidak dapat mengakses halaman Cockpit lain (misal `/`, `/bpa`, `/profil-regional-table`) dan diarahkan ke `/login`.

