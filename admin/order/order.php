<?php
$pro = "simpan";

$id_customer = "";
$tanggal_order = "";
$jam_order = "";
$status = "proses";
$keterangan = "";
?>

<link type="text/css" href="<?php echo "$PATH/base/"; ?>ui.all.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo "$PATH/"; ?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/i18n/ui.datepicker-id.js"></script>

<script type="text/javascript">
	function PRINT(pk) {
		win = window.open('order/order_print.php?pk=' + pk, 'win', 'width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0');
	}
</script>
<script language="JavaScript">
	function buka(url) {
		window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');
	}
</script>

<?php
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
?>
<?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_order = $_GET["kode"];
	$sql = "select * from `$tborder` where `id_order`='$id_order'";
	$d = getField($conn, $sql);
	$id_order = $d["id_order"];
	$id_order0 = $d["id_order"];
	$id_customer = $d["id_customer"];
	$tanggal_order = $d["tanggal_order"];
	$jam_order = $d["jam_order"];
	$status = $d["status"];
	$keterangan = $d["keterangan"];
	$pro = "ubah";
}
?>

<link rel="stylesheet" href="jsacordeon/jquery-ui.css">
<link rel="stylesheet" href="resources/demos/style.css">
<script src="jsacordeon/jquery-1.12.4.js"></script>
<script src="jsacordeon/jquery-ui.js"></script>
<script>
	$(function() {
		$("#accordion").accordion({
			collapsible: true
		});
	});
</script>


