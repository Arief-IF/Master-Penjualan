<?php
	$id_customer = $_SESSION["cid"];
	$sql = "select * from `$tbcustomer` where `id_customer`='$id_customer'";
	$d = getField($conn, $sql);
	$id_customer = $d["id_customer"];
	$nama_customer = $d["nama_customer"];
	$username = $d["username"];
	$password = $d["password"];
	$telepon = $d["telepon"];
	$email = $d["email"];
	$status = $d["status"];
	$alamat = $d["alamat"];
	$keterangan = $d["keterangan"];
?>	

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
								<h3 class="title">Profil</h3>
							</div>
							<form method="post">
								<div class="form-group">
									<input class="form-control" type="text" name="nama_customer" value="<?php echo $nama_customer ?>" placeholder="Name">
								</div>
																
								<div class="form-group">
									<input class="form-control" type="text" name="username" value="<?php echo $username ?>" placeholder="Username">
								</div>
								<div class="form-group">
									<input class="form-control" type="number" name="telepon"  value="<?php echo $telepon ?>" placeholder="Telephone">
								</div>
								<div class="form-group">
									<input class="form-control" type="text" name="email" value="<?php echo $email ?>" placeholder="Email">
								</div>
								<div class="form-group">
									<input class="form-control" type="password" name="password" value="<?php echo $password ?>" placeholder="password">
								</div>
								</div>
									<div class="input-checkbox">
									<input type="checkbox" id="terms">
								</div>
								<input class="btn btn-primary btn-lg btn-block" type="submit" name="submit">
								<input name="id_customer" type="hidden" id="id_customer" value="<?php echo $id_customer; ?>" />
							</form>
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
		if (isset($_POST["submit"])) {
			$id_customer = strip_tags($_POST["id_customer"]);
			$username = strip_tags($_POST["username"]);
			$nama_customer = strip_tags($_POST["nama_customer"]);
			$password = strip_tags($_POST["password"]);
			$telepon = strip_tags($_POST["telepon"]);
			$email = strip_tags($_POST["email"]);
			$status = strip_tags($_POST["status"]);
			$keterangan = strip_tags($_POST["keterangan"]);

				$sql = "update `$tbcustomer` set 
					`nama_customer`='$nama_customer',
					`username`='$username',
					`password`='$password',
					`telepon`='$telepon' ,
					`email`='$email'
					 where `id_customer`='$id_customer'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nama_customer berhasil diubah !');document.location.href='?mnu=profil';</script>";
				} else {
					echo "<script>alert('Data $nama_customer gagal diubah...');document.location.href='?mnu=profil';</script>";
				}
		}
				?>
	