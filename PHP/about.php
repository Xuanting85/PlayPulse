<head>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/about.css">
    <title>PlayPulse - About Us</title>
</head>

<body>
    <?php include "nav.inc.php" ?>

    <header class="mt-4">
        <h2>About Us</h2>
    </header>

    <main class="container">
        <section class="mt-3 mx-3" id="description">
            <p class="text-justify">
                Welcome to PlayPulse, where gaming meets excitement and fun! We are a premier online gaming platform that offers a 
                wide selection of games to players of all ages and skill levels. Our goal is to provide a diverse range of engaging 
                games that cater to every taste and preference, ensuring that every player finds something they love. 

                <br><br>At PlayPulse, we believe that gaming should be accessible to everyone, which is why we offer our games at affordable 
                prices. Our user-friendly interface allows players to easily browse and select their favorite games, and our secure 
                payment system ensures that every transaction is safe and seamless.

                <br><br>We are constantly updating our game library with new and exciting titles, so be sure to 
                check back often to see what's new. Whether you're into action-packed adventures, brain-teasing puzzles, 
                or relaxing simulations, PlayPulse has something for everyone. Our team is dedicated to providing exceptional customer service, and we are always happy to assist with any questions 
                or concerns. Thank you for choosing PlayPulse as your go-to online gaming destination. Let the fun begin!
            </p>
        </section>

        <div class="row text-center mt-5">
            <section class="col-sm">
                <h4>Locate us</h4>
                <br>
                <p>160 Paya Lebar Rd, #02-22, Singapore 409022</p>
                <div class="embed-responsive embed-responsive-16by9" style="height:380px;">
                    <iframe class="embed-responsive-item" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2000.0910239067664!2d10.754535016053973!3d59.91403668186728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46416fa2f8c53579%3A0x621a3e8ff228b018!2sPlayPulse%20AS!5e0!3m2!1sen!2ssg!4v1678542025879!5m2!1sen!2ssg" allowfullscreen loading="lazy"></iframe>
                </div>
            </section>
            <section class="col-sm">
                <h4>Send Us An Enquiry</h4> 
                <br>
                <br>   
                <form action="sendEnquiry.php" method="POST">
                    <div class="form-group text-left">
                        <?php
                        if (isset($_SESSION["loggedin"])) {
                            if ($_SESSION["loggedin"]) {
                                echo "<input type=\"text\" name=\"fullName\" readonly class=\"form-control-plaintext\" id=\"staticLname\" value=\"" . $_SESSION['user'] . "\" required>";
                            } else {
                                echo "<label for=\"fullName\">Full Name</label>";
                                echo "<input type=\"text\" name=\"fullName\" class=\"form-control\" id=\"fullName\" required>";
                            }
                        } else {
                            echo "<label for=\"fullName\">Full Name</label>";
                            echo "<input type=\"text\" name=\"fullName\" class=\"form-control\" id=\"fullName\" required>";
                        }
                        ?>
                    </div>
                    <div class="form-group text-left">
                        <?php
                        if (isset($_SESSION["loggedin"])) {
                            if ($_SESSION["loggedin"]) {
                                echo "<input type=\"text\" name=\"email\" readonly class=\"form-control-plaintext\" id=\"staticEmail\" value=\"" . $_SESSION['email'] . "\" required>";
                            } else {
                                echo "<label for=\"email\">Email</label>";
                                echo "<input type=\"email\" name=\"email\" class=\"form-control\" id=\"email\" required>";
                            }
                        } else {
                            echo "<label for=\"email\">Email</label>";
                            echo "<input type=\"email\" name=\"email\" class=\"form-control\" id=\"email\" required>";
                        }
                        ?>
                        <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
                    </div>
                    <div class="form-group text-left">
                        <label for="category">Category</label>
                        <select class="form-control" id="category" name="category">
                            <option>Purchase Issues</option>
                            <option>Enquiries</option>
                            <option>Others</option>
                        </select>
                    </div>
                    <div class="form-group text-left">
                        <label for="question">Enquiry</label>
                        <textarea class="form-control" id="question" rows="3" name="content" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-secondary">Submit</button>
                </form>
            </section>
        </div>
    </main>
    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/641123f24247f20fefe5f060/1grhf8rrj';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
    <?php include "footer.inc.php"; ?>
</body>