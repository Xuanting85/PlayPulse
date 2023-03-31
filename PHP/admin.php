<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/admin.css">
    <script defer src="js/crud_products.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <title>PlayPulse - Admin</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <?php
    if (!isset($_SESSION["loggedin"]) || !isset($_SESSION["user_type"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== "admin") {
        // user is not logged in or not logged in as admin, show warning message
        include "forbiddenAccess.php";
        exit();
    }
    ?>

    <main class="container-fluid">
        <div class="col-sm-12 text-center mt-5">
            <section id="product-table">
                <header>
                    <h2>Products Table</h2>
                </header>
                <div class="wrapper">
                    <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#modalCreateForm">+ Add Product</button>
                    <form class="form-inline my-5 my-lg-0">
                        <input class="form-control my-3" type="text" name="" id="find" placeholder="Search products here" 
                               onkeyup="search()" style="width: 250px;">
                    </form>
                </div>

                <!-- Modal to add product -->
                <div class="modal fade" id="modalCreateForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h4 class="modal-title w-100 font-weight-bold">Add Product</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <form action="create_product.php" method="post" enctype="multipart/form-data">
                                <div class="modal-body mx-3">
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pname">Product Name:</label>
                                            <input class="form-control" type="text" id="pname" name="pname" 
                                                   placeholder="Enter Product Name" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pdeveloper">Product Developer:</label>
                                            <input class="form-control" type="text" id="pdeveloper" name="pdeveloper" 
                                                   placeholder="Enter Developer Details" maxlength="45" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="price">Product Price (SGD):</label>
                                            <input class="form-control" type="text" pattern="^\$?\d+(\.\d{1,2})?$" id="price" name="price" 
                                                   placeholder="e.g., 19.00" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="video_url">Product Video (URL):</label>
                                            <input class="form-control" type="url" id="video_url" name="video_url" 
                                                   placeholder="Enter Video URL" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pdescription">Product Description:</label>
                                            <textarea class="form-control" type="text" id="pdescription" name="pdescription" 
                                                      placeholder="Enter Product Description" required></textarea>  
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="psummary">Product Summary:</label>
                                            <textarea class="form-control" type="text" id="psummary" name="psummary" 
                                                      placeholder="Enter Product Summary" required></textarea>  
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="pimage">Product Image:</label>
                                            <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="pimage" name="pimage" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="creation_dt">Product Creation Date:</label>
                                            <input class="form-control" type="datetime-local" id="creation_dt" name="creation_dt" required>
                                            <input type="hidden" name="creation_dt_now" value="<?php echo date('Y-m-d H:i:s'); ?>">
                                        </div>
                                    </div>
                                    <div id="submitBtn" class="row d-flex justify-content-center align-content-center">
                                        <button type="submit" class="btn btn-primary rounded-lg">Create Product</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!--###################################################################################################################################################################################################-->

                <!-- Modal to edit product -->
                <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h4 class="modal-title w-100 font-weight-bold">Edit Product</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <form action="update_product.php" method="post" enctype="multipart/form-data">
                                <div class="modal-body mx-3">
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateId">Product ID:</label>
                                            <input class="form-control" type="text hidden" id="updateId" name="updateId" readonly>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateName">Product Name:</label>
                                            <input class="form-control" type="text" id="updateName" name="updateName" maxlength="45" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateDev">Product Developer:</label>
                                            <input class="form-control" type="text" id="updateDev" name="updateDev" maxlength="45" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updatePrice">Product Price (SGD):</label>
                                            <input class="form-control" type="text" pattern="^\$?\d+(\.\d{1,2})?$" id="updatePrice" name="updatePrice" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateVid">Product Video (URL):</label>
                                            <input class="form-control" type="url" id="updateVid" name="updateVid" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateDesc">Product Description:</label>
                                            <textarea class="form-control" type="text" id="updateDesc" name="updateDesc" required></textarea>  
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateSumm">Product Summary:</label>
                                            <textarea class="form-control" type="text" id="updateSumm" name="updateSumm" required></textarea>  
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateImg">Product Image:</label>
                                            <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="updateImg" name="updateImg" required>
                                        </div>
                                    </div>
                                    <div class="md-form">
                                        <div class="form-group">
                                            <label for="updateDt">Product Creation Date:</label>
                                            <input class="form-control" type="datetime-local" id="updateDt" name="updateDt" required>
                                            <input type="hidden" name="creation_dt_now" value="<?php echo date('Y-m-d H:i:s'); ?>">
                                        </div>
                                    </div>
                                    <div id="submitBtn" class="row d-flex justify-content-center align-content-center">
                                        <button type="submit" name="updateData" class="btn btn-primary rounded-lg">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!--###################################################################################################################################################################################################-->

                <!-- Modal to delete product -->
                <div class="modal fade" id="modalDeleteForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h4 class="modal-title w-100 font-weight-bold">Delete Product</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <form action="delete_product.php" method="post">
                                <input type="hidden" name="deleteId" id="deleteId">
                                <div class="modal-body mx-3">                                   
                                    Are you sure you want to delete this product?
                                </div>
                                <div class="modal-footer">
                                    <div id="submitBtn" class="row d-flex justify-content-center align-content-center">
                                        <button type="submit" name="deleteData" class="btn btn-danger rounded-lg">Confirm</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> 

                <!--###################################################################################################################################################################################################-->

                <?php
                session_start();
                if (isset($_SESSION['success_msg'])) {
                    echo "<script>alert('" . $_SESSION['success_msg'] . "')</script>";
                    unset($_SESSION['success_msg']);
                }

                //DISPLAY ROW DATA AFTER PRODUCT CREATION
                // Initialize variables
                $errorMsg = "";
                $success = true;
                $page = isset($_GET['page']) ? $_GET['page'] : 1;
                $rowsPerPage = 4;

                // Create database connection
                $config = parse_ini_file('../../private/db-config.ini');
                $conn = new mysqli($config['servername'], $config['username'],
                        $config['password'], $config['dbname']);

                // Check connection
                if ($conn->connect_error) {
                    $errorMsg = "Connection failed: " . $conn->connect_error;
                    $success = false;
                } else {
                    // Calculate limit and offset
                    $limit = $rowsPerPage;
                    $offset = ($page - 1) * $rowsPerPage;

                    // Prepare the statement
                    $stmt = $conn->prepare("SELECT COUNT(*) FROM playpulse.products");
                    $stmt->execute();
                    $stmt->bind_result($totalRows);
                    $stmt->fetch();
                    $stmt->close();

                    $totalPages = ceil($totalRows / $rowsPerPage);

                    $stmt = $conn->prepare("SELECT * FROM playpulse.products LIMIT ?, ?");
                    $stmt->bind_param('ii', $offset, $limit);

                    // Execute the query
                    if (!$stmt->execute()) {
                        $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                        $success = false;
                    } else {
                        // Bind the result variables
                        $stmt->bind_result($pid, $pname, $pdeveloper, $price, $video_url, $pdescription, $psummary, $pimage, $creation_dt);

                        // Display the rows
                        echo '<div>';
                        echo '<table class="table table-hover" id="pdTable">';
                        echo '<thead>';
                        echo '<tr>';
                        echo '<th>Id</th>';
                        echo '<th>Name</th>';
                        echo '<th>Developer</th>';
                        echo '<th>Price (SGD)</th>';
                        echo '<th>Video (URL)</th>';
                        echo '<th>Description</th>';
                        echo '<th>Summary</th>';
                        echo '<th>Image</th>';
                        echo '<th>Creation Date</th>';
                        echo '<th>Action</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';

                        while ($stmt->fetch()) {
                            echo '<tr>';
                            echo '<td>' . $pid . '</td>';
                            echo '<td>' . $pname . '</td>';
                            echo '<td>' . $pdeveloper . '</td>';
                            echo '<td>' . $price . '</td>';
                            echo '<td>' . $video_url . '</td>';
                            echo '<td>' . $pdescription . '</td>';
                            echo '<td>' . $psummary . '</td>';
                            echo "<td><img src='" . $pimage . "' alt='" . $pname . "' height='100' width='100'></td>";
                            echo '<td>' . $creation_dt . '</td>';
                            echo "<td><button class='btn btn-primary btn-sm editBtn' data-id='{$row['id']}' data-toggle='modal' data-target='#modalEditForm'>Edit</button>"
                            . "<button class='btn btn-danger btn-sm delBtn' data-id='{$row['id']}' data-toggle='modal' data-target='#modalDeleteForm'>Delete</button></td>";
                            echo '</tr>';
                        }
                        echo '</tbody>';
                        echo '</table>';
                    }
                    $stmt->close();
                }
                if (!$success) {
                    echo "<h1>Error retrieving products</h1>";
                    echo "<p>" . $errorMsg . "</p>";
                }
                $conn->close();

                if ($totalPages > 1) {
                    echo '<nav aria-label="Page navigation">';
                    echo '<ul class="pagination">';

                    if ($page > 1) {
                        echo '<li class="page-item"><a class="page-link" href="?page=1">&laquo;</a></li>';
                        $prevPage = $page - 1;
                        echo '<li class="page-item"><a class="page-link" href="?page=' . $prevPage . '">&lt;</a></li>';
                    }

                    $startPage = max(1, $page - 5);
                    $endPage = min($totalPages, $page + 5);

                    for ($i = $startPage; $i <= $endPage; $i++) {
                        if ($i == $page) {
                            echo '<li class="page-item active"><a class="page-link" href="#">' . $i . '</a></li>';
                        } else {
                            echo '<li class="page-item"><a class="page-link" href="?page=' . $i . '">' . $i . '</a></li>';
                        }
                    }

                    if ($page < $totalPages) {
                        $nextPage = $page + 1;
                        echo '<li class="page-item"><a class="page-link" href="?page=' . $nextPage . '">&gt;</a></li>';
                        echo '<li class="page-item"><a class="page-link" href="?page=' . $totalPages . '">&raquo;</a></li>';
                    }

                    echo '</ul>';
                    echo '</nav>';
                }
                ?>
        </div>
    </section>
</div>
</main>

<?php include "footer.inc.php"; ?>
</body>