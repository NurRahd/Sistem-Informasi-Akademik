<?php $this->load->view('layouts/header', ['title' => 'Jadwal']); ?>
<?php $role = $this->session->userdata('role'); ?>
<?php $this->load->view('layouts/sidebar', ['active' => ($role == 'admin') ? 'jadwal' : 'nilai']); ?>

<div class="content">
  <?php if ($role == 'admin'): ?>
    <h3 class="mb-4">Data Jadwal</h3>
    <a href="<?= site_url('jadwal/tambah') ?>" class="btn btn-primary mb-3">Tambah Jadwal</a>
  <?php else: ?>
    <h3 class="mb-4">Jadwal Mengajar Dosen</h3>
  <?php endif; ?>

  <div id="loading" class="text-center p-3">
    <p>Memuat data...</p>
  </div>

  <div id="error-message" class="alert alert-danger" style="display:none;"></div>

  <div id="empty-message" class="alert alert-warning" style="display:none;">Belum ada jadwal.</div>

  <div class="table-responsive" id="table-container" style="display:none;">
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>No</th>
          <th>Nama Kelas</th>
          <th>Kode MK</th>
          <th>Nama Mata Kuliah</th>
          <th>SKS</th>
          <th>Dosen</th>
          <th>Hari</th>
          <th>Jam</th>
          <th>Ruangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="jadwal-tbody">
      </tbody>
    </table>
  </div>
</div>

<script>
const API_URL = '<?= $api_url ?>';
const API_TOKEN = (function(){ try { return localStorage.getItem('api_token') || document.querySelector('meta[name="api-token"]')?.content || null; } catch(e){ return null; } })();
const ROLE = '<?= $role ?>';

document.addEventListener('DOMContentLoaded', function() {
    loadJadwal();
});

function loadJadwal() {
    const url = API_URL;
    const headers = {};
    if (API_TOKEN) headers['Authorization'] = 'Bearer ' + API_TOKEN;

    fetch(url, { headers })
        .then(response => response.json())
        .then(data => {
            document.getElementById('loading').style.display = 'none';
            
            if (data.status && data.data) {
                if (data.data.length === 0) {
                    document.getElementById('empty-message').style.display = 'block';
                } else {
                    renderTable(data.data);
                    document.getElementById('table-container').style.display = 'block';
                }
            } else {
                showError('Gagal mengambil data dari API: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            document.getElementById('loading').style.display = 'none';
            showError('Error: ' + error.message);
        });
}

function renderTable(jadwal) {
    const tbody = document.getElementById('jadwal-tbody');
    tbody.innerHTML = '';
    
    let no = 1;
    jadwal.forEach(j => {
        const row = document.createElement('tr');
        const jamMulai = j.jam_mulai ? new Date('1970-01-01T' + j.jam_mulai + 'Z').toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', hour12: false}) : '-';
        const jamSelesai = j.jam_selesai ? new Date('1970-01-01T' + j.jam_selesai + 'Z').toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', hour12: false}) : '-';
        
        let aksiHtml = '';
        if (ROLE === 'admin') {
          aksiHtml = `
            <a href="<?= site_url('jadwal/edit/') ?>${j.id}" class="btn btn-sm btn-warning">Edit</a>
            <button class="btn btn-sm btn-danger" onclick="confirmAndDelete('${j.id}')">Hapus</button>
          `;
        } else {
            aksiHtml = `<a href="<?= site_url('nilai/input/') ?>${j.id}" class="btn btn-sm btn-primary">Input Nilai</a>`;
        }
        
        row.innerHTML = `
            <td>${no++}</td>
            <td>${j.nama_kelas || '-'}</td>
            <td>${j.kode_mata_kuliah || '-'}</td>
            <td>${j.nama_mata_kuliah || '-'}</td>
            <td>${j.sks || '-'}</td>
            <td>${j.nama_dosen || '-'}</td>
            <td>${j.hari || '-'}</td>
            <td>${jamMulai} - ${jamSelesai}</td>
            <td>${j.nama_ruangan || '-'}</td>
            <td>${aksiHtml}</td>
        `;
        tbody.appendChild(row);
    });
}

function confirmAndDelete(id){
    if(!confirm('Hapus jadwal ini?')) return;
    const url = API_URL + '/delete/' + id;
    const headers = { 'Accept':'application/json' };
    if (API_TOKEN) headers['Authorization'] = 'Bearer ' + API_TOKEN;
      fetch(url, { method: 'DELETE', headers, credentials: 'same-origin', mode: 'same-origin' })
        .then(function(response){ response.clone().text().then(function(t){ console.log('API raw response (jadwal delete):', t); }); return response.json(); })
        .then(res=>{ if(res.status){ loadJadwal(); } else { alert('Gagal: '+(res.message||'Unknown')); } })
        .catch(e=>alert('Error: '+e.message));
}

function showError(message) {
    const errorDiv = document.getElementById('error-message');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}
</script>

<?php $this->load->view('layouts/footer'); ?>
