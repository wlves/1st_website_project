<?php
require_once "include/connect.php";
$conn = db_connect();

if (isset($_GET["id"])) {
    $myeditid = $_GET["id"];
} elseif (isset($_POST["id"])) {
    $myeditid = $_POST["id"];
} else {
    echo "<html><meta http-equiv='Refresh' content='0;url=houses.php' /><body>loading</body></html>";
    exit;
}

if (isset($_POST["SubmitAdd"]) && $_POST["SubmitAdd"] === "ok") {

    // Sanitize user inputs
    $data1 = trim($_POST["data1"]);
    $data2 = trim($_POST["data2"]);
    $data3 = trim($_POST["data3"]);
    $data4 = trim($_POST["data4"]);

    $CheckImage = '';
    if (!empty($_FILES['data5']['tmp_name'])) {
        $check = getimagesize($_FILES["data5"]["tmp_name"]);
        if ($check !== false) {
            $CheckImage = AddFile($_FILES['data5']['tmp_name'], $_FILES['data5']['name'], "uploadimg/");
        } else {
            die("Uploaded file is not a valid image.");
        }
    }

    // If there is an id, we update, otherwise we insert
    if ($myeditid) {
        // Update existing record
        $stmt = $conn->prepare("UPDATE houses SET house = ?, colours = ?, founder = ?, element = ?, picture_1 = ? WHERE houses_id = ?");
        $stmt->bind_param("sssssi", $data1, $data2, $data3, $data4, $CheckImage, $myeditid);
    } else {
        // Insert new record
        $stmt = $conn->prepare("INSERT INTO houses (house, colours, founder, element, picture_1) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $data1, $data2, $data3, $data4, $CheckImage);
    }

    if ($stmt->execute()) {
        header("Location: houses.php");
        exit();
    } else {
        echo "Error, please contact admin.";
    }
}

function AddFile($TempName, $Name, $pathdata){
    $datatime = str_replace([" ", "."], "", microtime());
    $extension = pathinfo($Name, PATHINFO_EXTENSION);
    $newfile = $datatime . '.' . $extension;
    $path = $pathdata . $newfile;

    if (!is_dir($pathdata)) {
        mkdir($pathdata, 0777, true);
    }

    if (move_uploaded_file($TempName, $path)) {
        chmod($path, 0777);
        return $newfile;
    } else {
        die("Error uploading file.");
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Tables</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

<script type="text/javascript">

    function houseaddinfo(){
        var objA = document.forms['addhouse'];

            if(objA.data1.value==null|| objA.data1.value==""){

            alert('Please insert information');
            objA.data1.focus();
            return false;
            }
            if(objA.data2.value==null|| objA.data2.value==""){

            alert('Please insert information');
            objA.data2.focus();
            return false; 
            }
            if(objA.data3.value==null|| objA.data3.value==""){

            alert('Please insert information');
            objA.data3.focus();
            return false;
            }
            if(objA.data4.value==null|| objA.data4.value==""){

            alert('Please insert information');
            objA.data4.focus();
            return false;
            }
            if(objA.data5.value==null|| objA.data5.value==""){

            alert('Please insert information');
            objA.data5.focus();
            return false;
            }

            objA.SubmitAdd.value = "ok";
            objA.submit();
}
   
</script>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">HarryPotter <sup></sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <?php include "menu.php"; ?>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <form class="form-inline">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                    </form>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Nattakit Phaisanwatchalakoson</span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Houses -> Add information</h1>
                    <p class="mb-4">Houses at Hogwarts were both the living and learning communities for its students. Each year's group of students in the same House shared the same dormitory and many classes. The houses competed throughout the school year, by earning and losing points for behaviour. The House with the most points won the House Cup. Each House also had its own Quidditch team that competed for the Inter-House Quidditch Cup.
                    <br><font color="red"> For more information about houses, please visit the <a target="_blank"
                            href="https://harrypotter.fandom.com/wiki/Hogwarts_Houses">HarryPotterFandomWiki</font></a>.</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><a href="houses.php">Houses</a></h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <?php
                                    $sql = "SELECT * FROM houses WHERE houses_id = '".$myeditid."'";
									$query = mysqli_query($conn,$sql);
									$row = mysqli_fetch_object($query);
                                ?>
                                <form action="?" method="POST" id="addhouse" name="addhouse" enctype="multipart/form-data">
                                <table width="100%" cellspacing="0">
                                        <tr>
                                            <td>Houses</td>
                                            <td><input type="text" id="data1" name="data1" value="<?php echo $row->house; ?>"></td>
                                        </tr>
										<tr>
                                            <td>Colours</td>
                                            <td><input type="text" id="data2" name="data2" value="<?php echo $row->colours; ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>The founder</td>
                                            <td><input type="text" id="data3" name="data3" value="<?php echo $row->founder; ?>"></td>
                                        </tr>
										<tr>
                                            <td>Element</td>
                                            <td><input type="text" id="data4" name="data4" value="<?php echo $row->element; ?>"></td>
                                        </tr>
                                        <tr>
                                            <td>Picture</td>
                                            <td>
                                                    <?php
                                                        if (strlen($row->picture_1) >= 3) {
                                                            echo '<img src="uploadimg/' . $row->picture_1 . '" width="100">';
                                                        } else {
                                                            echo '<img src="uploadimg/default.jpg" width="100">'; // Default image
                                                        }
                                                    ?>
                                                <input type="file" id="data5" name="data5" value=""></td>
                                        </tr>
										<tr>
                                            <td></td>
                                            <td>
                                                <input type="hidden" id="id" name="id" value="<?php echo $row->houses_id; ?>"></td>
                                                <input type="hidden" id="SubmitAdd" name="SubmitAdd" value="">
                                                <input type="button" id="submitbtn" name="submitbtn" value="Save Data" onclick="houseaddinfo()"></td>
                                        </tr>
                                </table> 
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

</body>

</html>