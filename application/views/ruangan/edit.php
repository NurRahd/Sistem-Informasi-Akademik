<?php $this->load->view('layouts/header', ['title' => 'Edit Ruangan']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'ruangan']); ?>

<div class="content">
  <h3 class="mb-4">Edit Ruangan</h3>

  <?php echo validation_errors('<div class="alert alert-danger">','</div>'); ?>

  <div class="card p-3">
    <form id="ruangan-form" method="post" action="<?= site_url('ruangan/edit/'.$ruangan->id_ruangan) ?>">
      <div class="form-group">
        <label>Nama Ruangan</label>
        <input type="text" name="nama_ruangan" class="form-control" value="<?= $ruangan->nama_ruangan ?>" required>
      </div>
      <button class="btn btn-success">Update</button>
      <a href="<?= site_url('ruangan') ?>" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('ruangan-form');
  const apiUrl = '<?= base_url("index.php/api/ruangan/update/".$ruangan->id_ruangan) ?>';
  const token = (function(){ try{ return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();
  form.addEventListener('submit', function(ev){
    ev.preventDefault();
    const fd = new FormData(form); const payload = {}; fd.forEach((v,k)=> payload[k]=v);
    fetch(apiUrl, { method:'PUT', headers: {'Content-Type':'application/json','Accept':'application/json','Authorization': token?('Bearer '+token):''}, body: JSON.stringify(payload), credentials: 'same-origin', mode: 'same-origin' })
      .then(function(response){ response.clone().text().then(function(t){ console.log('API raw response (ruangan update):', t); }); return response.json(); })
      .then(res=>{ if(res.status){ window.location='<?= site_url("ruangan") ?>'; } else { alert('Gagal: '+(res.message||'Unknown')); } }).catch(e=>alert('Error: '+e.message));
  });
});
</script>

<?php $this->load->view('layouts/footer'); ?>