<div id="accordion">
	<h3>Input Data order</h3>
	<div>

		<form action="" method="post" enctype="multipart/form-data">
			<table class="table">
				<tr>
					<th width="70"><label for="id_order">ID order</label>
					<th width="9">:
					<th colspan="2"><b><?php echo $id_order; ?></b>
				</tr>
				<tr>
					<td><label for="id_customer">Pilih Customer</label>
					<td>:
					<td width="683">
					<select class="form-control" name="id_customer">

					<?php  
					  $sql="select * from `$tbcustomer` where status='Aktif'";
						$arr=getData($conn,$sql);
							foreach($arr as $d) {						
									$id_customer0=$d["id_customer"];
									$nama_customer=ucwords($d["nama_customer"]);
						echo "<option value='$id_customer0'"; if($id_customer0==$id_customer){echo"selected";} echo">$nama_customer ($id_customer0)</option>";
									}
									?>

						
					</select>
					</td>
				</tr>
				
				
				<tr>
					<td><label for="status">Status</label>
					<td>:
					<td colspan="2">
						<input type="radio" name="status" id="status" checked="checked" value="Proses" <?php if ($status == "Proses") {
																											echo "checked";
																										} ?> />Proses
						<input type="radio" name="status" id="status" value="Batal" <?php if ($status == "Batal") {
																								echo "checked";
																							} ?> />Batal
																													<input type="radio" name="status" id="status" value="Selesai" <?php if ($status == "Selesai") {
																								echo "checked";
																							} ?> />Selesai
					</td>
				</tr>
				
				<tr>
					<td height="24"><label for="keterangan">Keterangan</label>
					<td>:
					<td>
						<textarea name="keterangan" class="form-control" cols="55" rows="2"><?php echo $keterangan; ?></textarea>
					</td>
				</tr>

				<tr>
					<td>
					<td>
					<td colspan="2">
						<input name="Simpan" class="btn btn-danger" type="submit" id="Simpan" value="Simpan" />
						<input name="pro" type="hidden" id="pro" value="<?php echo $pro; ?>" />
						<input name="id_order" type="hidden" id="id_order" value="<?php echo $id_order; ?>" />
						<input name="id_order0" type="hidden" id="id_order0" value="<?php echo $id_order0; ?>" />
						<a href="?mnu=order"><input class="btn btn-primary" name="Batal" type="button" id="Batal" value="Batal" /></a>
					</td>
				</tr>
			</table>
		</form>
	</div>

	<?php
	$sqlc = "select distinct(`status`) from `$tborder` order by `status` asc";
	$jumc = getJum($conn, $sqlc);
	if ($jumc < 1) {
		echo "<h1>Maaf data order belum tersedia</h1>";
	}
	$arrc = getData($conn, $sqlc);
	foreach ($arrc as $dc) {
		$status = $dc["status"];
	?>
		<h3>Data order <?php echo $status ?>:</h3>
		<div>
			Cetak | <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT('<?php echo $status; ?>')"> |
			<table class="table table-bordered">
				<tr bgcolor="#cccccc">
				    <th width="3%"><center>No</th>
					<th width="85%">Data Order</th>
					<th width="5%"><center>Menu</th>
				</tr>
				<?php
				$sql = "select * from `$tborder` where  `status`='$status' order by `id_order` desc";
				$jum = getJum($conn, $sql);
				if ($jum > 0) {
					//--------------------------------------------------------------------------------------------
					$batas   = 10;
					$page = 1;
					if (isset($_GET['page'])) {
						$page = $_GET['page'];
					}
					if (empty($page)) {
						$posawal  = 0;
						$page = 1;
					} else {
						$posawal = ($page - 1) * $batas;
					}

					$sql2 = $sql . " LIMIT $posawal,$batas";
					$no = $posawal + 1;
					//--------------------------------------------------------------------------------------------									
			
						$arr=getData($conn,$sql2);
							foreach($arr as $d) {							
						$id_order = $d["id_order"];
						$id_customer = $d["id_customer"];
					    $nama = getCustomer($conn,$d["id_customer"]);
						$tanggal_order = WKT($d["tanggal_order"]);
						$jam_order = $d["jam_order"];
						$status = $d["status"];
						$keterangan = $d["keterangan"];
									$gab="";
							$sqlv="select * from `$tbdetail` where `id_order`='$id_order' order by `id_detail` desc";
							$jumv=getJum($conn,$sqlv);
							if($jumv <1){
								$gab="Belum Ada Transaksi....";
							}
							else{
								$tot=0;
								$arrv=getData($conn,$sqlv);
								foreach($arrv as $dv) {	
										$id_barang=getBarang($conn,$dv["id_barang"]);
										$jumlah=$dv["jumlah"];
										$subtotal=($dv["subtotal"]);
										$tot+=$subtotal;
										$gab.="$id_barang ($jumlah),";
								}
								$gab.="Total ".RP($tot);
							}
						$color = "#dddddd";
						if ($no % 2 == 0) {
							$color = "#eeeeee";
						}
						echo "<tr bgcolor='$color'>
				          <td>$no</td>
									<td><b>$nama | $tanggal_order - $jam_order WIB</b>
									<br>$gab
									<br><i>Catatan : $keterangan</i></td>
				<td><div align='center'>
<a href='?mnu=detail&id=$id_order'><img src='ypathicon/11.png' title='detail'></a>
<a href='?mnu=order&pro=ubah&kode=$id_order'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=order&pro=hapus&kode=$id_order'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus \"$tanggal_order\" pada data order ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data order belum tersedia...</blink></td></tr>";
				}
				?>
			</table>

		<?php
		$jmldata = $jum;
		if ($jmldata > 0) {
			if ($batas < 1) {
				$batas = 1;
			}
			$jmlhal  = ceil($jmldata / $batas);
			echo "<div class=paging>";
			if ($page > 1) {
				$prev = $page - 1;
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$prev&mnu=order'>« Prev</a></span> ";
			} else {
				echo "<span class=disabled>« Prev</span> ";
			}

			for ($i = 1; $i <= $jmlhal; $i++)
				if ($i != $page) {
					echo "<a href='$_SERVER[PHP_SELF]?page=$i&mnu=order'>$i</a> ";
				} else {
					echo " <span class=current>$i</span> ";
				}

			if ($page < $jmlhal) {
				$next = $page + 1;
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$next&mnu=order'>Next »</a></span>";
			} else {
				echo "<span class=disabled>Next »</span>";
			}
			echo "</div>";
		} //if jmldata

		$jmldata = $jum;
		echo "<p align=center>Total data <b>$jmldata</b> item</p>";

		echo "</div>";
	} //for atas
		?>
		</div>

		<?php
		if (isset($_POST["Simpan"])) {
			$pro = strip_tags($_POST["pro"]);
			$id_order = strip_tags($_POST["id_order"]);
			$id_order0 = strip_tags($_POST["id_order0"]);
			$id_customer = strip_tags($_POST["id_customer"]);
			$tanggal_order = date("Y-m-d");
			$jam_order = date("H:i:s");
			$status = strip_tags($_POST["status"]);
			$keterangan = strip_tags($_POST["keterangan"]);

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tborder` (
					`id_order` ,
					`id_customer` ,
					`tanggal_order` ,
					`jam_order` ,
					`status` ,
					`keterangan`
					) VALUES (
					'$id_order', 
					'$id_customer', 
					'$tanggal_order',
					'$jam_order',
					'$status',
					'$keterangan'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nama_order berhasil disimpan !');document.location.href='?mnu=order';</script>";
				} else {
					echo "<script>alert('Data $nama_order gagal disimpan...');document.location.href='?mnu=order';</script>";
				}
			} else {
				$sql = "update `$tborder` set 
					`id_customer`='$id_customer',
					`tanggal_order`='$tanggal_order',
					`jam_order`='$jam_order',
					`status`='$status',
					`id_admin`='$id_admin',
					`keterangan`='$keterangan'
					 where `id_order`='$id_order0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nama_order berhasil diubah !');document.location.href='?mnu=order';</script>";
				} else {
					echo "<script>alert('Data $nama_order gagal diubah...');document.location.href='?mnu=order';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_order = $_GET["kode"];
			$sql = "delete from `$tborder` where `id_order`='$id_order'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_order berhasil dihapus !');document.location.href='?mnu=order';</script>";
			} else {
				echo "<script>alert('Data $id_order gagal dihapus...');document.location.href='?mnu=order';</script>";
			}
		}
		?>