<?php 
session_start();
require_once "db.php";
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
            echo "<script>window.location = 'Block.php';</script>";
              // exit;
        } 
    }
    }
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    $New_date = date("Y-m-d");

    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/SMTP.php';

    if(isset($_POST['submit'])){
        $username = isset($_POST['user']) ? $_POST['user'] : '';
        $usermail = isset($_POST['email']) ? $_POST['email'] : '';
        $usermobile = isset($_POST['usernumber']) ? $_POST['usernumber']: '';
        $purpose = isset($_POST['purposeOfContact']) ? $_POST['purposeOfContact'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        $timeZone = isset($_POST['timeZone']) ? $_POST['timeZone'] : '';
        if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){
            
            $secret_key = '6Lcrka8qAAAAAAtsqa8uAQgsV1mGpsAfUR8nLnMH';
            $responce = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']);
            
            $res = json_decode($responce);
            if($res->success){
            $insert_enq = "INSERT INTO `enquiries`(`enquries_id`, `User_name`, `User_mail`, `User_number`, `Purpose`, `des`, `time`, `new_date`) 
            VALUES ('$username','$usermail','$usermobile','$purpose','$description','$timeZone','$New_date')";
            $result_enq = mysqli_query($connection, $insert_enq);
                if($result_enq > 0){
                    try{
                        $mail=new PHPMailer(true);
                        $mail->isSMTP();
                        $mail->Host = "mail.dissertationhelpassist.com";
                        $mail->SMTPAuth = true;
                        $mail->Username = "contact@dissertationhelpassist.com";
                        $mail->Password = "Aditya@123$";
                        $mail->SMTPSecure = "ssl";
                        $mail->Port = 465;
                        $mail->setFrom("contact@dissertationhelpassist.com", "Enquairy Bestassignment Helps");
                        $mail->addAddress($usermail, $username); 
                        $mail->addAddress("dissertationhelpassist@gmail.com"); 
                        $mail->isHTML(true);
                        $mail->Subject = "Query submitted by: $usermail, Purpose of contact:";
                        $mail->Body = "
                        <html>
        <head>
            <title>Enquiries</title>
        </head>
        <body style='padding:20px; background-color: #fff; font-family: Arial, sans-serif;'>
            <div style=''>
            
            
            <h3>Hello Support Team</h3>
                <h1>Hello $username Welcome to Our dissertationhelpassists.com</h1>
                <p>So we will Enquiring you within a minute</p>
                <p>If any Doubt will be there You can ask ..</p>
                <div style=' padding: 10px; border-radius: 5px; margin-top: 20px;'>
                    <h2>Contact Information:</h2>
                    <p>Name: $username</p>
                    <p>Email: $usermail</p>
                    <p>Phone: $number</p>
                    <p>Assignments: $assign</p>
                    <p>Query: $enq</p>
                </div>
            </div>
            <div style='color: #ce1414; padding: 20px;'>
                        <p>Thanks,</p>
                        <p>dissertationhelpassist Team</p>
                        <p>USA: + 1 206 2798153</p>
                        <p>UK: + 44 121 7900441</p>
                        <p>Australia: + 61 73 1860300</p>
                        <p>India: +91-720-41-59003</p>
                        <p>Email support: <a>care@dissertationhelpassist.com</a></p>
                        <a href='https://dissertationhelpassist.com/About.php'><button style='background-color: red; color: #fff; padding:10px; border: none;'>Know More...</button></a>
                    </div>
                    <div style='padding: 20px; font-size: 9px;'>
                    <p>Disclaimer: We strongly discourage any form of academic misconduct. Our services are designed solely to provide guidance and references, aiding in a deeper understanding of concepts through the expertise of our subject matter specialists
        </p></div>
        </body>
        </html>";
        $mail->send();
        $massage = "<div class='alert alert-success' role='alert'> Thank you for your inquiry. We will contact you within a few minutes.
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>";
        
        echo "<script>window.location('Contact.php','self_')</script>";
                    } 
                
                    
                        catch(Exception $e){
                        $massage = "<div class='alert alert-danger' role='alert'> Message could not be sent. Mailer Error: {$mail->ErrorInfo}
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                    </div>";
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
    <title>Contact</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <?php include 'header.php' ;
    ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 contact-banner ">
                <h1 class=''>Connect with Dissertation Experts</h1>
            </div>
        </div>
    </div>
     <div class="container mb-5">
        <div class="row">
        <nav aria-label="breadcrumb " class='breadcrumbs'>
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Contact</li>
  </ol>
</nav>
        </div>
    </div>

    <section class='contact'>
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <form action="" method="post" onsubmit='return validate_form()'>
                        <h3 class='text-center'>Contact Information</h3>
                        <?php echo $massage ?>
                        <div class="mb-3  w-75">
                            <label for="user" class="form-label">Name :</label>
                            <input
                                type="text"
                                class="form-control "
                                name="user"
                                id="user"
                                aria-describedby="UserValid"
                                placeholder="Enter Your Name"
                            />
                            <small id="UserValid" class="form-text text-muted text-red"></small>
                        </div>
                        <div class="mb-3  w-75">
                            <label for="email" class="form-label">Email :</label>
                            <input
                                type="mail"
                                class="form-control "
                                name="email"
                                id="email"
                                aria-describedby="emailValid"
                                placeholder="Enter Your Mail"
                            />
                            <small id="emailValid" class="form-text text-muted text-red "></small>
                        </div>
                        <div class="mb-3  w-75">
                            <label for="usernumber" class="form-label">Phone :</label>
                            <input
                                type="tel"
                                class="form-control "
                                name="usernumber"
                                id="usernumber"
                                aria-describedby="numberValid"
                                placeholder="Enter Your Mobile Number"
                                oninput="validateNumber(event)"
                            />
                            <small id="numberValid" class=""></small>
                        </div>
                        <div class="mb-3  w-75">
                        <label for="purposeOfContact" class="form-label">Select Purpose of Contact :</label>
<select class="form-select form-select-sm " name="purposeOfContact" id="purposeOfContact" required>
    <option selected>Select one</option>
    <option value="dissertation-writing">Dissertation Writing</option>
    <option value="research-assistance">Research Assistance</option>
    <option value="proofreading-editing">Proofreading/Editing</option>
    <option value="dissertation-formatting">Dissertation Formatting</option>
    <option value="data-analysis">Data Analysis</option>
    <option value="plagiarism-check">Plagiarism Check</option>
    <option value="consultation">Consultation Services</option>
    <option value="other">Other (please specify)</option>
</select>

                        </div>
                        <div class="mb-3  w-75">
                            <label for="" class="form-label">Enter Your Complaint :</label>
                            <textarea class="form-control " name="description" id="description" rows="3" placeholder='Enter Complaint here..'></textarea>
                        </div>
                        <div class="mb-3  w-75">
                        <label for="timeZone" class="form-label">Select Time Zone</label>
<select class="form-select form-select-sm  mx-auto" name="timeZone" id="timeZone" required>
    <option selected>Select one</option>
                                                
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

                        </div>
                        <div class='mb-3 mx-auto text-center'>
            <div class="g-recaptcha mx-auto text-center" data-sitekey="6Lej18gqAAAAALJX_aLRwnQDrsDTryb0aWSH69o5"  data-callback='enablebtn'></div>
<p id="captchaValid" class="validation-msg">Please Verify Captcha</p>
        </div>

                        <div class='mb-3 '>
                        <input type="submit" value='Submit' class='btn btn-success' name='submit' disabled='disabled'  id='submit_btn'>
                        </div>
                        
                    </form>
                </div>
                <div class="col-md-3 contact-address">
                    <h3>Contact us here..</h3>
                    <div>
                        <p><i class="bi bi-telephone-fill"></i></p>
                        <h5>Phone</h5>
                        <p><span>AUS :</span>&nbsp + 61 73 1860300</p>
                        <p><span>USA :</span>&nbsp + 1 206 2798153</p>
                        <p><span>UK :</span>&nbsp + 44 121 7900441</p>
                    </div>
                    <div>
                        <p><i class="bi bi-envelope-fill"></i></p>
                        <h5>Email Address</h5>
                        <p>dissertationassist.com@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
<script>
    function validate_form(){
        let username = document.getElementById('user').value.trim();
        let email = document.getElementById('email').value.trim();
        let mobile = document.getElementById('number').value.trim();
        let mailRegular = /^\S+@\S+\.\S+$/;
        let MobileRegular = /^[0-9]{10}$/;

        if(username === ''){
            document.getElementById('UserValid').innerHTML = 'Please Enter Your Name.';
            return false;
        } else {
            document.getElementById('UserValid').innerHTML = '';
        }
        if (email === '') {
            document.getElementById('emailValid').innerHTML = 'Please enter your email.';
            return false;
        } else if (!email.match(mailRegular)) {
            document.getElementById('emailValid').innerHTML = 'Please enter a valid email.';
            return false;
        } else {
            document.getElementById('emailValid').innerHTML = '';
        }
       
        return true;
    }
</script>
<script>
    function validateNumber(event) {
        event.target.value = event.target.value.replace(/[^0-9]/g, '');
        var usernumber = event.target.value;

        var MobileRegular = /^[0-9]{10}$/;
        var PriceRegular = /^[0-9]+$/

        if (usernumber === '') {
            document.getElementById('numberValid').innerHTML = 'Please Enter Your Number';
        } else if (!usernumber.match(MobileRegular)) {
            document.getElementById('numberValid').innerHTML = 'Please Enter a 10-digit Number';
        } else {
            document.getElementById('numberValid').innerHTML = '';
        }

        

        
    }
</script>
</body>
</html>