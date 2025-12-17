<?php $this->load->view('layouts/header', ['title' => 'Hasil Studi (KHS)']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'hasil_studi']); ?>

<div class="content">
  <h3 class="mb-4">Hasil Studi (KHS)</h3>

  <?php if (empty($hasil)): ?>
    <div class="alert alert-warning">Belum ada hasil studi untuk semester ini.</div>
  <?php else: ?>
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>No</th>
          <th>Kode MK</th>
          <th>Nama Mata Kuliah</th>
          <th>SKS</th>
          <th>Nilai Angka</th>
          <th>Nilai Huruf</th>
          <th>Nilai Mutu</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1; 
        $total_sks = 0;
        $total_mutu = 0;
        foreach ($hasil as $row):
          $total_sks += $row->sks;
          $total_mutu += ($row->sks * $row->nilai_mutu);
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $row->kode_mata_kuliah ?></td>
          <td><?= $row->nama_mata_kuliah ?></td>
          <td><?= $row->sks ?></td>
          <td><?= $row->nilai_angka ?></td>
          <td><?= $row->nilai_huruf ?></td>
          <td><?= number_format($row->nilai_mutu, 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php $ipk = $total_sks ? ($total_mutu / $total_sks) : 0; ?>
    <div class="alert alert-info mt-3">
      <strong>Total SKS:</strong> <?= $total_sks ?> &nbsp;&nbsp;
      <strong>IPK:</strong> <?= number_format($ipk, 2) ?>
    </div>
  <?php endif; ?>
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
      console.info('Hasil Studi (via Rencana_studi API) status:', res.status);
      const hdrs = {};
      res.headers.forEach(function(v,k){ hdrs[k] = v; });
      console.info('Hasil Studi response headers:', hdrs);
      let body = null;
      try { body = await res.json(); } catch(e) { body = null; }
      console.info('Hasil Studi response body:', body);
      // NOTE: intentionally do not append JSON to the DOM — removed visible JSON display per request
    }).catch(function(err){
      console.error('Hasil Studi fetch error:', err);
    });
  } catch(e) { console.error(e); }
})();
</script>
