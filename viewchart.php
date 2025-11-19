<!-- viewchart Page Section Begin -->
    <div class="viewchart-page">
        <div class="container">
	
			<?php
				if(empty($_SESSION["corder"]) || !isset($_SESSION["corder"])){
					echo "";
				}
				else{
					$id_order=$_SESSION["corder"];
					$id_customer=$_SESSION["cid"];
					$sql="select * from `$tbcustomer` where `id_customer`='$id_customer'";
							$d=getField($conn,$sql);
								$id_customer=$d["id_customer"];
								$nama_customer=$d["nama_customer"];
								$telepon=$d["telepon"];
								$email=$d["email"];
								$status=$d["status"];
								$pesan=$d["pesan"];
								$alamat=$d["alamat"];

			?>
			<table class="table">
				<tr>
				<th width="20%"><label for="id_order">No. Nota</label>
				<th width="1%">:
				<th colspan="2"><b><?php echo $id_order;?></b></tr>

				<tr>
				<td height="24"><label>Data Pelanggan</label>
				<td>:<td><?php echo "$nama_customer | $id_customer";?>
				</tr>

				<tr>
				<td height="24"><label>Alamat Pelanggan</label>
				<td>:<td><?php echo "$alamat";?>
				</tr>

				<tr>
				<td height="24"><label>Telepon</label>
				<td>:<td><?php echo "$telepon ";?>
				</tr>
					
				<tr>
				<td height="24"><label for="id_pelanggan">Status</label>
				<td>:<td><?php echo "$status";?>
				</tr>
			</table>
				<?php } ?>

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

            <div class="viewchart-table">
				<table class="table">
                    <thead>
                        <tr>
                            <th class="product-h">Product</th>
      						<th scope="col">Nama</th>
     						<th>Harga</th>
							<th>Qty</th>
							<th>Hapus</th>
                        </tr>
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
                    </thead>
                    <tbody>
                        <tr>
                            <td class="product-col">
                                <img src="admin/ypathfile/<?php echo $gambar; ?>" width="50" height="50">
                            </td>
							<td scope="row"><small><?php echo $nama_barang; ?></small></td>
     						<td><?php echo $harga; ?></td>
							<td><?php echo $jumlah; ?></td>
							<td>
							<a onClick="return confirm('Apakah Anda benar-benar akan menghapus <?php echo $nama_barang;?> pada data belanja Anda ?..')" href="index.php?mnu=viewchart&pro=hapus&kd=<?php echo $id_detail;?>">
							X
							</a>
							</td>
							</td>
                        </tr>
                    </tbody>
					<?php } ?>
                </table>
            </div>
			<hr>
			<form action="" method="post">
				<div class="viewchart-btn">
					<div class="row">
						<div class="col-lg-12">
							<div class="coupon-input text-right">
								<small>Total : <span> Rp. <?php echo  RP($tot)." <br>(".terbilang($tot).")";?></small></span>
							</div>
						</div>
						
						
						<div class="viewchart-table">
						<table class="table">
								<tr>
									<th>
									   <button type="submit" name="Kirim" class="btn btn-success btn-sm"><small>Checkout</small></button>
									   <input type="hidden" name="id_order" value="<?php echo $id_order;?>" >
									</th>
									<th>
										<a href="?mnu=home" type="submit" name="Kirim" class="btn btn-info btn-sm"><small>Belanja lagi</small></a></th>
									<th>
									<a onClick="return confirm('Apakah Anda benar-benar akan MENGHAPUS SEMUA ORDER <?php echo $id_order;?> pada data belanja Anda ?..')"  href="index.php?mnu=viewchart&pro=reset&id=<?php echo $id_order;?>" class="btn btn-danger btn-sm"><small>Batalkan Semua</small></a>
								</th>
								</tr>
						</table>
					    </div>
				    </div>
				</div>
			
            </div>
				
				
			 </form>
			<?php 
				} else{
			    echo"<br><h3><font color='#ff0000'><marquee>Maaf, belum ada order barang silahkan melakukan dioder...</marquee></h3></font></br>";
				}
			 ?> 
							 
        </div>
    </div><br>
    <!-- viewchart Page Section End -->
	
<?php
	if($_GET["pro"]=="hapus"){
	$ido=$_GET["kd"];
	$nama_barang=$_GET["nama_barang"];
	
		$sql="select `id_barang`,`jumlah` from `$tbdetail` where `id_detail`='$ido'";
	$d=getField($conn,$sql);
				$id_barang=$d["id_barang"];
				$jumlah=$d["jumlah"];
				
	$sql="delete from `$tbdetail` where `id_detail`='".$ido."'";
	$hapus=process($conn,$sql);
	if($hapus) {echo "<script>alert('Order $nama_barang berhasil dihapus !');document.location.href='?mnu=viewchart';</script>";}
	else{echo"<script>alert('Data Order $nama_barang gagal dihapus...');document.location.href='?mnu=viewchart';</script>";}

}

	if($_GET["pro"]=="reset"){
	$ido=$_GET["id"];
		
	 $sql="delete from `$tbdetail` where `id_order`='".$ido."'";
	$hapus=process($conn,$sql);
	
	if($hapus) {echo "<script>alert('Data Semua order Nota $ido berhasil dihapus !');document.location.href='?mnu=viewchart';</script>";}
	else{echo"<script>alert('Data Semua order Nota $ido gagal dihapus...');document.location.href='?mnu=viewchart';</script>";}
	}
?>

<?php
	if(isset($_POST["Kirim"])){
	$id_order=$_GET["id_order"];
	$sql="update `$tborder` set `status`='Order' where `id_order`='".$id_order."'";
	$ubah=process($conn,$sql);

	$_SESSION["corder"]="";
	unset($_SESSION["corder"]);
	if($ubah) {echo "<script>alert('Data order ".$id_order." berhasil  di Proses, Selanjutnya Silahkan Melakukan Pembayaran terlebih dahulu,!');document.location.href='?mnu=checkout';</script>";}
	else{echo"<script>alert('Data order $ido gagal Dikonfirmasikan...');document.location.href='?mnu=viewchart';</script>";}
}
?>