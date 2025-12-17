<?php $this->load->view('layouts/header', ['title' => 'Data Ruangan']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'ruangan']); ?>

<div class="content">
  <h3 class="mb-4">Data Ruangan</h3>

  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>

  <div class="card p-3">
    <a href="<?= site_url('ruangan/tambah') ?>" class="btn btn-primary mb-3">Tambah Ruangan</a>

    <div id="loading" class="text-center p-3">
      <p>Memuat data...</p>
    </div>

    <div id="error-message" class="alert alert-danger" style="display:none;"></div>

    <div class="table-responsive" id="table-container" style="display:none;">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr><th>ID</th><th>Nama Ruangan</th><th>Aksi</th></tr>
        </thead>
        <tbody id="ruangan-tbody">
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const API_URL = '<?= $api_url ?>';
const API_TOKEN = (function(){ try { return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();

document.addEventListener('DOMContentLoaded', function() {
    loadRuangan();
});

function loadRuangan() {
    const url = API_URL;
    const headers = {};
    if (API_TOKEN) headers['Authorization'] = 'Bearer ' + API_TOKEN;

    fetch(url, { headers })
        .then(response => response.json())
        .then(data => {
            document.getElementById('loading').style.display = 'none';
            
            if (data.status && data.data) {
                renderTable(data.data);
                document.getElementById('table-container').style.display = 'block';
            } else {
                showError('Gagal mengambil data dari API: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            document.getElementById('loading').style.display = 'none';
            showError('Error: ' + error.message);
        });
}

function renderTable(ruangan) {
    const tbody = document.getElementById('ruangan-tbody');
    tbody.innerHTML = '';
    
    if (ruangan.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center">Tidak ada data</td></tr>';
        return;
    }
    
    ruangan.forEach(r => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${r.id_ruangan}</td>
        <td>${r.nama_ruangan}</td>
        <td>
          <a href="<?= site_url('ruangan/edit/') ?>${r.id_ruangan}" class="btn btn-sm btn-warning">Edit</a>
          <button class="btn btn-sm btn-danger" onclick="confirmAndDelete('${r.id_ruangan}')">Hapus</button>
        </td>
      `;
      tbody.appendChild(row);
    });
  }

  function confirmAndDelete(id){
    if(!confirm('Hapus data ini?')) return;
    const url = API_URL + '/delete/' + id;
    const headers = { 'Accept':'application/json' };
    if (API_TOKEN) headers['Authorization'] = 'Bearer ' + API_TOKEN;
    fetch(url, { method: 'DELETE', headers, credentials: 'same-origin', mode: 'same-origin' })
      .then(function(response){ response.clone().text().then(function(t){ console.log('API raw response (ruangan delete):', t); }); return response.json(); })
      .then(res=>{ if(res.status){ loadRuangan(); } else { alert('Gagal: '+(res.message||'Unknown')); } })
      .catch(e=>alert('Error: '+e.message));
  }
}

function showError(message) {
    const errorDiv = document.getElementById('error-message');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}
</script>

<?php $this->load->view('layouts/footer'); ?>
