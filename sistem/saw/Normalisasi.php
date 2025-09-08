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
    </head>

    <body class="nav-md">
      <div class="container body">
        <div class="main_container">
          <?php
          include_once "../tools/sidebar.php";
          include_once "../tools/topbar.php";

          // Ambil semua data penilaian
          $query = "SELECT p.id_alternatif, p.id_kriteria, p.nilai, k.bobot, k.tipe 
    FROM penilaian_saw p 
    JOIN kriteria_saw k ON p.id_kriteria = k.id_kriteria";
          $result = mysqli_query($server, $query);

          // Inisialisasi variabel
          $max = [];
          $min = [];
          $nilai = [];
          $bobot = [];
          $tipe = [];

          while ($row = mysqli_fetch_assoc($result)) {
            $id_alternatif = $row['id_alternatif'];
            $id_kriteria = $row['id_kriteria'];
            $nilai[$id_alternatif][$id_kriteria] = $row['nilai'];
            $bobot[$id_kriteria] = $row['bobot'];
            $tipe[$id_kriteria] = $row['tipe'];

            // Pastikan nilai tidak NULL
            if (!isset($max[$id_kriteria]) || $row['nilai'] > $max[$id_kriteria]) {
              $max[$id_kriteria] = $row['nilai'];
            }
            if (!isset($min[$id_kriteria]) || $row['nilai'] < $min[$id_kriteria]) {
              $min[$id_kriteria] = $row['nilai'];
            }
          }

          // Hitung normalisasi
          $normalisasi = [];
          foreach ($nilai as $id_alternatif => $kriteria) {
            foreach ($kriteria as $id_kriteria => $nilai_awal) {
              if ($max[$id_kriteria] == 0) {
                $normalisasi[$id_alternatif][$id_kriteria] = 0;
              } elseif ($tipe[$id_kriteria] == 'benefit') {
                $normalisasi[$id_alternatif][$id_kriteria] = $nilai_awal / $max[$id_kriteria];
              } elseif ($nilai_awal == 0) {
                $normalisasi[$id_alternatif][$id_kriteria] = 0;
              } else {
                $normalisasi[$id_alternatif][$id_kriteria] = $min[$id_kriteria] / $nilai_awal;
              }
            }
          }
          ?>
          <div class="right_col" role="main">
            <div class="">
              <div class="clearfix"></div>

              <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="x_panel">

                    <div class="x_title">
                      <h2>Hasil Normalisasi</h2>
                      <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                      <table id="data-tabel" class="table jambo_table table-striped table-bordered bulk_action">
                        <thead>
                          <tr>
                          <tr>
                            <th>ID Alternatif</th>

                            <?php foreach ($bobot as $id_kriteria => $nilai_bobot) {
                              echo "<th>Kriteria " . htmlspecialchars($id_kriteria) . "</th>";
                            } ?>
                          </tr>
                        <tbody>
                          <?php foreach ($normalisasi as $id_alternatif => $kriteria) {
                            echo "<tr><td>" . htmlspecialchars($id_alternatif) . "</td>";
                            foreach ($kriteria as $id_kriteria => $nilai_norm) {
                              echo "<td>" . number_format($nilai_norm, 4) . "</td>";
                            }
                            "</tr>";
                          } ?>


                        </tbody>
                        </thead>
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