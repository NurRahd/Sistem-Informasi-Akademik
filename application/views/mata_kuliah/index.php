<?php $this->load->view('layouts/header', ['title' => 'Data Mata Kuliah']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'mata_kuliah']); ?>

<div class="content">
  <h3 class="mb-4">Data Mata Kuliah</h3>

  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>

  <div class="card p-3">
    <a href="<?= site_url('mata_kuliah/tambah') ?>" class="btn btn-primary mb-3">Tambah Mata Kuliah</a>

    <div id="loading" class="text-center p-3">
      <p>Memuat data...</p>
    </div>

    <div id="error-message" class="alert alert-danger" style="display:none;"></div>

    <div class="table-responsive" id="table-container" style="display:none;">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Aksi</th></tr>
        </thead>
        <tbody id="mata-kuliah-tbody">
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const API_URL = '<?= $api_url ?>';
const API_TOKEN = (function(){ try { return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();

document.addEventListener('DOMContentLoaded', function() {
    loadMataKuliah();
});

function loadMataKuliah() {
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

function renderTable(mataKuliah) {
    const tbody = document.getElementById('mata-kuliah-tbody');
    tbody.innerHTML = '';
    
    if (mataKuliah.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center">Tidak ada data</td></tr>';
        return;
    }
    
    mataKuliah.forEach(mk => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${mk.kode_mata_kuliah}</td>
        <td>${mk.nama_mata_kuliah}</td>
        <td>${mk.sks}</td>
        <td>
          <a href="<?= site_url('mata_kuliah/edit/') ?>${mk.id_mata_kuliah}" class="btn btn-sm btn-warning">Edit</a>
          <button class="btn btn-sm btn-danger" onclick="confirmAndDelete('${mk.id_mata_kuliah}')">Hapus</button>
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
      .then(function(response){ response.clone().text().then(function(t){ console.log('API raw response (mata_kuliah delete):', t); }); return response.json(); })
      .then(res=>{ if(res.status){ loadMataKuliah(); } else { alert('Gagal: '+(res.message||'Unknown')); } })
      .catch(e=>alert('Error: '+e.message));
}

function showError(message) {
    const errorDiv = document.getElementById('error-message');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}
</script>

<?php $this->load->view('layouts/footer'); ?>
