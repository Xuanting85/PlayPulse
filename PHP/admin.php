<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/main.css">
    <title>PlayPulse - Home</title>
</head>

<body>


    <main>
        <nav class="navbar sticky-top navbar-expand-sm navbar-light bg-dark">
            <a class="navbar-brand" href="index.php">
                <img class="logo" src="images/logo.png" />
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="collapseBtn" role="button"><i class="fa fa-bars" aria-hidden="true"></i></span>
            </button>


            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item ">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About Us</a>
                    </li>
                </ul>
                <ul class="d-flex navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="fa-solid fa-user"></i></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="signup.php"><i class="fa-solid fa-right-to-bracket"></i></a>
                    </li>
                </ul>
            </div>
        </nav>
        </nav>
        <!-- not done, not sure what to display -->


        <div class="container-fluid">
            <div class="row align-items-start">
                <div class="container-fluid d-flex justify-content-center bg-dark text-white col-2 ">

                    <div class="card bg-dark " style="width: 900rem; height:70rem; align-items: center;">
                        <header class="mt-8 text-center mb-8 text-white">
                            <h2>Admin Portal</h2>
                        </header>
                        <button >

                    </div>
                </div>

                <div class="col-10 ">
                    <br>
                    <div class="container ">
                        <div class="row">
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#modalcreateForm">+ Add New Product</button>
                                <div class="col-10">
                                    <div class="modal fade" id="modalcreateForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header text-center">
                                                    <h4 class="modal-title w-100 font-weight-bold">Add new Product</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body mx-3">
                                                    <div class="md-form ">
                                                        <div class="form-group">
                                                            <label for="fname">Product Name* :</label>
                                                            <input class="form-control" type="text" id="fname" name="fname" placeholder="Enter Product name" maxlength="45">
                                                        </div>
                                                    </div>

                                                    <div class="md-form ">
                                                        <div class="form-group">
                                                            <label for="lname">Developer* :</label>
                                                            <input class="form-control" type="text" id="lname" name="lname" placeholder="Enter Developer details" maxlength="45" required>
                                                        </div>
                                                    </div>

                                                    <div class="md-form ">
                                                        <div class="form-group">
                                                            <label for="email">Video* :</label>
                                                            <input class="form-control" type="email" id="email" name="email" placeholder="Enter your Video Url" maxlength="45" required>
                                                        </div>
                                                    </div>

                                                    <div class="md-form ">
                                                        <div class="form-group">
                                                            <label for="contact">Price* :</label>
                                                            <input class="form-control" type="tel" pattern="[0-9]{4}[0-9]{4}" id="contact" name="contact" placeholder="E.g. $19.00" required>
                                                        </div>
                                                    </div>
                                                    <div class="md-form ">
                                                        <div class="form-group">
                                                            <label for="contact">Description* :</label>
                                                            <textarea  class="form-control" type="tel" pattern="[0-9]{4}[0-9]{4}" id="contact" name="contact" placeholder="Product descprition" required></textarea>  
                                                        </div>
                                                    </div>

                                                    <div class="md-form">
                                                        <div class="form-group">
                                                            <label for="profile_pic">Product image* :</label>
                                                            <input class="form-control-file" type="file" accept="image/png, image/jpeg" id="profile_pic" name="profile_pic">
                                                        </div>
                                                    </div>

                                                    <div id="submitBtn" class="row d-flex justify-content-center align-content-center">
                                                        <button class="btn btn-secondary rounded-lg" type="submit">Submit New Product</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-auto">
                                            <label for="inputPassword6" class="col-form-label">Search</label>
                                        </div>
                                        <div class="col-auto">
                                            <input type="password" id="inputPassword6" class="form-control">
                                        </div>
                                    </div>


                                    <br>
                                    <table class="table ">
                                        <thead>
                                            <tr>
                                                <th scope="col">product_id</th>
                                                <th scope="col">image</th>
                                                <th scope="col">name</th>
                                                <th scope="col">developer</th>
                                                <th scope="col">price</th>
                                                <th scope="col">video_url</th>
                                                <th scope="col">description</th>
                                                <th scope="col">date_created</th>
                                                <th scope="col">action</th>
                                                <th scope="col">edit</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">1</th>
                                                <td>testdata1</td>
                                                <td>testdata2</td>
                                                <td>testdata3</td>
                                                <td>testdata4</td>
                                                <td>testdata5</td>
                                                <td>testdata5</td>
                                                <td>testdata6</td>
                                                <th scope="col"><button type="button" class="btn btn-danger">Delete</button></th>
                                                <th scope="col"><button type="button" class="btn btn-outline-secondary">Edit</button></th>

                                            </tr>
                                            <tr>
                                                <th scope="row">2</th>
                                                <td>testdata1</td>
                                                <td>testdata2</td>
                                                <td>testdata3</td>
                                                <td>testdata4</td>
                                                <td>testdata5</td>
                                                <td>testdata5</td>
                                                <td>testdata6</td>
                                                <th scope="col"><button type="button" class="btn btn-danger">Delete</button></th>
                                                <th scope="col"><button type="button" class="btn btn-outline-secondary">Edit</button></th>
                                            </tr>
                                            <tr>
                                                <th scope="row">3</th>
                                                <td>testdata1</td>
                                                <td>testdata2</td>
                                                <td>testdata3</td>
                                                <td>testdata4</td>
                                                <td>testdata5</td>
                                                <td>testdata5</td>
                                                <td>testdata6</td>
                                                <th scope="col"><button type="button" class="btn btn-danger">Delete</button></th>
                                                <th scope="col"><button type="button" class="btn btn-outline-secondary">Edit</button></th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


            </div>
        </div>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>