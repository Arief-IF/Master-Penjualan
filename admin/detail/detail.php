<?php
$pro = "simpan";

$id_order = "";
$id_barang = "";
$harga = "";
$jumlah = "";
$subtotal = "";
$catatan = "";
?>

<link type="text/css" href="<?php echo "$PATH/base/"; ?>ui.all.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo "$PATH/"; ?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/i18n/ui.datepicker-id.js"></script>

<script type="text/javascript">
	function PRINT(pk) {
		win = window.open('detail/detail_print.php?pk=' + pk, 'win', 'width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0');
	}
</script>
<script language="JavaScript">
	function buka(url) {
		window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');
	}
</script>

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


<?php
	$id_order = $_GET["id"];
	$sql = "select * from `$tborder` where `id_order`='$id_order'";
	$d = getField($conn, $sql);
	$id_order = $d["id_order"];
	$id_customer = $d["id_customer"];
	$nama = getCustomer($conn,$d["id_customer"]);
	$tanggal_order = WKT($d["tanggal_order"]);
	$jam_order = $d["jam_order"];
	$status = $d["status"];
	$keterangan = $d["keterangan"];
?>

<h3>Data Order</h3>
	<table class="table">
				<tr>
					<th width="70"><label for="id_order">ID order</label>
					<th width="9">:
					<th colspan="2"><b><?php echo $id_order; ?></b>
				</tr>
				<tr>
					<td><label for="id_customer">Customer</label>
					<td>:
					<td width="683"><?php echo $nama; ?> | <?php echo $id_customer; ?>
					</td>
				</tr>
                <tr>
					<td><label for="">Waktu</label>
					<td>:
					<td width="683"><?php echo $tanggal_order; ?> | <?php echo $jam_order; ?>
					</td>
				</tr>				
				<tr>
					<td><label for="id_customer">Status</label>
					<td>:
					<td width="683"><?php echo $status; ?>
					</td>
				</tr>
				
			</table>

<br><hr>



<?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_detail = $_GET["kode"];
	$sql = "select * from `$tbdetail` where `id_detail`='$id_detail'";
	$d = getField($conn, $sql);
	$id_detail = $d["id_detail"];
	$id_detail0 = $d["id_detail"];
	$id_order = $d["id_order"];
	$id_barang = $d["id_barang"];
	$harga = $d["harga"];
	$jumlah = $d["jumlah"];
	$subtotal = $d["subtotal"];
	$catatan = $d["catatan"];
	$pro = "ubah";
}
?>

