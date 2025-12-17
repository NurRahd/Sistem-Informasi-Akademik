<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Mata Kuliah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h2>Tambah Mata Kuliah</h2>

  <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

  <form id="mk-form" method="post" action="<?= site_url('mata_kuliah/tambah') ?>">
    <div class="form-group">
      <label>Kode Mata Kuliah</label>
      <input type="text" name="kode_mata_kuliah" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Nama Mata Kuliah</label>
      <input type="text" name="nama_mata_kuliah" class="form-control" required>
    </div>
    <div class="form-group">
      <label>SKS</label>
      <input type="number" name="sks" class="form-control" required>
    </div>
    <button class="btn btn-success">Simpan</button>
    <a href="<?= site_url('mata_kuliah') ?>" class="btn btn-secondary">Batal</a>
  </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('mk-form');
  const apiUrl = '<?= base_url("index.php/api/mata_kuliah/create") ?>';
  const token = (function(){ try{ return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();
  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    const fd = new FormData(form); const payload = {}; fd.forEach((v,k)=> payload[k]=v);
    fetch(apiUrl, { method:'POST', headers: {'Content-Type':'application/json','Accept':'application/json','Authorization': token?('Bearer '+token):''}, body: JSON.stringify(payload), credentials: 'same-origin', mode: 'same-origin' })
      .then(function(response){ response.clone().text().then(function(t){ console.log('API raw response (mata_kuliah create):', t); }); return response.json(); })
      .then(res=>{ if(res.status){ window.location='<?= site_url("mata_kuliah") ?>'; } else { alert('Gagal: '+(res.message||'Unknown')); } }).catch(e=>alert('Error: '+e.message));
  });
});
</script>
</body>
</html>
