<?php $this->load->view('layouts/header', ['title' => 'Data Mahasiswa']); ?>
<?php $this->load->view('layouts/sidebar', ['active' => 'mahasiswa']); ?>

<div class="content">
  <h3 class="mb-4">Data Mahasiswa</h3>

  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>

  <div class="card p-3">
    <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-primary mb-3">Tambah Mahasiswa</a>

    <div id="loading" class="text-center p-3">
      <p>Memuat data...</p>
    </div>

    <div id="error-message" class="alert alert-danger" style="display:none;"></div>

    <div class="table-responsive" id="table-container" style="display:none;">
      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr><th>NIM</th><th>Nama</th><th>Aksi</th></tr>
        </thead>
        <tbody id="mahasiswa-tbody">
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
const API_URL = '<?= $api_url ?>';

// ambil token dari localStorage atau meta tag (dimasukkan saat login)
const API_TOKEN = (function(){
  try { return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; }
})();

// Load data via API saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadMahasiswa();
});

function loadMahasiswa() {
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

function renderTable(mahasiswa) {
    const tbody = document.getElementById('mahasiswa-tbody');
    tbody.innerHTML = '';
    
    if (mahasiswa.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center">Tidak ada data</td></tr>';
        return;
    }
    
    mahasiswa.forEach(m => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${m.nim}</td>
            <td>${m.nama}</td>
            <td>
        <a href="<?= site_url('mahasiswa/edit/') ?>${m.nim}" class="btn btn-sm btn-warning">Edit</a>
        <button class="btn btn-sm btn-danger" data-nim="${m.nim}" onclick="confirmAndDelete(this)">Hapus</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function confirmAndDelete(btn) {
  const nim = btn.getAttribute('data-nim');
  if (!confirm('Hapus data ini?')) return;
  const apiUrl = '<?= base_url("index.php/api/mahasiswa/delete/") ?>' + nim;
  const token = (function(){ try{ return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();

  fetch(apiUrl, {
    method: 'DELETE',
    headers: {
      'Accept': 'application/json',
      'Authorization': token ? ('Bearer ' + token) : ''
    }
  }).then(r=>r.json()).then(function(res){
    if (res.status) {
      loadMahasiswa();
    } else {
      alert('Gagal menghapus: ' + (res.message || 'Unknown'));
    }
  }).catch(function(err){ alert('Error: ' + err.message); });
}

function showError(message) {
    const errorDiv = document.getElementById('error-message');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}
</script>

<?php $this->load->view('layouts/footer'); ?>
