<?php
session_start();
require_once "db.php";

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: https://dissertationassist.com/");
    exit;
}
$username = $password = "";
$username_err = $password_err = $login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
   
        $username = trim($_POST["usermail"]);
        $password = trim($_POST["password"]);

        if (empty($username)) {
            $username_err = "Please enter username or email.";
        }

        if (empty($password)) {
            $password_err = "Please enter your password.";
        }
        if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){
            
            $secret_key = '6Lcrka8qAAAAAAtsqa8uAQgsV1mGpsAfUR8nLnMH';
            $responce = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']);
            
            $res = json_decode($responce);
              if($res->success){
     
             if (empty($username_err) && empty($password_err)) {
                 $select_Q = "SELECT Student_id, Student_name, Student_mail, Student_password, Status FROM `student` WHERE Student_name = ? OR Student_mail = ?";
                 if ($stmt = mysqli_prepare($connection, $select_Q)) {
                     mysqli_stmt_bind_param($stmt, "ss", $username, $username);
     
                     if (mysqli_stmt_execute($stmt)) {
                         mysqli_stmt_store_result($stmt);
     
                         if (mysqli_stmt_num_rows($stmt) == 1) {
                             mysqli_stmt_bind_result($stmt, $id, $db_username, $db_email, $hashed_password, $status);
     
                             if (mysqli_stmt_fetch($stmt)) {
                                 if (password_verify($password, $hashed_password)) {
                                     if ($status == "Disabled") {
                                         header("location: Block.php");
                                         exit;
                                     } else {
                                         $_SESSION["loggedin"] = true;
                                         $_SESSION["id"] = $id;
                                         $_SESSION["username"] = $db_username;
                                         $_SESSION["email"] = $db_email;
     
                                         echo "<script>window.location='index.php'</script>";
                                         exit;
                                     }
                                 } else {
                                     $login_err = "Invalid username or password.";
                                 }
                             }
                         } else {
                             $login_err = "Invalid username or password.";
                         }
                     } else {
                         echo "Oops! Something went wrong. Please try again later.";
                     }
     
                     mysqli_stmt_close($stmt);
                 }
             }
         
         
     } else {
         $login_err = "<div class='alert alert-danger' role='alert'>Captcha is not verified..
                 <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                 </div>";
     } 
     } else {
         $login_err = "<div class='alert alert-danger' role='alert'>Captcha is not verified..
                 <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                 </div>";
     }
     mysqli_close($connection);
     }
     ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        .validation-msg{
            color: red;
        }
        #submit_btn{
            color: #fff;
            background-color: #018989;
            border: none;
        }
    </style>
</head>
<body>
    <?php include 'header.php' ?>
        <div class="container ">
            <div class="row">
                <div class="col-md-6 login">
                    <form action="" method="post">
                        <h3>User Login</h3>
                        <hr>
                        <?php if (!empty($login_err)) : ?>
                            <div class="alert alert-danger"><?php echo $login_err; ?></div>
                        <?php endif; ?>
                        <div class='my-3'>
                        <label for="usermail">Email :</label>
                        <input type="text" name='usermail' id='usermail' class='form-control w-100' placeholder='Enter your mail..'>
                        </div>
                        <div class='my-3'>
                        <label for="password">Password :</label>
                        <input type="password" name='password' id='password' class='form-control w-100' placeholder='Enter your password..'>
                        </div>
                        <div class='my-3'>
                        <div class="g-recaptcha mx-auto text-center" data-sitekey="6Lej18gqAAAAALJX_aLRwnQDrsDTryb0aWSH69o5"  data-callback='enablebtn'></div>
                        <p id="captchaValid" class="validation-msg">Please Verify Captcha</p>
                        </div>
                        <div class='my-3'>
                        <input type="submit" name='submit' id='submit_btn' class='form-control w-100 btn btn-outline-danger' disabled='disabled'>
                        </div>
                        <div class="my-3 linking">
                            <p>Not a member yet? <a href="">signup</a></p>
                            <p>Forgot your <a href="">password</a></p>
                        </div>
                    </form>
                </div>
                <div class="col-md-6 login-details">
                    <div class='login-details1'>
                        <h3>How to login our website.</h3>
                        <div>
                            <ul>
                                <li>
                                    <h4>Go to the Website:</h4>Open your web browser and visit the website URL.
                                </li>
                                <li>
                                    <h4>Enter Your Email:</h4>In the "Email" field, input the email address linked to your account.
                                </li>
                                <li><h4>Enter Your Password:</h4>Type your password in the "Password" field.</li>
                                <li><h4>Complete CAPTCHA:</h4>Solve the CAPTCHA challenge </li>
                                <li><h4>Click "Login":</h4>Hit the "Login" button to access your account.</li>
                            </ul>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    <?php include 'footer.php' ?>
<script src="js/bootstrap.bundle.min.js"></script>
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
    function enablebtn() {
        document.getElementById('submit_btn').disabled = false;
        document.getElementById('captcha-verifiy').innerHTML = 'Your Captcha is verified'
    }
</script>
</body>
</html>