<link rel="stylesheet" href="/css/style.css">

<div class="container">
    <h1>Data Pemain Sepak Bola</h1>

    <a href="/pemain/create">Tambah Pemain</a>

    <table>
        <tr>
            <th>Nama</th>
            <th>Posisi</th>
            <th>No Punggung</th>
            <th>Klub</th>
        </tr>

        @foreach($pemains as $pemain)
        <tr>
            <td>{{ $pemain->nama }}</td>
            <td>{{ $pemain->posisi }}</td>
            <td>{{ $pemain->nomor_punggung }}</td>
            <td>{{ $pemain->klub }}</td>
        </tr>
        @endforeach
    </table>
</div>
