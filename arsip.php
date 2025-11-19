		<div class="breadcrumbs">
			<div class="container">
				<div class="row">
					<div class="col">
						<p class="bread"><span><a href="index.php">Beranda</a></span> / <span>Arsip Belanja </span></p>
					</div>
				</div>
			</div>
		</div>

<div class="colorlib-product">
	<?php
		$sql="select * from `$tborder` where  id_customer='".$_SESSION["cid"]."'   and not `status`='Order' order by `id_order` desc";
		if(isset($_GET["id"])){
			$id_order=$_GET["id"];
				$sql="select * from `$tborder` where  id_customer='".$_SESSION["cid"]."'  and  `id_order`='$id_order'";
		}
							$arr=getData($conn,$sql);
								foreach($arr as $d) {	
									$id_order=$d["id_order"];
									$tanggal_order=WKT($d["tanggal_order"]);
									$jam_order=$d["jam_order"];
									$id_customer=$d["id_customer"];
									$status=$d["status"];
									$keterangan=$d["keterangan"];
				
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

			<div class="wishlist-box-main">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<h3>Nota Order <?php echo "$id_konfirmasi - $id_order :$status" ;?></h3>
								<?php
									echo"<b>Nominal Transfer :Rp. $nominal</b> Waktu: $tanggal_konfirmasi $jam_konfirmasi<br>";
									echo"<b>Pesan : $pesan</b> |";
								?>
								<a href="admin/ypathfile=<?php echo $bukti_bayar;?>">Download bukti bayar</a><hr>
						</div>
							<div class="container">
								<div class="row row-pb-lg">
									<div class="col-md-12">
									<table class="table">
										<thead>
											<tr>
											<th scope="col">Gambar</th>
											<th scope="col">Nama Barang</th>
											<th scope="col">Total</th>
											<th scope="col">Jumlah</th>
											</tr>
											<?php  
													$tot=0;
													$sql="select * from `$tbdetail` where id_order='$id_order' order by `id_detail` desc";
													$jum=getJum($conn,$sql);
													$arr=getData($conn,$sql);
														foreach($arr as $d) {							
															$id_detail=$d["id_detail"];
															$id_order=$d["id_order"];
															$id_barang=$d["id_barang"];
															$jumlah=$d["jumlah"];
															$harga=$d["harga"];
															$subtotal=$d["subtotal"];
															$catatan=$d["catatan"];
																				
																$sql2="select * from `$tbbarang` where `id_barang`='$id_barang'";
																$d2=getField($conn,$sql2);
																	$nama_barang=$d2["nama_barang"];
																	$deskripsi=$d2["deskripsi"];
																	$gambar=$d2["gambar"];
																	$tot+=$d["subtotal"];		
												?>
										</thead>
										<tbody>
											<tr>
											<th><img width="50" height="50" src="admin/ypathfile/<?php echo $gambar;?>"></th>
											<td><?php echo $nama_barang;?></td>
											<td><?php echo $harga;?></td>
											<td><?php echo $jumlah;?></td>
											</tr>
										</tbody>
										<?php } ?>
									</table>
										<div class="total-cost text-right">
																<h6><button class="btn btn-success">Total : <span> Rp. <?php echo  RP($tot)."<br> (".terbilang($tot).")";?></span></button></h6>
															</div>
									</div>
								</div>
							</div>
					</div>
				</div>
			</div>
	<?php }  ?>
</div>
				