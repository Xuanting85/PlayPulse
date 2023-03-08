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
                    <iframe class="embed-responsive-item" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.7446319658975!2d103.88809181467013!3d1.3292599990305098!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da17f6361ff46d%3A0x7f6217e75766780d!2sOrion%20%40%20Paya%20Lebar!5e0!3m2!1sen!2ssg!4v1677580113430!5m2!1sen!2ssg" allowfullscreen loading="lazy"></iframe>
                </div>
            </section>
            <section class="col-sm">
            <h4>Send Us Your Question</h4> 
            <br>
            <br>   
            <form>
                <div class="form-group text-left">
                    <label for="fullName">Full Name</label>
                    <input type="name" class="form-control" id="fullName">
                </div>
                <div class="form-group text-left">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" aria-describedby="emailHelp">
                    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
                </div>
                <div class="form-group text-left">
                    <label for="category">Category</label>
                    <select class="form-control" id="category">
                    <option>Purchase Issues</option>
                    <option>Enquiries</option>
                    <option>Others</option>
                    </select>
                </div>
                <div class="form-group text-left">
                    <label for="question">Question</label>
                    <textarea class="form-control" id="question" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </section>
        </div>
    </main>

    <?php include "footer.inc.php"; ?>
</body>