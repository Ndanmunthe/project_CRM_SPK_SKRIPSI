    <!-- Bootstrap -->
    <link href="../../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="../../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="../../vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- bootstrap-daterangepicker -->
    <link href="../../vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="../../build/css/custom.min.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="../../vendors/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <style>
      .kriteria-lama {
        background-color: #d9edf7 !important;
      }

      /* Biru muda */
      .kriteria-frekuensi {
        background-color: #fcf8e3 !important;
      }

      /* Kuning muda */
      .kriteria-total {
        background-color: #dff0d8 !important;
      }

      /* Hijau muda */
      .kriteria-jumlah {
        background-color: #f2dede !important;
      }

      /* Merah muda */
    </style>

    </head>

    <body class="nav-md">
      <div class="container body">
        <div class="main_container">
          <?php
          include_once "../tools/sidebar.php";
          include_once "../tools/topbar.php";

          mysqli_query($server, "DELETE FROM penilaian_saw");

          // 1. Memasukkan Lama Jadi Pelanggan (id_kriteria = 1)
          mysqli_query($server, "
    INSERT INTO penilaian_saw (id_alternatif, id_kriteria, nilai)
    SELECT 
        a.id_alternatif,
        1,
        TIMESTAMPDIFF(YEAR, m.tgl_daftar, CURDATE())
    FROM member m
    JOIN alternatif_saw a
    ON LPAD(CAST(SUBSTRING(m.id_member, 4) AS UNSIGNED), 8, '0') = LPAD(a.id_alternatif, 8, '0')
");

          // 2. Memasukkan Frekuensi Pembelian (id_kriteria = 2)
          mysqli_query($server, "
    INSERT INTO penilaian_saw (id_alternatif, id_kriteria, nilai)
    SELECT 
        a.id_alternatif,
        2,
        COUNT(o.id_order)
    FROM orders o
    JOIN alternatif_saw a
    ON LPAD(CAST(SUBSTRING(o.id_member, 4) AS UNSIGNED), 8, '0') = LPAD(a.id_alternatif, 8, '0')
    GROUP BY a.id_alternatif
");

          // 3. Memasukkan Total Pembelian (id_kriteria = 3)
          mysqli_query($server, "
    INSERT INTO penilaian_saw (id_alternatif, id_kriteria, nilai)
    SELECT 
        a.id_alternatif,
        3,
        SUM(o.total)
    FROM orders o
    JOIN alternatif_saw a
    ON LPAD(CAST(SUBSTRING(o.id_member, 4) AS UNSIGNED), 8, '0') = LPAD(a.id_alternatif, 8, '0')
    GROUP BY a.id_alternatif
");

          // 4. Memasukkan Jumlah Produk Dibeli (id_kriteria = 4)
          mysqli_query($server, "
    INSERT INTO penilaian_saw (id_alternatif, id_kriteria, nilai)
    SELECT 
        a.id_alternatif,
        4,
        SUM(oi.jumlah_order)
    FROM orders_items oi
    JOIN orders o ON oi.id_order = o.id_order
    JOIN alternatif_saw a
    ON LPAD(CAST(SUBSTRING(o.id_member, 4) AS UNSIGNED), 8, '0') = LPAD(a.id_alternatif, 8, '0')
    GROUP BY a.id_alternatif
");

          // Query untuk menampilkan data penilaian
          $query = "SELECT p.id_penilaian, a.nama_alternatif, k.nama_kriteria, p.nilai 
          FROM penilaian_saw p
          JOIN alternatif_saw a ON p.id_alternatif = a.id_alternatif
          JOIN kriteria_saw k ON p.id_kriteria = k.id_kriteria";
          $result = mysqli_query($server, $query);


          ?>
          <!-- page content -->
          <div class="right_col" role="main">
            <div class="">
              <div class="clearfix"></div>

              <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="x_panel">
                    <div class="x_title">
                      <h2>Data Penilaian</h2>
                      <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                      <table id="data-tabel" class="table jambo_table table-striped table-bordered bulk_action">
                        <thead>
                          <tr>
                            <th width="15%">ID Penilaian</th>
                            <th>Nama Member</th>
                            <th>Nama Kriteria</th>
                            <th width="10%">Nilai</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          while ($row = mysqli_fetch_array($result)) {
                            $id_penilaian = $row['id_penilaian'];
                            $nama = $row['nama_alternatif'];
                            $nama_kriteria = $row['nama_kriteria'];
                            $nilai = $row['nilai'];

                            // Tentukan class warna berdasarkan kriteria
                            $class_kriteria = '';
                            if ($nama_kriteria == 'Lama Jadi Pelanggan') {
                              $class_kriteria = 'kriteria-lama';
                            } elseif ($nama_kriteria == 'Frekuensi Pembelian') {
                              $class_kriteria = 'kriteria-frekuensi';
                            } elseif ($nama_kriteria == 'Total Pembelian') {
                              $class_kriteria = 'kriteria-total';
                            } elseif ($nama_kriteria == 'Jumlah Produk Dibeli') {
                              $class_kriteria = 'kriteria-jumlah';
                            }
                          ?>
                            <tr class="<?php echo $class_kriteria; ?>">
                              <td><?php echo $id_penilaian; ?></td>
                              <td><?php echo $nama; ?></td>
                              <td><?php echo $nama_kriteria; ?></td>
                              <td><?php echo $nilai; ?></td>
                            </tr>
                          <?php } ?>
                        </tbody>

                      </table>
                    </div>

                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
        <!-- /page content -->

        <!-- footer content -->
        <?php include "../../lib/footer.php"; ?>
        <!-- /footer content -->
      </div>
      </div>

      <!-- jQuery -->
      <script src="../../vendors/jquery/dist/jquery.min.js"></script>
      <!-- Bootstrap -->
      <script src="../../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
      <!-- FastClick -->
      <script src="../../vendors/fastclick/lib/fastclick.js"></script>
      <!-- NProgress -->
      <script src="../../vendors/nprogress/nprogress.js"></script>
      <!-- morris.js -->
      <script src="../../vendors/raphael/raphael.min.js"></script>
      <script src="../../vendors/morris.js/morris.min.js"></script>
      <!-- bootstrap-progressbar -->
      <script src="../../vendors/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>

      <!-- Custom Theme Scripts -->
      <script src="../../build/js/custom.min.js"></script>

      <!-- DATA TABES SCRIPT -->
      <script src="../../vendors/datatables/jquery.dataTables.js" type="text/javascript"></script>
      <script src="../../vendors/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
      <script type="text/javascript">
        $(function() {
          $('#data-tabel').dataTable({
            "bPaginate": true,
            "bLengthChange": true,
            "bFilter": true,
            "bSort": false,
            "bInfo": false,
            "bAutoWidth": true
          });
        });
      </script>

    </body>

    </html>