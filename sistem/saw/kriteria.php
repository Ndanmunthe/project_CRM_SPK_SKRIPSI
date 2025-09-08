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

          $query = "SELECT * FROM kriteria_saw";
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
                      <h2>Data Kriteria</h2>
                      <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                      <table id="data-tabel" class="table jambo_table table-striped table-bordered bulk_action">
                        <thead>
                          <tr>
                            <th width="15%">ID Kriteria</th>
                            <th>Nama Kriteria</th>
                            <th width="10%">Bobot</th>
                            <th width="10%">Tipe</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          while ($row = mysqli_fetch_array($result)) {
                            $id_kriteria    = $row['id_kriteria'];
                            $nama_kriteria  = $row['nama_kriteria'];
                            $bobot  = $row['bobot'];
                            $tipe  = $row['tipe'];
                          ?>

                            <tr>
                              <td><?php echo $id_kriteria ?></td>
                              <td><?php echo $nama_kriteria ?></td>
                              <td><?php echo $bobot ?></td>
                              <td><?php echo $tipe ?></td>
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