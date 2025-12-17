<?php $this->load->view('layouts/header', ['title' => 'Jadwal Mengajar']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'nilai']); ?>

<div class="content">
  <h3 class="mb-4">Jadwal Mengajar Dosen</h3>

  <?php if (empty($jadwal)): ?>
    <div class="alert alert-warning">Belum ada jadwal mengajar.</div>
  <?php else: ?>
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>No</th>
          <th>Kode MK</th>
          <th>Nama Mata Kuliah</th>
          <th>SKS</th>
          <th>Hari</th>
          <th>Jam</th>
          <th>Ruangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach($jadwal as $j): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $j->kode_mata_kuliah ?></td>
            <td><?= $j->nama_mata_kuliah ?></td>
            <td><?= $j->sks ?></td>
            <td><?= $j->hari ?></td>
            <td><?= date('H:i', strtotime($j->jam_mulai)) ?> - <?= date('H:i', strtotime($j->jam_selesai)) ?></td>
            <td><?= $j->nama_ruangan ?></td>
            <td>
              <a href="<?= site_url('nilai/input/'.$j->id) ?>" class="btn btn-sm btn-primary">
                Input Nilai
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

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
    }).catch(function(err){
      console.error('Dosen Jadwal fetch error:', err);
    });
  } catch(e) { console.error(e); }
})();
</script>

<?php $this->load->view('layouts/footer'); ?>
