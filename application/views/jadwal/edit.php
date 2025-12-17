<?php $this->load->view('layouts/header', ['title' => 'Edit Jadwal']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'jadwal']); ?>

<div class="content">
  <h3 class="mb-4">Edit Jadwal Kuliah</h3>

  <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

  <div class="card p-3">
    <form id="jadwal-form" method="post" action="<?= site_url('jadwal/edit/'.$jadwal->id) ?>">
      <div class="form-group">
        <label>Nama Kelas</label>
        <input type="text" name="nama_kelas" class="form-control" value="<?= $jadwal->nama_kelas ?>" required>
      </div>
      <div class="form-group">
        <label>Mata Kuliah</label>
        <select name="id_mata_kuliah" class="form-control" required>
          <?php foreach($mata_kuliah as $mk): ?>
            <option value="<?= $mk->id_mata_kuliah ?>" <?= $mk->id_mata_kuliah == $jadwal->id_mata_kuliah ? 'selected' : '' ?> >
              <?= isset($mk->kode_mata_kuliah) ? $mk->kode_mata_kuliah . ' - ' : '' ?><?= $mk->nama_mata_kuliah ?> <?= isset($mk->sks) ? '(' . $mk->sks . ' SKS)' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Dosen</label>
        <select name="nidn" class="form-control" required>
          <?php foreach($dosen as $d): ?>
            <option value="<?= $d->nidn ?>" <?= $d->nidn == $jadwal->nidn ? 'selected' : '' ?>>
              <?= $d->nama ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Ruangan</label>
        <select name="id_ruangan" class="form-control" required>
          <?php foreach($ruangan as $r): ?>
            <option value="<?= $r->id_ruangan ?>" <?= $r->id_ruangan == $jadwal->id_ruangan ? 'selected' : '' ?>>
              <?= $r->nama_ruangan ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <div class="form-group col-md-4">
          <label>Hari</label>
          <input type="text" name="hari" class="form-control" value="<?= $jadwal->hari ?>" required>
        </div>
        <div class="form-group col-md-4">
          <label>Jam Mulai</label>
          <input type="time" name="jam_mulai" class="form-control" value="<?= isset($jadwal->jam_mulai) ? $jadwal->jam_mulai : '' ?>" required>
        </div>
        <div class="form-group col-md-4">
          <label>Jam Selesai</label>
          <input type="time" name="jam_selesai" class="form-control" value="<?= isset($jadwal->jam_selesai) ? $jadwal->jam_selesai : '' ?>" required>
        </div>
      </div>
      <button class="btn btn-success">Update</button>
      <a href="<?= site_url('jadwal') ?>" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('jadwal-form');
  const apiUrl = '<?= base_url("index.php/api/jadwal/update/".$jadwal->id) ?>';
  const token = (function(){ try{ return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();
  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    const fd = new FormData(form); const payload = {}; fd.forEach((v,k)=> payload[k]=v);
    fetch(apiUrl, { method:'PUT', headers: {'Content-Type':'application/json','Accept':'application/json','Authorization': token?('Bearer '+token):''}, body: JSON.stringify(payload), credentials: 'same-origin', mode: 'same-origin' })
      .then(function(response){ response.clone().text().then(function(t){ console.log('API raw response (jadwal update):', t); }); return response.json(); })
      .then(res=>{ if(res.status){ window.location='<?= site_url("jadwal") ?>'; } else { alert('Gagal: '+(res.message||'Unknown')); } }).catch(e=>alert('Error: '+e.message));
  });
});
</script>

<?php $this->load->view('layouts/footer'); ?>
