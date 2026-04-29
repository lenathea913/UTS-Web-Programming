<?php require_once 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Manajemen Blog (CMS)</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --primary:   #2563eb;
    --primary-dark: #1d4ed8;
    --danger:    #dc2626;
    --danger-dark: #b91c1c;
    --success:   #16a34a;
    --bg:        #f1f5f9;
    --surface:   #ffffff;
    --sidebar-bg:#1e293b;
    --sidebar-hover:#334155;
    --sidebar-active:#2563eb;
    --text:      #0f172a;
    --text-muted:#64748b;
    --border:    #e2e8f0;
    --radius:    10px;
    --shadow:    0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
    --shadow-lg: 0 10px 25px rgba(0,0,0,.15);
  }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* ── HEADER ── */
  header {
    background: var(--sidebar-bg);
    color: #fff;
    padding: 0 1.5rem;
    height: 56px;
    display: flex;
    align-items: center;
    gap: 10px;
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    box-shadow: 0 2px 8px rgba(0,0,0,.2);
  }
  header svg { opacity: .9; }
  header h1 { font-size: 16px; font-weight: 600; letter-spacing: -.01em; }
  header span { font-size: 12px; color: #94a3b8; margin-left: 4px; }

  /* ── LAYOUT ── */
  .layout { display: flex; margin-top: 56px; min-height: calc(100vh - 56px); }

  /* ── SIDEBAR ── */
  aside {
    width: 220px;
    background: var(--sidebar-bg);
    padding: 1.25rem 0;
    position: fixed;
    top: 56px; left: 0; bottom: 0;
    overflow-y: auto;
  }
  aside .menu-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .08em;
    color: #475569;
    text-transform: uppercase;
    padding: 0 1.25rem;
    margin-bottom: .5rem;
  }
  aside a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: .65rem 1.25rem;
    color: #94a3b8;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background .15s, color .15s;
    border-left: 3px solid transparent;
  }
  aside a:hover { background: var(--sidebar-hover); color: #e2e8f0; }
  aside a.active { background: rgba(37,99,235,.15); color: #fff; border-left-color: var(--primary); }
  aside a svg { opacity: .7; flex-shrink: 0; }
  aside a.active svg { opacity: 1; }

  /* ── MAIN ── */
  main {
    margin-left: 220px;
    flex: 1;
    padding: 1.75rem;
  }

  /* ── PAGE HEADER ── */
  .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
  }
  .page-header h2 { font-size: 18px; font-weight: 600; }
  .page-header p  { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

  /* ── BUTTONS ── */
  .btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: .5rem 1rem;
    border-radius: var(--radius);
    border: none;
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: background .15s, transform .1s;
  }
  .btn:active { transform: scale(.97); }
  .btn-primary { background: var(--primary); color: #fff; }
  .btn-primary:hover { background: var(--primary-dark); }
  .btn-danger  { background: var(--danger); color: #fff; }
  .btn-danger:hover { background: var(--danger-dark); }
  .btn-secondary { background: #fff; color: var(--text); border: 1px solid var(--border); }
  .btn-secondary:hover { background: var(--bg); }
  .btn-sm { padding: .3rem .7rem; font-size: 12px; }
  .btn-edit   { background: #eff6ff; color: var(--primary); border: 1px solid #bfdbfe; }
  .btn-edit:hover { background: #dbeafe; }
  .btn-hapus  { background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; }
  .btn-hapus:hover { background: #fee2e2; }

  /* ── CARD / TABLE ── */
  .card {
    background: var(--surface);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
  }
  table { width: 100%; border-collapse: collapse; }
  thead th {
    background: #f8fafc;
    padding: .75rem 1rem;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--text-muted);
    border-bottom: 1px solid var(--border);
  }
  tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: #f8fafc; }
  td { padding: .75rem 1rem; font-size: 13px; vertical-align: middle; }
  .foto-thumb {
    width: 38px; height: 38px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border);
    background: var(--bg);
  }
  .gambar-thumb {
    width: 48px; height: 36px;
    border-radius: 6px;
    object-fit: cover;
    border: 1px solid var(--border);
    background: var(--bg);
  }

  /* ── BADGE ── */
  .badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    background: #eff6ff;
    color: var(--primary);
    border: 1px solid #bfdbfe;
  }

  /* ── PASSWORD MASK ── */
  .pwd-mask { font-family: monospace; letter-spacing: 2px; color: var(--text-muted); }

  /* ── EMPTY STATE ── */
  .empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--text-muted);
  }
  .empty-state svg { opacity: .3; margin-bottom: .75rem; }
  .empty-state p { font-size: 14px; }

  /* ── OVERLAY / MODAL ── */
  .overlay {
    display: none;
    position: fixed; inset: 0;
    background: rgba(0,0,0,.45);
    z-index: 200;
    align-items: center;
    justify-content: center;
    padding: 1rem;
  }
  .overlay.show { display: flex; }
  .modal {
    background: var(--surface);
    border-radius: 14px;
    box-shadow: var(--shadow-lg);
    width: 100%;
    max-width: 480px;
    max-height: 90vh;
    overflow-y: auto;
    animation: slideUp .2s ease;
  }
  .modal-sm { max-width: 360px; }
  @keyframes slideUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .modal-header {
    padding: 1.25rem 1.5rem .75rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .modal-header h3 { font-size: 16px; font-weight: 600; }
  .modal-body    { padding: 1.25rem 1.5rem; }
  .modal-footer  {
    padding: .75rem 1.5rem 1.25rem;
    display: flex;
    justify-content: flex-end;
    gap: 8px;
  }
  .close-btn {
    background: none; border: none;
    color: var(--text-muted); cursor: pointer;
    font-size: 20px; line-height: 1;
    padding: 2px 6px; border-radius: 6px;
  }
  .close-btn:hover { background: var(--bg); color: var(--text); }

  /* ── FORM ── */
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .form-group { margin-bottom: .9rem; }
  .form-group:last-child { margin-bottom: 0; }
  label { display: block; font-size: 12px; font-weight: 600; color: var(--text-muted); margin-bottom: 5px; }
  input[type=text], input[type=password], input[type=file],
  select, textarea {
    width: 100%;
    padding: .55rem .8rem;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-family: inherit;
    font-size: 13px;
    color: var(--text);
    background: #fff;
    transition: border-color .15s, box-shadow .15s;
    outline: none;
  }
  input:focus, select:focus, textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
  }
  textarea { resize: vertical; min-height: 90px; }
  .hint { font-size: 11px; color: var(--text-muted); margin-top: 4px; }

  /* ── TOAST ── */
  #toast {
    position: fixed;
    bottom: 1.5rem; right: 1.5rem;
    background: #1e293b;
    color: #fff;
    padding: .7rem 1.2rem;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    box-shadow: var(--shadow-lg);
    z-index: 999;
    display: none;
    animation: fadeIn .2s ease;
  }
  #toast.success { background: var(--success); }
  #toast.error   { background: var(--danger); }
  @keyframes fadeIn { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }

  /* ── HAPUS MODAL ── */
  .hapus-icon {
    width: 56px; height: 56px;
    border-radius: 50%;
    background: #fef2f2;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1rem;
  }
  .hapus-icon svg { color: var(--danger); }

  /* ── LOADING ── */
  .spinner {
    width: 20px; height: 20px;
    border: 2px solid rgba(255,255,255,.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin .6s linear infinite;
    display: none;
  }
  @keyframes spin { to { transform: rotate(360deg); } }
</style>
</head>
<body>

<!-- ══ HEADER ══ -->
<header>
  <svg width="22" height="22" fill="none" stroke="#93c5fd" stroke-width="2" viewBox="0 0 24 24">
    <rect x="3" y="3" width="18" height="18" rx="3"/>
    <path d="M3 9h18M9 21V9"/>
  </svg>
  <h1>Sistem Manajemen Blog <span>(CMS)</span></h1>
</header>

<!-- ══ LAYOUT ══ -->
<div class="layout">

  <!-- ── SIDEBAR ── -->
  <aside>
    <div class="menu-label">Menu Utama</div>
    <a href="#" class="active" onclick="showSection('penulis', this)">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
      Kelola Penulis
    </a>
    <a href="#" onclick="showSection('artikel', this)">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
        <polyline points="14 2 14 8 20 8"/>
        <line x1="16" y1="13" x2="8" y2="13"/>
        <line x1="16" y1="17" x2="8" y2="17"/>
      </svg>
      Kelola Artikel
    </a>
    <a href="#" onclick="showSection('kategori', this)">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
        <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
      </svg>
      Kelola Kategori
    </a>
  </aside>

  <!-- ── MAIN CONTENT ── -->
  <main>

    <!-- ══ SECTION: PENULIS ══ -->
    <section id="section-penulis">
      <div class="page-header">
        <div>
          <h2>Data Penulis</h2>
          <p>Kelola data penulis blog</p>
        </div>
        <button class="btn btn-primary" onclick="openModal('modal-tambah-penulis')">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Tambah Penulis
        </button>
      </div>
      <div class="card">
        <table>
          <thead>
            <tr>
              <th>Foto</th>
              <th>Nama</th>
              <th>Username</th>
              <th>Password</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody-penulis">
            <tr><td colspan="5"><div class="empty-state"><p>Memuat data...</p></div></td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ══ SECTION: ARTIKEL ══ -->
    <section id="section-artikel" style="display:none">
      <div class="page-header">
        <div>
          <h2>Data Artikel</h2>
          <p>Kelola artikel blog</p>
        </div>
        <button class="btn btn-primary" onclick="openModal('modal-tambah-artikel')">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Tambah Artikel
        </button>
      </div>
      <div class="card">
        <table>
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Penulis</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody-artikel">
            <tr><td colspan="6"><div class="empty-state"><p>Memuat data...</p></div></td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ══ SECTION: KATEGORI ══ -->
    <section id="section-kategori" style="display:none">
      <div class="page-header">
        <div>
          <h2>Data Kategori Artikel</h2>
          <p>Kelola kategori artikel blog</p>
        </div>
        <button class="btn btn-primary" onclick="openModal('modal-tambah-kategori')">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          Tambah Kategori
        </button>
      </div>
      <div class="card">
        <table>
          <thead>
            <tr>
              <th>Nama Kategori</th>
              <th>Keterangan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody-kategori">
            <tr><td colspan="3"><div class="empty-state"><p>Memuat data...</p></div></td></tr>
          </tbody>
        </table>
      </div>
    </section>

  </main>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: TAMBAH PENULIS
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-tambah-penulis">
  <div class="modal">
    <div class="modal-header">
      <h3>Tambah Penulis</h3>
      <button class="close-btn" onclick="closeModal('modal-tambah-penulis')">&times;</button>
    </div>
    <div class="modal-body">
      <div class="form-row">
        <div class="form-group">
          <label>Nama Depan</label>
          <input type="text" id="tambah-nama-depan" placeholder="Ahmad">
        </div>
        <div class="form-group">
          <label>Nama Belakang</label>
          <input type="text" id="tambah-nama-belakang" placeholder="Fauzi">
        </div>
      </div>
      <div class="form-group">
        <label>Username</label>
        <input type="text" id="tambah-username" placeholder="ahmad_f">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" id="tambah-password" placeholder="••••••••">
      </div>
      <div class="form-group">
        <label>Foto Profil</label>
        <input type="file" id="tambah-foto" accept="image/*">
        <p class="hint">Opsional. Maks 2 MB. Format: JPG, PNG, GIF, WEBP.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-tambah-penulis')">Batal</button>
      <button class="btn btn-primary" onclick="simpanPenulis()">
        <span id="spinner-tambah-penulis" class="spinner"></span>
        Simpan Data
      </button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: EDIT PENULIS
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-edit-penulis">
  <div class="modal">
    <div class="modal-header">
      <h3>Edit Penulis</h3>
      <button class="close-btn" onclick="closeModal('modal-edit-penulis')">&times;</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="edit-penulis-id">
      <div class="form-row">
        <div class="form-group">
          <label>Nama Depan</label>
          <input type="text" id="edit-nama-depan">
        </div>
        <div class="form-group">
          <label>Nama Belakang</label>
          <input type="text" id="edit-nama-belakang">
        </div>
      </div>
      <div class="form-group">
        <label>Username</label>
        <input type="text" id="edit-username">
      </div>
      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" id="edit-password" placeholder="Kosongkan jika tidak diganti">
      </div>
      <div class="form-group">
        <label>Foto Profil Baru</label>
        <input type="file" id="edit-foto" accept="image/*">
        <p class="hint">Kosongkan jika tidak diganti. Maks 2 MB.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-edit-penulis')">Batal</button>
      <button class="btn btn-primary" onclick="updatePenulis()">
        <span id="spinner-edit-penulis" class="spinner"></span>
        Simpan Perubahan
      </button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: HAPUS PENULIS
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-hapus-penulis">
  <div class="modal modal-sm">
    <div class="modal-body" style="text-align:center; padding-top:1.75rem">
      <div class="hapus-icon">
        <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <polyline points="3 6 5 6 21 6"/>
          <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
          <path d="M10 11v6M14 11v6"/>
          <path d="M9 6V4h6v2"/>
        </svg>
      </div>
      <h3 style="font-size:16px; margin-bottom:6px">Hapus data ini?</h3>
      <p style="font-size:13px; color:var(--text-muted)">Data yang dihapus tidak dapat dikembalikan.</p>
      <input type="hidden" id="hapus-penulis-id">
    </div>
    <div class="modal-footer" style="justify-content:center; gap:10px">
      <button class="btn btn-secondary" onclick="closeModal('modal-hapus-penulis')">Batal</button>
      <button class="btn btn-danger" onclick="hapusPenulis()">Ya, Hapus</button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: TAMBAH ARTIKEL
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-tambah-artikel">
  <div class="modal">
    <div class="modal-header">
      <h3>Tambah Artikel</h3>
      <button class="close-btn" onclick="closeModal('modal-tambah-artikel')">&times;</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Judul Artikel</label>
        <input type="text" id="tambah-judul" placeholder="Judul artikel...">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Penulis</label>
          <select id="tambah-id-penulis"></select>
        </div>
        <div class="form-group">
          <label>Kategori</label>
          <select id="tambah-id-kategori"></select>
        </div>
      </div>
      <div class="form-group">
        <label>Isi Artikel</label>
        <textarea id="tambah-isi" placeholder="Tulis isi artikel di sini..."></textarea>
      </div>
      <div class="form-group">
        <label>Gambar Artikel</label>
        <input type="file" id="tambah-gambar-artikel" accept="image/*">
        <p class="hint">Wajib diisi. Maks 2 MB. Format: JPG, PNG, GIF, WEBP.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-tambah-artikel')">Batal</button>
      <button class="btn btn-primary" onclick="simpanArtikel()">
        <span id="spinner-tambah-artikel" class="spinner"></span>
        Simpan Data
      </button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: EDIT ARTIKEL
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-edit-artikel">
  <div class="modal">
    <div class="modal-header">
      <h3>Edit Artikel</h3>
      <button class="close-btn" onclick="closeModal('modal-edit-artikel')">&times;</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="edit-artikel-id">
      <div class="form-group">
        <label>Judul Artikel</label>
        <input type="text" id="edit-judul">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Penulis</label>
          <select id="edit-id-penulis"></select>
        </div>
        <div class="form-group">
          <label>Kategori</label>
          <select id="edit-id-kategori"></select>
        </div>
      </div>
      <div class="form-group">
        <label>Isi Artikel</label>
        <textarea id="edit-isi"></textarea>
      </div>
      <div class="form-group">
        <label>Gambar Baru</label>
        <input type="file" id="edit-gambar-artikel" accept="image/*">
        <p class="hint">Kosongkan jika tidak diganti. Maks 2 MB.</p>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-edit-artikel')">Batal</button>
      <button class="btn btn-primary" onclick="updateArtikel()">
        <span id="spinner-edit-artikel" class="spinner"></span>
        Simpan Perubahan
      </button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: HAPUS ARTIKEL
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-hapus-artikel">
  <div class="modal modal-sm">
    <div class="modal-body" style="text-align:center; padding-top:1.75rem">
      <div class="hapus-icon">
        <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <polyline points="3 6 5 6 21 6"/>
          <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
          <path d="M10 11v6M14 11v6"/>
          <path d="M9 6V4h6v2"/>
        </svg>
      </div>
      <h3 style="font-size:16px; margin-bottom:6px">Hapus data ini?</h3>
      <p style="font-size:13px; color:var(--text-muted)">Data yang dihapus tidak dapat dikembalikan.</p>
      <input type="hidden" id="hapus-artikel-id">
    </div>
    <div class="modal-footer" style="justify-content:center; gap:10px">
      <button class="btn btn-secondary" onclick="closeModal('modal-hapus-artikel')">Batal</button>
      <button class="btn btn-danger" onclick="hapusArtikel()">Ya, Hapus</button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: TAMBAH KATEGORI
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-tambah-kategori">
  <div class="modal">
    <div class="modal-header">
      <h3>Tambah Kategori</h3>
      <button class="close-btn" onclick="closeModal('modal-tambah-kategori')">&times;</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" id="tambah-nama-kategori" placeholder="Nama kategori...">
      </div>
      <div class="form-group">
        <label>Keterangan</label>
        <textarea id="tambah-keterangan" placeholder="Deskripsi kategori..."></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-tambah-kategori')">Batal</button>
      <button class="btn btn-primary" onclick="simpanKategori()">
        <span id="spinner-tambah-kategori" class="spinner"></span>
        Simpan Data
      </button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: EDIT KATEGORI
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-edit-kategori">
  <div class="modal">
    <div class="modal-header">
      <h3>Edit Kategori</h3>
      <button class="close-btn" onclick="closeModal('modal-edit-kategori')">&times;</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="edit-kategori-id">
      <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" id="edit-nama-kategori">
      </div>
      <div class="form-group">
        <label>Keterangan</label>
        <textarea id="edit-keterangan"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('modal-edit-kategori')">Batal</button>
      <button class="btn btn-primary" onclick="updateKategori()">
        <span id="spinner-edit-kategori" class="spinner"></span>
        Simpan Perubahan
      </button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════
     MODAL: HAPUS KATEGORI
══════════════════════════════════════════════ -->
<div class="overlay" id="modal-hapus-kategori">
  <div class="modal modal-sm">
    <div class="modal-body" style="text-align:center; padding-top:1.75rem">
      <div class="hapus-icon">
        <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <polyline points="3 6 5 6 21 6"/>
          <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
          <path d="M10 11v6M14 11v6"/>
          <path d="M9 6V4h6v2"/>
        </svg>
      </div>
      <h3 style="font-size:16px; margin-bottom:6px">Hapus data ini?</h3>
      <p style="font-size:13px; color:var(--text-muted)">Data yang dihapus tidak dapat dikembalikan.</p>
      <input type="hidden" id="hapus-kategori-id">
    </div>
    <div class="modal-footer" style="justify-content:center; gap:10px">
      <button class="btn btn-secondary" onclick="closeModal('modal-hapus-kategori')">Batal</button>
      <button class="btn btn-danger" onclick="hapusKategori()">Ya, Hapus</button>
    </div>
  </div>
</div>

<!-- ── TOAST NOTIFIKASI ── -->
<div id="toast"></div>

<!-- ══════════════════════════════════════════════
     JAVASCRIPT
══════════════════════════════════════════════ -->
<script>
// ── NAVIGASI ──
function showSection(nama, el) {
  event.preventDefault();
  ['penulis','artikel','kategori'].forEach(s => {
    document.getElementById('section-' + s).style.display = s === nama ? '' : 'none';
  });
  document.querySelectorAll('aside a').forEach(a => a.classList.remove('active'));
  el.classList.add('active');
  if (nama === 'penulis')  muatPenulis();
  if (nama === 'artikel')  { muatArtikel(); muatDropdownPenulis(); muatDropdownKategori(); }
  if (nama === 'kategori') muatKategori();
}

// ── MODAL ──
function openModal(id) {
  document.getElementById(id).classList.add('show');
}
function closeModal(id) {
  document.getElementById(id).classList.remove('show');
}
document.querySelectorAll('.overlay').forEach(o => {
  o.addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('show');
  });
});

