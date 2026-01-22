<?php 
session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
<meta content='width=device-width, initial-scale=1, user-scalable=1, minimum-scale=1, maximum-scale=5' name='viewport'>
<meta name="title" content="Expert Tutor Enrollment – Help Shape Academic Success with DissertationAssist.com">
    <meta name="description" content="Register as an expert tutor on DissertationAssist.com to mentor students through their dissertation projects, offer innovative academic support, and join a dynamic community of scholars." />
	<link rel="canonical" href="https://dissertationassist.com/Tutor_Registertation.php" >
	<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Expert Tutor Enrollment – Help Shape Academic Success with DissertationAssist.com">
	<meta property="og:locale" content="en_US" />
	<meta property="og:type" content="website" />
	<meta property="og:title" content="Expert Tutor Enrollment – Help Shape Academic Success with DissertationAssist.com" />
	<meta property="og:description" content="Register as an expert tutor on DissertationAssist.com to mentor students through their dissertation projects, offer innovative academic support, and join a dynamic community of scholars." />
	<meta property="og:url" content="https://dissertationassist.com/Tutor_Registertation.php"/>
	<meta property="og:image" content="https://dissertationassist.com/Image/logo.png">
	<meta name="keywords" content="tutor registration, dissertation tutor, academic tutor, tutor sign up, dissertation assistance, academic mentoring, tutoring jobs, DissertationAssist.com">
    <title>Expert Tutor Enrollment – Help Shape Academic Success with DissertationAssist.com</title>
    <link rel="shortcut icon" href="Image/logo.png" type="x-icon" >

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>
<body>
<?php include 'header.php' ?>
<div class="container">
	<div class="row">
		<div class="col-md-12 tutor">
			<form action="" method="post" enctype = "multipart/form-data" onsubmit = "return Validate_tutor()">
				<h1>Tutor Register</h1>
				<div class="row">
					<div class="col-md-6">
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
                            <small id="UserValid" class="form-text text-red"></small>
                        </div>
					</div>

					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="userMail" class="form-label">Email :</label>
                            <input
                                type="email"
                                class="form-control "
                                name="userMail"
                                id="userMail"
                                aria-describedby="emailValid"
                                placeholder="Enter Your Email"
                            />
                            <small id="emailValid" class="form-text text-red"></small>
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="userNumber" class="form-label">Number :</label>
                            <input
                                type="text"
                                class="form-control "
                                name="userNumber"
                                id="userNumber"
                                aria-describedby="UserNumber"
                                placeholder="Enter Your Mobile Number"
                            />
                            <small id="UserNumber" class="form-text text-red"></small>
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Qualification" class="form-label">Qualification :</label>
                            	<select class="form-select form-select-md " name="Qualification" id="Qualification" required>
    								<option selected>Select one</option>
									<option value="High school">High school</option>
									<option value="College">College</option>
									<option value="Bachelor">Bachelor</option>
									<option value="Engineering">Engineering</option>
									<option value="Masters">Masters</option>
									<option value="PhD">PhD</option>
									<option value="Thesis">Thesis</option>
									<option value="Research">Research</option>
									<option value="Other">Other</option>
								</select>
                            
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Writing-Type" class="form-label">Writing-Type :</label>
                            	<select class="form-select form-select-md " name="Writing-Type" id="Writing-Type" required>
    								<option selected>Select one</option>
									<option value="Assignment type">Assignment type</option>
									<option value="Assignment">Assignment</option>
									<option value="Business Proposal">Business Proposal</option>
									<option value="Case Study">Case Study</option>
									<option value="Complete Dissertation">Complete Dissertation</option>
									<option value="Dissertation Proposal">Dissertation Proposal</option>
									<option value="PowerPoint Presentation">PowerPoint Presentation</option>
									<option value="Essay">Essay</option>
									<option value="PowerPoint Presentation">PowerPoint Presentation</option>
									<option value="Research Paper">Research Paper</option>
									<option value="Term Paper">Term Paper</option>
									<option value="Thesis">Thesis</option>
								</select>
                            
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Country" class="form-label">Country :</label>
                            	<select class="form-select form-select-md " name="Country" id="Country" required>
    								<option selected>Select one</option>
									<option value="AFN">Afghanistan</option>
									<option value="USD">American </option>
									<option value="XCD">Argentina</option>
									<option value="AUD">Australia</option>
									<option value="EUR">Austria</option>
									<option value="BDT">Bangladesh</option>
									<option value="EUR">Belgium</option>
									<option value="BRL">Brazil</option>
									<option value="CAD">Canada</option>
									<option value="CNY">China</option>
									<option value="DKK">Denmark</option>
									<option value="EUR">France</option>
									<option value="EUR">Germany</option>
									<option value="ISK">Iceland</option>
									<option value="INR">India</option>
									<option value="IDR">Indonesia</option>
									<option value="JPY">Japan</option>
									<option value="KES">Kenya</option>
									<option value="MYR">Malaysia</option>
									<option value="NPR">Nepal</option>
									<option value="NZD">New Zealand</option>
									<option value="PKR">Pakistan</option>
									<option value="SGD">Singapore</option>
									<option value="LKR">Sri Lanka</option>
									<option value="USD">United States</option>
									<option value="Pound">United Kingdom</option>								
								</select>
                            
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Teaching-Experience" class="form-label">Teaching Experience :</label>
                            	<select class="form-select form-select-md " name="Teaching-Experience" id="Teaching-Experience" required>
    								<option selected>Select one</option>
									<option value="Fresher">Fresher</option>
									<option value="6 months">6 months</option>
									<option value="1 year+">1 year+</option>
									<option value="2 year+">2 year+</option>
									<option value="3 year+">3 year+</option>
									<option value="5 year+">5 year+</option>
									<option value="6 year+">6 year+</option>
									<option value="7 year+">7 year+</option>
									<option value="8 year+">8 year+</option>
									<option value="9 year+">9 year+</option>
									<option value="10 year+">10 year+</option>																
								</select>
								
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Grade" class="form-label">Writing Grade Level :</label>
                            	<select class="form-select form-select-md " name="Grade" id="Grade" required>
    								<option selected>Select one</option>
									<option value="High school">High school</option>
									<option value="College">College</option>
									<option value="Bachelor">Bachelor</option>
									<option value="Engineering">Engineering</option>
									<option value="Masters">Masters</option>
									<option value="PhD">PhD</option>																
								</select>
                            
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Resume" class="form-label">Upload Resume :</label>
							<input
                                type="file"
                                class="form-control "
                                name="Resume"
                                id="Resume"
                                aria-describedby="Resume"
                               accept=".doc, .docx" name='Document[]'
                            />
                            <small id="ValidResume" class="form-text text-red"></small>
                            
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Photo" class="form-label">Upload Photo :</label>
							<input
                                type="file"
                                class="form-control "
                                name="Photo"
                                id="Photo"
                                aria-describedby="Photo"
                               accept=".jpg, .png" name='Document[]'
                            />
                            <small id="ValidPhoto" class="form-text text-red"></small>
                            
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Cost" class="form-label">Cost per 100 Words :</label>
							<input
                                type="text"
                                class="form-control "
                                name="Cost"
                                id="Cost"
                                aria-describedby="Cost"
								placeholder='Cost per 100 words'
                            />
                            <small id="ValidCost" class="form-text text-red"></small>
                            
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="about" class="form-label">About Your Self :</label>
                            <textarea class="form-control " name="about" id="about" rows="1" placeholder='Introduction Your Self..'></textarea>
							<small id="ValidAbout" class="form-text text-red"></small>
						</div>
						
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="skill" class="form-label">Additional Skills :</label>
                            <textarea class="form-control " name="skill" id="skill" rows="1" placeholder='Write Your Additional Skills..'></textarea>
                        </div>
					</div>
					<div class="col-md-6">
						<div class="mb-3  w-75">
                            <label for="Sample" class="form-label">Work Sample :</label>
							<input
                                type="file"
                                class="form-control "
                                name="Sample"
                                id="Sample"
                                aria-describedby="Sample"
								multiple
                               accept=".doc, .docx" name='Document[]'
                            />
                            <small id="ValidSample" class="form-text text-red"></small>
                            
                        </div>
					</div>
				</div>
				<input type="submit" value="Register" name='Register' id='Register' class='mx-auto tutor-btn'>
			</form>
		</div>
	</div>
