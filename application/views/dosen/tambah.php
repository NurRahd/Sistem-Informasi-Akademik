<?php $this->load->view('layouts/header', ['title' => 'Tambah Dosen']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'dosen']); ?>

<div class="content">
  <h3 class="mb-4">Tambah Dosen</h3>

  <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

    <div class="card p-3">
    <form id="dosen-form" method="post" action="<?= site_url('dosen/tambah') ?>">
      <div class="form-group">
        <label>NIDN</label>
        <input type="text" name="nidn" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <button class="btn btn-success">Simpan</button>
      <a href="<?= site_url('dosen') ?>" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('dosen-form');
  const apiUrl = '<?= base_url("index.php/api/dosen/create") ?>';
  const token = (function(){ try{ return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();

  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    const fd = new FormData(form); const payload = {}; fd.forEach((v,k)=> payload[k]=v);
    fetch(apiUrl, {
      method: 'POST',
      headers: { 'Content-Type':'application/json','Accept':'application/json','Authorization': token?('Bearer '+token):'' },
      body: JSON.stringify(payload),
      credentials: 'same-origin',
      mode: 'same-origin'
    }).then(function(response){
      response.clone().text().then(function(t){ console.log('API raw response (dosen create):', t); });
      return response.json();
    }).then(function(res){ if(res.status){ window.location='<?= site_url("dosen") ?>'; } else { alert('Gagal: '+(res.message||'Unknown')); } }).catch(e=>alert('Error: '+e.message));
  });
});
</script>

<?php $this->load->view('layouts/footer'); ?>
