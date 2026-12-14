
<h2>Daftar Artikel dari API</h2>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>


<hr>

<h2>Tambah Artikel melalui API</h2>

<form id="form-artikel">
    <label>Judul Artikel</label>
    <input type="text" id="judul" required>

    <br><br>

    <label>Kategori</label>
    <select id="kategori" required>
        <option value="">Pilih Kategori</option>
        <option value="Teknologi">Teknologi</option>
        <option value="Pendidikan">Pendidikan</option>
        <option value="Bisnis">Bisnis</option>
    </select>

    <br><br>

    <label>Status</label>
    <select id="status" required>
        <option value="">Pilih Status</option>
        <option value="Draft">Draft</option>
        <option value="Publikasi">Publikasi</option>
    </select>

    <br><br>

    <label>Tag</label>
    <input type="text" id="tag">

    <br><br>

    <label>Isi Artikel</label>
    <textarea id="isi" required></textarea>

    <br><br>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-api" aria-live="polite"></p>
