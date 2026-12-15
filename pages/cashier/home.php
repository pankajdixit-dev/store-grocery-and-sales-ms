<?php
require_once('auth.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Cure Grocery Cashier Dashboard">
	<meta name="author" content="">

	<title>CURE GROCERY - Cashier Terminal</title>
	
	<link rel="shortcut icon" href="logo.jpg">

	<!-- Bootstrap Core CSS -->
	<link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<!-- MetisMenu CSS -->
	<link href="vendor/metisMenu/metisMenu.min.css" rel="stylesheet">

	<!-- Custom CSS -->
	<link href="dist/css/sb-admin-2.css" rel="stylesheet">

	<!-- Custom Fonts -->
	<link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

	<style>
		.cashier-banner {
			border-radius: 12px;
			overflow: hidden;
			position: relative;
			box-shadow: 0 8px 25px rgba(0,0,0,0.12);
			height: 300px;
			background: linear-gradient(rgba(15, 23, 42, 0.55), rgba(15, 23, 42, 0.75)), url('../pics/grocery_bg.jpg') no-repeat center center;
			background-size: cover;
			display: flex;
			align-items: center;
			padding: 40px;
			color: #ffffff;
			margin-bottom: 30px;
		}
		.cashier-banner h2 {
			font-size: 32px;
			font-weight: 700;
			margin: 0 0 10px;
			text-shadow: 0 2px 4px rgba(0,0,0,0.6);
		}
		.cashier-banner p {
			font-size: 16px;
			color: #e2e8f0;
			max-width: 600px;
			margin-bottom: 20px;
		}
		.btn-pos {
			background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
			color: white !important;
			font-size: 16px;
			font-weight: 600;
			padding: 12px 30px;
			border-radius: 8px;
			border: none;
			box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
			transition: all 0.25s ease;
			display: inline-block;
			text-decoration: none !important;
		}
		.btn-pos:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 20px rgba(39, 174, 96, 0.6);
		}
	</style>

</head>

<body>

	<div id="wrapper">
		
		<?php include('navfixed.php');?>

		<div id="page-wrapper">
			<div class="row" style="margin-top: 15px;">
				<div class="col-lg-12">
					<div class="cashier-banner">
						<div>
							<h2><i class="fa fa-shopping-cart"></i> Cure Grocery Cashier Terminal</h2>
							<p>Welcome back, <strong><?php echo htmlspecialchars($session_cashier_name); ?></strong>! Start scanning products or create new cash and credit transactions.</p>
							<a href="sales.php?id=cash&invoice=<?php echo $finalcode ?>" class="btn-pos">
								<i class="fa fa-barcode"></i> Open Cashier POS Register
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /#page-wrapper -->

	</div>
	<!-- /#wrapper -->

	<!-- jQuery -->
	<script src="vendor/jquery/jquery.min.js"></script>

	<!-- Bootstrap Core JavaScript -->
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>

	<!-- Metis Menu Plugin JavaScript -->
	<script src="vendor/metisMenu/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->
	<script src="dist/js/sb-admin-2.js"></script>

</body>

</html>
