<?php
// Praktikum 6 KPL - Steganografi File PDF menggunakan metode LSB.

declare(strict_types=1);

const MAGIC = 'STEGPDF1';
const TEXT_MAGIC = 'STEGTXT1';
const HEADER_SIZE = 12;

// Menampilkan hasil proses.
function tampilkanHasil(string $judul, string $pesan, ?string $link = null, ?string $teksLink = null): void
{
    $status = $judul === 'Proses gagal' ? 'status-error' : 'status-success';
    $simbol = $status === 'status-error' ? '!' : '✓';

    echo '<!DOCTYPE html>';
    echo '<html lang="id"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<meta name="theme-color" content="#ffffff">';
    echo '<title>' . htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') . '</title>';
    echo '<link rel="stylesheet" href="style.css">';
    echo '</head><body><div class="result-shell site-shell">';
    echo '<header class="site-header">';
    echo '<a class="brand" href="index.php" aria-label="AfdhanCode, beranda">';
    echo '<span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none">';
    echo '<path d="M16 3.5 27 9.8v12.4L16 28.5 5 22.2V9.8L16 3.5Z" stroke="currentColor" stroke-width="1.8"/>';
    echo '<path d="m16 9 6.2 3.5v7L16 23l-6.2-3.5v-7L16 9Z" stroke="currentColor" stroke-width="1.8"/></svg></span>';
    echo '<span>Afdhan<span class="brand-light">Code</span></span></a>';
    echo '<a class="header-link" href="index.php#alat">Kembali ke alat</a>';
    echo '</header>';
    echo '<main class="result-main"><section class="result-card ' . $status . '">';
    echo '<span class="result-symbol" aria-hidden="true">' . $simbol . '</span>';
    echo '<p class="eyebrow"><span class="eyebrow-dot"></span> ' . ($status === 'status-error' ? 'PERLU DIPERIKSA' : 'PROSES SELESAI') . '</p>';
    echo '<h1>' . htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') . '</h1>';
    echo '<p class="result-message">' . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<div class="result-actions">';

    if ($link !== null && $teksLink !== null) {
        echo '<a class="button button-dark" href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '" download>';
        echo htmlspecialchars($teksLink, ENT_QUOTES, 'UTF-8') . '</a>';
    }

    echo '<a class="result-back" href="index.php#alat">Kembali ke halaman utama</a>';
    echo '</div></section></main>';
    echo '<footer class="site-footer result-footer"><p>AfdhanCode · Steganografi file PDF dan teks dalam gambar PNG</p></footer>';
    echo '</div></body></html>';
}

// Menampilkan pesan kesalahan.
function gagal(string $pesan): void
{
    http_response_code(400);
    tampilkanHasil('Proses gagal', $pesan);
    exit;
}