<div id="accordion">
	<h3>Input Data detail</h3>
	<div>
		<form action="" method="post" enctype="multipart/form-data">
			<table class="table">
				<tr>
					<th width="70"><label for="">Pilih Barang</label>
					<th width="9">:
					<th colspan="2">
					<select class="form-control" name="id_barang">

					<?php  
					  $sql="select * from `$tbbarang` where status='Tersedia'";
						$arr=getData($conn,$sql);
							foreach($arr as $d) {						
									$id_barang0=$d["id_barang"];
									$nama_barang=ucwords($d["nama_barang"]);
						echo "<option value='$id_barang0'"; if($id_barang0==$id_barang){echo"selected";} echo">$nama_barang ($id_barang0)</option>";
									}
									?>
					</select>
				</tr>
				<tr>
					<td height="24"><label for="harga">Harga</label>
					<td>:
					<td><input required name="harga" class="form-control" type="number" id="harga" value="<?php echo $harga; ?>" size="25" />
					</td>
				</tr>
				
				<tr>
					<td height="24"><label for="jumlah">Jumlah</label>
					<td>:
					<td><input required name="jumlah" class="form-control" type="number" id="jumlah" value="<?php echo $jumlah; ?>" size="25" /></td>
				</tr>


				<tr>
					<td height="24"><label for="catatan">Catatan</label>
					<td>:
					<td>
						<textarea name="catatan" class="form-control" cols="55" rows="2"><?php echo $catatan; ?></textarea>
					</td>
				</tr>

				<tr>
					<td>
					<td>
					<td colspan="2">
						<input name="Simpan" class="btn btn-danger" type="submit" id="Simpan" value="Simpan" />
						<input name="pro" type="hidden" id="pro" value="<?php echo $pro; ?>" />
						<input name="id_order" type="hidden" id="id_order" value="<?php echo $id_order; ?>" />
						<input name="id_detail0" type="hidden" id="id_detail0" value="<?php echo $id_detail0; ?>" />
						<a href="?mnu=detail$id_order=<?php echo $id_order ?>"><input class="btn btn-primary" name="Batal" type="button" id="Batal" value="Batal" /></a>
					</td>
				</tr>
			</table>
		</form>
	</div>

	<?php
	$sqlc = "select distinct(`id_order`) from `$tbdetail` order by `id_order` asc";
	$jumc = getJum($conn, $sqlc);
	if ($jumc < 1) {
		echo "<h1>Maaf data detail belum tersedia</h1>";
	}
	$arrc = getData($conn, $sqlc);
	foreach ($arrc as $dc) {
		$id_order = $dc["id_order"];
	?>
		<h3>Data detail <?php echo $id_order ?>:</h3>
		<div>
			Cetak | <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT('<?php echo $id_order; ?>')"> |
			<table class="table table-bordered">
				<tr bgcolor="#cccccc">
					<th width="3%">No</td>
					<th width="20%">Nama barang</td>
					<th width="15%">Order</td>
					<th width="10%">Harga Satuan</td>
					<th width="5%">Jumlah</td>
					<th width="10%">Subtotal</td>
					<th width="20%">Catatan</td>
					<th width="5%">Menu</td>
				</tr>
				<?php
				$sql = "select * from `$tbdetail` where  `id_order`='$id_order' order by `id_detail` desc";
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
						$id_detail = $d["id_detail"];
						$id_order = $d["id_order"];
						$id_barang = $d["id_barang"];
						$barang = getBarang($conn,$d["id_barang"]);
						$hargarp = RP($d["harga"]);
						$harga = $d["harga"];
						$jumlah = $d["jumlah"];
						$subtotal = $harga * $jumlah;
						$subtotalrp =  RP($d["subtotal"]);
						$catatan = $d["catatan"];
						$color = "#dddddd";
						if ($no % 2 == 0) {
							$color = "#eeeeee";
						}
						echo "<tr bgcolor='$color'>
				<td>$no</td>
				<td>$barang ($id_barang)</td>
				<td>$id_order</td>
				<td>Rp. @ $hargarp</td>
				<td>$jumlah</td>
				<td>Rp. $subtotalrp</td>		
				<td>$catatan</td>
				<td><div align='center'>
<a href='?mnu=detail&id=$id_order&pro=ubah&kode=$id_detail'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=detail&id=$id_order&pro=hapus&kode=$id_detail'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus $id_barang pada data detail ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data detail belum tersedia...</blink></td></tr>";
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
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$prev&mnu=detail&id=$id_order'>« Prev</a></span> ";
			} else {
				echo "<span class=disabled>« Prev</span> ";
			}

			for ($i = 1; $i <= $jmlhal; $i++)
				if ($i != $page) {
					echo "<a href='$_SERVER[PHP_SELF]?page=$i&mnu=detail&id=$id_order'>$i</a> ";
				} else {
					echo " <span class=current>$i</span> ";
				}

			if ($page < $jmlhal) {
				$next = $page + 1;
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$next&mnu=detail&id=$id_order'>Next »</a></span>";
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
			$id_barang = strip_tags($_POST["id_barang"]);
			$id_barang0 = strip_tags($_POST["id_barang0"]);
			$id_order = strip_tags($_POST["id_order"]);
			$harga = strip_tags($_POST["harga"]);
			$jumlah = strip_tags($_POST["jumlah"]);
			$subtotal = $harga * $jumlah;
			$catatan = strip_tags($_POST["catatan"]);

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbdetail` (
					`id_barang` ,
					`id_order` ,
					`harga` ,
					`jumlah` ,
					`subtotal` ,
					`catatan` 
					) VALUES (
					'$id_barang', 
					'$id_order',
					'$harga',
					'$jumlah',
					'$subtotal', 
					'$catatan'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nama_detail berhasil disimpan !');document.location.href='?mnu=detail&id=$id_order';</script>";
				} else {
					echo "<script>alert('Data $nama_detail gagal disimpan...');document.location.href='?mnu=detail&id=$id_order';</script>";
				}
			} else {
				$sql = "update `$tbdetail` set 
					`id_barang`='$id_barang',
					`id_order`='$id_order',
					`harga`='$harga',
					`jumlah`='$jumlah',
					`subtotal`='$subtotal' ,
					`catatan`='$catatan'
					 where `id_detail`='$id_detail0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nama_detail berhasil diubah !');document.location.href='?mnu=detail&id=$id_order';</script>";
				} else {
					echo "<script>alert('Data $nama_detail gagal diubah...');document.location.href='?mnu=detail&id=$id_order';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_detail = $_GET["kode"];
			echo $sql = "delete from `$tbdetail` where `id_detail`='$id_detail'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_detail berhasil dihapus !');document.location.href='?mnu=detail&id=$id_order';</script>";
			} else {
				echo "<script>alert('Data $id_detail gagal dihapus...');document.location.href='?mnu=detail&id=$id_order';</script>";
			}
		}
		?>