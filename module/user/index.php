<section
    class="container"
    data-api-url="<?= htmlspecialchars(app_url("api/artikel-list.php"), ENT_QUOTES, "UTF-8") ?>"
    data-edit-url="<?= htmlspecialchars(app_url("user/edit"), ENT_QUOTES, "UTF-8") ?>"
    data-delete-url="<?= htmlspecialchars(app_url("user/delete"), ENT_QUOTES, "UTF-8") ?>"
>
    <h2>Daftar Artikel</h2>

    <p>
        <a href="<?= htmlspecialchars(app_url("user/add"), ENT_QUOTES, "UTF-8") ?>">+ Tambah Artikel</a>
    </p>

    <label for="keyword">Cari artikel</label>
    <input
        type="search"
        id="keyword"
        placeholder="Ketik judul artikel..."
        autocomplete="off"
    >

    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>

<script src="<?= htmlspecialchars(app_url("assets/js/artikel-list.js"), ENT_QUOTES, "UTF-8") ?>" defer></script>