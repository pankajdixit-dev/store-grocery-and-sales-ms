<?php
require_once('auth.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Cure Grocery Admin Dashboard">
	<meta name="author" content="">

	<title>CURE GROCERY - Admin Dashboard</title>
	
	<link rel="shortcut icon" href="logoc.jpg">

	<!-- Bootstrap Core CSS -->
	<link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

	<!-- MetisMenu CSS -->
	<link href="../vendor/metisMenu/metisMenu.min.css" rel="stylesheet">

	<!-- Custom CSS -->
	<link href="../dist/css/sb-admin-2.css" rel="stylesheet">

	<!-- Custom Fonts -->
	<link href="../vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

	<link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
	<script src="lib/jquery.js" type="text/javascript"></script>
	<script src="src/facebox.js" type="text/javascript"></script>
	<script type="text/javascript">
		jQuery(document).ready(function($) {
			$('a[rel*=facebox]').facebox({
				loadingImage : 'src/loading.gif',
				closeImage   : 'src/closelabel.png'
			})
		})
	</script>

	<style>
		.dashboard-header {
			margin-top: 15px;
			margin-bottom: 20px;
			padding-bottom: 10px;
			border-bottom: 2px solid #e2e8f0;
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
		}
		.dashboard-header h2 {
			margin: 0;
			font-weight: 700;
			color: #1e293b;
			font-size: 26px;
		}
		.dashboard-header h2 span {
			color: #27ae60;
		}
		.grocery-slider {
			border-radius: 12px;
			overflow: hidden;
			box-shadow: 0 8px 25px rgba(0,0,0,0.12);
			margin-bottom: 25px;
			position: relative;
			background: #0f172a;
		}
		.grocery-slider .item {
			height: 290px;
		}
		.grocery-slider .item img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			filter: brightness(0.85);
		}
		.grocery-slider .carousel-caption {
			background: linear-gradient(transparent, rgba(15, 23, 42, 0.85));
			left: 0;
			right: 0;
			bottom: 0;
			padding: 25px 30px 15px;
			text-align: left;
		}
		.grocery-slider .carousel-caption h3 {
			font-size: 22px;
			font-weight: 700;
			color: #ffffff;
			margin: 0 0 5px;
			text-shadow: 0 2px 4px rgba(0,0,0,0.6);
		}
		.grocery-slider .carousel-caption p {
			font-size: 14px;
			color: #e2e8f0;
			margin: 0;
		}
		.kpi-card {
			background: #ffffff;
			border-radius: 10px;
			border: 1px solid #e2e8f0;
			padding: 16px 20px;
			margin-bottom: 14px;
			box-shadow: 0 3px 10px rgba(0,0,0,0.04);
			transition: all 0.25s ease;
			display: flex;
			align-items: center;
			justify-content: space-between;
			text-decoration: none !important;
		}
		.kpi-card:hover {
			transform: translateY(-2px);
			box-shadow: 0 6px 18px rgba(0,0,0,0.08);
			border-color: #cbd5e1;
		}
		.kpi-card .kpi-left {
			display: flex;
			align-items: center;
		}
		.kpi-card .kpi-icon {
			width: 46px;
			height: 46px;
			border-radius: 10px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 20px;
			margin-right: 15px;
			flex-shrink: 0;
		}
		.kpi-title {
			font-size: 14px;
			font-weight: 600;
			color: #475569;
			margin-bottom: 2px;
		}
		.kpi-subtitle {
			font-size: 12px;
			color: #94a3b8;
			margin: 0;
		}
		.kpi-value {
			font-size: 18px;
			font-weight: 700;
			color: #1e293b;
		}
		.shortcut-card {
			background: #ffffff;
			border-radius: 10px;
			padding: 20px 15px;
			text-align: center;
			box-shadow: 0 3px 12px rgba(0,0,0,0.05);
			margin-bottom: 20px;
			transition: all 0.25s ease;
			border: 1px solid #e2e8f0;
			display: block;
			text-decoration: none !important;
			color: #1e293b;
		}
		.shortcut-card:hover {
			transform: translateY(-3px);
			box-shadow: 0 8px 22px rgba(0,0,0,0.1);
			color: #27ae60;
		}
		.shortcut-card i {
			font-size: 32px;
			margin-bottom: 10px;
			display: inline-block;
		}
		.shortcut-card h4 {
			font-size: 15px;
			font-weight: 700;
			margin: 0 0 5px;
		}
		.shortcut-card p {
			font-size: 12px;
			color: #64748b;
			margin: 0;
		}
	</style>

