<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/admin.css">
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
                    <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#modalcreateForm">+ Add New Product</button>
                </div>
                <div class="modal fade" id="modalcreateForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header text-center">
                                <h4 class="modal-title w-100 font-weight-bold">Add New Product</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body mx-3">
                                <div class="md-form">
                                    <div class="form-group">
                                        <label for="name">Name:</label>
                                        <input class="form-control" type="text" id="name" name="name" placeholder="Enter Product Name" required>
                                    </div>
                                </div>

                                <div class="md-form ">
                                    <div class="form-group">
                                        <label for="developer">Developer:</label>
                                        <input class="form-control" type="text" id="developer" name="developer" placeholder="Enter Developer Details" maxlength="45" required>
                                    </div>
                                </div>

                                <div class="md-form ">
                                    <div class="form-group">
                                        <label for="video_url">Video:</label>
                                        <input class="form-control" type="url" id="video_url" name="video_url" placeholder="Enter Video URL" required>
                                    </div>
                                </div>

                                <div class="md-form ">
                                    <div class="form-group">
                                        <label for="contact">Price:</label>
                                        <input class="form-control" type="number" id="price" name="price" placeholder="e.g., $19.00" required>
                                    </div>
                                </div>
                                <div class="md-form ">
                                    <div class="form-group">
                                        <label for="contact">Description:</label>
                                        <textarea  class="form-control" type="text" pattern="[0-9]{4}[0-9]{4}" id="description" name="description" placeholder="Enter Product Description" required></textarea>  
                                    </div>
                                </div>

                                <div class="md-form">
                                    <div class="form-group">
                                        <label for="image">Image:</label>
                                        <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="image" name="image">
                                    </div>
                                </div>

                                <div id="submitBtn" class="row d-flex justify-content-center align-content-center">
                                    <button class="btn btn-secondary rounded-lg" type="submit">Add Product</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Developer</th>
                                <th>Price</th>
                                <th>Video (URL)</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>                                
                            </tr>
                        </tbody>
                    </table>                        
                </div>
            </section>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>