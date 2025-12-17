<?php $this->load->view('layouts/header', ['title' => 'Rencana Studi (KRS)']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'rencana_studi']); ?>

<div class="content">
  <h3 class="mb-4">Rencana Studi Mahasiswa</h3>

  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php elseif ($this->session->flashdata('warning')): ?>
    <div class="alert alert-warning"><?= $this->session->flashdata('warning') ?></div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>No</th>
          <th>Kode MK</th>
          <th>Nama Mata Kuliah</th>
          <th>SKS</th>
          <th>Dosen</th>
          <th>Hari</th>
          <th>Jam</th>
          <th>Ruangan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach($jadwal as $j): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $j->kode_mata_kuliah ?></td>
            <td><?= $j->nama_mata_kuliah ?></td>
            <td><?= $j->sks ?></td>
            <td><?= $j->nama_dosen ?></td>
            <td><?= $j->hari ?></td>
            <td><?= date('H:i', strtotime($j->jam_mulai)) ?> - <?= date('H:i', strtotime($j->jam_selesai)) ?></td>
            <td><?= $j->nama_ruangan ?></td>
            <td>
              <?php if (in_array($j->id, $ambil_ids)): ?>
                <span class="badge badge-success">Sudah Diambil</span>
                <a href="<?= site_url('rencana_studi/batal/'.$j->id) ?>" class="btn btn-sm btn-danger ml-2" onclick="return confirm('Yakin ingin membatalkan mata kuliah ini?');">
                  Batal
                </a>
              <?php else: ?>
                <a href="<?= site_url('mahasiswa/ambil_krs/'.$j->id) ?>" class="btn btn-sm btn-primary">
                  Ambil
                </a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>

<script>
(function(){
  try {
    const meta = document.querySelector('meta[name="api-token"]');
    const token = meta ? meta.content : (localStorage.getItem('api_token') || null);
    const apiUrl = '<?= base_url("index.php/api/rencana_studi") ?>' + '?nim=<?= $this->session->userdata("kode_peran") ?>';

    fetch(apiUrl, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'Authorization': token ? ('Bearer ' + token) : ''
      }
    }).then(async function(res) {
      console.info('Rencana_studi API response status:', res.status);
      const hdrs = {};
      res.headers.forEach(function(v,k){ hdrs[k] = v; });
      console.info('Rencana_studi API response headers:', hdrs);
      let body = null;
      try { body = await res.json(); } catch(e) { body = null; }
      console.info('Rencana_studi API response body:', body);
      // NOTE: intentionally do not append JSON to the DOM — removed visible JSON display per request
    }).catch(function(err){
      console.error('Rencana_studi fetch error:', err);
    });
  } catch(e) { console.error(e); }
})();
</script>
