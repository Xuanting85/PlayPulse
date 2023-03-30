<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    require 'vendor/autoload.php';
    
    
    
    global $fullName, $email, $category, $content;
    $errorMsg = "";
    $success = true;
    
    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    
    if (empty($_POST["fullName"])) {
        $errorMsg .= "Full name is required.<br>";
        $success = false;
    } else {
        $fullName = sanitize_input($_POST["fullName"]);
    }
    
    if (empty($_POST["email"])) {
        $errorMsg .= "Email is required.<br>";
        $success = false;
    } else {
        $email = sanitize_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMsg .= "Invalid email format.<br>";
            $success = false;
        }
    }
    
    if (empty($_POST["content"])) {
        $errorMsg .= "Please enter an enquiry.<br>";
        $success = false;
    } else {
        $content = sanitize_input($_POST["content"]);
    }
    
    $category = $_POST["category"];
    
    if(success){
        $mail =  new PHPMailer(true);
        $config = parse_ini_file('../../private/mail-config.ini');
        echo $config["host"];
        echo $config["username"];
        echo $config["password"];
        try {
            $mail->SMTPDebug = 2;
            $mail->isSMTP();
            $mail->Host = $config["host"];
            $mail->SMTPAuth   = true;
            $mail->Username   = $config["username"];
            $mail->Password   = $config["password"]; 
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom($email, $fullName);           // Set sender of the mail
            $mail->addAddress('playpulse.service@gmail.com');           // Add a recipient

            $mail->Subject = $category;
            $mail->Body    = $content;

            $mail->send();
            
            header("Location: ./about.php");
            exit;
        } catch(Exception $e){
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
            
    
?>

