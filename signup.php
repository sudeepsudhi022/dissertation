<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Take the first step towards academic success by registering with best Assignment Help. Unlock a world of resources, personalized assistance, and expert guidance tailored to your academic needs. With best Assignment Help, registering is simple, fast, and the gateway to achieving your academic goals." />
	<link rel="canonical" href="https://dissertationassist.com/Student_Register.php" >
	<meta property="og:locale" content="en_US" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="Join the Academic Journey: Register with best Assignment Help" />
	<meta property="og:description" content="Take the first step towards academic success by registering with best Assignment Help. Unlock a world of resources, personalized assistance, and expert guidance tailored to your academic needs. With best Assignment Help, registering is simple, fast, and the gateway to achieving your academic goals." />
	<meta property="og:url" content="https://dissertationassist.com/Student_Register.php" />
    <title>Join the Academic Journey: Register with best Assignment Help</title>
    <link rel="shortcut icon" href="Image/bsslogo.jpeg" type="x-icon" >
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="Style.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
       
        .log form{
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .form-container {
           
            padding: 30px;
            border-radius: 10px;
            
        }

        .form-container h2 {
            color: #018989 ;
            font-weight: bold;
            /* margin-bottom: 30px; */
            text-align: center;
            padding: 20px;
        }

        .floating {
            margin-bottom: 20px;
        }

        .floating label {
            font-weight: bold;
            padding:10px 0px ;
        }

        .floating input {
            border-radius: 8px;
            width: 100%;
        }

        .submitBtn {
            padding: 12px;
            border-radius: 8px;
            background-color: #910302;
            color: #ffffff;
            border: none;
            width: 100%;
            cursor: pointer;
            transition: background-color 0.3s cubic-bezier(0, -0.21, 0.96, 1.5)
        }

        

        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }
        }
        .log{
            background: linear-gradient(to right, #fff, #cdebff, #cdebff);
            padding: 20px;
            height: 100%;
        }
        .bgco{
          width: 50%;
            height: auto;
            /* background-image:url(Image/team-work-concept-with-flat-design_23-2147846576.jpg); */
background-attachment: fixed;

background-repeat: no-repeat;
}
@media (max-width: 992px) {
    .log {
        background:linear-gradient(rgba(0, 0, 0, 0.5),rgba(0, 0, 0, 0.5)),url(Image/bg2.jpg);
    padding: 20px;
    background-repeat: no-repeat;
    height: 100%;
    background-attachment: fixed;
}
.Student_Reg .submitBtn{
            background-color: rgba(255, 255, 255, 0.9);
            color: #000;
}
.log form{
            background-color: #910302;
            color:#fff;
        }

        .form-container {
            background-color: #910302;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            margin:  auto;
            padding: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            
        }

        .log h2{
            color: #fff;
            font-weight: bold;
        }
        label{
            color:#fff;
        }
}
        
    </style>
</head>
<body>
    
    <?php 
    include 'header.php';
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require "PHPMailer/src/PHPMailer.php";
    require "PHPMailer/src/Exception.php";
    require "PHPMailer/src/SMTP.php";
    include ("db.php");
 $massage = '';
    

    function sendEmail($to, $subject, $body){
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = "mail.dissertationassist.com";
            $mail->SMTPAuth = true;
            $mail->Username = "register@dissertationassist.com";
            $mail->Password = "Aditya@123$";
            $mail->SMTPSecure = "ssl";
            $mail->Port = 465;
            $mail->setFrom("register@dissertationassist.com", "register");
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

   

    if(isset($_POST['Register'])) {
            
            $Student_name = $_POST['username'];
            $Student_email = $_POST['email'];
            $Student_number = $_POST['number'];
            $Student_password = $_POST['password'];
            $conpass = $_POST['ConPassword'];
            $Student_image = "Default_pfp.png";
            $Status1 = "Active";
            
            if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){
            
       $secret_key = '6Lcrka8qAAAAAAtsqa8uAQgsV1mGpsAfUR8nLnMH';
       $responce = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']);
       
       $res = json_decode($responce);
         if($res->success){

            if($Student_password != $conpass){
                $massage = "<div class='alert alert-danger' role='alert'> Your Passwords do not match.
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
                
            } else 
            {
                $hashed_password = password_hash($Student_password, PASSWORD_DEFAULT);

                $select_Q = "SELECT * FROM `user` WHERE  user_mail='$Student_email' or user_number='$Student_number'";
                $select_result = mysqli_query($connection, $select_Q);
                $select_row = mysqli_num_rows($select_result);
                
                if($select_row > 0) {
                    $massage = "<div class='alert alert-danger' role='alert'> Student Email or Number is already exists
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
                } else {
                    $insert_Q = "INSERT INTO `user`(`user_name`, `user_mail`, `user_number`, `user_password`,`user_image`,`Status`) VALUES ('$Student_name','$Student_email','$Student_number','$hashed_password','$Student_image','$Status1')";
                    $result = mysqli_query($connection, $insert_Q);
                    if($result) {
                        $registration_subject = "Registration Details";
                        $registration_body = "
                            <html>
                            <head>
                                <title>Registration Details</title>
                            </head>
                            <body style='padding:20px; '>
                                <div>
                                  <p>We are glad to welcome you on board, Please find below the details of your login credentials...</p>
                                    <h1 style='color: #19c37d;'>Hello $Student_name</h1>
                                    <p style='color: #37d;'>Thank you for registering!</p>
                                    <p style='color: #334633;'>Your registration details:</p>
                                    <ul>
                                        <li><strong>Username:</strong> $Student_name</li>
                                        <li><strong>Email:</strong> $Student_email</li>
                                        <li><strong>Mobile Number:</strong> $Student_number</li>
                                    </ul>
                                    <p><h2>Please login to your account to verify and confirm your order</h2></p>
                                    <p><a href='https://dissertationassist.com/login.php'><button style='background-color: red; color: #fff; padding: 10px; border: none;'>Login</button></a></p>
                                </div>
                                <div style='color: #ce1414; padding: 20px;'>
                <p>Thanks,</p>
                <p>dissertationassist Team</p>
                <p>USA: + 1 206 2798153</p>
                <p>UK: + 44 121 7900441</p>
                <p>Australia: + 61 73 1860300</p>
                <p>India: +91-720-41-59003</p>
                <p>Email support: <a>care@dissertationassist.com</a></p>
                <a href='https://dissertationassist.com/About.php'><button style='background-color: red; color: #fff; padding:10px; border: none;'>Know More...</button></a>
            </div>
            <div style='padding: 20px; font-size: 9px;'>
            <p>Disclaimer: We strongly discourage any form of academic misconduct. Our services are designed solely to provide guidance and references, aiding in a deeper understanding of concepts through the expertise of our subject matter specialists
</p></div>
                            </body>
                            </html>
                        ";
                        if(sendEmail($Student_email, $registration_subject, $registration_body)){
                            $massage = "<div class='alert alert-success' role='alert'> Student Registered Successful
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
                            echo "<script>window.open('login.php', '_self')</script>";
                        } else {
                            die(mysqli_error($connection));
                        }
                    }
                }
            }
        
    } else {
        $massage = "<div class='alert alert-danger' role='alert'>Captcha is not verified..
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
    }
            } else {
                $massage = "<div class='alert alert-danger' role='alert'>Captcha is not verified..
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>";
            }
    }
    
    ?>
    <div class="container-fluid Student_Reg">
        <div class="row">
            <div class="col-lg-6 bgco">

            </div>
            <div class="col-lg-6  mx-auto log">
                <div class="form-container">
                    <form action="" method="post" onsubmit="return Registers()">
                        <h2>Student Register</h2>
                         <?php echo $massage ?>
                        <div class="floating">
                            <label for="username">Name :</label>
                            <input type="text" name="username" id="username" placeholder="Enter Your Name" class="form-control" value="<?php echo isset($Student_name) ? $Student_name : ''; ?>" required>
                            <p id="UserValid"></p>
                        </div>
                        <div class="floating">
                            <label for="email">Email :</label>
                            <input type="text" name="email" id="email" placeholder="Enter Your Email" class="form-control" value="<?php echo isset($Student_email) ? $Student_email : ''; ?>" required>
                            <p id="EmailValid"></p>
                        </div>
                        <div class="floating">
                            <label for="number">Mobile Number :</label>
                            <input type="text" name="number" id="number" placeholder="Enter Your Mobile Number" class="form-control" value="<?php echo isset($Student_number) ? $Student_number : ''; ?>" required>
                            <p id="numberValid"></p>
                        </div>
                        <div class="floating">
                            <label for="password">Password :</label>
                            <input type="password" name="password" id="password" placeholder="Enter Your Password" class="form-control" value="<?php echo isset($Student_password) ? $Student_password : ''; ?>" required>
                            <p id="PassValid"></p>
                        </div>
                        <div class="floating">
                            <label for="ConPassword">Confirm Password :</label>
                            <input type="password" name="ConPassword" id="ConPassword" placeholder="Confirm Password" class="form-control" required>
                            <p><a href="login.php">Already have an account?</a></p>
                        </div>
                        <div class="floating">
                                                <div class="mb-3">
                              <div class="g-recaptcha" data-sitekey="6Lcrka8qAAAAAN4UCkp36IajRcVCRzx7JNNKNjir" id='google-captcha' data-callback='enableBtn'></div>
<p id="captchaValid" class="validation-msg"></p>
                         </div>
                        </div>
                        <div class="floating">
                            <input type="submit" value="Register" class="submitBtn" name="Register" id='submitBtn' disabled='disabled'> 
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php 
    include 'footer.php' ?>
    <script>
        function Registers() {
    let username = document.getElementById('username').value.trim();
    let UserMail = document.getElementById('email').value.trim();
    let UserMobile = document.getElementById('number').value.trim();
    let Password = document.getElementById('password').value.trim();
    let ConPassword = document.getElementById('ConPassword').value.trim();
    let captchaResponse = grecaptcha.getResponse();
    
    // Regular expressions for validation
    let mailRegular = /^\S+@\S+\.\S+$/;
    let MobileRegular = /^[0-9]{10}$/;
    let passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*]).{8,}$/;

    // Validate username
    if (username === '') {
        document.getElementById('UserValid').innerHTML = 'Please enter your name.';
        return false;
    } else {
        document.getElementById('UserValid').innerHTML = '';
    }

    // Validate email
    if (UserMail === '') {
        document.getElementById('EmailValid').innerHTML = 'Please enter your email.';
        return false;
    } else if (!UserMail.match(mailRegular)) {
        document.getElementById('EmailValid').innerHTML = 'Please enter a valid email.';
        return false;
    } else {
        document.getElementById('EmailValid').innerHTML = '';
    }

    // Validate mobile number
    if (UserMobile === '') {
        document.getElementById('numberValid').innerHTML = 'Please enter your mobile number.';
        return false;
    } else if (!UserMobile.match(MobileRegular)) {
        document.getElementById('numberValid').innerHTML = 'Please enter a valid 10-digit mobile number.';
        return false;
    } else {
        document.getElementById('numberValid').innerHTML = '';
    }

    // Validate password
    if (Password === '') {
        document.getElementById('PassValid').innerHTML = 'Please enter a password.';
        return false;
    } else if (!Password.match(passwordRegex)) {
        document.getElementById('PassValid').innerHTML = 'Password must be at least 8 characters long and contain at least one lowercase letter, one uppercase letter, one digit, and one special character.';
        return false;
    } else {
        document.getElementById('PassValid').innerHTML = '';
    }

    return true;
}

    </script>
    <script>
        function enableBtn() {
            document.getElementById('submitBtn').disabled = false;
        }
    </script>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
