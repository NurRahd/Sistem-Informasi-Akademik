<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Jadwal Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if (isset($_SESSION) && isset($_SESSION['api_token'])): ?>
        <meta name="api-token" content="<?= $_SESSION['api_token'] ?>">
    <?php endif; ?>
</head>
<body class="p-4">
<div class="container">
    <h3>Daftar Jadwal Mengajar</h3>

    <?php if(empty($jadwal)): ?>
        <div class="alert alert-info mt-3">Belum ada jadwal mengajar.</div>
    <?php else: ?>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Kelas</th>
                <th>Mata Kuliah</th>
                <th>Ruangan</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($jadwal as $j): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $j->nama_kelas ?></td>
                <td><?= $j->nama_mata_kuliah ?></td>
                <td><?= $j->nama_ruangan ?></td>
                <td><?= $j->hari ?></td>
                <td><?= $j->jam ?></td>
                <td><a href="<?= site_url('nilai/input/'.$j->id) ?>" class="btn btn-sm btn-primary">Input Nilai</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary mt-3">Kembali</a>
</div>
</body>
</html>

<script>
(function(){
    try {
        const meta = document.querySelector('meta[name="api-token"]');
        const token = meta ? meta.content : (localStorage.getItem('api_token') || null);
        const apiUrl = '<?= base_url("index.php/api/jadwal") ?>';

        fetch(apiUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': token ? ('Bearer ' + token) : ''
            }
        }).then(async function(res){
            console.info('Dosen Jadwal API status:', res.status);
            const hdrs = {};
            res.headers.forEach(function(v,k){ hdrs[k] = v; });
            console.info('Dosen Jadwal API headers:', hdrs);
            let body = null;
            try { body = await res.json(); } catch(e) { body = null; }
            console.info('Dosen Jadwal API body:', body);
            // Do not append JSON to DOM; Network tab will contain full request/response
        }).catch(function(err){
            console.error('Dosen Jadwal fetch error:', err);
        });
    } catch(e) { console.error(e); }
})();
</script>