// ── TOAST ──
function showToast(pesan, tipe = 'success') {
  const t = document.getElementById('toast');
  t.textContent = pesan;
  t.className = tipe;
  t.style.display = 'block';
  setTimeout(() => { t.style.display = 'none'; }, 3000);
}

// ── SPINNER ──
function setSpinner(id, aktif) {
  const el = document.getElementById(id);
  if (el) el.style.display = aktif ? 'inline-block' : 'none';
}

// ══════════════════════════════════════════
// PENULIS
// ══════════════════════════════════════════
function muatPenulis() {
  fetch('ambil_penulis.php')
    .then(r => r.json())
    .then(data => {
      const tbody = document.getElementById('tbody-penulis');
      if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="5"><div class="empty-state">
          <p>Belum ada data penulis. Klik "Tambah Penulis" untuk memulai.</p>
        </div></td></tr>`;
        return;
      }
      tbody.innerHTML = data.map(p => `
        <tr>
          <td><img src="uploads_penulis/${p.foto}" class="foto-thumb"
               onerror="this.src='uploads_penulis/default.png'"></td>
          <td><strong>${p.nama_depan} ${p.nama_belakang}</strong></td>
          <td style="color:var(--text-muted)">${p.user_name}</td>
          <td><span class="pwd-mask">••••••••</span></td>
          <td style="display:flex;gap:6px">
            <button class="btn btn-sm btn-edit" onclick="bukaEditPenulis(${p.id})">Edit</button>
            <button class="btn btn-sm btn-hapus" onclick="bukaHapusPenulis(${p.id})">Hapus</button>
          </td>
        </tr>`).join('');
    })
    .catch(() => showToast('Gagal memuat data penulis', 'error'));
}

function simpanPenulis() {
  const fd = new FormData();
  fd.append('nama_depan',    document.getElementById('tambah-nama-depan').value.trim());
  fd.append('nama_belakang', document.getElementById('tambah-nama-belakang').value.trim());
  fd.append('user_name',     document.getElementById('tambah-username').value.trim());
  fd.append('password',      document.getElementById('tambah-password').value);
  fd.append('foto',          document.getElementById('tambah-foto').files[0] || '');

  if (!fd.get('nama_depan') || !fd.get('nama_belakang') || !fd.get('user_name') || !fd.get('password')) {
    showToast('Semua field wajib diisi!', 'error'); return;
  }

  setSpinner('spinner-tambah-penulis', true);
  fetch('simpan_penulis.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      setSpinner('spinner-tambah-penulis', false);
      if (res.status === 'ok') {
        showToast('Penulis berhasil ditambahkan!');
        closeModal('modal-tambah-penulis');
        document.getElementById('tambah-nama-depan').value = '';
        document.getElementById('tambah-nama-belakang').value = '';
        document.getElementById('tambah-username').value = '';
        document.getElementById('tambah-password').value = '';
        document.getElementById('tambah-foto').value = '';
        muatPenulis();
      } else {
        showToast(res.pesan || 'Gagal menyimpan data', 'error');
      }
    })
    .catch(() => { setSpinner('spinner-tambah-penulis', false); showToast('Terjadi kesalahan', 'error'); });
}

function bukaEditPenulis(id) {
  fetch('ambil_satu_penulis.php?id=' + id)
    .then(r => r.json())
    .then(p => {
      document.getElementById('edit-penulis-id').value    = p.id;
      document.getElementById('edit-nama-depan').value    = p.nama_depan;
      document.getElementById('edit-nama-belakang').value = p.nama_belakang;
      document.getElementById('edit-username').value      = p.user_name;
      document.getElementById('edit-password').value      = '';
      document.getElementById('edit-foto').value          = '';
      openModal('modal-edit-penulis');
    })
    .catch(() => showToast('Gagal memuat data', 'error'));
}

function updatePenulis() {
  const fd = new FormData();
  fd.append('id',            document.getElementById('edit-penulis-id').value);
  fd.append('nama_depan',    document.getElementById('edit-nama-depan').value.trim());
  fd.append('nama_belakang', document.getElementById('edit-nama-belakang').value.trim());
  fd.append('user_name',     document.getElementById('edit-username').value.trim());
  fd.append('password',      document.getElementById('edit-password').value);
  fd.append('foto',          document.getElementById('edit-foto').files[0] || '');

  setSpinner('spinner-edit-penulis', true);
  fetch('update_penulis.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      setSpinner('spinner-edit-penulis', false);
      if (res.status === 'ok') {
        showToast('Data penulis berhasil diperbarui!');
        closeModal('modal-edit-penulis');
        muatPenulis();
      } else {
        showToast(res.pesan || 'Gagal memperbarui data', 'error');
      }
    })
    .catch(() => { setSpinner('spinner-edit-penulis', false); showToast('Terjadi kesalahan', 'error'); });
}

function bukaHapusPenulis(id) {
  document.getElementById('hapus-penulis-id').value = id;
  openModal('modal-hapus-penulis');
}

function hapusPenulis() {
  const id = document.getElementById('hapus-penulis-id').value;
  fetch('hapus_penulis.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id
  })
    .then(r => r.json())
    .then(res => {
      if (res.status === 'ok') {
        showToast('Penulis berhasil dihapus!');
        closeModal('modal-hapus-penulis');
        muatPenulis();
      } else {
        showToast(res.pesan || 'Gagal menghapus data', 'error');
        closeModal('modal-hapus-penulis');
      }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
}

// ══════════════════════════════════════════
// ARTIKEL
// ══════════════════════════════════════════
function muatArtikel() {
  fetch('ambil_artikel.php')
    .then(r => r.json())
    .then(data => {
      const tbody = document.getElementById('tbody-artikel');
      if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state">
          <p>Belum ada artikel. Klik "Tambah Artikel" untuk memulai.</p>
        </div></td></tr>`;
        return;
      }
      tbody.innerHTML = data.map(a => `
        <tr>
          <td><img src="uploads_artikel/${a.gambar}" class="gambar-thumb"
               onerror="this.src='uploads_penulis/default.png'"></td>
          <td><strong>${a.judul}</strong></td>
          <td><span class="badge">${a.nama_kategori}</span></td>
          <td>${a.nama_depan} ${a.nama_belakang}</td>
          <td style="color:var(--text-muted);font-size:12px">${a.hari_tanggal}</td>
          <td style="display:flex;gap:6px">
            <button class="btn btn-sm btn-edit" onclick="bukaEditArtikel(${a.id})">Edit</button>
            <button class="btn btn-sm btn-hapus" onclick="bukaHapusArtikel(${a.id})">Hapus</button>
          </td>
        </tr>`).join('');
    })
    .catch(() => showToast('Gagal memuat data artikel', 'error'));
}

