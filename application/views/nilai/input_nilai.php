<?php $this->load->view('layouts/header', ['title' => 'Input Nilai Mahasiswa']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'nilai']); ?>

<div class="content">
  <h3 class="mb-4">Input Nilai Mahasiswa</h3>
  <p class="text-muted mb-3">Isi nilai angka, sistem akan otomatis menghitung nilai huruf dan mutu.</p>

  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>

  <form method="post" action="<?= site_url('nilai/simpan_nilai/'.$id_jadwal) ?>">
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>No</th>
          <th>NIM</th>
          <th>Nama Mahasiswa</th>
          <th>Nilai Angka</th>
          <th>Nilai Huruf</th>
          <th>Nilai Mutu</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach($mahasiswa as $m): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $m->nim ?></td>
            <td><?= $m->nama ?></td>
            <td>
              <input type="number" name="nilai[<?= $m->id_rencana_studi ?>][angka]" 
                     class="form-control nilai-angka" 
                     min="0" max="100" step="0.01"
                     value="<?= $m->nilai_angka ?>"
                     data-target-huruf="huruf-<?= $m->id_rencana_studi ?>"
                     data-target-mutu="mutu-<?= $m->id_rencana_studi ?>">
            </td>
            <td>
              <input type="text" name="nilai[<?= $m->id_rencana_studi ?>][huruf]" 
                     id="huruf-<?= $m->id_rencana_studi ?>" 
                     class="form-control nilai-huruf" 
                     value="<?= $m->nilai_huruf ?>" readonly>
            </td>
            <td>
              <input type="text" name="nilai[<?= $m->id_rencana_studi ?>][mutu]" 
                     id="mutu-<?= $m->id_rencana_studi ?>" 
                     class="form-control nilai-mutu" 
                     value="<?= $m->nilai_mutu ?>" readonly>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <button type="submit" class="btn btn-primary mt-3">Simpan Nilai</button>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const inputs = document.querySelectorAll('.nilai-angka');

  inputs.forEach(input => {
    input.addEventListener('input', function() {
      const angka = parseFloat(this.value);
      const hurufTarget = document.getElementById(this.dataset.targetHuruf);
      const mutuTarget = document.getElementById(this.dataset.targetMutu);

      let huruf = '';
      let mutu = 0;

      if (isNaN(angka)) {
        hurufTarget.value = '';
        mutuTarget.value = '';
        return;
      }

      if (angka >= 85) { huruf = 'A'; mutu = 4.00; }
      else if (angka >= 70) { huruf = 'B'; mutu = 3.00; }
      else if (angka >= 55) { huruf = 'C'; mutu = 2.00; }
      else if (angka >= 40) { huruf = 'D'; mutu = 1.00; }
      else { huruf = 'E'; mutu = 0.00; }

      hurufTarget.value = huruf;
      mutuTarget.value = mutu.toFixed(2);
    });
  });
});
</script>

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

<?php $this->load->view('layouts/footer'); ?>
