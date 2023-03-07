<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/review.css">
    <script defer src="js/review.js"></script>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <header class="mt-4">
        <img src="images/cod.png">
        <h2><b>Review: Call of Duty</b></h2>
    </header>

    <main class="container">
        <div class="row mx-3 justify-content-center">
            <form class="mt-3" action="process_review.php" method="POST">
                <div class="rating">
                    <input type="radio" id="5" name="rating" value="5">
                    <label for="5">☆</label>
                    <input type="radio" id="4" name="rating" value="4">
                    <label for="4">☆</label>
                    <input type="radio" id="3" name="rating" value="3">
                    <label for="3">☆</label>
                    <input type="radio" id="2" name="rating" value="2">
                    <label for="2">☆</label>
                    <input type="radio" id="1" name="rating" value="1">
                    <label for="1">☆</label>
                </div>
                <div class="form-group">
                    <label for="review">Write a review:</label>
                    <textarea class="form-control" id="review" name="review" rows="10"
                        placeholder="Write your review (Max 1000 chars)" maxlength="1000" required></textarea>
                </div>
                <span id="charLeft">1000 characters remaining</span>
                <div id="submitBtn" class="text-center mt-5">
                    <button class="btn btn-secondary rounded-lg" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>