function muatDropdownPenulis() {
  fetch('ambil_penulis.php')
    .then(r => r.json())
    .then(data => {
      const opts = data.map(p => `<option value="${p.id}">${p.nama_depan} ${p.nama_belakang}</option>`).join('');
      document.getElementById('tambah-id-penulis').innerHTML = opts;
      document.getElementById('edit-id-penulis').innerHTML   = opts;
    });
}

function muatDropdownKategori() {
  fetch('ambil_kategori.php')
    .then(r => r.json())
    .then(data => {
      const opts = data.map(k => `<option value="${k.id}">${k.nama_kategori}</option>`).join('');
      document.getElementById('tambah-id-kategori').innerHTML = opts;
      document.getElementById('edit-id-kategori').innerHTML   = opts;
    });
}

function simpanArtikel() {
  const fd = new FormData();
  fd.append('judul',       document.getElementById('tambah-judul').value.trim());
  fd.append('id_penulis',  document.getElementById('tambah-id-penulis').value);
  fd.append('id_kategori', document.getElementById('tambah-id-kategori').value);
  fd.append('isi',         document.getElementById('tambah-isi').value.trim());
  fd.append('gambar',      document.getElementById('tambah-gambar-artikel').files[0] || '');

  if (!fd.get('judul') || !fd.get('isi') || !document.getElementById('tambah-gambar-artikel').files[0]) {
    showToast('Judul, isi, dan gambar wajib diisi!', 'error'); return;
  }

  setSpinner('spinner-tambah-artikel', true);
  fetch('simpan_artikel.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      setSpinner('spinner-tambah-artikel', false);
      if (res.status === 'ok') {
        showToast('Artikel berhasil ditambahkan!');
        closeModal('modal-tambah-artikel');
        document.getElementById('tambah-judul').value = '';
        document.getElementById('tambah-isi').value = '';
        document.getElementById('tambah-gambar-artikel').value = '';
        muatArtikel();
      } else {
        showToast(res.pesan || 'Gagal menyimpan artikel', 'error');
      }
    })
    .catch(() => { setSpinner('spinner-tambah-artikel', false); showToast('Terjadi kesalahan', 'error'); });
}

