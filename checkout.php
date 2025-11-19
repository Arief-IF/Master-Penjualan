<div class="cart-page">
    <div class="container">
			<?php
				$id_customer=$_SESSION["cid"];
				$sql="select * from `$tbcustomer` where `id_customer`='$id_customer'";
				$d=getField($conn,$sql);
					$id_customer=$d["id_customer"];
					$nama_customer=$d["nama_customer"];
					$telepon=$d["telepon"];
					$email=$d["email"];
					$alamat=$d["alamat"];
						
					
				$sql0="select * from `$tborder` where  `status`='Order' and `id_customer`='$id_customer' order by `id_order` desc";
				$jum0=getJum($conn,$sql0);
				if($jum0 <1){
						echo "<h3><i><font color='red'><marquee>Maaf Data CheckOut belum tersedia...</marquee></i></font></h3>";
						}
						else{
							$arr0=getData($conn,$sql0);
								foreach($arr0 as $d0) {						
									$id_order=$d0["id_order"];
									$tanggal_order=WKT($d0["tanggal_order"]);
									$jam_order=$d0["jam_order"];
									$status=$d0["status"];
									$keterangan=$d0["keterangan"];
					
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
				
				<tr>
				<td height="24"><label>Telepon</label>
				<td>:<td><?php echo "$telepon ";?>
				</tr>

				<tr>
				<td height="24"><label for="id_pelangga">Status</label>
				<td>:<td><?php echo "$status";?>
				</tr>
			</table>
			
			
			<?php
				$sql="select * from `$tborder` where  id_customer='".$_SESSION["cid"]."'  and  `status`='Order'";
					$arr=getData($conn,$sql);
					foreach($arr as $d) {	
						$id_order=$d["id_order"];
						$tanggal_order=WKT($d["tanggal_order"]);
						$jam_order=$d["jam_order"];
						$id_customer=$d["id_customer"];
						$status=$d["status"];
						$keterangan=$d["keterangan"];
			?>

            <div class="viewchart-table">
				<table class="table">
                    <thead>
                        <tr>
							<th class="product-h">Product</th>
      						<th scope="col">Nama</th>
     						<th scope="col">Harga</th>
							<th scope="col">Jumlah</th>
						</tr>
						
						<?php  
							$tot=0;
								$sql="select * from `$tbdetail` where id_order='$id_order' order by `id_detail` desc";
								$arr=getData($conn,$sql);
								foreach($arr as $d) {							
									$id_detail=$d["id_detail"];
									$id_order=$d["id_order"];
									$id_barang=$d["id_barang"];
									$jumlah=$d["jumlah"];
									$subtotal=$d["subtotal"];
									$tot+=$subtotal;
									$catatan=$d["catatan"];
										
									$sql2="select * from `$tbbarang` where `id_barang`='$id_barang'";
									$d2=getField($conn,$sql2);
										$id_barang=$d2["id_barang"];
										$nama_barang=$d2["nama_barang"];
										$kategori=$d2["kategori"];
										$deskripsi=$d2["deskripsi"];
										$harga=$d2["harga"];
										$gambar=$d2["gambar"];
								
						?>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="product-col">
                                <img src="admin/ypathfile/<?php echo $gambar; ?>" width="70" height="70">
								<div class="p-title"></div>
							<th scope="row"><?php echo $nama_barang; ?></th>
     						<td colspan="2"><?php echo $harga; ?></td>
							<td colspan="2"><?php echo $jumlah; ?></td>
                    	</tr>
                    </tbody>
							<?php } ?>
                </table>
            </div>
			<hr>
			<form action="" method="post">
				<div class="viewchart-btn">
					<div class="row">
						<div class="col-lg-10 text-right">
							<div class="coupon-input">
								<b><small> Total : <span> Rp. <?php echo  RP($tot)." <br>(".terbilang($tot).")";?></span></small></b>
							</div>
						</div>
						<div class="col-lg-4 text-right">
							<a class="primary-btn order-submit" href="?mnu=order&pro=reset&id_order=<?php echo $id_order;?>" onClick="return confirm('Apakah Anda benar-benar akan menghapus Semua daftar Belanja ini ?..')"
							><small>Hapus</small></a>
							<a class="primary-btn order-submit" href="?mnu=konfirmasi&id_order=<?php echo $id_order;?>" onClick="return confirm('Apakah Anda benar-benar akan Konfirmasi Semua daftar Belanja ini ?..')"
							><small>Konfirmasi  </small>
							</a>   
						</div>
					</div>
				</div>
			</form>
		<?php } ?>
    </div><br>
</div>
	<?php
	}//foreacch
}//jum>0
?>
	
<?php
if($_GET["pro"]=="selesai"){
	$ido=$_GET["kd"];
	$sql="update `$tborder` set status='Konfirmasi' where `id_order`='".$ido."'";
	$ubah=process($conn,$sql);
	
	$_SESSION["corder"]="";
	unset($_SESSION["corder"]);
	if($ubah) {echo "<script>alert('Data detail ".$ido." berhasil  Dikonfirmasikan!');document.location.href='?mnu=checkout';</script>";}
	else{echo"<script>alert('Data detail $ido gagal Dikonfirmasikan...');document.location.href='?mnu=checkout';</script>";}
}
?>

<?php
	if($_GET["pro"]=="hapus"){
	$id=$_GET["id_detail"];
		
	$sql="delete from `$tbdetail` where `id_detail`='".$id."'";
	$hapus=process($conn,$sql);
	
	if($hapus) {echo "<script>alert('Data Berhasil dihapus !');document.location.href='?mnu=checkout';</script>";}
	else{echo"<script>alert('Data Gagal dihapus...');document.location.href='?mnu=checkout';</script>";}
	}
?>