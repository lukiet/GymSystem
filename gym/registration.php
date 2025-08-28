<?php
error_reporting(0);
require_once('include/config.php');

if(isset($_POST['submit']))
{ 
	$fname = trim($_POST['fname'] ?? '');
	$lname = trim($_POST['lname'] ?? '');
	$mobile = trim($_POST['mobile'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$state = trim($_POST['state'] ?? '');
	$city = trim($_POST['city'] ?? '');
	$Password = $_POST['password'] ?? '';
	$RepeatPassword = $_POST['RepeatPassword'] ?? '';
	$pass = md5($Password);

	$errors = [];

	if($fname === '') {
		$errors['fname'] = 'Please enter First Name';
	}
	if($mobile === '') {
		$errors['mobile'] = 'Please enter Mobile Number';
	} elseif(!preg_match('/^[0-9]{10}$/', $mobile)) {
		$errors['mobile'] = 'Mobile number must be 10 digits';
	}
	if($email === '') {
		$errors['email'] = 'Please enter Email';
	} elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors['email'] = 'Please enter a valid Email address';
	}
	if($state === '') {
		$errors['state'] = 'Please enter State';
	}
	if($city === '') {
		$errors['city'] = 'Please enter City';
	}
	if($Password === '' || $RepeatPassword === '') {
		$errors['password'] = 'Password and Confirm Password cannot be empty';
	} elseif($Password !== $RepeatPassword) {
		$errors['password'] = 'Password and Confirm Password do not match';
	} elseif(!preg_match('/(?=.*\\d)(?=.*[a-z])(?=.*[A-Z]).{6,}/', $Password)) {
		$errors['password'] = 'Password must be at least 6 characters and include upper, lower and a number';
	}

	$usermatch = $dbh->prepare("SELECT mobile,email FROM tbluser WHERE (email=:usreml OR mobile=:mblenmbr)");
	$usermatch->execute(array(':usreml'=>$email,':mblenmbr'=>$mobile)); 
	$row = $usermatch->fetch(PDO::FETCH_ASSOC);
	if($row) {
		if($email === $row['email']) $errors['email'] = 'Email already exists';
		if($mobile === $row['mobile']) $errors['mobile'] = 'Mobile number already exists';
	}

	if(empty($errors)){
		$sql = "INSERT INTO tbluser (fname,lname,email,mobile,state,city,password) Values(:fname,:lname,:email,:mobile,:state,:city,:Password)";
		$query = $dbh -> prepare($sql);
		$query->bindParam(':fname',$fname,PDO::PARAM_STR);
		$query->bindParam(':lname',$lname,PDO::PARAM_STR);
		$query->bindParam(':email',$email,PDO::PARAM_STR);
		$query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
		$query->bindParam(':state',$state,PDO::PARAM_STR);
		$query->bindParam(':city',$city,PDO::PARAM_STR);
		$query->bindParam(':Password',$pass,PDO::PARAM_STR);
		$query -> execute();
		$lastInsertId = $dbh->lastInsertId();
		if($lastInsertId>0)
		{
			echo "<script>alert('Registration successful. Please login');</script>";
			echo "<script> window.location.href='login.php';</script>";
			exit;
		}
		else 
		{
			$errors['general'] = 'Registration not successful';
		}
	}

}
 ?>
<!DOCTYPE html>
<html lang="zxx">
<head>
	<title>Gym Management System</title>
	<meta charset="UTF-8">
	<!-- Stylesheets -->
	<link rel="stylesheet" href="css/bootstrap.min.css"/>
	<link rel="stylesheet" href="css/font-awesome.min.css"/>
	<link rel="stylesheet" href="css/owl.carousel.min.css"/>
	<link rel="stylesheet" href="css/nice-select.css"/>
	<link rel="stylesheet" href="css/slicknav.min.css"/>

	<!-- Main Stylesheets -->
	<link rel="stylesheet" href="css/style.css"/>

</head>
<body>
	<!-- Page Preloder -->
	

	<!-- Header Section -->
	<?php include 'include/header.php';?>
	<!-- Header Section end -->
	                                                                              
	<!-- Page top Section -->
	<section class="page-top-section set-bg" data-setbg="img/page-top-bg.jpg">
		<div class="container">
			<div class="row">
				<div class="col-lg-7 m-auto text-white">
					<h2>Registration</h2>
				</div>
			</div>
		</div>
	</section>
	<!-- Page top Section end -->

	<!-- Contact Section -->
	<section class="contact-page-section spad overflow-hidden">
		<div class="container">
			
			<div class="row">
				<div class="col-lg-2">
				</div>
				<div class="col-lg-8">
						<?php if(!empty($errors['general'])){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($errors['general']); ?> </div><?php } ?>
						<?php if(!empty($errors)){
							echo '<div class="errorWrap"><strong>ERROR</strong>:<ul style="margin:0;padding-left:18px;">';
							foreach($errors as $k=>$v){ if($k==='general') continue; echo '<li>'.htmlentities($v).'</li>'; }
							echo '</ul></div>'; }
						?><br>
					<form class="singup-form contact-form" method="post">
						<div class="row">
							<div class="col-md-6">
								<input type="text" name="fname" id="fname" placeholder="First Name" pattern="[A-Za-z]+" title="letters only" autocomplete="off" value="<?php echo htmlspecialchars($fname ?? ''); ?>" required>
								<?php if(!empty($errors['fname'])) echo '<div class="field-error">'.htmlentities($errors['fname']).'</div>'; ?>
							</div>
							<div class="col-md-6">
								<input type="text" name="lname" id="lname" placeholder="Last Name" pattern="[A-Za-z]+" title="letters only" autocomplete="off" value="<?php echo htmlspecialchars($lname ?? ''); ?>" required>
							</div>
							<div class="col-md-6">
								<input type="email" name="email" id="email" placeholder="Your Email" autocomplete="off" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
								<?php if(!empty($errors['email'])) echo '<div class="field-error">'.htmlentities($errors['email']).'</div>'; ?>
							</div>
							<div class="col-md-6">
								<input type="text" name="mobile" id="mobile" maxlength="10" placeholder="Mobile Number" autocomplete="off" value="<?php echo htmlspecialchars($mobile ?? ''); ?>" pattern="[0-9]+" title="only numbers" required>
								<?php if(!empty($errors['mobile'])) echo '<div class="field-error">'.htmlentities($errors['mobile']).'</div>'; ?>
							</div>
							<div class="col-md-6">
								<input type="text" name="state" id="state" placeholder="Your State" pattern="[A-Za-z\s]+" title="letters only" autocomplete="off" value="<?php echo htmlspecialchars($state ?? ''); ?>" required>
								<?php if(!empty($errors['state'])) echo '<div class="field-error">'.htmlentities($errors['state']).'</div>'; ?>
							</div>
							<div class="col-md-6">
								<input type="text" name="city" id="city" placeholder="Your City" pattern="[A-Za-z\s]+" title="letters only" autocomplete="off" value="<?php echo htmlspecialchars($city ?? ''); ?>" required>
								<?php if(!empty($errors['city'])) echo '<div class="field-error">'.htmlentities($errors['city']).'</div>'; ?>
							</div>
							<div class="col-md-6">
								<input type="password" name="password" id="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="at least one number and one uppercase and lowercase letter, and at least 6 or more characters" placeholder="Password" autocomplete="off">
								<?php if(!empty($errors['password'])) echo '<div class="field-error">'.htmlentities($errors['password']).'</div>'; ?>
							</div>
							<div class="col-md-6">
								<input type="password" name="RepeatPassword" id="RepeatPassword" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="at least one number and one uppercase and lowercase letter, and at least 6 or more characters" placeholder="Confirm Password" autocomplete="off" required>
							</div>
							<div class="col-md-4">
						<input type="submit" id="submit" name="submit" value="Register Now" class="site-btn sb-gradient">
								
							</div>
						</div>
					</form>
				</div>
				<div class="col-lg-2">
				</div>
			</div>
		</div>
	</section>
	<!-- Trainers Section end -->



	<!-- Footer Section -->
<?php include 'include/footer.php'; ?>
	<!-- Footer Section end -->
	
	<div class="back-to-top"><img src="img/icons/up-arrow.png" alt=""></div>

	<!--====== Javascripts & Jquery ======-->
	<script src="js/vendor/jquery-3.2.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.slicknav.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/jquery.nice-select.min.js"></script>
	<script src="js/jquery-ui.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/main.js"></script>

	</body>
</html>
 <style>
.errorWrap {
    padding: 10px;
    margin: 0 0 20px 0;
    background: #dd3d36;
    color:#fff;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.succWrap{
    padding: 10px;
    margin: 0 0 20px 0;
    background: #5cb85c;
    color:#fff;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.field-error{color:#fff;background:#e74c3c;padding:6px 8px;margin-top:6px;border-radius:4px;font-size:13px}
        </style>
<script>
document.addEventListener('DOMContentLoaded', function(){
	var form = document.querySelector('.singup-form');
	if(!form) return;
	form.addEventListener('submit', function(e){
		var errors = [];
		var fname = document.getElementById('fname').value.trim();
		var email = document.getElementById('email').value.trim();
		var mobile = document.getElementById('mobile').value.trim();
		var password = document.getElementById('password').value;
		var repeat = document.getElementById('RepeatPassword').value;
		if(fname==='') errors.push('First Name is required');
		if(!/^[0-9]{10}$/.test(mobile)) errors.push('Mobile must be 10 digits');
		if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) errors.push('Enter a valid email');
		if(password==='') errors.push('Password is required');
		if(password!==repeat) errors.push('Password and Confirm Password do not match');
		if(errors.length){
			e.preventDefault();
			var wrapper = document.createElement('div');
			wrapper.className='errorWrap';
			wrapper.innerHTML = '<strong>ERROR</strong>:<ul style="margin:0;padding-left:18px;">' + errors.map(function(x){return '<li>'+x+'</li>'}).join('') + '</ul>';
			var existing = document.querySelector('.errorWrap');
			if(existing) existing.parentNode.removeChild(existing);
			form.parentNode.insertBefore(wrapper, form);
			window.scrollTo({top: wrapper.offsetTop-40, behavior:'smooth'});
		}
	});
});
</script>