<?php
if (version_compare(phpversion(), "5.3.0", ">=")  == 1)
	error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
else
	error_reporting(E_ALL & ~E_NOTICE);
?>
<?php
session_start();
error_reporting(0);
require_once "konmysqli.php";

$mnu = "";
if (isset($_GET["mnu"])) {
	$mnu = $_GET["mnu"];
}
?>

<title><?php echo $tittle;  ?> <?php strtoupper($header); ?></title>
<link rel="stylesheet" href="assets/css/style.css" type="text/css" />

<style type="text/css">
</style>

<body>
	<div id="tabel"><img src="assets/img/headers.jpg" width="100%" height="250"></div>
	<div id="tabelsystem">
		<div id="top">
			<ul class="nav">
				<?php
				if (isset($_SESSION["cid"])) {
					echo "
					  <li><a href='?mnu=home'>Home</a></li>
					  <li><a href='?mnu=admin'>Admin</a></li>
					  <li><a href='?mnu=customer'>Customer</a></li>
					  <li><a href='?mnu=barang'>Barang</a></li>
					  <li><a href='?mnu=order'>Order</a></li>
					   <li><a href='?mnu=konfirmasi'>Konfirmasi</a></li>
					  <li><a href='?mnu=logout'>Logout</a></li>
					  ";
				} else {
					echo "<li><a href='index.php?mnu=home'>Home</a></li>";
					echo "<li><a href='index.php?mnu=login'>Login</a></li>";
				}
				?>
				<li class="sep"></li>
				<li class="right"></li>
			</ul>
		</div>
	</div>
	<?php
	echo "<div id=groupmodul1>
      <table id=tablemodul>               
       <tr><th width='1500'><strong>MENU " . strtoupper($mnu) . "</strong></th></tr>";
	echo "<tr><td>";

	  if ($mnu == "admin") {
		  require_once "admin/admin.php";
	  } 
	 else if ($mnu == "pelanggan") {
		  require_once "pelanggan/pelanggan.php";
	  } 
	  else if ($mnu == "barang") {
		  require_once "barang/barang.php";
	  } 
	  elseif ($mnu == "customer") {
		  require_once "customer/customer.php";
	  } 
	  else if ($mnu == "detail") {
		  require_once "detail/detail.php";
	  } 
	 else if ($mnu == "order") {
		  require_once "order/order.php";
	  } 
	 else if ($mnu == "konfirmasi") {
		  require_once "konfirmasi/konfirmasi.php";
	  } 
	  else if ($mnu == "login") { 
	      require_once "login.php";
	  } 
	  else if ($mnu == "logout") {
		  require_once "logout.php";
	  } 
	  else { 
	      require_once "home.php"; 
	  }

	echo "</td></tr></table>
</div>";
	?>

	<div id="footer">
		<center>Master <?php echo $footer; ?>
	</div>
	