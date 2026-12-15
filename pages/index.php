<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Cure Grocery and Sales Inventory System">
	<meta name="author" content="">

	<title>CURE GROCERY - Login</title>

	<link rel="shortcut icon" href="logoc.jpg">
	<!-- Bootstrap Core CSS -->
	<link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<!-- MetisMenu CSS -->
	<link href="../vendor/metisMenu/metisMenu.min.css" rel="stylesheet">

	<!-- Custom CSS -->
	<link href="../dist/css/sb-admin-2.css" rel="stylesheet">

	<!-- Custom Fonts -->
	<link href="../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

	<style>
		html, body {
			height: 100%;
			margin: 0;
			padding: 0;
		}
		body {
			background: linear-gradient(rgba(15, 23, 42, 0.60), rgba(15, 23, 42, 0.70)), url('pics/grocery_bg.jpg') no-repeat center center fixed;
			background-size: cover;
			font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.login-wrapper {
			width: 100%;
			max-width: 420px;
			padding: 20px;
			margin: auto;
		}
		.login-panel {
			background: rgba(255, 255, 255, 0.96);
			border-radius: 14px;
			box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
			border: 1px solid rgba(255, 255, 255, 0.4);
			overflow: hidden;
			margin-bottom: 15px;
			margin-top: 0 !important;
			transition: transform 0.3s ease;
		}
		.login-panel .panel-heading {
			background: linear-gradient(135deg, #27ae60 0%, #1e824c 100%);
			color: #ffffff !important;
			text-align: center;
			padding: 22px 15px;
			border-bottom: none;
		}
		.login-panel .panel-title {
			font-size: 21px;
			font-weight: 700;
			letter-spacing: 1px;
			margin: 0;
			text-transform: uppercase;
			color: #ffffff;
		}
		.nav-pills {
			background: #eef2f6;
			padding: 5px;
			border-radius: 8px;
			margin: 20px 20px 0 20px;
			display: flex;
		}
		.nav-pills > li {
			flex: 1;
			text-align: center;
		}
		.nav-pills > li > a {
			border-radius: 6px;
			font-weight: 600;
			color: #4b5563;
			padding: 9px;
			transition: all 0.2s ease;
		}
		.nav-pills > li.active > a, 
		.nav-pills > li.active > a:focus, 
		.nav-pills > li.active > a:hover {
			background: #27ae60 !important;
			color: #ffffff !important;
			box-shadow: 0 4px 10px rgba(39, 174, 96, 0.35);
		}
		.tab-content {
			padding: 20px 24px 24px;
		}
		.form-control {
			height: 44px;
			border-radius: 7px;
			border: 1px solid #d1d5db;
			font-size: 14px;
			box-shadow: none;
			padding-left: 14px;
		}
		.form-control:focus {
			border-color: #27ae60;
			box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.2);
		}
		.btn-login {
			background: linear-gradient(135deg, #27ae60 0%, #219653 100%);
			color: #ffffff;
			border: none;
			height: 44px;
			font-size: 16px;
			font-weight: 600;
			border-radius: 7px;
			transition: all 0.25s ease;
			letter-spacing: 0.5px;
		}
		.btn-login:hover, .btn-login:focus {
			background: linear-gradient(135deg, #219653 0%, #1e874b 100%);
			color: #ffffff;
			box-shadow: 0 6px 18px rgba(39, 174, 96, 0.45);
		}
		.system-brand-sub {
			text-align: center;
			color: rgba(255, 255, 255, 0.9);
			font-size: 13px;
			font-weight: 500;
			text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
		}
	</style>

</head>

<body>
	<?php
	function createRandomPassword() {
		$chars = "003232303232023232023456789";
		srand((double)microtime()*1000000);
		$i = 0;
		$pass = '' ;
		while ($i <= 7) {
			$num = rand() % 33;
			$tmp = substr($chars, $num, 1);
			$pass = $pass . $tmp;
			$i++;
		}
		return $pass;
	}
	$finalcode='RS-'.createRandomPassword();
	?>

	<div class="login-wrapper">
		<div class="login-panel panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title"><i class="fa fa-shopping-basket"></i> <b>CURE GROCERY</b></h3>
			</div>
			<ul class="nav nav-pills">
				<li class="active"><a data-toggle="pill" href="#home"><i class="fa fa-user-secret"></i> Admin</a></li>
				<li><a data-toggle="pill" href="#menu2"><i class="fa fa-calculator"></i> Cashier</a></li>
			</ul>
			<div class="tab-content">
				<!-- Admin Tab -->
				<div id="home" class="tab-pane fade in active">
					<br />
					<form method="post" name="admin_form">
						<div class="form-group">
							<input type="text" class="form-control" name="username" placeholder="Username" autocomplete="username" required>
						</div>
						<div class="form-group">
							<input type="password" class="form-control" name="pass" placeholder="Password" autocomplete="current-password" required>
						</div>
						<div class="form-group">
							<button class="btn btn-block btn-login" id="btn-login" name="btn-login">Log in</button>
						</div>
						<div class="form-group" id="alert-msg">
						</div>
					</form>
				</div>
				<!-- Cashier Tab -->
				<div id="menu2" class="tab-pane fade">
					<br />
					<form method="post" name="cashier_form">
						<div class="form-group">
							<input type="text" class="form-control" name="cashier_username" placeholder="Username" autocomplete="username" required>
						</div>
						<div class="form-group">
							<input type="password" class="form-control" name="cashier_pass" placeholder="Password" autocomplete="current-password" required>
						</div>
						<div class="form-group">
							<button class="btn btn-block btn-login" id="btn" name="btn">Log in</button>
						</div>
						<div class="form-group" id="alert-msg1">
						</div>
					</form>
				</div>
			</div>
		</div>
		<div class="system-brand-sub">
			<i class="fa fa-leaf"></i> Store Grocery & Sales Inventory System
		</div>
	</div>

	<!-- jQuery -->
	<script src="../vendor/jquery/jquery.min.js"></script>

	<!-- Bootstrap Core JavaScript -->
	<script src="../vendor/bootstrap/js/bootstrap.min.js"></script>

	<!-- Metis Menu Plugin JavaScript -->
	<script src="../vendor/metisMenu/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->
	<script src="../dist/js/sb-admin-2.js"></script>

	<script type="text/javascript">
		jQuery(function(){
			$('form[name="admin_form"]').on('submit', function(donard){
				donard.preventDefault();

				var a = $(this).find('input[name="username"]').val();
				var b = $(this).find('input[name="pass"]').val();

				if (a === '' && b ===''){
					$('#alert-msg').html('<div class="alert alert-danger">All fields are required!</div>');
				}else{
					$.ajax({
						type: 'POST',
						url: 'new_login.php',
						data: {
							username: a,
							password: b
						},
						beforeSend:  function(){
							$('#alert-msg').html('');
						}
					})
					.done(function(donard){
						if (donard == 1){
							$("#btn-login").html('<img src="loading.gif" /> &nbsp; Signing In ...');
							setTimeout(' window.location.href = "home.php"; ',1500);
						}else if (donard == 'db_error'){
							$('#alert-msg').html('<div class="alert alert-danger">Database error! Check <a href="../db_setup.php" target="_blank" style="text-decoration: underline; font-weight: bold;">db_setup.php</a></div>');
						}else{
							$('#alert-msg').html('<div class="alert alert-danger">Incorrect username or password!</div>');
						}
					})
					.fail(function(xhr, status, error){
						$('#alert-msg').html('<div class="alert alert-danger">Network error: ' + error + '</div>');
					});
				}
			});

			$('form[name="cashier_form"]').on('submit', function(donard){
				donard.preventDefault();

				var a = $(this).find('input[name="cashier_username"]').val();
				var b = $(this).find('input[name="cashier_pass"]').val();

				if (a === '' && b ===''){
					$('#alert-msg1').html('<div class="alert alert-danger">All fields are required!</div>');
				}else{
					$.ajax({
						type: 'POST',
						url: 'cashier/new_login.php',
						data: {
							username: a,
							password: b
						},
						beforeSend:  function(){
							$('#alert-msg1').html('');
						}
					})
					.done(function(donard){
						if (donard == 1){
							$("#btn").html('<img src="loading.gif" /> &nbsp; Signing In ...');
							setTimeout(' window.location.href = "cashier/sales.php?id=cash&invoice=<?php echo $finalcode ?>"; ',1500);
						}else if (donard == 'db_error'){
							$('#alert-msg1').html('<div class="alert alert-danger">Database error! Check <a href="../db_setup.php" target="_blank" style="text-decoration: underline; font-weight: bold;">db_setup.php</a></div>');
						}else{
							$('#alert-msg1').html('<div class="alert alert-danger">Incorrect username or password!</div>');
						}
					})
					.fail(function(xhr, status, error){
						$('#alert-msg1').html('<div class="alert alert-danger">Network error: ' + error + '</div>');
					});
				}
			});
		});
	</script>

</body>

</html>