// Memeriksa file yang diunggah.
function periksaUpload(array $file, string $namaFile): string
{
    if (!isset($file['error']) || is_array($file['error'])) {
        gagal('Data upload ' . $namaFile . ' tidak valid.');
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $keterangan = match ($file['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran file melebihi batas upload PHP.',
            UPLOAD_ERR_PARTIAL => 'File hanya terunggah sebagian.',
            UPLOAD_ERR_NO_FILE => 'File belum dipilih.',
            default => 'Terjadi kesalahan saat mengunggah file.'
        };

        gagal($keterangan);
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        gagal('File upload tidak dapat dikenali oleh server.');
    }

    return $file['tmp_name'];
}

// Membuka gambar PNG.
function bukaPng(string $lokasiFile): GdImage
{
    $info = @getimagesize($lokasiFile);

    if ($info === false || ($info['mime'] ?? '') !== 'image/png') {
        gagal('File gambar harus berformat PNG.');
    }

    $gambarAsli = @imagecreatefrompng($lokasiFile);

    if ($gambarAsli === false) {
        gagal('Gambar PNG tidak dapat dibuka.');
    }

    $lebar = imagesx($gambarAsli);
    $tinggi = imagesy($gambarAsli);

    $gambar = imagecreatetruecolor($lebar, $tinggi);

    if ($gambar === false) {
        imagedestroy($gambarAsli);
        gagal('Gambar tidak dapat diproses.');
    }

    imagealphablending($gambar, false);
    imagesavealpha($gambar, true);
    imagecopy($gambar, $gambarAsli, 0, 0, 0, 0, $lebar, $tinggi);

    imagedestroy($gambarAsli);

    return $gambar;
}

// Menyisipkan data ke dalam gambar menggunakan LSB.
function simpanByteKeGambar(GdImage $gambar, string $data, int $bitAwal = 0): void
{
    $lebar = imagesx($gambar);
    $jumlahBit = strlen($data) * 8;

    for ($i = 0; $i < $jumlahBit; $i++) {

        $byteKe = intdiv($i, 8);
        $posisiBit = 7 - ($i % 8);

        $bitPesan = (ord($data[$byteKe]) >> $posisiBit) & 1;

        $nomorPiksel = $bitAwal + $i;

        $x = $nomorPiksel % $lebar;
        $y = intdiv($nomorPiksel, $lebar);

        $warna = imagecolorat($gambar, $x, $y);

        $merah = ($warna >> 16) & 0xFF;
        $hijau = ($warna >> 8) & 0xFF;
        $biru = $warna & 0xFF;
        $alpha = ($warna >> 24) & 0x7F;

        // Mengubah bit terakhir pada warna biru.
        $biru = ($biru & 0xFE) | $bitPesan;

        $warnaBaru = imagecolorallocatealpha(
            $gambar,
            $merah,
            $hijau,
            $biru,
            $alpha
        );

        imagesetpixel($gambar, $x, $y, $warnaBaru);
    }
}

// Mengambil data tersembunyi dari gambar.
function ambilByteDariGambar(GdImage $gambar, int $jumlahByte, int $bitAwal = 0): string
{
    $lebar = imagesx($gambar);
    $hasil = '';
    $jumlahBit = $jumlahByte * 8;

    for ($i = 0; $i < $jumlahBit; $i++) {

        $nomorPiksel = $bitAwal + $i;

        $x = $nomorPiksel % $lebar;
        $y = intdiv($nomorPiksel, $lebar);

        $warna = imagecolorat($gambar, $x, $y);

        $bit = $warna & 1;

        $posisiDalamByte = $i % 8;

        if ($posisiDalamByte === 0) {
            $nilaiByte = 0;
        }

        $nilaiByte = ($nilaiByte << 1) | $bit;

        if ($posisiDalamByte === 7) {
            $hasil .= chr($nilaiByte);
        }
    }

    return $hasil;
}

// Mengemas payload ke PNG dengan format header yang sama untuk PDF dan teks.
function sisipkanPayloadKePng(string $lokasiGambar, string $magic, string $payload, string $namaOutput, string $jenis): void
{
    $gambar = bukaPng($lokasiGambar);
    $data = $magic . pack('N', strlen($payload)) . $payload;
    $kapasitasByte = intdiv(imagesx($gambar) * imagesy($gambar), 8);

    if (strlen($data) > $kapasitasByte) {
        imagedestroy($gambar);

        $kapasitasPayload = max(0, $kapasitasByte - HEADER_SIZE);
        $ukuranError = $jenis === 'PDF' ? 'terlalu besar' : 'terlalu panjang';
        $namaKapasitas = $jenis === 'PDF' ? 'PDF' : 'teks';
        $saran = $jenis === 'PDF' ? 'PDF yang lebih kecil.' : 'teks yang lebih singkat.';

        gagal(
            $jenis . ' ' . $ukuranError . ' untuk gambar ini. Kapasitas ' . $namaKapasitas . ' sekitar ' .
            number_format($kapasitasPayload) . ' byte. Gunakan gambar PNG yang lebih besar atau ' . $saran
        );
    }

    simpanByteKeGambar($gambar, $data);
    $berhasil = imagepng($gambar, __DIR__ . DIRECTORY_SEPARATOR . $namaOutput);
    imagedestroy($gambar);

    if (!$berhasil) {
        gagal('Gambar hasil tidak dapat disimpan.');
    }
}

// Membaca payload berdasarkan penanda dan panjang yang tersimpan di header.
function ekstrakPayloadDariPng(string $lokasiGambar, string $magic, string $jenis): string
{
    $gambar = bukaPng($lokasiGambar);
    $jumlahPiksel = imagesx($gambar) * imagesy($gambar);

    if ($jumlahPiksel < HEADER_SIZE * 8) {
        imagedestroy($gambar);
        gagal('Ukuran gambar terlalu kecil.');
    }

    $header = ambilByteDariGambar($gambar, HEADER_SIZE);

    if (substr($header, 0, strlen($magic)) !== $magic) {
        imagedestroy($gambar);
        gagal('Tidak ditemukan ' . $jenis . ' tersembunyi pada gambar ini.');
    }

    $panjang = unpack('Npanjang', substr($header, strlen($magic), 4))['panjang'];

    if ($panjang <= 0 || (HEADER_SIZE + $panjang) * 8 > $jumlahPiksel) {
        imagedestroy($gambar);
        gagal('Data ' . $jenis . ' tidak lengkap atau gambar mengalami kerusakan.');
    }

    $payload = ambilByteDariGambar($gambar, $panjang, HEADER_SIZE * 8);
    imagedestroy($gambar);

    return $payload;
}

// Memastikan permintaan berasal dari formulir.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Memastikan ekstensi GD sudah aktif.
if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
    gagal('Ekstensi GD belum aktif. Aktifkan extension=gd pada php.ini dan restart Apache.');
}