</div>
<?php include 'footer.php' ?>
<script>
	function Validate_tutor(){
		let username = document.getElementById('user').value.trim();
		let useremail = document.getElementById('userMail').value.trim();
		let usernumber = document.getElementById('userNumber').value.trim();
		let upload_resume = document.getElementById('Resume').value.trim();
		let upload_photo = document.getElementById('Photo').value.trim();
		let cost = document.getElementById('Cost').value.trim();
		let work_sample = document.getElementById('Sample').value.trim();
		

		let mailRegular = /^\S+@\S+\.\S+$/;
		var MobileRegular = /^[0-9]{10}$/;
        var PriceRegular = /^[0-9]+$/;

		if(username === ''){
			document.getElementById('UserValid').innerHTML = 'Please Enter Your Name';
			return false;
		} else {
			document.getElementById('UserValid').innerHTML = '';
		}

		if(useremail === ''){
			document.getElementById('emailValid').innerHTML = 'Please Enter Your Email';
			return false;
		} else if(!useremail.match(mailRegular)){
			document.getElementById('emailValid').innerHTML = 'Please Enter Your Valid Email';
			return false;
		} else {
			document.getElementById('emailValid').innerHTML = '';
		}


		if(usernumber === ''){
			document.getElementById('UserNumber').innerHTML = 'Please Enter Your Mobile Number';
			return false;
		} else if(!usernumber.match(MobileRegular)){
			document.getElementById('UserNumber').innerHTML = 'Please Enter Your Valid Mobile Number';
			return false;
		} else {
			document.getElementById('UserNumber').innerHTML = '';
		}

		if(upload_resume === ''){
			document.getElementById('ValidResume').innerHTML = 'Please Upload Your Resume';
			return false;
		} else {
			document.getElementById('ValidResume').innerHTML = '';
		}

		if(upload_photo === ''){
			document.getElementById('ValidPhoto').innerHTML = 'Please Upload Your Photo';
			return false;
		} else {
			document.getElementById('ValidPhoto').innerHTML = '';
		}

		if(cost === ''){
			document.getElementById('ValidCost').innerHTML = 'Please Enter Your Cost per 100 words';
			return false;
		} else if(!cost.match(PriceRegular)){
			document.getElementById('ValidCost').innerHTML = 'Please Enter Valid Cost';
			return false;
		} else {
			document.getElementById('ValidCost').innerHTML = '';
		}

		if(work_sample === ''){
			document.getElementById('ValidSample').innerHTML = 'Please Upload Yours Sample Works..';
			return false;
		} else {
			document.getElementById('ValidSample').innerHTML = '';
		}

		
		

		return true;
	}
</script>
</body>
</html>