<?php $this->load->view('layouts/header', ['title' => 'Tambah Mahasiswa']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'mahasiswa']); ?>

<div class="content">
  <h3 class="mb-4">Tambah Mahasiswa</h3>

  <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

  <div class="card p-3">
    <form id="mahasiswa-form" method="post" action="<?= site_url('mahasiswa/tambah') ?>">
      <div class="form-group">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <button class="btn btn-success">Simpan</button>
      <a href="<?= site_url('mahasiswa') ?>" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('mahasiswa-form');
  const apiUrl = '<?= base_url("index.php/api/mahasiswa/create") ?>';
  const token = (function(){ try{ return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();

  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    const formData = new FormData(form);
    const payload = {};
    formData.forEach((v,k)=> payload[k]=v);

    fetch(apiUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': token ? ('Bearer ' + token) : ''
      },
      body: JSON.stringify(payload)
    }).then(r=>r.json()).then(function(res){
      if (res.status) {
        window.location = '<?= site_url("mahasiswa") ?>';
      } else {
        alert('Gagal: ' + (res.message || 'Unknown'));
      }
    }).catch(function(err){
      alert('Error: ' + err.message);
    });
  });
});
</script>

<?php $this->load->view('layouts/footer'); ?>
