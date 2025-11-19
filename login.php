		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">

					<div class="col-md-7">
						<!-- Billing Details -->
						<div class="billing-details">
							<div class="section-title">
								<h3 class="title">Login</h3>
							</div>
							<form method="post">
							<div class="form-group">
								<input class="form-control" type="text" name="user" placeholder="Username">
							</div>
							<div class="form-group">
								<input class="form-control" type="password" name="pass" placeholder="**********">
							</div>
						</div>
						<div class="input-checkbox">
							<input type="checkbox" id="terms">
						</div>
						<input class="btn btn-primary btn-lg btn-block" type="submit" name="Login">
					</div>
						<!-- /Billing Details -->
					</div>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->
		
<?php
if (isset($_POST["Login"])) {
  $usr = $_POST["user"];
  $pas = $_POST["pass"];

  $sql1 = "select * from `$tbcustomer` where `username`='$usr' and `password`='$pas' and `status`='Aktif'";

  if (getJum($conn, $sql1) > 0) {
    $d = getField($conn, $sql1);
    $kode = $d["id_customer"];
    $nama = $d["nama_customer"];
    $_SESSION["cid"] = $kode;
    $_SESSION["cnama"] = $nama;
    $_SESSION["cstatus"] = "Customer";
    echo "<script>alert('Otentikasi " . $_SESSION["cstatus"] . " an " . $_SESSION["cnama"] . " (" . $_SESSION["cid"] . ") berhasil Login!');
		document.location.href='index.php?mnu=home';</script>";
  } else {
    session_destroy();
    echo "<script>alert('Otentikasi Login GAGAL !,Silakan cek data Anda kembali...');
			document.location.href='index.php?mnu=login';</script>";
  }
}
?>