<?php
	$id_barang = $_GET["kd"];
	$sql = "select * from `$tbbarang` where `id_barang`='$id_barang'";
	$d = getField($conn, $sql);
	$id_barang = $d["id_barang"];
	$nama_barang = $d["nama_barang"];
	$deskripsi = $d["deskripsi"];
	$gambar = $d["gambar"];
	$harga = $d["harga"];
	$kategori = $d["kategori"];
	$status = $d["status"];
	$keterangan = $d["keterangan"];
?>
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- Product main img -->
					<div class="col-md-5 col-md-push-2">
						<div id="product-main-img">
							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>
						</div>
					</div>
					<!-- /Product main img -->

					<!-- Product thumb imgs -->
					<div class="col-md-2  col-md-pull-5">
						<div id="product-imgs">
							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
							</div>
						</div>
					</div>
					<!-- /Product thumb imgs -->

					<!-- Product details -->
					<div class="col-md-5">
						<div class="product-details">
							<h2 class="product-name"><?php echo $nama_barang; ?></h2>
							<div>
								<div class="product-rating">
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star-o"></i>
								</div>
								<a class="review-link" href="#">10 Review(s) | Add your review</a>
							</div>
							<div>
								<h3 class="product-price">$980.00 <del class="product-old-price"><?php echo $harga; ?></del></h3>
								<span class="product-available">In Stock</span>
							</div>
							<p><?php echo $deskripsi; ?></p>
						</div>
					</div>
					<!-- /Product details -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->
