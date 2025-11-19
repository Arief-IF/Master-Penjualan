<?php

	$id_barang = $_GET["kd"];
	$sql="select * from `$tbbarang` where `status`='Tersedia' and `id_barang`='$id_barang'";
	$d = getField($conn, $sql);
	$id_barang = $d["id_barang"];
	$nama_barang = $d["nama_barang"];
	$deskripsi = $d["deskripsi"];
	$gambar = $d["gambar"];
	$gambar0 = $d["gambar"];
	$gambar1 = $d["gambar1"];
	$gambar10 = $d["gambar"];
	$gambar2 = $d["gambar2"];
	$gambar20 = $d["gambar"];
	$gambar3 = $d["gambar3"];
	$gambar30 = $d["gambar"];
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
								<img src="admin/ypathfile/<?php echo $gambar1; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar2; ?>" alt="">
							</div>

							<div class="product-preview">
								<img src="admin/ypathfile/<?php echo $gambar3; ?>" alt="">
							</div>
						</div>
					</div>
					<!-- /Product main img -->
                	<form method="post">
						<!-- Product thumb imgs -->
							<div class="col-md-2  col-md-pull-5">
								<div id="product-imgs">
									<div class="product-preview">
										<img src="admin/ypathfile/<?php echo $gambar; ?>" alt="">
									</div>

									<div class="product-preview">
										<img src="admin/ypathfile/<?php echo $gambar1; ?>" alt="">
									</div>

									<div class="product-preview">
										<img src="admin/ypathfile/<?php echo $gambar2; ?>" alt="">
									</div>

									<div class="product-preview">
										<img src="admin/ypathfile/<?php echo $gambar3; ?>" alt="">
									</div>
								</div>
							</div>
						<!-- /Product thumb imgs -->
					
						<!-- Product details -->
						<div class="col-md-5">
							<form method="post">
								<div class="product-details">
									<h2 class="product-name"><?php echo $nama_barang; ?> <?php echo $id_barang; ?></h2>
									<div>
										<div class="product-rating">
											<i class="fa fa-star"></i>
											<i class="fa fa-star"></i>
											<i class="fa fa-star"></i>
											<i class="fa fa-star"></i>
											<i class="fa fa-star-o"></i>
										</div>
									</div>
									<div>
										<h3 class="product-price"><?php echo $harga; ?><del class="product-old-price"></del></h3>
										<span class="product-available"><?php echo $status; ?></span>
									</div>
									<p><?php echo $deskripsi; ?></p>

									<?php if(isset($_SESSION["cid"])){ ?>
								
									<div class="add-to-cart">
										<div class="qty-label">
											Jumlah Order
											<div class="input-number">
												<input type="number" value="1" name="jumlah">
												<span class="qty-up">+</span>
												<span class="qty-down">-</span>
											</div>
										</div>
										<br><br>
										<div >
											Catatan
											<div class="input-number">
												<input type="text" class="form-control" name="catatan">
											</div>
										</div>
										<br>
										<button name="ORDER" type="submit" id="Simpan" class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i>Order</button>
										<input name="id_barang" type="hidden" id="id_barang" value="<?php echo $id_barang ?>" />
									</div>
									<?php } else {
										echo"<hr>maaf, login terlebih dahulu ==> <a href='?mnu=register'>Login</a>";
									}
									?>
								</div>
							</form> 
						</div>
						<!-- /Product details -->
					</form> 
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->
<?php
if(isset($_POST["ORDER"])){
		$jumlah=$_POST["jumlah"];
		$catatan=$_POST["catatan"];
		$id_barang=$_POST["id_barang"];
		
		$sql="select `id_order` from `$tborder` where `id_customer`='".$_SESSION["cid"]."' and `status`='Order'";
				$ada=getJum($conn,$sql);
				if($ada>0){
					$d=getField($conn,$sql);
					$id_order=$d["id_order"];
					$_SESSION["corder"]=$id_order;
				}
				else{
					$sql="select `id_order` from `$tborder` order by `id_order` desc";
					  $q=mysqli_query($conn, $sql);
					  $jum=mysqli_num_rows($q);
					  $th=date("y");
					  $bl=date("m")+0;if($bl<10){$bl="0".$bl;}

					  $kd="ODR".$th.$bl;//KEG1610001
					  if($jum > 0){
					   $d=mysqli_fetch_array($q);
					   $idmax=$d["id_order"];
					   
					   $bul=substr($idmax,5,2);
					   $tah=substr($idmax,3,2);
						if($bul==$bl && $tah==$th){
						 $urut=substr($idmax,7,3)+1;
						 if($urut<10){$idmax="$kd"."00".$urut;}
						 else if($urut<100){$idmax="$kd"."0".$urut;}
						 else{$idmax="$kd".$urut;}
						}//==
						else{
						 $idmax="$kd"."001";
						 }   
					   }//jum>0
					  else{$idmax="$kd"."001";}
					  $id_order=$idmax;
  					
				    $_SESSION["corder"]=$id_order;
				     $sql="INSERT INTO `$tborder` (
					`id_order`, 
					`id_customer`, 
					`tanggal_order`, 
					`jam_order`, 
					`status`, 
					`keterangan`
					) VALUES (
					'".$_SESSION["corder"]."', 
					'".$_SESSION["cid"]."',
					'".date("Y-m-d")."',
					'".date("H:i:s")."',
					'Order',
					'-')";
					$simpan=process($conn,$sql);
	           }
	
    $sqlv = "select * from `$tbbarang` where `id_barang`='$id_barang'";
			$dv = getField($conn, $sqlv);
			$barang = $dv["nama_barang"];
			$deskripsi = $dv["deskripsi"];
			$harga= $dv["harga"];
			$gambar = $dv["gambar"];
			$subtotal=$jumlah * $harga;
			 
$id_order=$_SESSION["corder"];
$sql = " INSERT INTO `$tbdetail` (
`id_order` ,
`id_barang` ,
`jumlah`,`subtotal`,`harga`,
`catatan`
) VALUES (
'".$_SESSION["corder"]."', 
'$id_barang',
'$jumlah','$subtotal','$harga',
'$catatan'
)";
$simpan = process($conn, $sql);
echo "<script>alert('Data  berhasil ditambahkan di ".$_SESSION["corder"]."!');document.location.href='?mnu=viewchart';</script>";
}
?>