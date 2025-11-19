<?php
$pro = "simpan";

$nama_barang = "";
$deskripsi = "";
$gambar = "";
$gambar1 = "";
$gambar2 = "";
$gambar3 = "";
$harga = "";
$kategori = "";
$status = "Aktif";
$keterangan = "";
?>

<link type="text/css" href="<?php echo "$PATH/base/"; ?>ui.all.css" rel="stylesheet" />
<script type="text/javascript" src="<?php echo "$PATH/"; ?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/"; ?>ui/i18n/ui.datepicker-id.js"></script>

<script type="text/javascript">
	function PRINT(pk) {
		win = window.open('barang/barang_print.php?pk=' + pk, 'win', 'width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0');
	}
</script>
<script language="JavaScript">
	function buka(url) {
		window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');
	}
</script>
<?php
$sql = "select `id_barang` from `$tbbarang` order by `id_barang` desc";
$jum = getJum($conn, $sql);
$kd = "BRG";
if ($jum > 0) {
	$d = getField($conn, $sql);
	$idmax = $d['id_barang'];
	$urut = substr($idmax, 3, 2) + 1; //01
	if ($urut < 10) {
		$idmax = "$kd" . "0" . $urut;
	} else {
		$idmax = "$kd" . $urut;
	}
} else {
	$idmax = "$kd" . "01";
}
$id_barang = $idmax;
?>

