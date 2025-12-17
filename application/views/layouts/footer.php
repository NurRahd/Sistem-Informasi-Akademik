<footer>
  <small>&copy; <?= date('Y') ?> Sistem Akademik Kuliah — Praktikum Pemrograman Web</small>
</footer>
</div> <!-- /wrapper -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Jika ada meta api-token, tampilkan di console agar bisa dilihat di F12
  (function(){
    var m = document.querySelector('meta[name="api-token"]');
    if (m && m.content) {
      console.info('API Token (store this for Postman tests):', m.content);
      // juga simpan ke localStorage agar mudah dipakai di Postman/JS
      try { localStorage.setItem('api_token', m.content); } catch(e){}
    }
  })();
</script>
</body>
</html>
