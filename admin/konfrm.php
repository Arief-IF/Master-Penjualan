<?php
$pro = "simpan";

$id_konfirmasi = "";
$tanggal_konfirmasi = "";
$jam_konfirmasi = "";
$id_order = "";
$pesan = "";
$nominal = "";
$status = "";
$catatan = "";
$bukti_bayar = "";
?>

<link type="text/css" href="<?php echo "$PATH/base/"; ?>ui.all.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo "$PATH/"; ?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/i18n/ui.datepicker-id.js"></script>

<script type="text/javascript">
	function PRINT(pk) {
		win = window.open('konfirmasi/konfirmasi_print.php?pk=' + pk, 'win', 'width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0');
	}
</script>
<script language="JavaScript">
	function buka(url) {
		window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');
	}
</script>

<?php
$sql = "select `id_konfirmasi` from `$tbkonfirmasi` order by `id_konfirmasi` desc";
$jum = getJum($conn, $sql);
$kd = "KFR";
if ($jum > 0) {
	$d = getField($conn, $sql);
	$idmax = $d['id_konfirmasi'];
	$urut = substr($idmax, 3, 2) + 1; //01
	if ($urut < 10) {
		$idmax = "$kd" . "0" . $urut;
	} else {
		$idmax = "$kd" . $urut;
	}
} else {
	$idmax = "$kd" . "01";
}
$id_konfirmasi = $idmax;
?>
<?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_konfirmasi = $_GET["kode"];
	$sql = "select * from `$tbkonfirmasi` where `id_konfirmasi`='$id_konfirmasi'";
	$d = getField($conn, $sql);
	$id_konfirmasi = $d["id_konfirmasi"];
	$id_konfirmasi0 = $d["id_konfirmasi"];
	$tanggal_konfirmasi = $d["tanggal_konfirmasi"];
	$jam_konfirmasi = $d["jam_konfirmasi"];
	$id_order = $d["id_order"];
	$pesan = $d["pesan"];
	$nominal = $d["nominal"];
	$status = $d["status"];
	$catatan = $d["catatan"];
	$bukti_bayar = $d["bukti_bayar"];
	$bukti_bayar0 = $d["bukti_bayar"];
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
	<h3>Input Data konfirmasi</h3>
	<div>

		<form action="" method="post" enctype="multipart/form-data">
			<table class="table">
				<tr>
					<th width="70"><label for="id_konfirmasi">ID konfirmasi</label>
					<th width="9">:
					<th colspan="2"><b><?php echo $id_konfirmasi; ?></b>
				</tr>
				
				<tr>
					<td height="24"><label for="id_order">Pilih Order</label>
					<td>:
					<td><select class="form-control" name="id_order">

					<?php  
					  $sql="select * from `$tborder` where status='Konfirmasi'";
						$arr=getData($conn,$sql);
							foreach($arr as $d) {						
									$id_order0=$d["id_order"];
									$id_customer=$d["id_customer"];
											$sql = "select * from `$tbcustomer` where `id_customer`='$id_customer'";
										$d = getField($conn, $sql);
										$id_customer = $d["id_customer"];
										$nama_customer = $d["nama_customer"];
						echo "<option value='$id_order0'"; if($id_order0==$id_order){echo"selected";} echo">$nama_customer ($id_order0)</option>";
									}
									?>

						
					</select>
					</td>
				</tr>
				
				
				<tr>
					<td height="24"><label for="pesan">Pesan</label>
					<td>:
					<td><input required name="pesan" class="form-control" type="text" id="pesan" value="<?php echo $pesan; ?>" size="25" /></td>
				</tr>

				<tr>
					<td height="24"><label for="nominal">Nominal</label>
					<td>:
					<td><input required name="nominal" class="form-control" type="number" id="nominal" value="<?php echo $nominal; ?>" size="25" /></td>
				</tr>

				<tr>
					<td><label for="status">Status</label>
					<td>:
					<td colspan="2">
					<input type="radio" name="status" id="status" checked="checked" value="Konfirmasi" <?php if ($status == "Konfirmasi") {
																											echo "checked";
																										} ?> />Konfirmasi
						<input type="radio" name="status" id="status"  value="Valid" <?php if ($status == "Valid") {
																											echo "checked";
																										} ?> />Valid
						<input type="radio" name="status" id="status" value="Tidak Valid" <?php if ($status == "Tidak Valid") {
																								echo "checked";
																							} ?> />Tidak Valid
					</td>
				</tr>

				<tr>
					<td height="24"><label for="catatan">Catatan</label>
					<td>:
					<td>
						<textarea name="catatan" class="form-control" cols="55" rows="2"><?php echo $catatan; ?></textarea>
					</td>
				</tr>
				
				<tr>
					<td height="24"><label for="bukti_bayar">Bukti Pembayaran</label>
					<td>:
					<td><input  name="bukti_bayar" class="form-control" type="file" id="bukti_bayar" value="<?php echo $bukti_bayar; ?>" size="25" /></td>
				</tr>
				
				<tr>
					<td>
					<td>
					<td colspan="2">
						<input name="Simpan" class="btn btn-danger" type="submit" id="Simpan" value="Simpan" />
						<input name="bukti_bayar0" type="hidden" id="bukti_bayar0" value="<?php echo $bukti_bayar0; ?>" />
						<input name="pro" type="hidden" id="pro" value="<?php echo $pro; ?>" />
						<input name="id_konfirmasi" type="hidden" id="id_konfirmasi" value="<?php echo $id_konfirmasi; ?>" />
						<input name="id_konfirmasi0" type="hidden" id="id_konfirmasi0" value="<?php echo $id_konfirmasi0; ?>" />
						<a href="?mnu=konfirmasi"><input class="btn btn-primary" name="Batal" type="button" id="Batal" value="Batal" /></a>
					</td>
				</tr>
			</table>
		</form>
	</div>

	<?php
	$sqlc = "select distinct(`status`) from `$tbkonfirmasi` order by `status` asc";
	$jumc = getJum($conn, $sqlc);
	if ($jumc < 1) {
		echo "<h1>Maaf data konfirmasi belum tersedia</h1>";
	}
	$arrc = getData($conn, $sqlc);
	foreach ($arrc as $dc) {
		$status = $dc["status"];
	?>
		<h3>Data konfirmasi <?php echo $status ?>:</h3>
		<div>
			Cetak | <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT('<?php echo $status; ?>')"> |
			<table class="table table-bordered">
				<tr bgcolor="#cccccc">
					<th width="3%">No</td>
					<th width="7%">ID Konfirmasi</td>
					<th width="15%">Tanggal order</td>
					<th width="25%">List Order</td>
					<th width="7%">Nominal</td>
					<th width="7%">Struk</td>
					<th width="5%">Menu</td>
				</tr>
				<?php
				$sql = "select * from `$tbkonfirmasi` where  `status`='$status' order by `id_konfirmasi` desc";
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
					$arr = getData($conn, $sql2);
					foreach ($arr as $d) {
						$id_konfirmasi = $d["id_konfirmasi"];
						$tanggal_konfirmasi = WKTP($d["tanggal_konfirmasi"]);
						$jam_konfirmasi = $d["jam_konfirmasi"];
						$id_order = $d["id_order"];
						$pesan = $d["pesan"];
						$nominal = RP($d["nominal"]);
						$status = $d["status"];
						$catatan = $d["catatan"];
						$bukti_bayar = $d["bukti_bayar"];
						
						$gab="";
								$sqlv="select * from `$tbdetail` where id_order='$id_order' order by `id_detail` desc";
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
				<td>$id_konfirmasi</td>
				<td>$tanggal_konfirmasi - $jam_konfirmasi</td>
				<td> List :$gab
				<br> $pesan</td>
				<td>$nominal</td>
				<td><div align='center'>";
echo"<a href='#' onclick='buka(\"konfirmasi/zoom.php?id=$id_konfirmasi\")'>
<img src='$YPATH/$bukti_bayar' width='40' height='40' /></a></div>";
				echo"</td>	
				<td><div align='center'>
<a href='?mnu=konfirmasi&pro=ubah&kode=$id_konfirmasi'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=konfirmasi&pro=hapus&kode=$id_konfirmasi'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus \"$tanggal_konfirmasi\" pada data konfirmasi ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data konfirmasi belum tersedia...</blink></td></tr>";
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
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$prev&mnu=konfirmasi'>« Prev</a></span> ";
			} else {
				echo "<span class=disabled>« Prev</span> ";
			}

			for ($i = 1; $i <= $jmlhal; $i++)
				if ($i != $page) {
					echo "<a href='$_SERVER[PHP_SELF]?page=$i&mnu=konfirmasi'>$i</a> ";
				} else {
					echo " <span class=current>$i</span> ";
				}

			if ($page < $jmlhal) {
				$next = $page + 1;
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$next&mnu=konfirmasi'>Next »</a></span>";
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
			$id_konfirmasi = strip_tags($_POST["id_konfirmasi"]);
			$id_konfirmasi0 = strip_tags($_POST["id_konfirmasi0"]);
			$tanggal_konfirmasi = date("Y-m-d");
			$jam_konfirmasi = date("H:i:s");
			$id_order = strip_tags($_POST["id_order"]);
			$pesan = strip_tags($_POST["pesan"]);
			$nominal = strip_tags($_POST["nominal"]);
			$status = strip_tags($_POST["status"]);
			$catatan = strip_tags($_POST["catatan"]);
			
					$bukti_bayar0 = strip_tags($_POST["bukti_bayar0"]);
					if ($_FILES["bukti_bayar"] != "") {
					move_uploaded_file($_FILES["bukti_bayar"]["tmp_name"], "$YPATH/" . $_FILES["bukti_bayar"]["name"]);
					$bukti_bayar = $_FILES["bukti_bayar"]["name"];
					} else {
					$bukti_bayar = $bukti_bayar0;
					}
					if (strlen($bukti_bayar) < 1) {
					$bukti_bayar = $bukti_bayar0;
					}
					
					$sql="UPDATE `$tborder` set `status`='Selesai' where `id_order`='$id_order'";
	                $up=process($conn,$sql);

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbkonfirmasi` (
					`id_konfirmasi` ,
					`tanggal_konfirmasi` ,
					`jam_konfirmasi` ,
					`id_order` ,
					`pesan` ,
					`nominal` ,
					`status` ,
					`catatan` ,
					`bukti_bayar`
					) VALUES (
					'$id_konfirmasi', 
					'$tanggal_konfirmasi',
					'$jam_konfirmasi',
					'$id_order',
					'$pesan',
					'$nominal', 
					'$status',
					'$catatan',
					'$bukti_bayar'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nama_konfirmasi berhasil disimpan !');document.location.href='?mnu=konfirmasi';</script>";
				} else {
					echo "<script>alert('Data $nama_konfirmasi gagal disimpan...');document.location.href='?mnu=konfirmasi';</script>";
				}
			} else {
				$sql = "update `$tbkonfirmasi` set 
					`id_konfirmasi`='$id_konfirmasi',
					`tanggal_konfirmasi`='$tanggal_konfirmasi',
					`jam_konfirmasi`='$jam_konfirmasi',
					`id_order`='$id_order' ,
					`pesan`='$pesan',
					`nominal`='$nominal',
					`status`='$status',
					`catatan`='$catatan',
					`bukti_bayar`='$bukti_bayar'
					 where `id_konfirmasi`='$id_konfirmasi0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nama_konfirmasi berhasil diubah !');document.location.href='?mnu=konfirmasi';</script>";
				} else {
					echo "<script>alert('Data $nama_konfirmasi gagal diubah...');document.location.href='?mnu=konfirmasi';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_konfirmasi = $_GET["kode"];
			$sql = "delete from `$tbkonfirmasi` where `id_konfirmasi`='$id_konfirmasi'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_konfirmasi berhasil dihapus !');document.location.href='?mnu=konfirmasi';</script>";
			} else {
				echo "<script>alert('Data $id_konfirmasi gagal dihapus...');document.location.href='?mnu=konfirmasi';</script>";
			}
		}
		?>