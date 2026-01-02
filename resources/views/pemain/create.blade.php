<link rel="stylesheet" href="/css/style.css">

<div class="container">
    <h1>Tambah Pemain</h1>

    <form action="/pemain" method="POST">
        @csrf

        <label>Nama Pemain</label>
        <input type="text" name="nama">

        <label>Posisi</label>
        <input type="text" name="posisi">

        <label>Nomor Punggung</label>
        <input type="number" name="nomor_punggung">

        <label>Klub</label>
        <input type="text" name="klub">

        <button type="submit">Simpan</button>
    </form>
</div>
