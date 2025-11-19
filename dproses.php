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
														
														$sqlb="select * from `$tbkonfirmasi` where `id_order`='$id_order' order by `id_konfirmasi` desc";
														$db=getField($conn,$sqlb);
														$id_konfirmasi=$db["id_konfirmasi"];
														$tanggal_konfirmasi=WKT($db["tanggal_konfirmasi"]);
														$jam_konfirmasi=$db["jam_konfirmasi"]." Wib";
														$id_order=$db["id_order"];
														$pesan=$db["pesan"];
														$nominal=RP($db["nominal"]);
														$status=$db["status"];
														$catatan=$db["catatan"];
														$bukti_bayar=$db["bukti_bayar"];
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
	if($simpan) {echo "<script>alert('Data $id_konfirmasi berhasil dikirim !');document.location.href='?mnu=dproses';</script>";}
	else{echo"<script>alert('Data $id_konfirmasi gagal dikirim...');document.location.href='?mnu=konfirmasi&id_order=$id_order';</script>";}

	}
	
	}
	?>		