<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Input Nilai Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php if (isset($_SESSION) && isset($_SESSION['api_token'])): ?>
        <meta name="api-token" content="<?= $_SESSION['api_token'] ?>">
    <?php endif; ?>
</head>
<body class="p-4">
<div class="container">
    <h3>Input Nilai Mahasiswa</h3>

    <form method="post" action="<?= site_url('nilai/simpan') ?>">
        <input type="hidden" name="id_jadwal" value="<?= $id_jadwal ?>">
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Nilai Angka</th>
                    <th>Nilai Huruf</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada mahasiswa mengambil jadwal ini.</td></tr>
                <?php else: ?>
                    <?php $no=1; foreach ($mahasiswa as $m): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $m->nim ?></td>
                        <td><?= $m->nama ?></td>
                        <td>
                            <input type="number" name="nilai[<?= $m->id_rencana_studi ?>][angka]" 
                                class="form-control nilai-angka" 
                                value="<?= $m->nilai_angka ?>" 
                                min="0" max="100" 
                                data-target="huruf-<?= $m->id_rencana_studi ?>">
                        </td>
                        <td>
                            <input type="text" name="nilai[<?= $m->id_rencana_studi ?>][huruf]" 
                                id="huruf-<?= $m->id_rencana_studi ?>" 
                                class="form-control nilai-huruf" 
                                value="<?= $m->nilai_huruf ?>" readonly>
                        </td>

                            <select name="nilai[<?= $m->id_rencana_studi ?>][huruf]" class="form-control">
                                <option value="">Pilih</option>
                                <?php
                                $huruf = ['A','B','C','D','E'];
                                foreach ($huruf as $h):
                                ?>
                                <option value="<?= $h ?>" <?= ($m->nilai_huruf == $h ? 'selected' : '') ?>><?= $h ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <button class="btn btn-success">Simpan Nilai</button>
        <a href="<?= site_url('nilai') ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.nilai-angka');

    inputs.forEach(input => {
        input.addEventListener('input', function() {
            const targetId = this.dataset.target;
            const hurufInput = document.getElementById(targetId);
            const angka = parseFloat(this.value);
            let huruf = '';

            if (isNaN(angka)) {
                hurufInput.value = '';
                return;
            }

            if (angka >= 85) huruf = 'A';
            else if (angka >= 70) huruf = 'B';
            else if (angka >= 55) huruf = 'C';
            else if (angka >= 40) huruf = 'D';
            else huruf = 'E';

            hurufInput.value = huruf;
        });
    });
});
</script>

<script>
// Expose token to localStorage and console for F12 visibility
if (typeof document !== 'undefined') {
  (function(){
    try {
      const meta = document.querySelector('meta[name="api-token"]');
      if (meta && meta.content) {
        localStorage.setItem('api_token', meta.content);
        console.info('API Token loaded from meta tag and stored to localStorage');
      }
    } catch(e){ }
  })();
}
</script>
</body>
</html>

<script>
(function(){
    try {
        const meta = document.querySelector('meta[name="api-token"]');
        const token = meta ? meta.content : (localStorage.getItem('api_token') || null);
        const idJadwal = '<?= isset($id_jadwal) ? $id_jadwal : '' ?>';
        const apiUrl = '<?= base_url("index.php/api/rencana_studi") ?>';

        fetch(apiUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': token ? ('Bearer ' + token) : ''
            }
        }).then(async function(res){
            console.info('Input Nilai - Rencana_studi API status:', res.status);
            const hdrs = {};
            res.headers.forEach(function(v,k){ hdrs[k] = v; });
            console.info('Input Nilai - Rencana_studi API headers:', hdrs);
            let body = null;
            try { body = await res.json(); } catch(e) { body = null; }
            console.info('Input Nilai - Rencana_studi API body (all):', body);

            // optional: client-side filter to show only entries for this jadwal in console
            if (body && body.status && Array.isArray(body.data)) {
                const filtered = body.data.filter(function(item){
                    return String(item.id_jadwal) === String(idJadwal);
                });
                console.info('Input Nilai - entries for this jadwal:', filtered);
            }
        }).catch(function(err){
            console.error('Input Nilai fetch error:', err);
        });
    } catch(e) { console.error(e); }
})();
</script>
