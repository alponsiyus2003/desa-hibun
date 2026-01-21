<?php
$del = mysqli_query($conn,"DELETE FROM skk, skkm, sku, sk_domisili, sk_pengantar, sk_skck, sk_tanah WHERE no_surat=$_GET[no]");
if ($del) {
		echo " 
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: 'Data berhasil dihapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '?page=pengajuan';
                }
            });
        </script>";
}