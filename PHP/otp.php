<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Verfication</title>
    <?php include "head.inc.php"; ?>
    <link rel="stylesheet" href="css/otp.css">
    <script defer src="js/otp.js"></script>
</head>
<body>
    <?php include "nav.inc.php"; ?>
    <?php
        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\Exception;
        
        require 'vendor/autoload.php';
        
        if($_SERVER["REQUEST_METHOD"] != "POST" && ($_SESSION["otp_redirected"] == false || !isset($_SESSION["otp_redirected"]))) {
            include "forbiddenAccess.php";
        } else {
            global $current_otp;
            $generator = "1357902468";

            for ($i = 1; $i <= 6; $i++) {
                $current_otp .= substr($generator, (rand()%(strlen($generator))), 1);
            }

            $success = true;

            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'],
                    $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                echo "Connection failed";
            } else {
                // Prepare the statement:
                $stmt = $conn->prepare("INSERT INTO playpulse.email_otp (email, otp_number, is_verified, date_created) VALUES (?, ?, 0, NOW());");

                // Bind & execute the query statement:
                $stmt->bind_param("ss", $_SESSION["temp_email"], $current_otp);
                if (!$stmt->execute()) {
                    $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                    $success = false;
                }
                $stmt->close();
            }
            $conn->close();

            $mail =  new PHPMailer(true);
            try {
                $config = parse_ini_file('../../private/mail-config.ini');
                $mail->SMTPDebug = 0;
                $mail->isSMTP();
                $mail->Host = $config["host"];
                $mail->SMTPAuth   = true;
                $mail->Username   = $config["username"];
                $mail->Password   = $config["password"]; 
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom("playpulse.service@gmail.com", "PlayPulse");           // Set sender of the mail
                $mail->addAddress($_SESSION["temp_email"]);           // Add a recipient

                $mail->isHTML(true);                                  
                $mail->Subject = "Account Verification";
                $mail->Body    = "Use the One-Time Password (OTP) below to verify your account. <br><br><b>".$current_otp."</b>";

                $mail->send();

            } catch(Exception $e){
                echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }
        
    ?>
    <?php if($_SERVER["REQUEST_METHOD"] == "POST" || $_SESSION["otp_redirected"] == true) : ?>
    <header class="text-center justify-content-center mt-5">
        <h2>Verify your account</h2>
        <?php
            $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            $url_components = parse_url($url);
            parse_str($url_components['query'], $params);
            $error = $params["error"];

            if($error == "1"){
                echo "<div class=\"error mt-3 mw-30\"><h6>Invalid OTP</h6></div>";
            }
        ?>
        <div class="otpText mt-3 w-30">
            <h6>A 6-digit One-Time Password (OTP) has been sent to<br><br><b><?php echo $_POST["email"]; ?></b></h6>
        </div>
    </header>
    <main class="container mt-5">
        <div class="text-center">
            <div class="row justify-content-center">
                <div class="col-sm">
                    <form action="verifyOTP.php" method="POST">
                        <input type="number" name="digit1" maxlength="1" min="0" max="9" class="otpCell rounded mx-1 w-5 h-10">
                        <input type="number" name="digit2" maxlength="1" min="0" max="9" class="otpCell rounded mx-1 w-5 h-10">
                        <input type="number" name="digit3" maxlength="1" min="0" max="9" class="otpCell rounded mx-1 w-5 h-10">
                        <input type="number" name="digit4" maxlength="1" min="0" max="9" class="otpCell rounded mx-1 w-5 h-10">
                        <input type="number" name="digit5" maxlength="1" min="0" max="9" class="otpCell rounded mx-1 w-5 h-10">
                        <input type="number" name="digit6" maxlength="1" min="0" max="9" class="otpCell rounded mx-1 w-5 h-10">
                        
                        <div id="submitBtn">
                            <button class="btn btn-secondary rounded-lg mt-5" type="submit" name="submit">Verify</button>
                        </div>                        
                    </form>
                </div>
            </div>
            <div class="row timer justify-content-center mt-3" id="timer">
                <h6 id="timer_text">OTP expires in <span id="timer_value"><b>02:00</b></span></h6>
            </div>
        </div>
    </main>
    <?php endif; 
        $_SESSION["otp_redirected"] = false;
    ?>
    <?php include "footer.inc.php"; ?>
</body>
</html>