<?php
if (version_compare(phpversion(), "5.3.0", ">=")  == 1)
	error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
else
	error_reporting(E_ALL & ~E_NOTICE);
?>
<?php
session_start();
//error_reporting(0);
require_once "admin/konmysqli.php";

$mnu = "";
if (isset($_GET["mnu"])) {
	$mnu = $_GET["mnu"];
}
?>

<?php
require_once"layout/head.php";
require_once"layout/header.php";
?>

<?php
require_once"menu.php"; 
?>
		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<?php
					if($mnu=="home"){include"home.php";}
					else if($mnu=="arsip"){include"arsip.php";}
					else if($mnu=="produk"){include"produk.php";}
					else if($mnu=="dproduk"){include"dproduk.php";}
					else if($mnu=="vproduk"){include"vproduk.php";}
					else if($mnu=="login"){include"login.php";}
					else if($mnu=="register"){include"register.php";}
					else if($mnu=="checkout"){include"checkout.php";}
					else if($mnu=="viewchart"){include"viewchart.php";}
					else if($mnu=="konfirmasi"){include"konfirmasi.php";}
					else if($mnu=="dproses"){include"dproses.php";}
					else if($mnu=="profil"){include"profil.php";}
					else if($mnu=="logout"){include"logout.php";}
					else{include"home.php";}
					?>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->


		<?php
  include"layout/footer.php";
  include"layout/js.php";
 ?>
 