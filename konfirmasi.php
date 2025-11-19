		<div id="breadcrumb" class="section">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<h3 class="breadcrumb-header">konfirmasi</h3>
						<ul class="breadcrumb-tree">
							<li><a href="?mnu=home">Home</a></li>
							<li class="active">konfirmasi</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
           <?php 
				$id_customer=$_SESSION["cid"];
				$id_order="";
				if(isset($_GET["id_order"])){
					$id_order=$_GET["id_order"];
			?>
		<!-- SECTION -->
		<div class="section">
			<div class="container">
				<?php
					$sql="select * from `$tborder` where `id_order`='$id_order'";
					$d=getField($conn,$sql);
					$id_order=$d["id_order"];
					$id_customer=$d["id_customer"];
					$tanggal_order=WKT($d["tanggal_order"]);
					$jam_order=$d["jam_order"];
					$pesan=$d["pesan"];
					$alamat=$d["alamat"];
					$status=$d["status"];
					$keterangan=$d["keterangan"];
										
						$sql="select * from `$tbcustomer` where `id_customer`='$id_customer'";
						$d=getField($conn,$sql);
						$id_customer=$d["id_customer"];
						$nama_customer=$d["nama_customer"];
						$email=$d["email"];
						$telepon=$d["telepon"];
						$alamat=$d["alamat"];
				?>
							
				<table class="table">
					<tr>
					<th width="20%"><label for="id_order">No. Nota</label>
					<th width="1%">:
					<th colspan="2"><b><?php echo $id_order;?></b></tr>

					<tr>
					<td height="24"><label>Data customer</label>
					<td>:<td><?php echo "$nama_customer | $id_customer";?>
					</tr>

					<tr>
					<td height="24"><label>Alamat customer</label>
					<td>:<td><?php echo "$alamat";?>
					</tr>
				</table>
				

				
				<div class="col-md-7">
					<form action="#" method="post" enctype="multipart/form-data">
						<div class="billing-details">
							<div class="section-title">
								<h3 class="title">Konfirmasi Pembayaran</h3>
							</div>
							
							
							<?php  
											$sql="select sum(`subtotal`) as `subtotal` from `$tbdetail` where id_order='$id_order'";
											$d=getField($conn,$sql);
											$nominal=$d["subtotal"];
											$nominaltx=$nominal;
										?>    
							<div class="form-group">
								<tr>
									<td height="24"><label for="pesan">Pesan</label>
									<td>:
									<td><textarea required name="pesan" class="form-control" cols="55" rows="2"><?php echo $pesan; ?></textarea></td>
								</tr>
							</div>
							<?php  
									$tot=0;
									  $sql="select * from `$tbdetail` where `id_order`='$id_order' order by `id_detail` asc";
									  $jum=getJum($conn,$sql);
										if($jum > 0){
										$no=1;		
										$arr=getData($conn,$sql);
											foreach($arr as $d) {							
													$id_detail=$d["id_detail"];
													$id_order=$d["id_order"];
													$id_barang=$d["id_barang"];
													$harga=$d["harga"];
													$jumlah=$d["jumlah"];
													$subtotal=RP($d["subtotal"]);
													$catatan=$d["catatan"];
													
												$sqlv="select * from `$tbbarang` where `id_barang`='$id_barang'";
													$dv=getField($conn,$sqlv);
													$id_barang=$dv["id_barang"];
													$nama_barang=$dv["nama_barang"];
													$deskripsi=$dv["deskripsi"];
													$gambar=$dv["gambar"];
													$gambar0=$dv["gambar"];
													$tot+=$d["subtotal"];
													
													echo" ";
											}
										}
										else{echo"<li>Belum Ada Transaksi<span>0</span></li>";}
																 ?>     
							<div class="form-group">
								<tr>
									<td height="24"><label for="nominal">Nominal</label>
									<td>:
									<td><input required name="jumlahtx" class="form-control" type="number" id="jumlahtx" value="<?php echo $nominaltx; ?>" size="25" /></td>
								</tr>
							</div>
							
							<div class="form-group">
								<tr>
									<td height="24"><label for="bukti_bayar">Bukti Pembayaran</label>
									<td>:
									<td><input required name="bukti_bayar" class="form-control" type="file" id="bukti_bayar" value="<?php echo $bukti_bayar; ?>" size="25" /></td>
								</tr>
							</div>
							
							<div class="form-group">
								<div class="input-checkbox">
								<button name="Kirim" type="submit" id="Kirim" class="primary-btn order-submit">Konfirmsi</button>
								<input type="hidden" value="<?php echo $id_order;?>" name="id_order">
								<input type="hidden" value="<?php echo $id_customer;?>" name="id_customer">
								<input type="hidden" value="<?php echo $nominal;?>" name="nominal">
								<input type="hidden" value="<?php echo $nominaltx;?>" name="nominaltx"> 
								</div>
							</div>
						</div>
					</form>
				</div>
			
					<!-- Order Details -->
					<div class="col-md-5 order-details">
						<div class="section-title text-center">
							<h3 class="title">Your Order</h3>
							
							<div class="order-summary">
								<div class="order-col">
									<div><strong>PRODUCT</strong></div>
									<div><strong>TOTAL</strong></div>
									<div><strong>JUMLAH</strong></div>
									
								</div>
								<div class="order-products">
									<?php
										$sql="select * from `$tbdetail` where `id_order`='$id_order' order by `id_detail` asc";
										$jum=getJum($conn,$sql);
											$arr=getData($conn,$sql);
												foreach($arr as $d) {							
														$id_detail=$d["id_detail"];
														$id_order=$d["id_order"];
														$id_barang=$d["id_barang"];
														$harga=$d["harga"];
														$jumlah=$d["jumlah"];
														$subtotal=RP($d["subtotal"]);
														$catatan=$d["catatan"];
														
														$sqlv="select * from `$tbbarang` where `id_barang`='$id_barang'";
														$dv=getField($conn,$sqlv);
														$id_barang=$dv["id_barang"];
														$nama_barang=$dv["nama_barang"];
														$deskripsi=$dv["deskripsi"];
														$gambar=$dv["gambar"];
														$gambar0=$dv["gambar"];
														$tot+=$d["subtotal"];
									?>
									
									<div class="order-col">
										<div><?php echo $nama_barang; ?></div>
										<div>Rp <?php echo $harga;?></div>
										<div><?php echo $jumlah;?></div>
									</div>
									<?php } ?>
								</div>
								<div class="order-col">
									<div><strong>TOTAL</strong></div>
									<div><strong class="order-total"><?php echo RP($nominal);?></strong></div>
								</div>
							</div>
						</div>
					</div>
			</div>
		</div>
	<?php 
} //if 
else {
$sql2="select * from `$tbkonfirmasi`,`$tborder` where `$tbkonfirmasi`.`id_order`=`$tborder`.`id_order`  and `$tborder`.`id_customer`='$id_customer' order by `$tbkonfirmasi`.`id_konfirmasi` desc";
     $jum2=getJum($conn,$sql2);
		if($jum2 <1){
		   echo"<h3><i><font color='red'><marquee>Maaf belum ada transaksi Konfirmasi sebelumnya</marquee></i></font></h3>";
		}
		$arr2=getData($conn,$sql2);
		foreach($arr2 as $d2) {							
				$id_konfirmasi=$d2["id_konfirmasi"];
				$tanggal_konfirmasi=WKT($d2["tanggal_konfirmasi"]);
				$jam_konfirmasi=$d2["jam_konfirmasi"];
				$id_order=$d2["id_order"];
				$pesan=$d2["pesan"];
				$nominal=$d2["nominal"];
				$bukti_bayar=$d2["bukti_bayar"];
				$status=$d2["status"];
				$keterangan=$d2["keterangan"];
				?>
				
		<table class="table table-bordered">
				<?php  
					$tot=0;
					$sql="select * from `$tbdetail` where id_order='$id_order' order by `id_detail` asc";
					$jum=getJum($conn,$sql);
						if($jum > 0){
						$no=1;		
							$arr=getData($conn,$sql);
							foreach($arr as $d) {							
								$id_detail=$d["id_detail"];
								$id_order=$d["id_order"];
								$id_barang=$d["id_barang"];
								$jumlah=$d["jumlah"];
								$harga=$d["harga"];
								$subtotal=RP($d["subtotal"]);
								$catatan=$d["catatan"];
															
									$sqlv="select * from `$tbbarang` where `id_barang`='$id_barang'";
										$dv=getField($conn,$sqlv);
										$nama_barang=$dv["nama_barang"];
										$deskripsi=$dv["deskripsi"];
										$gambar=$dv["gambar"];
										$tot+=$d["subtotal"];
				?> 
							<thead>
								<tr>
									<th scope="col"><?php echo $nama_barang; ?></th>
									<th scope="col">Jumlah : <?php echo $jumlah; ?></th>
									<th scope="col">Total : <?php echo $subtotal; ?></th>
								</tr>
							</thead>
				<?php }
					}
					else{
					echo"<li>Belum Ada Transaksi<span>0</span></li>";
					}
				?> 
		</table>
<?php 
	}//while
	} 