</head>

<body>

	<div id="wrapper">

		<?php include('navfixed.php');?>

		<div id="page-wrapper">
			<div class="row">
				<div class="col-lg-12">
					<div class="dashboard-header">
						<h2>Welcome, <span><?php echo htmlspecialchars($session_admin_name);?></span> <small style="font-size: 14px; color: #64748b;">(Administrator)</small></h2>
						<div class="text-muted" style="font-size: 13px;">
							<i class="fa fa-map-marker text-success"></i> Main Grocery Store Branch
						</div>
					</div>
				</div>
			</div>

			<!-- Main Banner & KPI Section -->
			<div class="row">
				<!-- Left Column: Grocery Image Showcase Slider -->
				<div class="col-md-7">
					<div id="groceryCarousel" class="carousel slide grocery-slider" data-ride="carousel">
						<ol class="carousel-indicators">
							<li data-target="#groceryCarousel" data-slide-to="0" class="active"></li>
							<li data-target="#groceryCarousel" data-slide-to="1"></li>
							<li data-target="#groceryCarousel" data-slide-to="2"></li>
						</ol>

						<div class="carousel-inner" role="listbox">
							<div class="item active">
								<img src="pics/grocery_bg.jpg" alt="Grocery Supermarket">
								<div class="carousel-caption">
									<h3><i class="fa fa-shopping-basket"></i> Cure Grocery Supermarket</h3>
									<p>Fresh stock, quality products & real-time inventory management</p>
								</div>
							</div>
							<div class="item">
								<img src="pics/1.jpg" alt="Produce and Goods">
								<div class="carousel-caption">
									<h3><i class="fa fa-tags"></i> Fresh Produce & Food Essentials</h3>
									<p>Organized category cataloging and automated re-order tracking</p>
								</div>
							</div>
							<div class="item">
								<img src="pics/2.jpg" alt="Aisle and Stock">
								<div class="carousel-caption">
									<h3><i class="fa fa-barcode"></i> Fast Point-of-Sale & Invoicing</h3>
									<p>Quick barcode cashier terminal and instant customer sales ledger</p>
								</div>
							</div>
						</div>

						<a class="left carousel-control" href="#groceryCarousel" data-slide="prev">
							<span class="glyphicon glyphicon-chevron-left"></span>
						</a>
						<a class="right carousel-control" href="#groceryCarousel" data-slide="next">
							<span class="glyphicon glyphicon-chevron-right"></span>
						</a>
					</div>
				</div>

				<!-- Right Column: KPI Metric Cards -->
				<div class="col-md-5">
					<?php
					include('connect.php');
					$today_sales_code = date('m/d/Y');
					$today_display = date('d-m-Y');
					$sql = "SELECT sum(amount) FROM sales WHERE date = ?";
					$query = $db->prepare($sql);
					$query->execute(array($today_sales_code));
					$fetch = $query->fetchAll();

					$data = 0;
					foreach ($fetch as $key => $value) {
						if (isset($value['sum(amount)']) && $value['sum(amount)'] !== null) {
							$data = $value['sum(amount)'];
						}
					}
					?>

					<!-- Today Sales -->
					<div class="kpi-card">
						<div class="kpi-left">
							<div class="kpi-icon" style="background: #e8f5e9; color: #2e7d32;">
								<i class="fa fa-money"></i>
							</div>
							<div>
								<div class="kpi-title">Today's Total Sales</div>
								<div class="kpi-subtitle"><i class="fa fa-calendar"></i> <?php echo $today_display; ?></div>
							</div>
						</div>
						<div class="kpi-value" style="color: #2e7d32;">
							Php <?php echo formatMoney($data, true); ?>
						</div>
					</div>

					<!-- Re-Order Items -->
					<?php
					$result_reorder = $db->prepare("SELECT COUNT(*) FROM products WHERE qty_left < 50");
					$result_reorder->execute();
					$reorder_count = $result_reorder->fetchColumn();
					?>
					<a href="view_productqty.php" class="kpi-card">
						<div class="kpi-left">
							<div class="kpi-icon" style="background: #fff3e0; color: #ef6c00;">
								<i class="fa fa-exclamation-triangle"></i>
							</div>
							<div>
								<div class="kpi-title">Re-Order Alert</div>
								<div class="kpi-subtitle">Stock below 50 units</div>
							</div>
						</div>
						<div class="kpi-value" style="color: #ef6c00;">
							<?php echo (int)$reorder_count; ?> <small style="font-size: 13px; font-weight: normal; color: #94a3b8;">items</small>
						</div>
					</a>

					<!-- Customer Credit -->
					<?php
					$today_ymd = date('Y-m-d');
					$query_credit = $db->prepare("SELECT COUNT(*) FROM sales WHERE due_date = ?");
					$query_credit->execute(array($today_ymd));
					$credit_count = $query_credit->fetchColumn();
					?>
					<a href="view_customer.php" class="kpi-card">
						<div class="kpi-left">
							<div class="kpi-icon" style="background: #e3f2fd; color: #1565c0;">
								<i class="fa fa-book"></i>
							</div>
							<div>
								<div class="kpi-title">Credit Accounts Due</div>
								<div class="kpi-subtitle">Due by <?php echo $today_display; ?></div>
							</div>
						</div>
						<div class="kpi-value" style="color: #1565c0;">
							<?php echo (int)$credit_count; ?> <small style="font-size: 13px; font-weight: normal; color: #94a3b8;">due</small>
						</div>
					</a>

					<!-- Product Expiration -->
					<?php
					$exp_today = date('Y-m-d');
					$exp_next_month = date('Y-m-d', strtotime('+1 month'));
					$sql_exp = "SELECT COUNT(*) FROM products WHERE expiration_date != '' AND expiration_date != '0' AND expiration_date >= ? AND expiration_date <= ?";
					$query_exp = $db->prepare($sql_exp);
					$query_exp->execute(array($exp_today, $exp_next_month));
					$exp_count = $query_exp->fetchColumn();
					?>
					<a href="view_exproduct.php" class="kpi-card">
						<div class="kpi-left">
							<div class="kpi-icon" style="background: #ffebee; color: #c62828;">
								<i class="fa fa-calendar-times-o"></i>
							</div>
							<div>
								<div class="kpi-title">Expiring Soon (30 Days)</div>
								<div class="kpi-subtitle">Check product batch dates</div>
							</div>
						</div>
						<div class="kpi-value" style="color: #c62828;">
							<?php echo (int)$exp_count; ?> <small style="font-size: 13px; font-weight: normal; color: #94a3b8;">items</small>
						</div>
					</a>

				</div>
			</div>

			<!-- Quick Navigation Shortcuts -->
			<div class="row" style="margin-top: 10px;">
				<div class="col-xs-6 col-sm-3 col-md-3">
					<a href="products.php" class="shortcut-card">
						<i class="fa fa-cubes text-success"></i>
						<h4>Products & Stock</h4>
						<p>View inventory catalog</p>
					</a>
				</div>
				<div class="col-xs-6 col-sm-3 col-md-3">
					<a href="customer.php" class="shortcut-card">
						<i class="fa fa-users text-primary"></i>
						<h4>Customers</h4>
						<p>Manage customer list</p>
					</a>
				</div>
				<div class="col-xs-6 col-sm-3 col-md-3">
					<a href="supplier.php" class="shortcut-card">
						<i class="fa fa-truck text-warning"></i>
						<h4>Suppliers</h4>
						<p>Vendors & distributors</p>
					</a>
				</div>
				<div class="col-xs-6 col-sm-3 col-md-3">
					<a href="salesreport.php" class="shortcut-card">
						<i class="fa fa-bar-chart text-info"></i>
						<h4>Sales Reports</h4>
						<p>Analytics & receipts</p>
					</a>
				</div>
			</div>

		</div>
		<!-- /#page-wrapper -->

	</div>
	<!-- /#wrapper -->

	<!-- jQuery -->
	<script src="../vendor/jquery/jquery.min.js"></script>

	<!-- Bootstrap Core JavaScript -->
	<script src="../vendor/bootstrap/js/bootstrap.min.js"></script>

	<!-- Metis Menu Plugin JavaScript -->
	<script src="../vendor/metisMenu/metisMenu.min.js"></script>

	<!-- Custom Theme JavaScript -->
	<script src="../dist/js/sb-admin-2.js"></script>

	<script>
		$(document).ready(function(){
			$('#groceryCarousel').carousel({
				interval: 3500,
				pause: 'hover'
			});
		});
	</script>

</body>
</html>
