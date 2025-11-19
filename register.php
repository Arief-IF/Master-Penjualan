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
								<h3 class="title">Register</h3>
							</div>
								<form method="post">
									<div class="form-group">
										<input class="form-control" type="text" name="nama_customer" placeholder="Name">
									</div>
									<div class="form-group">
										<input class="form-control" type="text" name="username" placeholder="Username">
									</div>
									<div class="form-group">
										<input class="form-control" type="text" name="email" placeholder="Email">
									</div>
									<div class="form-group">
										<input class="form-control" type="number" name="telepon" placeholder="Telephone">
									</div>
									<div class="form-group">
										<input class="form-control" type="text" name="alamat" placeholder="Alamat">
									</div>
									<div class="form-group">
										<input class="form-control" type="password" name="password" placeholder="password">
									</div>
									<div class="input-checkbox">
										<input type="checkbox" id="terms">
									</div>
									<input class="btn btn-primary btn-lg btn-block" type="submit" name="submit">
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
			$alamat = strip_tags($_POST["alamat"]);
			$keterangan = strip_tags($_POST["keterangan"]);

				$sql = "select `id_customer` from `$tbcustomer` order by `id_customer` desc";
				$jum = getJum($conn, $sql);
				$kd = "CSR";
				if ($jum > 0) {
					$d = getField($conn, $sql);
					$idmax = $d['id_customer'];
					$urut = substr($idmax, 3, 2) + 1; //01
					if ($urut < 10) {
						$idmax = "$kd" . "0" . $urut;
					} else {
						$idmax = "$kd" . $urut;
					}
				} else {
					$idmax = "$kd" . "01";
				}
				$id_customer = $idmax;

				$sql = " INSERT INTO `$tbcustomer` (
					`id_customer` ,
					`nama_customer` ,
					`username` ,
					`password` ,
					`telepon` ,
					`email` ,
					`status` ,
					`alamat` ,
					`keterangan`
					) VALUES (
					'$id_customer', 
					'$nama_customer',
					'$username',
					'$password', 
					'$telepon',
					'$email',
					'Aktif',
					'$alamat',
					'$keterangan'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nama_customer berhasil disimpan !');document.location.href='?mnu=login';</script>";
				} else {
					echo "<script>alert('Data $nama_customer gagal disimpan...');document.location.href='?mnu=login';</script>";
				}
		}
				?>
	