$aksi = $_POST['aksi'] ?? '';

// PROSES 1: MENYISIPKAN PDF.
if ($aksi === 'embed') {

    if (!isset($_FILES['gambar'], $_FILES['pdf'])) {
        gagal('Pilih gambar PNG dan file PDF terlebih dahulu.');
    }

    $lokasiGambar = periksaUpload($_FILES['gambar'], 'gambar');
    $lokasiPdf = periksaUpload($_FILES['pdf'], 'PDF');

    $ekstensi = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));

    if ($ekstensi !== 'pdf') {
        gagal('File yang dipilih harus berformat PDF.');
    }

    $pdf = @file_get_contents($lokasiPdf);

    if ($pdf === false || strlen($pdf) < 5 || substr($pdf, 0, 5) !== '%PDF-') {
        gagal('File PDF tidak valid atau rusak.');
    }

    $namaOutput = 'hasil_embed.png';
    sisipkanPayloadKePng($lokasiGambar, MAGIC, $pdf, $namaOutput, 'PDF');

    tampilkanHasil(
        'PDF berhasil disisipkan!',
        'File PDF berhasil disembunyikan ke dalam gambar PNG.',
        $namaOutput,
        'Lihat hasil_embed.png'
    );

    exit;
}

// PROSES 2: MENGAMBIL PDF.
if ($aksi === 'extract') {

    if (!isset($_FILES['gambar'])) {
        gagal('Pilih gambar PNG yang berisi PDF.');
    }

    $lokasiGambar = periksaUpload($_FILES['gambar'], 'gambar');

    $pdf = ekstrakPayloadDariPng($lokasiGambar, MAGIC, 'PDF');

    if (substr($pdf, 0, 5) !== '%PDF-') {
        gagal('Data yang ditemukan bukan file PDF yang valid.');
    }

    // Menyimpan kembali file PDF.
    $namaOutput = 'hasil_ekstrak.pdf';

    $lokasiOutput = __DIR__ . DIRECTORY_SEPARATOR . $namaOutput;

    $berhasil = file_put_contents($lokasiOutput, $pdf);

    if ($berhasil === false || $berhasil !== strlen($pdf)) {
        gagal('File PDF hasil ekstraksi tidak dapat disimpan.');
    }

    tampilkanHasil(
        'PDF berhasil diekstrak!',
        'File PDF berhasil diambil kembali dari gambar PNG.',
        $namaOutput,
        'Unduh hasil_ekstrak.pdf'
    );

    exit;
}

// PROSES 3: MENYISIPKAN TEKS.
if ($aksi === 'embed_text') {

    if (!isset($_FILES['gambar'])) {
        gagal('Pilih gambar PNG dan tulis teks terlebih dahulu.');
    }

    $teks = $_POST['teks'] ?? null;

    if (!is_string($teks) || $teks === '') {
        gagal('Teks yang akan disisipkan tidak boleh kosong.');
    }

    if (preg_match('//u', $teks) !== 1) {
        gagal('Teks harus menggunakan karakter UTF-8 yang valid.');
    }

    $lokasiGambar = periksaUpload($_FILES['gambar'], 'gambar');
    $namaOutput = 'hasil_embed_teks.png';
    sisipkanPayloadKePng($lokasiGambar, TEXT_MAGIC, $teks, $namaOutput, 'Teks');

    tampilkanHasil(
        'Teks berhasil disisipkan!',
        'Pesan teks berhasil disembunyikan ke dalam gambar PNG.',
        $namaOutput,
        'Unduh hasil_embed_teks.png'
    );

    exit;
}

// PROSES 4: MENGAMBIL TEKS.
if ($aksi === 'extract_text') {

    if (!isset($_FILES['gambar'])) {
        gagal('Pilih gambar PNG yang berisi teks.');
    }

    $lokasiGambar = periksaUpload($_FILES['gambar'], 'gambar');
    $teks = ekstrakPayloadDariPng($lokasiGambar, TEXT_MAGIC, 'teks');

    if (preg_match('//u', $teks) !== 1) {
        gagal('Data yang ditemukan bukan teks UTF-8 yang valid.');
    }

    $namaOutput = 'hasil_ekstrak_teks.txt';
    $lokasiOutput = __DIR__ . DIRECTORY_SEPARATOR . $namaOutput;
    $berhasil = file_put_contents($lokasiOutput, $teks);

    if ($berhasil === false || $berhasil !== strlen($teks)) {
        gagal('File teks hasil ekstraksi tidak dapat disimpan.');
    }

    tampilkanHasil(
        'Teks berhasil diekstrak!',
        'Pesan teks berhasil diambil kembali dari gambar PNG.',
        $namaOutput,
        'Unduh hasil_ekstrak_teks.txt'
    );

    exit;
}

// Jika pilihan proses tidak dikenal.
gagal('Pilihan proses tidak dikenali.');
?>