<?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_barang = $_GET["kode"];
	$sql = "select * from `$tbbarang` where `id_barang`='$id_barang'";
	$d = getField($conn, $sql);
	$id_barang = $d["id_barang"];
	$id_barang0 = $d["id_barang"];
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
	<h3>Input Data barang</h3>
	<div>

		<form action="" method="post" enctype="multipart/form-data">
			<table class="table">
				<tr>
					<th width="70"><label for="id_barang">ID barang</label>
					<th width="9">:
					<th colspan="2"><b><?php echo $id_barang; ?></b>
				</tr>
				<tr>
					<td><label for="nama_barang">Nama barang</label>
					<td>:
					<td width="683"><input required name="nama_barang" class="form-control" type="text" id="nama_barang" value="<?php echo $nama_barang; ?>" size="25" />
					</td>
				</tr>
				
				<tr>
					<td height="24"><label for="deskripsi">Deskripsi</label>
					<td>:
					<td><input required name="deskripsi" class="form-control" type="deskripsi" id="deskripsi" value="<?php echo $deskripsi; ?>" size="25" /></td>
				</tr>

				<tr>
					<td height="24"><label for="gambar">Gambar</label>
					<td>:
					<td><input  name="gambar" class="form-control" type="file" id="gambar" value="<?php echo $gambar; ?>" size="25" /></td>
				</tr>
				<tr>
					<td height="24"><label>Gambar 1</label>
					<td>:
					<td><input  name="gambar1" class="form-control" type="file" id="gambar1" value="<?php echo $gambar1; ?>" size="25" /></td>
				</tr>
				<tr>
					<td height="24"><label>Gambar 2</label>
					<td>:
					<td><input  name="gambar2" class="form-control" type="file" id="gambar2" value="<?php echo $gambar2; ?>" size="25" /></td>
				</tr>
				<tr>
					<td height="24"><label>Gambar 3</label>
					<td>:
					<td><input  name="gambar3" class="form-control" type="file" id="gambar3" value="<?php echo $gambar3; ?>" size="25" /></td>
				</tr>

				<tr>
					<td height="24"><label for="harga">Harga</label>
					<td>:
					<td><input required name="harga" class="form-control" type="number" id="harga" value="<?php echo $harga; ?>" size="25" />
					</td>
				</tr>

				<tr>
					<td height="24"><label for="kategori">Kategori</label>
					<td>:
					<td><input required name="kategori" class="form-control" type="kategori" id="kategori" value="<?php echo $kategori; ?>" size="25" />
					</td>
				</tr>

				<tr>
					<td><label for="status">Status</label>
					<td>:
					<td colspan="2">
						<input type="radio" name="status" id="status" checked="checked" value="Tersedia" <?php if ($status == "Tersedia") {
																											echo "checked";
																										} ?> />Tersedia
						<input type="radio" name="status" id="status" value="Tidak Tersedia" <?php if ($status == "Tidak Tersedia") {
																								echo "checked";
																							} ?> />Tidak Tersedia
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
						<input name="gambar0" type="hidden" id="gambar0" value="<?php echo $gambar0; ?>" />
						<input name="gambar10" type="hidden" id="gambar10" value="<?php echo $gambar10; ?>" />
						<input name="gambar20" type="hidden" id="gambar20" value="<?php echo $gambar20; ?>" />
						<input name="gambar30" type="hidden" id="gambar30" value="<?php echo $gambar30; ?>" />
						<input name="id_barang" type="hidden" id="id_barang" value="<?php echo $id_barang; ?>" />
						<input name="id_barang0" type="hidden" id="id_barang0" value="<?php echo $id_barang0; ?>" />
						<a href="?mnu=barang"><input class="btn btn-primary" name="Batal" type="button" id="Batal" value="Batal" /></a>
					</td>
				</tr>
			</table>
		</form>
	</div>

	<?php
	$sqlc = "select distinct(`status`) from `$tbbarang` order by `status` asc";
	$jumc = getJum($conn, $sqlc);
	if ($jumc < 1) {
		echo "<h1>Maaf data barang belum tersedia</h1>";
	}
	$arrc = getData($conn, $sqlc);
	foreach ($arrc as $dc) {
		$status = $dc["status"];
	?>
		<h3>Data barang <?php echo $status ?>:</h3>
		<div>
			Cetak | <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT('<?php echo $status; ?>')"> |
			<table class="table table-bordered">
				<tr bgcolor="#cccccc">
					<th width="3%">No</td>
					<th width="7%">ID Barang</td>
					<th width="15%">Nama Barang</td>
					<th width="20%">Deskripsi</td>
					<th width="7%">Harga</td>
					<th width="7%">kategori</td>
					<th width="7%">gambar</td>
					<th width="5%">status</td>
					<th width="20%">Keterangan</td>
					<th width="5%">Menu</td>
				</tr>
				<?php
				$sql = "select * from `$tbbarang` where  `status`='$status' order by `id_barang` asc";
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
						$id_barang = $d["id_barang"];
						$nama_barang = ucwords($d["nama_barang"]);
						$deskripsi = $d["deskripsi"];
						$gambar = $d["gambar"];
						$gambar1 = $d["gambar1"];
						$gambar2 = $d["gambar2"];
						$gambar3 = $d["gambar3"];
						$harga = $d["harga"];
						$kategori = $d["kategori"];
						$status = $d["status"];
						$keterangan = $d["keterangan"];
						$color = "#dddddd";
						if ($no % 2 == 0) {
							$color = "#eeeeee";
						}
						echo "<tr bgcolor='$color'>
				<td>$no</td>
				<td>$id_barang</td>
 				<td>$nama_barang</td>
				<td>$deskripsi</td>
				<td>$harga</td>
				<td>$kategori</td>
				<td><div align='center'>";
				     echo"<a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar\")'>
                     <img src='$YPATH/$gambar' width='40' height='40' /></a>
					 
					 <a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar1\")'>
                     <img src='$YPATH/$gambar1' width='40' height='40' /></a>
					 
					 <a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar2\")'>
                     <img src='$YPATH/$gambar2' width='40' height='40' /></a>
					 
					 <a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar3\")'>
                     <img src='$YPATH/$gambar3' width='40' height='40' /></a>
					 </div>";
				echo"</td>				
				<td>$status</td>			
				<td>$keterangan</td>
				<td><div align='center'>
<a href='?mnu=barang&pro=ubah&kode=$id_barang'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=barang&pro=hapus&kode=$id_barang'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus \"$nama_barang\" pada data barang ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data barang belum tersedia...</blink></td></tr>";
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
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$prev&mnu=barang'>« Prev</a></span> ";
			} else {
				echo "<span class=disabled>« Prev</span> ";
			}

			for ($i = 1; $i <= $jmlhal; $i++)
				if ($i != $page) {
					echo "<a href='$_SERVER[PHP_SELF]?page=$i&mnu=barang'>$i</a> ";
				} else {
					echo " <span class=current>$i</span> ";
				}

			if ($page < $jmlhal) {
				$next = $page + 1;
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$next&mnu=barang'>Next »</a></span>";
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
			$nama_barang = strip_tags($_POST["nama_barang"]);
			$deskripsi = strip_tags($_POST["deskripsi"]);
			$harga = strip_tags($_POST["harga"]);
			$kategori = strip_tags($_POST["kategori"]);
			$status = strip_tags($_POST["status"]);
			$keterangan = strip_tags($_POST["keterangan"]);
			
			$gambar0 = strip_tags($_POST["gambar0"]);
			if ($_FILES["gambar"] != "") {
			move_uploaded_file($_FILES["gambar"]["tmp_name"], "$YPATH/" . $_FILES["gambar"]["name"]);
			$gambar = $_FILES["gambar"]["name"];
			} else {
			$gambar = $gambar0;
			}
			if (strlen($gambar) < 1) {
			$gambar = $gambar0;
			}
			
			$gambar10 = strip_tags($_POST["gambar10"]);
			if ($_FILES["gambar1"] != "") {
			move_uploaded_file($_FILES["gambar1"]["tmp_name"], "$YPATH/" . $_FILES["gambar1"]["name"]);
			$gambar1 = $_FILES["gambar1"]["name"];
			} else {
			$gambar1 = $gambar10;
			}
			if (strlen($gambar1) < 1) {
			$gambar1 = $gambar10;
			}
			
			$gambar20 = strip_tags($_POST["gambar20"]);
			if ($_FILES["gambar2"] != "") {
			move_uploaded_file($_FILES["gambar2"]["tmp_name"], "$YPATH/" . $_FILES["gambar2"]["name"]);
			$gambar2 = $_FILES["gambar2"]["name"];
			} else {
			$gambar2 = $gambar20;
			}
			if (strlen($gambar2) < 1) {
			$gambar2 = $gambar20;
			}
			
			$gambar30 = strip_tags($_POST["gambar30"]);
			if ($_FILES["gambar3"] != "") {
			move_uploaded_file($_FILES["gambar3"]["tmp_name"], "$YPATH/" . $_FILES["gambar3"]["name"]);
			$gambar3 = $_FILES["gambar3"]["name"];
			} else {
			$gambar3 = $gambar30;
			}
			if (strlen($gambar3) < 1) {
			$gambar3 = $gambar30;
			}

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbbarang` (
					`id_barang` ,
					`nama_barang` ,
					`deskripsi` ,
					`gambar` ,
					`gambar1` ,
					`gambar2` ,
					`gambar3` ,
					`harga` ,
					`kategori` ,
					`status` ,
					`keterangan`
					) VALUES (
					'$id_barang', 
					'$nama_barang',
					'$deskripsi',
					'$gambar',
					'$gambar1',
					'$gambar2',
					'$gambar3',
					'$harga',
					'$kategori',
					'$status',
					'$keterangan'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nama_barang berhasil disimpan !');document.location.href='?mnu=barang';</script>";
				} else {
					echo "<script>alert('Data $nama_barang gagal disimpan...');document.location.href='?mnu=barang';</script>";
				}
			} else {
				$sql = "update `$tbbarang` set 
					`nama_barang`='$nama_barang',
					`deskripsi`='$deskripsi',
					`gambar`='$gambar',
					`gambar1`='$gambar1',
					`gambar2`='$gambar2',
					`gambar3`='$gambar3',
					`harga`='$harga',
					`kategori`='$kategori',
					`status`='$status',
					`keterangan`='$keterangan'
					 where `id_barang`='$id_barang0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nama_barang berhasil diubah !');document.location.href='?mnu=barang';</script>";
				} else {
					echo "<script>alert('Data $nama_barang gagal diubah...');document.location.href='?mnu=barang';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_barang = $_GET["kode"];
			$sql = "delete from `$tbbarang` where `id_barang`='$id_barang'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_barang berhasil dihapus !');document.location.href='?mnu=barang';</script>";
			} else {
				echo "<script>alert('Data $id_barang gagal dihapus...');document.location.href='?mnu=barang';</script>";
			}
		}
		?>