function bukaEditArtikel(id) {
  fetch('ambil_satu_artikel.php?id=' + id)
    .then(r => r.json())
    .then(a => {
      document.getElementById('edit-artikel-id').value  = a.id;
      document.getElementById('edit-judul').value       = a.judul;
      document.getElementById('edit-isi').value         = a.isi;
      document.getElementById('edit-gambar-artikel').value = '';
      // set dropdown
      document.getElementById('edit-id-penulis').value  = a.id_penulis;
      document.getElementById('edit-id-kategori').value = a.id_kategori;
      openModal('modal-edit-artikel');
    })
    .catch(() => showToast('Gagal memuat data', 'error'));
}

function updateArtikel() {
  const fd = new FormData();
  fd.append('id',          document.getElementById('edit-artikel-id').value);
  fd.append('judul',       document.getElementById('edit-judul').value.trim());
  fd.append('id_penulis',  document.getElementById('edit-id-penulis').value);
  fd.append('id_kategori', document.getElementById('edit-id-kategori').value);
  fd.append('isi',         document.getElementById('edit-isi').value.trim());
  fd.append('gambar',      document.getElementById('edit-gambar-artikel').files[0] || '');

  setSpinner('spinner-edit-artikel', true);
  fetch('update_artikel.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      setSpinner('spinner-edit-artikel', false);
      if (res.status === 'ok') {
        showToast('Artikel berhasil diperbarui!');
        closeModal('modal-edit-artikel');
        muatArtikel();
      } else {
        showToast(res.pesan || 'Gagal memperbarui artikel', 'error');
      }
    })
    .catch(() => { setSpinner('spinner-edit-artikel', false); showToast('Terjadi kesalahan', 'error'); });
}

