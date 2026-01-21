<style>
  .card {
    min-height: 200px;
    width: 80%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
  }

  .card:hover {
    transform: scale(1.05);
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
  }

  .card.clicked {
    transform: scale(1.1);
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.3);
  }

  .card-body {
    padding: 20px;
  }

  .card i {
    font-size: 3em;
  }
</style>


<div class="page-inner">
  <div class="page-header">
    <h4 class="page-title"><i class="fas fa-print mr-2"></i> Galeri Surat Keluar (PDF, Word, Image Files)</h4>
  </div>
</div>

<div class="page-inner">
  <div class="row">
    <?php
    $conn = mysqli_connect("localhost", "root", "", "desa_hibun");

    $suratm = mysqli_query($conn, "SELECT * FROM suratkeluar");

    foreach ($suratm as $g) {
      $file_extension = strtolower(pathinfo($g['file'], PATHINFO_EXTENSION));
      $file_name = urlencode($g['file']);
      
      if (in_array($file_extension, ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'])) {
    ?>
        <div class="col-md-2">
          <div class="card">
            <div class="card-body text-center">
              <a href="http://localhost/arsip-desa/kepala/modul/laporansk/view_file.php?file=<?= $file_name; ?>" target="_blank">
                <?php if ($file_extension === 'pdf') { ?>
                  <i class="fas fa-file-pdf fa-3x" style="color: #e74c3c;"></i> <!-- PDF Icon -->
                <?php } elseif (in_array($file_extension, ['doc', 'docx'])) { ?>
                  <i class="fas fa-file-word fa-3x" style="color: #3498db;"></i> <!-- Word Icon -->
                <?php } elseif (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) { ?>
                  <i class="fas fa-file-image fa-3x" style="color: #2ecc71;"></i> <!-- Image Icon -->
                <?php } ?>
                <br>
                <?= htmlspecialchars($g['file']); ?> <!-- Nama file -->
              </a>
            </div>
          </div>
        </div>
    <?php
      }
    }
    ?>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var cards = document.querySelectorAll('.card');

    cards.forEach(function(card) {
      card.addEventListener('click', function() {
        cards.forEach(function(c) { c.classList.remove('clicked'); });
        this.classList.add('clicked');
      });
    });
  });
</script>

