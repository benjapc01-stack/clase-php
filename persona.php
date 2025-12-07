<?php
include 'conexion/conexion.php';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Personas</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="../assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["../assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="../assets/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">
      <?php include 'include/sidebar.php' ?>

      <div class="main-panel">
       <?php include 'include/header.php' ?>

        <div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h3 class="fw-bold mb-3">Personas</h3>
              <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                  <a href="#">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Tables</a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href="#">Datatables</a>
                </li>
              </ul>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <h4 class="card-title">Datatable personas</h4>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table
                        id="multi-filter-select"
                        class="display table table-striped table-hover"
                      >
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>Dirección</th>
                            <th>usuarios</th>
                            <th>telefono</th>
                            <th>dni</th>
                            <th>estado</th>
                            <th>accion</th>
                          </tr>
                        </thead>
                        <tfoot>
                          <tr>
                            <th>ID</th>
                            <th>Dirección</th>
                            <th>usuarios</th>
                            <th>telefono</th>
                            <th>dni</th>
                            <th>estado</th>
                            <th>accion</th>
                          </tr>
                        </tfoot>
                        <tbody>
                          <?php
                            $sql="select id, direccion_id, usuarios_id, telefono_id, dni, estado from persona where estado = 1";
                            $stmt =  $conn->prepare($sql);
                            $stmt->execute();

                            $personas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach($personas as $persona){
                              echo "<tr>";
                                echo "<td>{$persona['id']}</td>";
                                echo "<td>{$persona['direccion_id']}</td>";
                                echo "<td>{$persona['usuarios_id']}</td>";
                                echo "<td>{$persona['telefono_id']}</td>";
                                echo "<td>{$persona['dni']}</td>";
                                echo "<td>{$persona['estado']}</td>";
                                echo "<td>";
                                echo "<a href='#' data-id='".$persona['id']."' class='btn btn-sm btn-danger btn-delete'><i class='icon-trash'></i> </a>";
                                echo "</td>";
                              echo "</tr>";
                            }
                          ?> 
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>    
              </div>
            </div>
          </div>
        </div>

        <?php include 'include/footer.php' ?>

      </div>

        <?php include 'include/configuraciones.php' ?>
    </div>
    <!--   Core JS Files   -->
    <script src="../assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="../assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <!-- Datatables -->
    <script src="../assets/js/plugin/datatables/datatables.min.js"></script>
    <!-- Kaiadmin JS -->
    <script src="../assets/js/kaiadmin.min.js"></script>
    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="../assets/js/setting-demo2.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
      $(document).ready(function () {
        $("#multi-filter-select").DataTable({
          pageLength: 5,
          initComplete: function () {
            this.api()
              .columns()
              .every(function () {
                var column = this;
                var select = $(
                  '<select class="form-select"><option value=""></option></select>'
                )
                  .appendTo($(column.footer()).empty())
                  .on("change", function () {
                    var val = $.fn.dataTable.util.escapeRegex($(this).val());

                    column
                      .search(val ? "^" + val + "$" : "", true, false)
                      .draw();
                  });

                column
                  .data()
                  .unique()
                  .sort()
                  .each(function (d, j) {
                    select.append(
                      '<option value="' + d + '">' + d + "</option>"
                    );
                  });
              });
          },
        });
        
        $(document).on('click','.btn-delete',function(e){
        e.preventDefault();
        var id=  $(this).data('id');      
         Swal.fire({
          title: '¿Estás seguro?',
          text: "Se eliminara a este registro permanentemente.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#999',
          confirmButtonText: 'Sí, eliminar',
          cancelButtonText: 'Cancelar'
        }).then((result)=>{
          if(result.isConfirmed){ 
            $.ajax({
              url: 'acciones/persona/eliminar.php',
              type: 'POST', //POST, PUT, DELETED, PATCH, GET
              dataType: 'json',
              data: {
                id: id
              },
              success: function(response) {
                if (response.status === 'success') {
                  Swal.fire({
                    icon: 'success',
                    title: 'Eliminado',
                    text: response.message,
                    confirmButtonColor: '#3085d6'
                  }).then(() => {
                    location.reload();
                  });
                } else {
                  Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message,
                    confirmButtonColor: '#d33'
                  });
                }
              },
              error: function() {
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'Ocurrió un error al eliminar.',
                  confirmButtonColor: '#d33'
                });
              },
            });
          }
        });
      });     }
    );
    </script>
  </body>
</html>