function bukaHapusArtikel(id) {
  document.getElementById('hapus-artikel-id').value = id;
  openModal('modal-hapus-artikel');
}

function hapusArtikel() {
  const id = document.getElementById('hapus-artikel-id').value;
  fetch('hapus_artikel.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id
  })
    .then(r => r.json())
    .then(res => {
      if (res.status === 'ok') {
        showToast('Artikel berhasil dihapus!');
        closeModal('modal-hapus-artikel');
        muatArtikel();
      } else {
        showToast(res.pesan || 'Gagal menghapus artikel', 'error');
        closeModal('modal-hapus-artikel');
      }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
}

// ══════════════════════════════════════════
// KATEGORI
// ══════════════════════════════════════════
function muatKategori() {
  fetch('ambil_kategori.php')
    .then(r => r.json())
    .then(data => {
      const tbody = document.getElementById('tbody-kategori');
      if (!data.length) {
        tbody.innerHTML = `<tr><td colspan="3"><div class="empty-state">
          <p>Belum ada kategori. Klik "Tambah Kategori" untuk memulai.</p>
        </div></td></tr>`;
        return;
      }
      tbody.innerHTML = data.map(k => `
        <tr>
          <td><span class="badge">${k.nama_kategori}</span></td>
          <td style="color:var(--text-muted)">${k.keterangan || '-'}</td>
          <td style="display:flex;gap:6px">
            <button class="btn btn-sm btn-edit" onclick="bukaEditKategori(${k.id})">Edit</button>
            <button class="btn btn-sm btn-hapus" onclick="bukaHapusKategori(${k.id})">Hapus</button>
          </td>
        </tr>`).join('');
    })
    .catch(() => showToast('Gagal memuat data kategori', 'error'));
}

function simpanKategori() {
  const nama       = document.getElementById('tambah-nama-kategori').value.trim();
  const keterangan = document.getElementById('tambah-keterangan').value.trim();

  if (!nama) { showToast('Nama kategori wajib diisi!', 'error'); return; }

  const fd = new FormData();
  fd.append('nama_kategori', nama);
  fd.append('keterangan',    keterangan);

  setSpinner('spinner-tambah-kategori', true);
  fetch('simpan_kategori.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      setSpinner('spinner-tambah-kategori', false);
      if (res.status === 'ok') {
        showToast('Kategori berhasil ditambahkan!');
        closeModal('modal-tambah-kategori');
        document.getElementById('tambah-nama-kategori').value = '';
        document.getElementById('tambah-keterangan').value    = '';
        muatKategori();
      } else {
        showToast(res.pesan || 'Gagal menyimpan kategori', 'error');
      }
    })
    .catch(() => { setSpinner('spinner-tambah-kategori', false); showToast('Terjadi kesalahan', 'error'); });
}