?>	
		
		
	<?php
	if(isset($_POST["Kirim"])){
	$id_order=strip_tags($_POST["id_order"]);
	$pesan=strip_tags($_POST["pesan"]);
	$nominal=strip_tags($_POST["nominal"]);
	$nominaltx=strip_tags($_POST["nominaltx"]);
	$jumlahtx=strip_tags($_POST["jumlahtx"]);
	$status="Konfirmasi";
	$catatan="";

	if($jumlahtx<$nominaltx){
	echo "<script>alert('Maaf Nominal yang anda masukkan Kurang.....Seharusnya ".RP($nominaltx)."');document.location.href='?mnu=konfirmasi&id_order=$id_order';</script>";
	}
	else{
	$sql="select `id_konfirmasi` from `$tbkonfirmasi` order by `id_konfirmasi` desc";
	$q=mysqli_query($conn, $sql);
	$jum=mysqli_num_rows($q);
	$th=date("y");
	$bl=date("m")+0;if($bl<10){$bl="0".$bl;}

	$kd="KFM".$th.$bl;//KEG1610001
	if($jum > 0){
	$d=mysqli_fetch_array($q);
	$idmax=$d["id_konfirmasi"];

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
	$id_konfirmasi=$idmax;

 
	$bukti_bayar0="avatar.jpg";
	if ($_FILES["bukti_bayar"] != "") {
	@copy($_FILES["bukti_bayar"]["tmp_name"],"admin/ypathfile/".$_FILES["bukti_bayar"]["name"]);
	$bukti_bayar=$_FILES["bukti_bayar"]["name"];
	} 
	else {$bukti_bayar=$bukti_bayar0;}
	if(strlen($bukti_bayar)<1){$bukti_bayar=$bukti_bayar0;}

	$catatan="Total order: $nominal,  Total Keseluruhan: $nominaltx";
	
	$sql="Update `$tborder` set `status`='Konfirmasi' where `id_order`='$id_order'";
	$up=process($conn,$sql);


	 $sql="INSERT INTO `$tbkonfirmasi` (
	`id_konfirmasi` ,
	`tanggal_konfirmasi` ,
	`jam_konfirmasi` ,
	`id_order` ,`pesan` ,
	`nominal` ,
	`bukti_bayar` ,
	`status` ,
	`catatan` 
	) VALUES (
	'$id_konfirmasi' ,
	'".date("Y-m-d")."' ,
	'".date("H:i:s")."' ,
	'$id_order','$pesan' ,
	'$jumlahtx',
	'$bukti_bayar' ,
	'$status',
	'$catatan'
	)";

	$simpan=process($conn,$sql);
	if($simpan) {echo "<script>alert('Data $id_konfirmasi berhasil dikirim !');document.location.href='?mnu=konfirmasi';</script>";}
	else{echo"<script>alert('Data $id_konfirmasi gagal dikirim...');document.location.href='?mnu=konfirmasi&id_order=$id_order';</script>";}

	}
	
	}
	?>		