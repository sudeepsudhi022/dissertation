<?php 
session_start();
include 'db.php';
$massage = '';
if(isset($_SESSION['username'])){
    $username = $_SESSION['username'];
    
    $select="SELECT Status from `user` Where user_name ='$username'";
    $result = mysqli_query($connection, $select);
    $row = mysqli_fetch_array($result);
    $status= $row["Status"];
    $num=mysqli_num_rows($result);
    if($num>0){
        if($status==="Disabled"){
            header("Location: Block.php");
            exit;
        }
    }
    }

if(isset($_SESSION['username'])) {
    $Student_name = $_SESSION['username'];
    $SelectQ = "SELECT * from `user` where user_name='$Student_name'";
    $resultQ = mysqli_query($connection, $SelectQ);
    $num = mysqli_num_rows($resultQ);
    if ($num > 0) {
        $row = mysqli_fetch_array($resultQ);
        $Stud_name = $row["user_name"];
        $Stud_mail = $row["user_mail"];
        $Stud_num = $row["user_number"];
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/Exception.php";
require "PHPMailer/src/SMTP.php";

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function passwordGenerator($length=10){
    $chars ="abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";  
    $charLength=strlen($chars);
    $Password="";
    for($i= 0;$i<$length;$i++){
        if ($charLength > 0) {
            $Password .= $chars[mt_rand(0,$charLength - 1)];
        } else {
            $Password .= 'x'; 
        }
    }
    return $Password;
}
function sendEmailRegister($to, $subject, $body){
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = "mail.dissertationassistassist.com";
        $mail->SMTPAuth = true;
        $mail->Username = "register@dissertationassistassist.com";
        $mail->Password = "Aditya@123$";
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;
        $mail->setFrom("register@dissertationassistassist.com", "Register");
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

    if(isset($_POST['Order'])){
        $username = isset($_POST['username']) ? $_POST['username'] : '';
        $usermail = isset($_POST['usermail']) ? $_POST['usermail'] : '';
        $usernumber = isset($_POST['usernumber']) ? $_POST['usernumber'] : '';
        $topic = isset($_POST['topic']) ? $_POST['topic'] : '';
        $order_type = isset($_POST['order_type']) ? $_POST['order_type'] : '';
        $subject = isset($_POST['subject']) ? $_POST['subject'] : '';
        $citation = isset($_POST['citation']) ? $_POST['citation'] : '';
        $paper = isset($_POST['paper']) ? $_POST['paper'] : '';
        $page = isset($_POST['page']) ? $_POST['page'] : '';
        $academic = isset($_POST['academic']) ? $_POST['academic'] : '';
        $time = isset($_POST['time']) ? $_POST['time'] : '';
        $description = isset($_POST['time']) ? $_POST['time'] : '';
        $DeadLine = isset($_POST['description']) ? $_POST['description'] : '';
        $price = isset($_POST['price']) ? $_POST['price'] : '';
        if (isset($_POST['date']) && !empty($_POST['date'])) {
            $DeadLine = $_POST['date'];
        } else {
            echo "Date is not selected.";
        }
        $any_docs = [];

if (isset($_FILES['Document'])) {
   
    if ($_FILES['Document']['error'][0] != 0) {
        echo "Error uploading file. Error code: " . $_FILES['Document']['error'][0] . "<br>";
    } else {
        $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        $upload_dir = "Images/";

       
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

       
        foreach ($_FILES['Document']['name'] as $key => $file_name) {
            $file_tmp = $_FILES['Document']['tmp_name'][$key];
            $file_size = $_FILES['Document']['size'][$key];
            $file_type = $_FILES['Document']['type'][$key];

            
           

            if (in_array($file_type, $allowed_types)) {
                $sanitized_file_name = uniqid() . "_" . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', basename($file_name));
                $upload_path = $upload_dir . $sanitized_file_name;

                if (move_uploaded_file($file_tmp, $upload_path)) {
                    $any_docs[] = $sanitized_file_name;  
                    
                } 
            } 
        }
    }
} 






$documents_json = json_encode($any_docs);
$pass=passwordGenerator();
    $password = hashPassword($pass); 
    $Status = 'pending';
    $InvoiceNumber = mt_rand(100000, 999999);
    $Student_image = "Default_pfp.png";
    $Status1 = "Active";
    $currency="AUD";
    $New_date = date("Y-m-d");

    if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){
            
        $secret_key = '6Lej18gqAAAAALrvFvFG0CoHGbaH5N8y1BkMYZH7';
        $responce = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']);
        
        $res = json_decode($responce);
          if($res->success){
            $select = "SELECT * FROM `user` WHERE user_mail = '$usermail'";
            $select_result = mysqli_query($connection , $select);
            if(mysqli_num_rows($select_result) > 0){
                $row_st=mysqli_fetch_array($select_result);
                $user_id= $row_st["user_id"];

                $insert_order = "INSERT INTO `user_order`(`user_id`, `user_name`, `user_mail`, `user_number`, `topic`, `order_type`, `subject`, `citation`, `paper`, `page`, `academic`, `time`, `deadline`, `docs`, `description`, `price`, `invoice_number`, `order_status`, `currency`, `Admin_Approval`,`date`) VALUES 
                ('$user_id','$username','$usermail','$usernumber','$topic','$order_type','$subject','$citation','$paper','$page','$academic','$time','$DeadLine','$documents_json','$description','$price','$InvoiceNumber','$Status','$currency',0,'$New_date')";
                 $result_order=mysqli_query($connection,$insert_order);
                $order_id = mysqli_insert_id($connection);
                $s_id=base64_encode($order_id);

                if ($result_order) {
                    try {
                        $mail = new PHPMailer(true);
                        $mail->isSMTP();
                        $mail->Host = "mail.dissertationassistassist.com";
                        $mail->SMTPAuth = true;
                        $mail->Username = "myorders@dissertationassistassist.com";
                        $mail->Password = "Aditya@123$";
                        $mail->SMTPSecure = "ssl";
                        $mail->Port = 465;
                        $mail->setFrom("myorders@dissertationassistassist.com", "My Order");
                        $mail->addAddress($usermail, $username);
                        $mail->addAddress("dissertationassistassist@gmail.com");
                
                        foreach ($any_docs as $doc) {
                            $mail->addAttachment($upload_dir . $doc);
                        }
                
                        $mail->isHTML(true);
                        $mail->Subject = "Assignment ID: $InvoiceNumber - Additional Comments by: $usermail - Your Order is Placed";
                        $mail->Body = "
                            <html>
                            <head>
                                <title>Order Confirmation</title>
                            </head>
                            <body style='padding: 20px;'>
                                <div>
                                    
                                    <h1>Hello $username,</h1>
                                    <p>Thank you for the order!</p>
                                    <p>We have received the assignment, and our expert team is reviewing it. You will receive a confirmation email soon. Meanwhile, you can check the details of your order below:</p>
                                    <ul>
                                     <li><strong>Username:</strong> $username</li>
                        <li><strong>Email:</strong> $usermail</li>
                        <li><strong>Mobile Number:</strong> $usermobile</li>
                        <li><strong>dissertation Topic:</strong> $Topic</li>
                        <li><strong>Dissertation ID:</strong> $InvoiceNumber</li>
                        <li><strong>Subject:</strong> $Subject</li>
                        <li><strong>Order type:</strong> $order_type</li>
                        
                        <li><strong>Word Count:</strong> $WordCount</li>
                        <li><strong>Citation :</strong> $citation</li>
                        <li><strong>Academic:</strong> $academic</li>
                        <li><strong>Deadline:</strong> $DeadLine</li>
                        <li><strong>Time Zone:</strong> $time</li>
                        <li><strong>Page:</strong> $page</li>
                        <li><strong>Accurate Price:</strong> $price</li>
                        <li><strong>Additional Comments:</strong> $description</li>
                    </ul>
                    <p>Regards,</p>
                    <p>care@dissertationassist.com</p>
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

        $mail->send();
        $message = "<div class='alert alert-success' role='alert'>
                        Thank you for your inquiry. We will contact you within a few minutes.
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>";

        echo "<script>window.location='https://dissertationassist.com/ThankYou.php?order_id=" . $s_id . "'</script>";
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger' role='alert'>
                        Message could not be sent. Mailer Error: {$mail->ErrorInfo}
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>";
    }
} 
} else {
    $insert_user = "INSERT INTO `user`( `user_name`, `user_mail`, `user_number`, `user_password`, `user_image`, `Status`) VALUES ('$username','$usermail','$usernumber','$password','$Student_image','$Status1')";
    $result_student = mysqli_query($connection , $insert_user);
    if($result_student){
        $registration_subject = "Registration Details";
            $registration_body = "
                <html>
                <head>
                <title>Registration Details</title>
                </head>
                <body style='padding:20px ; '>
                <div>
                
    
    <h3>Hello Support Team</h3>
                <h1 >Hello $username</h1>
                <p >Thank you for registering!</p>
                <p >Your registration details:</p>
                <ul>
                <li><strong>Username:</strong> $username</li>
                <li><strong>Email:</strong> $usermail</li>
                <li><strong>Mobile Number:</strong> $usernumber</li>
                <li><strong>Password:</strong> $pass The password is encrypted</li>
                </ul>
                <p><h2>Please login to confirm your order.</h2></p>
                <p><a href='https://dissertationassist.com/Student_login.php'><button style='background-color: red; color: #fff; padding:10px; border: none;'>Login</button></a></p>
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
            sendEmailRegister($usermail, $registration_subject, $registration_body);

           
            $user_id = mysqli_insert_id($connection);
            $insert_order = "INSERT INTO `user_order`(`user_id`, `user_name`, `user_mail`, `user_number`, `topic`, `order_type`, `subject`, `citation`, `paper`, `page`, `academic`, `time`, `deadline`, `docs`, `description`, `price`, `invoice_number`, `order_status`, `currency`, `Admin_Approval`,`date`) VALUES 
                ('$user_id','$username','$usermail','$usernumber','$topic','$order_type','$subject','$citation','$paper','$page','$academic','$time','$DeadLine','$documents_json','$description','$price','$InvoiceNumber','$Status','$currency',0,'$New_date')";
                 $result_order=mysqli_query($connection,$insert_order);
                $order_id = mysqli_insert_id($connection);
                $s_id=base64_encode($order_id);

                if ($result_order) {
                    try {
                        $mail = new PHPMailer(true);
                        $mail->isSMTP();
                        $mail->Host = "mail.dissertationassistassist.com";
                        $mail->SMTPAuth = true;
                        $mail->Username = "myorders@dissertationassistassist.com";
                        $mail->Password = "Aditya@123$";
                        $mail->SMTPSecure = "ssl";
                        $mail->Port = 465;
                        $mail->setFrom("myorders@dissertationassistassist.com", "My Order");
                        $mail->addAddress($usermail, $username);
                        $mail->addAddress("dissertationassistassist@gmail.com");
                
                        foreach ($any_docs as $doc) {
                            $mail->addAttachment($upload_dir . $doc);
                        }
                
                        $mail->isHTML(true);
                        $mail->Subject = "Assignment ID: $InvoiceNumber - Additional Comments by: $usermail - Your Order is Placed";
                        $mail->Body = "
                            <html>
                            <head>
                                <title>Order Confirmation</title>
                            </head>
                            <body style='padding: 20px;'>
                                <div>
                                    
                                    <h1>Hello $username,</h1>
                                    <p>Thank you for the order!</p>
                                    <p>We have received the assignment, and our expert team is reviewing it. You will receive a confirmation email soon. Meanwhile, you can check the details of your order below:</p>
                                    <ul>
                                     <li><strong>Username:</strong> $username</li>
                        <li><strong>Email:</strong> $usermail</li>
                        <li><strong>Mobile Number:</strong> $usermobile</li>
                        <li><strong>dissertation Topic:</strong> $Topic</li>
                        <li><strong>Dissertation ID:</strong> $InvoiceNumber</li>
                        <li><strong>Subject:</strong> $Subject</li>
                        <li><strong>Order type:</strong> $order_type</li>
                        
                        <li><strong>Word Count:</strong> $WordCount</li>
                        <li><strong>Citation :</strong> $citation</li>
                        <li><strong>Academic:</strong> $academic</li>
                        <li><strong>Deadline:</strong> $DeadLine</li>
                        <li><strong>Time Zone:</strong> $time</li>
                        <li><strong>Page:</strong> $page</li>
                        <li><strong>Accurate Price:</strong> $price</li>
                        <li><strong>Additional Comments:</strong> $description</li>
                    </ul>
                    <p>Regards,</p>
                    <p>care@dissertationassist.com</p>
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

        $mail->send();
        $message = "<div class='alert alert-success' role='alert'>
                        Thank you for your inquiry. We will contact you within a few minutes.
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>";

        echo "<script>window.location='https://dissertationassist.com/ThankYou.php?order_id=" . $s_id . "'</script>";
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger' role='alert'>
                        Message could not be sent. Mailer Error: {$mail->ErrorInfo}
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>";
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order now</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <style>
        #captcha-verifiy{
            color: green;
        }
    </style>
</head>
<body>
    <?php include 'header.php' ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 contact-banner ">
                <h1 class=''>Order Your Custom dissertationassist Service</h1>
            </div>
        </div>
    </div>
     <div class="container mb-5">
        <div class="row">
        <nav aria-label="breadcrumb " class='breadcrumbs'>
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Order</li>
  </ol>
</nav>
        </div>
    </div>
    <section class='order'>
        <h3>Order now</h3>
            <div class="container">
                <div class="row">
                    <div class="col-md-9 order-form">
                        <form action="" method="post" onsubmit='return validate_form()' enctype="multipart/form-data">
                            <div class="row">
                            <?php echo $massage ?>
                                <h4>Personal Details :</h4>
                                <div class="col-md-4 mb-3">
                                <label for="username">Name</label>
                                    <input type="text" name='username' id='username' class='form-control' placeholder='Enter Your Full Name'>
                                    <p id="usernameError" style="color: red;"></p>
                                </div>
                                <div class="col-md-4 mb-3">
                                <label for="usermail">Email</label>
                                    <input type="mail" name='usermail' id='usermail' class='form-control' placeholder='Enter Your mail'>
                                    <p id="usermailError" style="color: red;"></p>
                                </div>
                                <div class="col-md-4 mb-3">
                                <label for="usernumber">Phone</label>
                                    <input type="tel" name='usernumber' id='usernumber' class='form-control' placeholder='Enter Your Mobile Number' oninput="validateNumber(event)">
                                    <p id="error-message"></p>
                                </div>
                            </div>
                                <hr>
                                <div class="row">
                                    <h4>Order Details :</h4>
                                    <div class="col-md-4 mb-3">
                                    <label for="topic">Topic</label>
                                    <input type="text" name='topic' id='topic' class='form-control' placeholder='Enter Your Topic'>
                                    <p id="usertopicError" style="color: red;"></p>    
                                </div>
                                    <div class="col-md-4 mb-3">
                                    <label for="topic">Type of Order</label>
                                    <select name="order-type" id="order_type" class='form-select'>
                                    <option value="Select Your Order Type">Select Your Order Type</option>
                                    <option value="Topic Consultation">Topic Consultation</option>
<option value="dissertation Development A-Z">dissertation Development A-Z</option>
<option value="dissertation Abstract Chapter">dissertation Abstract Chapter</option>
<option value="dissertation Introduction Chapter">dissertation Introduction Chapter</option>
<option value="dissertation Literature Review Chapter">dissertation Literature Review Chapter</option>
<option value="dissertation Methodology Chapter">dissertation Methodology Chapter</option>
<option value="dissertation Analysis/ Results Chapter">dissertation Analysis/ Results Chapter</option>
<option value="dissertation Discussion Chapter">dissertation Discussion Chapter</option>
<option value="dissertation Conclusion Chapter">dissertation Conclusion Chapter</option>
<option value="dissertation Proposal">dissertation Proposal</option>
<option value="Research Proposal">Research Proposal</option>
<option value="Essay">Essay</option>
<option value="Term Paper">Term Paper</option>
<option value="Research Paper">Research Paper</option>
<option value="Coursework">Coursework</option>
<option value="Assignment">Assignment</option>
<option value="Report">Report</option>
<option value="Thesis Writing">Thesis Writing</option>
<option value="Thesis Proposal">Thesis Proposal</option>
<option value="Editing">Editing</option>
<option value="Proofreading">Proofreading</option>
<option value="Formatting">Formatting</option>
<option value="Presentation">Presentation</option>
<option value="Primary Research">Primary Research</option>
<option value="Statistical Analysis">Statistical Analysis</option>

                                    </select>
                                    <p id="order_typeError" style="color: red;"></p> 
                                    </div>
                                    <div class="col-md-4 mb-3">
                                    <label for="topic">Select Subject</label>
                                        <select name="subject" id="subject" class='form-select'>
                                        
<option value="Please Select Subject Area">Please Select Subject Area</option>
<option value="Art">Art</option>
<option value="    Architecture">&#160;&#160;&#160; Architecture</option>
<option value="    Dance">&#160;&#160;&#160; Dance</option>
<option value="    Design Analysis">&#160;&#160;&#160; Design Analysis</option>
<option value="    Drama">&#160;&#160;&#160; Drama</option>
<option value="    Movies">&#160;&#160;&#160; Movies</option>
<option value="    Music">&#160;&#160;&#160; Music</option>
<option value="    Paintings">&#160;&#160;&#160; Paintings</option>
<option value="Biology">Biology</option>
<option value="Business">Business</option>
<option value="Chemistry">Chemistry</option>
<option value="Communication and Media">Communication and Media</option>
<option value="    Advertising">&#160;&#160;&#160; Advertising</option>
<option value="    Communication Strategies">&#160;&#160;&#160; Communication Strategies</option>
<option value="    Journalism">&#160;&#160;&#160; Journalism</option>
<option value="    Public Relations">&#160;&#160;&#160; Public Relations</option>
<option value="Creative Writing">Creative Writing</option>
<option value="Economics">Economics</option>
<option value="    Accounting">&#160;&#160;&#160; Accounting</option>
<option value="    Case Study">&#160;&#160;&#160; Case Study</option>
<option value="    Company Analysis">&#160;&#160;&#160; Company Analysis</option>
<option value="    E-Commerce">&#160;&#160;&#160; E-Commerce</option>
<option value="    Finance">&#160;&#160;&#160; Finance</option>
<option value="    Investment">&#160;&#160;&#160; Investment</option>
<option value="    Logistics">&#160;&#160;&#160; Logistics</option>
<option value="    Trade">&#160;&#160;&#160; Trade</option>
<option value="Education">Education</option>
<option value="    Application Essay">&#160;&#160;&#160; Application Essay</option>
<option value="    Education Theories">&#160;&#160;&#160; Education Theories</option>
<option value="    Pedagogy">&#160;&#160;&#160; Pedagogy</option>
<option value="    Teacher&#39;s Career">&#160;&#160;&#160; Teacher&#39;s Career</option>
<option value="Engineering">Engineering</option>
<option value="English">English</option>
<option value="Ethics">Ethics</option>
<option value="History">History</option>
<option value="    African-American Studies">&#160;&#160;&#160; African-American Studies</option>
<option value="    American History">&#160;&#160;&#160; American History</option>
<option value="    Asian Studies">&#160;&#160;&#160; Asian Studies</option>
<option value="    Canadian Studies">&#160;&#160;&#160; Canadian Studies</option>
<option value="    East European Studies">&#160;&#160;&#160; East European Studies</option>
<option value="    Holocaust">&#160;&#160;&#160; Holocaust</option>
<option value="    Latin-American Studies">&#160;&#160;&#160; Latin-American Studies</option>
<option value="    Native-American Studies">&#160;&#160;&#160; Native-American Studies</option>
<option value="    West European Studies">&#160;&#160;&#160; West European Studies</option>
<option value="Law">Law</option>
<option value="    Criminology">&#160;&#160;&#160; Criminology</option>
<option value="    Legal Issues">&#160;&#160;&#160; Legal Issues</option>
<option value="Linguistics">Linguistics</option>
<option value="Literature">Literature</option>
<option value="    American Literature">&#160;&#160;&#160; American Literature</option>
<option value="    Antique Literature">&#160;&#160;&#160; Antique Literature</option>
<option value="    Asian Literature">&#160;&#160;&#160; Asian Literature</option>
<option value="    English Literature">&#160;&#160;&#160; English Literature</option>
<option value="    Shakespeare Studies">&#160;&#160;&#160; Shakespeare Studies</option>
<option value="Management">Management</option>
<option value="Marketing">Marketing</option>
<option value="Mathematics">Mathematics</option>
<option value="Medicine and Health">Medicine and Health</option>
<option value="    Alternative Medicine">&#160;&#160;&#160; Alternative Medicine</option>
<option value="    Health care">&#160;&#160;&#160; Health care</option>
<option value="    Nursing">&#160;&#160;&#160; Nursing</option>
<option value="    Nutrition">&#160;&#160;&#160; Nutrition</option>
<option value="    Pharmacology">&#160;&#160;&#160; Pharmacology</option>
<option value="    Sport">&#160;&#160;&#160; Sport</option>
<option value="Nature">Nature</option>
<option value="    Agricultural Studies">&#160;&#160;&#160; Agricultural Studies</option>
<option value="    Anthropology">&#160;&#160;&#160; Anthropology</option>
<option value="    Astronomy">&#160;&#160;&#160; Astronomy</option>
<option value="    Environmental Issues">&#160;&#160;&#160; Environmental Issues</option>
<option value="    Geography">&#160;&#160;&#160; Geography</option>
<option value="    Geology">&#160;&#160;&#160; Geology</option>
<option value="Philosophy">Philosophy</option>
<option value="Physics">Physics</option>
<option value="Political Science">Political Science</option>
<option value="Psychology">Psychology</option>
<option value="Religion and Theology">Religion and Theology</option>
<option value="Sociology">Sociology</option>
<option value="Technology">Technology</option>
<option value="    Aeronautics">&#160;&#160;&#160; Aeronautics</option>
<option value="    Aviation">&#160;&#160;&#160; Aviation</option>
<option value="    Computer Science">&#160;&#160;&#160; Computer Science</option>
<option value="    Internet">&#160;&#160;&#160; Internet</option>
<option value="    IT Management">&#160;&#160;&#160; IT Management</option>
<option value="    Web Design">&#160;&#160;&#160; Web Design</option>
<option value="Toursim">Toursim</option>
                                        </select>
                                        <p id="subjectError" style="color: red;"></p>    
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="citation">Citation Style</label>
                                        <select name="citation" id="citation" class='form-select'>
                                        <option value="Select Style Of Citation">Select Style Of Citation</option>
<option value="APA Referencing">APA Referencing</option>
<option value="CBE Referencing">CBE Referencing</option>
<option value="Chicago Referencing">Chicago Referencing</option>
<option value="Harvard Referencing">Harvard Referencing </option>
<option value="MLA Referencing">MLA Referencing</option>
<option value="Oxford Referencing">Oxford Referencing</option>
<option value="Turabian Referencing">Turabian Referencing</option>
<option value="Vancouver Referencing">Vancouver Referencing</option>
<option value="Other Referencing">Other Referencing</option>
                                        </select>
                                        <p id="citationError" style="color: red;"></p> 
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="paper">Paper Standard</label>
                                        <select name="paper" id="paper" class='form-select'>
                                        <option value="Select Paper Standard">Select Paper Standard </option>
<option value="Guaranteed 2:2 Standard">Guaranteed 2:2 Standard </option>
<option value="Guaranteed 2:1 Standard">Guaranteed 2:1 Standard </option>
<option value="Guaranteed First Class"> Guaranteed First Class </option>
                                        </select>
                                        <p id="paperError" style="color: red;"></p> 
                                        
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="page">Page Count</label>
                                        <select name="page" id="page" class='form-select'>
                                            
<option value="Select Number of pages">Select Number of pages</option>
<option value="1 pages / 250 words">1 pages / 250 words</option>
<option value="2 pages / 500 words">2 pages / 500 words</option>
<option value="3 pages / 750 words">3 pages / 750 words</option>
<option value="4 pages / 1000 words">4 pages / 1000 words</option>
<option value="5 pages / 1250 words">5 pages / 1250 words</option>
<option value="6 pages / 1500 words">6 pages / 1500 words</option>
<option value="7 pages / 1750 words">7 pages / 1750 words</option>
<option value="8 pages / 2000 words">8 pages / 2000 words</option>
<option value="9 pages / 2250 words">9 pages / 2250 words</option>
<option value="10 pages / 2500 words">10 pages / 2500 words</option>
<option value="11 pages / 2750 words">11 pages / 2750 words</option>
<option value="12 pages / 3000 words">12 pages / 3000 words</option>
<option value="13 pages / 3250 words">13 pages / 3250 words</option>
<option value="14 pages / 3500 words">14 pages / 3500 words</option>
<option value="15 pages / 3750 words">15 pages / 3750 words</option>
<option value="16 pages / 4000 words">16 pages / 4000 words</option>
<option value="17 pages / 4250 words">17 pages / 4250 words</option>
<option value="18 pages / 4500 words">18 pages / 4500 words</option>
<option value="19 pages / 4750 words">19 pages / 4750 words</option>
<option value="20 pages / 5000 words">20 pages / 5000 words</option>
<option value="21 pages / 5250 words">21 pages / 5250 words</option>
<option value="22 pages / 5500 words">22 pages / 5500 words</option>
<option value="23 pages / 5750 words">23 pages / 5750 words</option>
<option value="24 pages / 6000 words">24 pages / 6000 words</option>
<option value="25 pages / 6250 words">25 pages / 6250 words</option>
<option value="26 pages / 6500 words">26 pages / 6500 words</option>
<option value="27 pages / 6750 words">27 pages / 6750 words</option>
<option value="28 pages / 7000 words">28 pages / 7000 words</option>
<option value="29 pages / 7250 words">29 pages / 7250 words</option>
<option value="30 pages / 7500 words">30 pages / 7500 words</option>
<option value="40 pages / 10000 words">40 pages / 10000 words</option>
<option value="50 pages / 12500 words">50 pages / 12500 words</option>
<option value="60 pages / 15000 words">60 pages / 15000 words</option>
<option value="70 pages / 17500 words">70 pages / 17500 words</option>
<option value="80 pages / 20000 words">80 pages / 20000 words</option>
<option value="90 pages / 22500 words">90 pages / 22500 words</option>
<option value="100 pages / 25000 words">100 pages / 25000 words</option>
<option value="110 pages / 27500 words">110 pages / 27500 words</option>
<option value="120 pages / 30000 words">120 pages / 30000 words</option>
<option value="130 pages / 32500 words">130 pages / 32500 words</option>
<option value="140 pages / 35000 words">140 pages / 35000 words</option>
<option value="150 pages / 37500 words">150 pages / 37500 words</option>
<option value="151 (37750 Words)">151 (37750 Words)</option>
<option value="152 (38000 Words)">152 (38000 Words)</option>
<option value="153 (38250 Words)">153 (38250 Words)</option>
<option value="154 (38500 Words)">154 (38500 Words)</option>
<option value="155 (38750 Words)">155 (38750 Words)</option>
<option value="156 (39000 Words)">156 (39000 Words)</option>
<option value="157 (39250 Words)">157 (39250 Words)</option>
<option value="158 (39500 Words)">158 (39500 Words)</option>
<option value="159 (39750 Words)">159 (39750 Words)</option>
<option value="160 (40000 Words)">160 (40000 Words)</option>
<option value="161 (40250 Words)">161 (40250 Words)</option>
<option value="162 (40500 Words)">162 (40500 Words)</option>
<option value="163 (40750 Words)">163 (40750 Words)</option>
<option value="164 (41000 Words)">164 (41000 Words)</option>
<option value="165 (41250 Words)">165 (41250 Words)</option>
<option value="166 (41500 Words)">166 (41500 Words)</option>
<option value="167 (41750 Words)">167 (41750 Words)</option>
<option value="168 (42000 Words)">168 (42000 Words)</option>
<option value="169 (42250 Words)">169 (42250 Words)</option>
<option value="170 (42500 Words)">170 (42500 Words)</option>
<option value="171 (42750 Words)">171 (42750 Words)</option>
<option value="172 (43000 Words)">172 (43000 Words)</option>
<option value="173 (43250 Words)">173 (43250 Words)</option>
<option value="174 (43500 Words)">174 (43500 Words)</option>
<option value="175 (43750 Words)">175 (43750 Words)</option>
<option value="176 (44000 Words)">176 (44000 Words)</option>
<option value="177 (44250 Words)">177 (44250 Words)</option>
<option value="178 (44500 Words)">178 (44500 Words)</option>
<option value="179 (44750 Words)">179 (44750 Words)</option>
<option value="180 (45000 Words)">180 (45000 Words)</option>
<option value="181 (45250 Words)">181 (45250 Words)</option>
<option value="182 (45500 Words)">182 (45500 Words)</option>
<option value="183 (45750 Words)">183 (45750 Words)</option>
<option value="184 (46000 Words)">184 (46000 Words)</option>
<option value="185 (46250 Words)">185 (46250 Words)</option>
<option value="186 (46500 Words)">186 (46500 Words)</option>
<option value="187 (46750 Words)">187 (46750 Words)</option>
<option value="188 (47000 Words)">188 (47000 Words)</option>
<option value="189 (47250 Words)">189 (47250 Words)</option>
<option value="190 (47500 Words)">190 (47500 Words)</option>
<option value="191 (47750 Words)">191 (47750 Words)</option>
<option value="192 (48000 Words)">192 (48000 Words)</option>
<option value="193 (48250 Words)">193 (48250 Words)</option>
<option value="194 (48500 Words)">194 (48500 Words)</option>
<option value="195 (48750 Words)">195 (48750 Words)</option>
<option value="196 (49000 Words)">196 (49000 Words)</option>
<option value="197 (49250 Words)">197 (49250 Words)</option>
<option value="198 (49500 Words)">198 (49500 Words)</option>
<option value="199 (49750 Words)">199 (49750 Words)</option>
<option value="200 (50000 Words)">200 (50000 Words)</option>

                                        </select>
                                        <p id="pageError" style="color: red;"></p>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="academic">Academic Level</label>
                                        <select name="academic" id="academic" class='form-select'>
                                        

<option value="Your Academic Level">Your Academic Level</option>
<option value="High School Level">High School Level</option>
<option value="Undergraduate Level">Undergraduate Level</option>
<option value="Masters Level">Masters Level</option>
<option value="Doctoral/Ph.D. Level">Doctoral/Ph.D. Level</option>

                                        </select>
                                        <p id="academicError" style="color: red;"></p>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="time">Time Zone</label>
                                        <select name="time" id="time" class='form-select'>
                                            
<option selected="selected" value="Time Zone">Time Zone</option>
<option value="GMT -12:00 Eniwetok,Kwajalein">GMT -12:00 Eniwetok,Kwajalein</option>
<option value="GMT -11:00 Samoa Standard Time(Samoa)">GMT -11:00 Samoa Standard Time(Samoa)</option>
<option value="GMT -10:00 Hawaii Standard Time(Honolulu)">GMT -10:00 Hawaii Standard Time(Honolulu)</option>
<option value="GMT -9:00 Alaska Standard Time(anchorage)">GMT -9:00 Alaska Standard Time(anchorage)</option>
<option value="GMT -8:00 Pacific Standard Time(San Francisco)">GMT -8:00 Pacific Standard Time(San Francisco)</option>
<option value="GMT -7:00 Mountain Standard Time(Arizona)">GMT -7:00 Mountain Standard Time(Arizona)</option>
<option value="GMT -7:00 Mountain Standard Time(Denver)">GMT -7:00 Mountain Standard Time(Denver)</option>
<option value="GMT -6:00 South/Latin America Central Time">GMT -6:00 South/Latin America Central Time</option>
<option value="GMT -6:00 Central Standard Time(Chicago)">GMT -6:00 Central Standard Time(Chicago)</option>
<option value="GMT -6:00 Mexico Standard Time(Mexico City)">GMT -6:00 Mexico Standard Time(Mexico City)</option>
<option value="GMT -6:00 Central Standard Time(Saskatchewan)">GMT -6:00 Central Standard Time(Saskatchewan)</option>
<option value="GMT -5:00 S.America Pacific Standard Time(Bogotá)">GMT -5:00 S.America Pacific Standard Time(Bogot&#225;)</option>
<option value="GMT -5:00 Eastern Standard Time(new York)">GMT -5:00 Eastern Standard Time(new York)</option>
<option value="GMT -5:00 Eastern Standard Time(Indiana)">GMT -5:00 Eastern Standard Time(Indiana)</option>
<option value="GMT -4:00 Atlantic Standard Time(Halifax)">GMT -4:00 Atlantic Standard Time(Halifax)</option>
<option value="GMT -4:00 S.America Western Standard Time">GMT -4:00 S.America Western Standard Time</option>
<option value="GMT -4:00 Santiago">GMT -4:00 Santiago</option>
<option value="GMT -3:30 Newfoundland Standard Time(Foundland)">GMT -3:30 Newfoundland Standard Time(Foundland)</option>
<option value="GMT -3:30 S.America Eastern Standard Time">GMT -3:30 S.America Eastern Standard Time</option>
<option value="GMT -3:30 S.America Eastern Day Time (Brasilia)">GMT -3:30 S.America Eastern Day Time (Brasilia)</option>
<option value="GMT -3:30 Greenland">GMT -3:30 Greenland</option>
<option value="GMT -3:30 Mid-Atlantic Standard Time (Atlantic)">GMT -3:30 Mid-Atlantic Standard Time (Atlantic)</option>
<option value="GMT -1:00 Azores Standard Time (Azores)">GMT -1:00 Azores Standard Time (Azores)</option>
<option value="GMT -1:00 Cape Verde Is.">GMT -1:00 Cape Verde Is.</option>
<option value="GMT 0:00 GMT Standard Time (London)">GMT 0:00 GMT Standard Time (London)</option>
<option value="GMT +1:00 Europe Standard Time (Amsterdam)">GMT +1:00 Europe Standard Time (Amsterdam)</option>
<option value="GMT +1:00 Europe Standard Time (Paris)">GMT +1:00 Europe Standard Time (Paris)</option>
<option value="GMT +1:00 Europe Standard Time (Prague)">GMT +1:00 Europe Standard Time (Prague)</option>
<option value="GMT +1:00 Europe Standard Time (Berlin)">GMT +1:00 Europe Standard Time (Berlin)</option>
<option value="GMT +2:00 West Central Africa">GMT +2:00 West Central Africa</option>
<option value="GMT +2:00 Greece Standard Time (Athens)">GMT +2:00 Greece Standard Time (Athens)</option>
<option value="GMT +2:00 Eastern Europe Standard Time(Bucharest)">GMT +2:00 Eastern Europe Standard Time(Bucharest)</option>
<option value="GMT +2:00 Egypt Standard Time (Cairo)">GMT +2:00 Egypt Standard Time (Cairo)</option>
<option value="GMT +2:00 South Africa Standard Time (Pretoria)">GMT +2:00 South Africa Standard Time (Pretoria)</option>
<option value="GMT +2:00 Northern Europe Standard Time(Helsinki)">GMT +2:00 Northern Europe Standard Time(Helsinki)</option>
<option value="GMT +2:00 Israel Standard Time (tel Aviv)">GMT +2:00 Israel Standard Time (tel Aviv)</option>
<option value="GMT +3:00 Saudi Arabia Standard Time (Baghdad)">GMT +3:00 Saudi Arabia Standard Time (Baghdad)</option>
<option value="GMT +3:00 Kuwait, Riyadh">GMT +3:00 Kuwait, Riyadh</option>
<option value="GMT +3:00 Russian Standard Time (Moscow)">GMT +3:00 Russian Standard Time (Moscow)</option>
<option value="GMT +3:00 Nairobi Standard Time (Nairobi)">GMT +3:00 Nairobi Standard Time (Nairobi)</option>
<option value="GMT +3:30 Iran Standard Time (Tehran)">GMT +3:30 Iran Standard Time (Tehran)</option>
<option value="GMT +4:00 Arabian Standard Time (Abu Dhabi)">GMT +4:00 Arabian Standard Time (Abu Dhabi)</option>
<option value="GMT +4:00 Baku Standard Time (Baku)">GMT +4:00 Baku Standard Time (Baku)</option>
<option value="GMT +4:30 Afghanistan Standard Time (Kabul)">GMT +4:30 Afghanistan Standard Time (Kabul)</option>
<option value="GMT +5:00 West Asia Standard Time (Yekaterinburg)">GMT +5:00 West Asia Standard Time (Yekaterinburg)</option>
<option value="GMT +5:00 West Asia Standard Time (Islamabad)">GMT +5:00 West Asia Standard Time (Islamabad)</option>
<option value="GMT +5:30 India Standard Time (New Delhi)">GMT +5:30 India Standard Time (New Delhi)</option>
<option value="GMT +5:30 Colombo Standard Time (Colombo)">GMT +5:30 Colombo Standard Time (Colombo)</option>
<option value="GMT +5:45 Kathmandu">GMT +5:45 Kathmandu</option>
<option value="GMT +6:00 Central Asia Standard Time (Almaty)">GMT +6:00 Central Asia Standard Time (Almaty)</option>
<option value="GMT +6:00 (Astana) (Dhaka)">GMT +6:00 (Astana) (Dhaka)</option>
<option value="GMT +6:00 Sri Jayawardenepura">GMT +6:00 Sri Jayawardenepura</option>
<option value="GMT +6:30 Rangoon">GMT +6:30 Rangoon</option>
<option value="GMT +7:00 Bangkok Standard Time (Bangkok)">GMT +7:00 Bangkok Standard Time (Bangkok)</option>
<option value="GMT +7:00 Krasnoyarsk">GMT +7:00 Krasnoyarsk</option>
<option value="GMT +8:00 China Standard Time (Beijing)">GMT +8:00 China Standard Time (Beijing)</option>
<option value="GMT +8:00 (Irkutsk) Ula an Bataar">GMT +8:00 (Irkutsk) Ula an Bataar</option>
<option value="GMT +8:00 Australia Western Standard Time (Perth)">GMT +8:00 Australia Western Standard Time (Perth)</option>
<option value="GMT +8:00 Singapore Standard Time (Singapore)">GMT +8:00 Singapore Standard Time (Singapore)</option>
<option value="GMT +8:00 Taipei Standard Time (Hong Kong)">GMT +8:00 Taipei Standard Time (Hong Kong)</option>
<option value="GMT +9:00 Tokyo Standard Time (Tokyo)">GMT +9:00 Tokyo Standard Time (Tokyo)</option>
<option value="GMT +9:00 Korea Standard Time (Seoul)">GMT +9:00 Korea Standard Time (Seoul)</option>
<option value="GMT +9:00 Yakutsk Standard Time (Yakutsk)">GMT +9:00 Yakutsk Standard Time (Yakutsk)</option>
<option value="GMT +9:30 Australia Central Day Time (Adelaide)">GMT +9:30 Australia Central Day Time (Adelaide)</option>
<option value="GMT +9:30 Australia Central Standard Time (Darwin)">GMT +9:30 Australia Central Standard Time (Darwin)</option>
<option value="GMT +10:00 Australia Standard Time (Brisbane)">GMT +10:00 Australia Standard Time (Brisbane)</option>
<option value="GMT +10:00 Australia Eastern Day Time (Sydney)">GMT +10:00 Australia Eastern Day Time (Sydney)</option>
<option value="GMT +10:00 West Pacific Standard Time (Guam)">GMT +10:00 West Pacific Standard Time (Guam)</option>
<option value="GMT +10:00 Tasmania Daylight Time (Hobart)">GMT +10:00 Tasmania Daylight Time (Hobart)</option>
<option value="GMT +10:00 Vladivostok Stand Time (Vladivostok)">GMT +10:00 Vladivostok Stand Time (Vladivostok)</option>
<option value="GMT +11:00 Central Pacific Stand Time (Solomon)">GMT +11:00 Central Pacific Stand Time (Solomon)</option>
<option value="GMT +12:00 Fiji Standard Time (Fiji)">GMT +12:00 Fiji Standard Time (Fiji)</option>
<option value="GMT +12:00 New Zealand Day Time (wellington)">GMT +12:00 New Zealand Day Time (wellington)</option>

                                        </select>
                                        <p id="usertimeError" style="color: red;"></p>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="date">Select Dead Line</label>
                                        <input type="date" name='date' id='date' class='form-control' value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
                                        <p id="userdeadlineError" style="color: red;"></p>
                                    </div>
                                    <hr>
                                    <div class="col-md-6 mb-3">
                                        <label for="resource">Choose Files (Total size must be less than 20MB):</label>
                                        <input type="file" id='fileInput' multiple  accept=".doc, .docx" name='Document[]'>
                                        <small id="fileError" class="text-danger d-none">Total file size must not exceed 20MB. An email will be sent to care@dissertationassistassist.com.</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="description">Description:</label>
                                        <textarea name="description" id="description" class='form-control' cols="1" rows="1" placeholder='Write here..'></textarea>
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <label for="price">Your Accurate Price :</label>
                                        <input type="tel" name="price" id="price" placeholder='0 AUD' class='form-control w-50' oninput="validateNumber(event)">
                                        <p id="error-messages"></p>
                                    </div>
                                    </div>
                                    <hr>

                                    <div class="mb-3">
                                    <div class="g-recaptcha mx-auto text-center" data-sitekey="6Lej18gqAAAAALJX_aLRwnQDrsDTryb0aWSH69o5"  data-callback='enablebtn'></div>
                                    <p id="captcha-verifiy" class="validation-msg">Please Verify Captcha</p>
                                    </div>
                                    <div class='mb-3 '>
                                    <input type="submit" value='Order now' class='btn btn-success' name='Order' disabled='disabled'  id='submit_btn'>
                                    </div>
                               
                        </form>
                    </div>
                    <div class="col-md-3"></div>
                </div>
            </div>
    </section>
<?php include 'footer.php' ?>
<script src="js/bootstrap.bundle.min.js"></script>
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
    document.getElementById('fileInput').addEventListener('change', function (event) {
        const files = event.target.files;
        const maxTotalSizeInBytes = 20 * 1024 * 1024; 
        const errorElement = document.getElementById('fileError');
        let totalSize = 0;

       
        for (let file of files) {
            totalSize += file.size;
        }

        if (totalSize > maxTotalSizeInBytes) {
           
            errorElement.classList.remove('d-none');

           
            event.target.value = '';

            
            sendEmailNotification();
        } else {
            
            errorElement.classList.add('d-none');
        }
    });

    function sendEmailNotification() {
        console.log("Simulating email to care@dissertationassistassist.com about file size issue.");
        
    }
</script>
<script>
    function enablebtn() {
        document.getElementById('submit_btn').disabled = false;
        document.getElementById('captcha-verifiy').innerHTML = 'Your Captcha is verified'
    }
</script>
<script>
    function validate_form() {
        let username = document.getElementById('username').value.trim();
        let usermail = document.getElementById('usermail').value.trim();
        let usernumber = document.getElementById('usernumber').value.trim();
        let usertopic = document.getElementById('topic').value.trim();
        let type_of_order = document.getElementById('order_type').value.trim();
        let usersubject = document.getElementById('subject').value.trim();
        let usercitation = document.getElementById('citation').value.trim();
        let userpaper = document.getElementById('paper').value.trim();
        let userpage = document.getElementById('page').value.trim();
        let useracademic = document.getElementById('academic').value.trim();
        let usertime = document.getElementById('time').value.trim();
        let userdeadline = document.getElementById('date').value.trim();
        let userprice = document.getElementById('price').value.trim();

        let mailRegular = /^\S+@\S+\.\S+$/;
        let MobileRegular = /^[0-9]{10}$/;
        
        // Check Username
        if (username === '') {
            document.getElementById('usernameError').innerHTML = 'Please Enter Your Full Name';
            return false;
        } else {
            document.getElementById('usernameError').innerHTML = '';
        }

        // Check Email
        if (usermail === '') {
            document.getElementById('usermailError').innerHTML = 'Please Enter Your Email';
            return false;
        } else if (!usermail.match(mailRegular)) {
            document.getElementById('usermailError').innerHTML = 'Please Enter a valid Email';
            return false;
        } else {
            document.getElementById('usermailError').innerHTML = '';
        }
        
         if (usernumber === '') {
            document.getElementById('error-message').innerHTML = 'Please Enter Your Number';
             return false;
        } else if (!usernumber.match(MobileRegular)) {
            document.getElementById('error-message').innerHTML = 'Please Enter a 10-digit Number';
             return false;
        } else {
            document.getElementById('error-message').innerHTML = '';
        }

        // Check Topic
        if (usertopic === '') {
            document.getElementById('usertopicError').innerHTML = 'Please Enter Your Topic';
            return false;
        } else {
            document.getElementById('usertopicError').innerHTML = '';
        }

        // Check Deadline
        if (userdeadline === '') {
            document.getElementById('userdeadlineError').innerHTML = 'Please Mention Date';
            return false;
        } else {
            document.getElementById('userdeadlineError').innerHTML = '';
        }

        // Check Order Type
        if (type_of_order === '') {
            document.getElementById('order_typeError').innerHTML = 'Please Select one';
            return false;
        } else {
            document.getElementById('order_typeError').innerHTML = '';
        }

        // Check Subject
        if (usersubject === '') {
            document.getElementById('subjectError').innerHTML = 'Please Select one';
            return false;
        } else {
            document.getElementById('subjectError').innerHTML = '';
        }

        // Check Citation
        if (usercitation === '') {
            document.getElementById('citationError').innerHTML = 'Please Select one';
            return false;
        } else {
            document.getElementById('citationError').innerHTML = '';
        }

        // Check Paper
        if (userpaper === '') {
            document.getElementById('paperError').innerHTML = 'Please Select one';
            return false;
        } else {
            document.getElementById('paperError').innerHTML = '';
        }

        // Check Page
        if (userpage === '') {
            document.getElementById('pageError').innerHTML = 'Please Select one';
            return false;
        } else {
            document.getElementById('pageError').innerHTML = '';
        }

        // Check Academic Level
        if (useracademic === '') {
            document.getElementById('academicError').innerHTML = 'Please Select one';
            return false;
        } else {
            document.getElementById('academicError').innerHTML = '';
        }

        // Check Time
        if (usertime === '') {
            document.getElementById('usertimeError').innerHTML = 'Please Select one';
            return false;
        } else {
            document.getElementById('usertimeError').innerHTML = '';
        }
        
        if(userprice === ''){
            document.getElementById('error-messages').innerHTML = 'Please Enter Your Price';
            return false;
        } else {
            document.getElementById('error-messages').innerHTML = '';
        }

        return true;
    }
</script>

<script>
    function validateNumber(event) {
        event.target.value = event.target.value.replace(/[^0-9]/g, '');
        var usernumber = event.target.value;
        var userprice = event.target.value;
        var MobileRegular = /^[0-9]{10}$/;
        var PriceRegular = /^[0-9]+$/

        if (usernumber === '') {
            document.getElementById('error-message').innerHTML = 'Please Enter Your Number';
        } else if (!usernumber.match(MobileRegular)) {
            document.getElementById('error-message').innerHTML = 'Please Enter a 10-digit Number';
        } else {
            document.getElementById('error-message').innerHTML = '';
        }

        if(userprice === ''){
            document.getElementById('error-messages').innerHTML = 'Please Enter Your Price';
        } else {
            document.getElementById('error-messages').innerHTML = '';
        }

        
    }
</script>
</body>
</html>