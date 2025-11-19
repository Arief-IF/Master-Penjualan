<?php 
	error_reporting(0);
?>
<!-- HEADER -->
<header>
			<!-- TOP HEADER -->
			<div id="top-header">
				<div class="container">
					<ul class="header-links pull-left">
					    <li><a href="https://web.whatsapp.com/" target="new"><i class="fa fa-phone"></i>0895-3395-20777</a></li>
						<li><a href="https://mail.google.com/mail/u/0/#inbox" target="new"><i class="fa fa-envelope-o"></i>ariefichwan2407@gmail.com</a></li>
					</ul>
					<ul class="header-links pull-right">
					<?php 
						if($_SESSION["cstatus"]=="Customer"){ 
					?>
						<li><a href="?mnu=profil"><i class="fa fa-dollar"></i> <?php echo $_SESSION["cnama"] ?></a></li>
						<li><a href="?mnu=logout"><i class="fa fa-user-o"></i> Logout</a></li>
					<?php 
						} else { 
					?>
						<li><a href="?mnu=register"><i class="fa fa-dollar"></i> Register</a></li>
						<li><a href="?mnu=login"><i class="fa fa-user-o"></i> Login</a></li>
					<?php } ?>
					</ul>
				</div>
			</div>
			<!-- /TOP HEADER -->

			<!-- MAIN HEADER -->
			<div id="header">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<!-- LOGO -->
						<div class="col-md-3">
							<div class="header-logo">
								<a href="?mnu=home" class="logo">
									<img src="img/logo2.jpg" alt="">
								</a>
							</div>
						</div>
						<!-- /LOGO -->

						<!-- SEARCH BAR -->
						<div class="col-md-6">
							<div class="header-search">
								<form>
									<select class="input-select">
										<option value="0">All Categories</option>
									</select>
									<input class="input" placeholder="Search here">
									<button class="search-btn">Search</button>
								</form>
							</div>
						</div>
						<!-- /SEARCH BAR -->

						<!-- ACCOUNT -->
						<div class="col-md-3 clearfix">
							<div class="header-ctn">
							   <?php 
							    if($_SESSION["cstatus"]=="Customer"){ 
								?>
									<div>
										<a href="?mnu=konfirmasi">
											<i class="fa fa-heart-o"></i>
											<span>Konfirmasi</span>
											<div class="qty">3</div>
										</a>
									</div>
								<?php } ?>
								<!-- /Wishlist -->

								<!-- Cart -->
								<div class="dropdown">
									<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
										<i class="fa fa-shopping-cart"></i>
										<span>Keranjang</span>
										<div class="qty">3</div>
									</a>
									<div class="cart-dropdown">
										<?php 
											$id_order=$_SESSION["corder"];
											$sql="select * from `$tborder` where `id_order`='$id_order'";
											$jum=getJum($conn,$sql);
											if($jum > 0){
											$d=getField($conn,$sql);
											$id_detail=$d["id_detail"];
											$id_order=$d["id_order"];
											$id_barang=$d["id_barang"];
											$jumlah=$d["jumlah"];
											$subtotal=$d["subtotal"];
											$catatan=$d["catatan"];
										?>

										<div class="cart-list">
											<?php
														$tot=0;
														$sql="select * from `$tbdetail` where id_order='$id_order' order by `id_detail` desc";
														$arr=getData($conn,$sql);
														foreach($arr as $d) {							
														$id_detail=$d["id_detail"];
														$id_order=$d["id_order"];
														$jenis=$d["jenis"];
														$catatan=$d["catatan"];
														$jumlah=$d["jumlah"];
														$subtotal=$d["subtotal"];
														$tot+=$subtotal ;
																					
														$id_barang=$d["id_barang"];
														$sql2="select * from `$tbbarang` where `id_barang`='$id_barang'";
														$d2=getField($conn,$sql2);
														$id_barang=$d2["id_barang"];
														$nama_barang=$d2["nama_barang"];
														$deskripsi=$d2["deskripsi"];
														$harga=$d2["harga"];
														$gambar=$d2["gambar"];
														$keterangan=$d2["keterangan"];
														$subtotal=$jumlah * $harga;
													?>
											<div class="product-widget">
												<div class="product-img">
												<img src="cpanel/ypathfile/<?php echo $gambar; ?>" alt="">
												</div>
												
												<div class="product-body">
													<h3 class="product-name"><?php echo $nama_barang; ?></a></h3>
													<h4 class="product-price"><span class="qty"><?php echo $jumlah; ?></span>Rp <?php echo $subtotal; ?></h4>
												</div>
												<button class="delete"><i class="fa fa-close"></i></button>
											</div>
											<?php } ?>
										</div>
                                       
										<div class="cart-summary">
											<small><?php echo $jumlah; ?> Item(s) selected</small>
											<h5>SUBTOTAL: Rp <?php echo  RP($tot)."<br> (".terbilang($tot).")";?></h5>
										</div>
										<?php 
											} else{
												echo"<br><h5><font color='#ff0000'><marquee>Maaf, belum ada order barang silahkan melakukan dioder...</marquee></h5></font></br>";
											}
                                        ?> 
									</div>
								</div>
								<!-- /Cart -->

								<!-- Menu Toogle -->
								<div class="menu-toggle ">
									<a href="?mnu=home">
										<i class="fa fa-bars "></i>
										<span>Menu</span>
									</a>
								</div>
								<!-- /Menu Toogle -->
							</div>
						</div>
						<!-- /ACCOUNT -->
					</div>
					<!-- row -->
				</div>
				<!-- container -->
			</div>
			<!-- /MAIN HEADER -->
		</header>
		<!-- /HEADER -->