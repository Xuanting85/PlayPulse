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

    <main class="container-fluid">
        <div class="col-sm-12 text-center mt-5">
            <section id="product-table">
                <header>
                    <h2>Products Table</h2>
                </header>
                <div class="wrapper">
                    <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#modalCreateForm">+ Add Product</button>
                    <form class="form-inline my-2 my-lg-0">
                        <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
                        <button class="btn btn-outline-primary my-2 my-sm-0" type="submit">Search</button>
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
                ?>
                <div>
                    <table class="table table-hover" id='pdTable'>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Developer</th>
                                <th>Price (SGD)</th>
                                <th>Video (URL)</th>
                                <th>Description</th>
                                <th>Summary</th>
                                <th>Image</th>
                                <th>Creation Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <!-- DISPLAY ROW DATA AFTER PRODUCT CREATION -->
                        <?php
                        // Initialize variables
                        $errorMsg = "";
                        $success = true;

                        // Create database connection
                        $config = parse_ini_file('../../private/db-config.ini');
                        $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

                        // Check connection
                        if ($conn->connect_error) {
                            $errorMsg = "Connection failed: " . $conn->connect_error;
                            $success = false;
                        } else {
                            // Prepare the statement
                            $stmt = $conn->prepare("SELECT * FROM playpulse.products");

                            // Execute the query
                            if (!$stmt->execute()) {
                                $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                                $success = false;
                            } else {
                                // Bind the result variables
                                $stmt->bind_result($pid, $pname, $pdeveloper, $price, $video_url, $pdescription, $psummary, $pimage, $creation_dt);
                                while ($stmt->fetch()) {
                                    echo '<tbody>';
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
                        ?>
                </div>
            </section>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>