function bukaEditKategori(id) {
  fetch('ambil_satu_kategori.php?id=' + id)
    .then(r => r.json())
    .then(k => {
      document.getElementById('edit-kategori-id').value    = k.id;
      document.getElementById('edit-nama-kategori').value  = k.nama_kategori;
      document.getElementById('edit-keterangan').value     = k.keterangan || '';
      openModal('modal-edit-kategori');
    })
    .catch(() => showToast('Gagal memuat data', 'error'));
}

function updateKategori() {
  const fd = new FormData();
  fd.append('id',            document.getElementById('edit-kategori-id').value);
  fd.append('nama_kategori', document.getElementById('edit-nama-kategori').value.trim());
  fd.append('keterangan',    document.getElementById('edit-keterangan').value.trim());

  setSpinner('spinner-edit-kategori', true);
  fetch('update_kategori.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(res => {
      setSpinner('spinner-edit-kategori', false);
      if (res.status === 'ok') {
        showToast('Kategori berhasil diperbarui!');
        closeModal('modal-edit-kategori');
        muatKategori();
      } else {
        showToast(res.pesan || 'Gagal memperbarui kategori', 'error');
      }
    })
    .catch(() => { setSpinner('spinner-edit-kategori', false); showToast('Terjadi kesalahan', 'error'); });
}

function bukaHapusKategori(id) {
  document.getElementById('hapus-kategori-id').value = id;
  openModal('modal-hapus-kategori');
}

function hapusKategori() {
  const id = document.getElementById('hapus-kategori-id').value;
  fetch('hapus_kategori.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id
  })
    .then(r => r.json())
    .then(res => {
      if (res.status === 'ok') {
        showToast('Kategori berhasil dihapus!');
        closeModal('modal-hapus-kategori');
        muatKategori();
      } else {
        showToast(res.pesan || 'Gagal menghapus kategori', 'error');
        closeModal('modal-hapus-kategori');
        }
    })
    .catch(() => showToast('Terjadi kesalahan', 'error'));
}

// ── INIT: muat data penulis saat halaman pertama dibuka ──
muatPenulis();
</script>
</body>
</html>