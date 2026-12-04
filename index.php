<?php
function fileField(string $id, string $name, string $label, string $format, string $title, string $hint): string
{
    $idHtml = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
    $nameHtml = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $labelHtml = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
    $formatHtml = htmlspecialchars($format, ENT_QUOTES, 'UTF-8');
    $titleHtml = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $hintHtml = htmlspecialchars($hint, ENT_QUOTES, 'UTF-8');
    $isPdf = $format === 'PDF';
    $accept = $isPdf ? '.pdf,application/pdf' : '.png,image/png';
    $iconClass = $isPdf ? ' file-icon-pdf' : '';
    $icon = $isPdf
        ? '<svg viewBox="0 0 24 24" fill="none"><path d="M6 3.75h8l4 4v12.5H6V3.75Z" stroke="currentColor" stroke-width="1.5"/><path d="M14 3.75v4h4" stroke="currentColor" stroke-width="1.5"/><path d="M8.5 14.5h7m-7 2.5h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>'
        : '<svg viewBox="0 0 24 24" fill="none"><rect x="3.5" y="4.5" width="17" height="15" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="9" cy="10" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="m5 17 5-4 3 2 3-3 3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';

    return <<<HTML
<label class="field-label" for="{$idHtml}">{$labelHtml} <span>{$formatHtml}</span></label>
<div class="file-field">
    <input id="{$idHtml}" type="file" name="{$nameHtml}" accept="{$accept}" required>
    <span class="file-icon{$iconClass}" aria-hidden="true">{$icon}</span>
    <span class="file-copy"><strong>{$titleHtml}</strong><small>{$hintHtml}</small></span>
    <span class="file-action">Telusuri</span>
</div>
HTML;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Sisipkan file PDF atau pesan teks ke dalam gambar PNG dan ambil kembali dengan mudah.">
    <title>AfdhanCode — Steganografi PDF dan Teks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <a class="brand" href="index.php" aria-label="AfdhanCode, beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M16 3.5 27 9.8v12.4L16 28.5 5 22.2V9.8L16 3.5Z" stroke="currentColor" stroke-width="1.8"/>
                        <path d="m16 9 6.2 3.5v7L16 23l-6.2-3.5v-7L16 9Z" stroke="currentColor" stroke-width="1.8"/>
                    </svg>
                </span>
                <span>Afdhan<span class="brand-light">Code</span></span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="#alat">Alat</a>
                <a href="#cara-kerja">Cara kerja</a>
                <a href="#tentang">Tentang</a>
            </nav>

            <a class="header-link" href="#alat">Mulai sekarang</a>
        </header>

        <main>
            <section class="hero" aria-labelledby="hero-title">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span> STEGANOGRAFI GAMBAR</p>
                    <h1 id="hero-title">Sembunyikan PDF dan teks di dalam gambar.</h1>
                    <p class="hero-description">Sisipkan dokumen PDF atau pesan teks ke PNG, lalu ambil kembali saat dibutuhkan. Sederhana, langsung lewat aplikasi web ini.</p>
                    <div class="hero-actions">
                        <a class="button button-dark" href="#alat">Mulai sisipkan</a>
                        <a class="button button-quiet" href="#cara-kerja">Pelajari caranya</a>
                    </div>
                    <p class="hero-caption"><span class="caption-mark" aria-hidden="true">✓</span> Proses sederhana dalam satu alur.</p>
                </div>

                <div class="hero-art" aria-label="Ilustrasi gambar PNG yang menyimpan dokumen PDF" role="img">
                    <svg class="artwork" viewBox="0 0 680 480" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <pattern id="grid" width="28" height="28" patternUnits="userSpaceOnUse" patternTransform="skewY(-30) scale(1 .82)">
                                <path d="M28 0H0V28" stroke="#E6E6E6" stroke-width="1"/>
                            </pattern>
                            <filter id="shadow" x="0" y="0" width="1.4" height="1.4">
                                <feGaussianBlur in="SourceAlpha" stdDeviation="7"/>
                                <feOffset dy="9"/>
                                <feComponentTransfer><feFuncA type="linear" slope=".12"/></feComponentTransfer>
                                <feMerge><feMergeNode/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                        </defs>
                        <path d="M32 273 337 97l310 179-306 177L32 273Z" fill="url(#grid)"/>
                        <path d="m77 279 164-95 126 73-165 95-125-73Z" fill="#fff" stroke="#181818" stroke-width="1.5"/>
                        <path d="m98 279 122-70 102 59-122 70-102-59Z" fill="#F8F8F8" stroke="#D0D0D0"/>
                        <path d="m119 279 42-24 42 24-42 25-42-25Z" fill="#fff" stroke="#222" stroke-width="1.2"/>
                        <path d="m138 279 23-13 22 13-22 13-23-13Z" stroke="#777" stroke-width="1.2"/>
                        <path d="m215 252 61-35m-54 44 61-35m-54 44 44-25" stroke="#C3C3C3" stroke-width="2" stroke-linecap="round"/>
                        <path d="m269 289 116-67 107 62-117 68-106-63Z" fill="#fff" stroke="#222" stroke-width="1.5"/>
                        <path d="m287 290 96-55 82 48-96 55-82-48Z" fill="#FAFAFA" stroke="#D7D7D7"/>
                        <rect x="312" y="270" width="91" height="25" rx="12.5" transform="rotate(-30 312 270)" fill="#fff" stroke="#222" stroke-width="1.3"/>
                        <path d="m331 269 42-24m-34 30 42-24" stroke="#BDBDBD" stroke-width="1.2" stroke-linecap="round"/>
                        <g filter="url(#shadow)">
                            <path d="m327 81 18-11 178 103c3 2 5 5 5 9v183l-201-116V81Z" fill="#fff" stroke="#171717" stroke-width="1.5"/>
                            <path d="m327 81 18-11 179 104" stroke="#171717" stroke-width="1.5"/>
                            <circle cx="339" cy="82" r="2" fill="#fff" stroke="#888"/>
                            <circle cx="347" cy="87" r="2" fill="#fff" stroke="#888"/>
                            <circle cx="355" cy="92" r="2" fill="#fff" stroke="#888"/>
                            <path d="m359 111 120 69v81l-120-69v-81Z" fill="#FAFAFA" stroke="#D1D1D1"/>
                            <path d="m370 132 69 40m-69-29 93 54m-93-43 83 48" stroke="#C6C6C6" stroke-width="1.4" stroke-linecap="round"/>
                            <path d="m367 213 112 65m-112-52 112 65" stroke="#C6C6C6" stroke-width="1.4" stroke-linecap="round"/>
                        </g>
                        <g filter="url(#shadow)">
                            <path d="m318 144 18-11 143 83v135l-161-93V144Z" fill="#fff" stroke="#171717" stroke-width="1.6"/>
                            <path d="m318 144 18-11 142 82" stroke="#171717" stroke-width="1.4"/>
                            <circle cx="329" cy="145" r="2" fill="#fff" stroke="#888"/>
                            <circle cx="336" cy="149" r="2" fill="#fff" stroke="#888"/>
                            <circle cx="343" cy="153" r="2" fill="#fff" stroke="#888"/>
                            <circle cx="342" cy="174" r="9" stroke="#777" stroke-width="1.3"/>
                            <path d="m348 181 7 7" stroke="#777" stroke-width="1.3" stroke-linecap="round"/>
                            <rect x="366" y="185" width="79" height="6" rx="3" transform="rotate(30 366 185)" fill="#171717"/>
                            <rect x="366" y="199" width="93" height="5" rx="2.5" transform="rotate(30 366 199)" fill="#D5D5D5"/>
                            <rect x="366" y="211" width="76" height="5" rx="2.5" transform="rotate(30 366 211)" fill="#D5D5D5"/>
                            <rect x="359" y="233" width="35" height="17" rx="2" transform="rotate(30 359 233)" fill="#fff" stroke="#888"/>
                        </g>
                        <path d="m467 322 121-70 60 35-121 71-60-36Z" fill="#fff" stroke="#181818" stroke-width="1.5"/>
                        <path d="m481 322 106-61 43 25-106 62-43-26Z" fill="#FBFBFB" stroke="#D8D8D8"/>
                        <path d="m530 319 23-14c3-2 7-2 10 0l13 8c3 2 3 5 0 7l-23 14c-3 2-7 2-10 0l-13-8c-3-2-3-5 0-7Z" fill="#fff" stroke="#222" stroke-width="1.3"/>
                        <path d="m548 313 22-13 8 4-21 13m-16 10-16 9" stroke="#222" stroke-width="1.4" stroke-linecap="round"/>
                        <circle cx="339" cy="317" r="17" fill="#fff" stroke="#181818" stroke-width="1.5"/>
                        <path d="m328 312 11-6 11 6v12l-11 6-11-6v-12Z" fill="#151515"/>
                        <path d="m334 310 10 6v10l-10-6v-10Zm-3 5 10 6" stroke="#fff" stroke-width="1.3"/>
                        <path d="m339 335 0 37 27 15m-27-15-29 17" stroke="#6C6C6C" stroke-width="1.2" stroke-dasharray="3 4"/>
                        <circle cx="366" cy="387" r="5" fill="#fff" stroke="#777"/>
                        <circle cx="309" cy="389" r="5" fill="#fff" stroke="#777"/>
                        <circle cx="482" cy="335" r="4" fill="#fff" stroke="#888"/>
                    </svg>
                    <span class="art-label art-label-top">PNG IMAGE</span>
                    <span class="art-label art-label-bottom">HIDDEN DATA</span>
                </div>
            </section>

            <section class="capabilities" aria-label="Teknologi yang digunakan">
                <p>Alur kerja sederhana untuk kebutuhan dokumen Anda.</p>
                <div class="capability-list">
                    <span class="capability"><span class="capability-icon">▧</span> PNG</span>
                    <span class="capability"><span class="capability-icon">▤</span> PDF</span>
                    <span class="capability capability-text"><span class="capability-icon">T</span> Teks</span>
                </div>
            </section>

            <section class="tools-section" id="alat" aria-labelledby="tools-title">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-dot"></span> RUANG KERJA</p>
                        <h2 id="tools-title">Apa yang ingin Anda lakukan?</h2>
                    </div>
                    <p class="section-intro">Pilih proses, unggah gambar, lalu tulis teks jika ingin menyisipkan pesan.</p>
                </div>

                <div class="tool-grid">
                    <article class="tool-card" id="sisipkan">
                        <div class="tool-card-top">
                            <span class="tool-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M6 3.75h8l4 4v12.5H6V3.75Z" stroke="currentColor" stroke-width="1.5"/><path d="M14 3.75v4h4M9 13h6m-6 3h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="m12 10 0 7m-3-3 3-3 3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="step-number">01 / SISIPKAN</span>
                        </div>
                        <h3>Sembunyikan PDF</h3>
                        <p class="card-description">Masukkan dokumen PDF ke dalam gambar PNG pilihan Anda.</p>

                        <form action="proses.php" method="post" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="aksi" value="embed">
                            <?= fileField('gambar-embed', 'gambar', 'Gambar sampul', 'PNG', 'Pilih gambar PNG', 'Unggah file dari perangkat Anda') ?>
                            <?= fileField('pdf-embed', 'pdf', 'Dokumen yang disisipkan', 'PDF', 'Pilih dokumen PDF', 'PDF yang ingin Anda sembunyikan') ?>
                            <button class="button button-dark button-submit" type="submit">Sisipkan PDF</button>
                        </form>
                    </article>

                    <article class="tool-card tool-card-secondary" id="ambil">
                        <div class="tool-card-top">
                            <span class="tool-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M6 3.75h8l4 4v12.5H6V3.75Z" stroke="currentColor" stroke-width="1.5"/><path d="M14 3.75v4h4M9 13h6m-6 3h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="m12 17 0-7m-3 3 3 3 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="step-number">02 / AMBIL KEMBALI</span>
                        </div>
                        <h3>Ekstrak PDF</h3>
                        <p class="card-description">Ambil kembali dokumen dari gambar PNG yang sudah diproses.</p>

                        <form action="proses.php" method="post" enctype="multipart/form-data" class="upload-form extract-form">
                            <input type="hidden" name="aksi" value="extract">
                            <?= fileField('gambar-extract', 'gambar', 'Gambar berisi PDF', 'PNG', 'Pilih gambar PNG', 'Gunakan gambar hasil penyisipan') ?>
                            <div class="extract-note">Hasil ekstraksi akan tersedia untuk diunduh.</div>
                            <button class="button button-outline button-submit" type="submit">Ambil PDF</button>
                        </form>
                    </article>

                    <article class="tool-card" id="sisipkan-teks">
                        <div class="tool-card-top">
                            <span class="tool-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M5 6.5h14M12 6.5v12m-4 0h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 10h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            </span>
                            <span class="step-number">03 / SISIPKAN TEKS</span>
                        </div>
                        <h3>Sembunyikan Teks</h3>
                        <p class="card-description">Simpan pesan teks langsung di dalam gambar PNG pilihan Anda.</p>

                        <form action="proses.php" method="post" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="aksi" value="embed_text">
                            <label class="field-label" for="teks-embed">Pesan teks <span>TEKS</span></label>
                            <textarea class="text-area" id="teks-embed" name="teks" placeholder="Tulis pesan yang ingin disisipkan…" required></textarea>
                            <p class="field-hint">Kapasitas teks bergantung pada ukuran gambar PNG.</p>
                            <?= fileField('gambar-text-embed', 'gambar', 'Gambar sampul', 'PNG', 'Pilih gambar PNG', 'Gambar untuk menyimpan pesan') ?>
                            <button class="button button-dark button-submit" type="submit">Sisipkan teks</button>
                        </form>
                    </article>

                    <article class="tool-card tool-card-secondary" id="ambil-teks">
                        <div class="tool-card-top">
                            <span class="tool-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M5 6.5h14M12 6.5v12m-4 0h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="m9 14 3 3 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <span class="step-number">04 / AMBIL KEMBALI</span>
                        </div>
                        <h3>Ekstrak Teks</h3>
                        <p class="card-description">Ambil pesan teks yang tersimpan di dalam gambar PNG.</p>

                        <form action="proses.php" method="post" enctype="multipart/form-data" class="upload-form extract-form">
                            <input type="hidden" name="aksi" value="extract_text">
                            <?= fileField('gambar-text-extract', 'gambar', 'Gambar berisi teks', 'PNG', 'Pilih gambar PNG', 'Gunakan gambar hasil penyisipan teks') ?>
                            <div class="extract-note">Hasil ekstraksi diunduh sebagai file TXT.</div>
                            <button class="button button-outline button-submit" type="submit">Ambil teks</button>
                        </form>
                    </article>
                </div>
            </section>

            <section class="how-section" id="cara-kerja" aria-labelledby="how-title">
                <div class="how-heading">
                    <p class="eyebrow"><span class="eyebrow-dot"></span> CARA KERJA</p>
                    <h2 id="how-title">Tiga langkah. Satu gambar.</h2>
                </div>
                <div class="how-grid">
                    <div class="how-step"><span>01</span><h3>Pilih file</h3><p>Siapkan gambar PNG, lalu pilih PDF atau tulis pesan teks.</p></div>
                    <div class="how-step"><span>02</span><h3>Proses gambar</h3><p>Data disisipkan ke gambar PNG dan bisa diambil kembali.</p></div>
                    <div class="how-step"><span>03</span><h3>Unduh hasil</h3><p>Simpan PNG hasilnya atau ekstrak kembali PDF dan teks.</p></div>
                </div>
            </section>
        </main>

        <footer class="site-footer" id="tentang">
            <a class="brand footer-brand" href="index.php"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M16 3.5 27 9.8v12.4L16 28.5 5 22.2V9.8L16 3.5Z" stroke="currentColor" stroke-width="1.8"/><path d="m16 9 6.2 3.5v7L16 23l-6.2-3.5v-7L16 9Z" stroke="currentColor" stroke-width="1.8"/></svg></span><span>Afdhan<span class="brand-light">Code</span></span></a>
            <p>Steganografi file PDF dan teks dalam gambar PNG.</p>
            <a href="#hero-title" class="back-top">Kembali ke atas</a>
        </footer>
    </div>

    <script>
        document.querySelectorAll('.file-field input[type="file"]').forEach((input) => {
            input.addEventListener('change', () => {
                const copy = input.closest('.file-field').querySelector('.file-copy');
                const title = copy.querySelector('strong');
                const detail = copy.querySelector('small');

                if (input.files && input.files.length > 0) {
                    title.textContent = input.files[0].name;
                    detail.textContent = 'File siap diproses';
                    input.closest('.file-field').classList.add('has-file');
                } else {
                    input.closest('.file-field').classList.remove('has-file');
                }
            });
        });
    </script>
</body>
</html>
