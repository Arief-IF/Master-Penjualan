<?php
$pro = "simpan";

$nama_customer = "";
$username = "";
$password = "";
$telepon = "";
$alamat = "";
$email = "";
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
		win = window.open('customer/customer_print.php?pk=' + pk, 'win', 'width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0');
	}
</script>
<script language="JavaScript">
	function buka(url) {
		window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');
	}
</script>

<?php
$sql = "select `id_customer` from `$tbcustomer` order by `id_customer` desc";
$jum = getJum($conn, $sql);
$kd = "CSR";
if ($jum > 0) {
	$d = getField($conn, $sql);
	$idmax = $d['id_customer'];
	$urut = substr($idmax, 3, 2) + 1; //01
	if ($urut < 10) {
		$idmax = "$kd" . "0" . $urut;
	} else {
		$idmax = "$kd" . $urut;
	}
} else {
	$idmax = "$kd" . "01";
}
$id_customer = $idmax;
?>
<?php
if (isset($_GET["pro"]) && $_GET["pro"] == "ubah") {
	$id_customer = $_GET["kode"];
	$sql = "select * from `$tbcustomer` where `id_customer`='$id_customer'";
	$d = getField($conn, $sql);
	$id_customer = $d["id_customer"];
	$id_customer0 = $d["id_customer"];
	$nama_customer = $d["nama_customer"];
	$username = $d["username"];
	$password = $d["password"];
	$telepon = $d["telepon"];
	$alamat = $d["alamat"];
	$email = $d["email"];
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
	<h3>Input Data customer</h3>
	<div>

		<form action="" method="post" enctype="multipart/form-data">
			<table class="table">
				<tr>
					<th width="70"><label for="id_customer">ID customer</label>
					<th width="9">:
					<th colspan="2"><b><?php echo $id_customer; ?></b>
				</tr>
				<tr>
					<td><label for="nama_customer">Nama customer</label>
					<td>:
					<td width="683"><input required name="nama_customer" class="form-control" type="text" id="nama_customer" value="<?php echo $nama_customer; ?>" size="25" />
					</td>
				</tr>
				<tr>
					<td height="24"><label for="email">Email</label>
					<td>:
					<td><input required name="email" class="form-control" type="email" id="email" value="<?php echo $email; ?>" size="25" />
					</td>
				</tr>
				<tr>
					<td height="24"><label for="telepon">Telepon</label>
					<td>:
					<td><input required name="telepon" class="form-control" type="number" id="telepon" value="<?php echo $telepon; ?>" size="25" />
					</td>
				</tr>
				
				<tr>
					<td height="24"><label for="alamat">Alamat</label>
					<td>:
					<td>
						<textarea name="alamat" class="form-control" cols="55" rows="2"><?php echo $alamat; ?></textarea>
					</td>
				</tr>
				
				<tr>
					<td height="24"><label for="username">Username</label>
					<td>:
					<td><input required name="username" class="form-control" type="text" id="username" value="<?php echo $username; ?>" size="25" /></td>
				</tr>

				<tr>
					<td height="24"><label for="password">Password</label>
					<td>:
					<td><input required name="password" class="form-control" type="password" id="password" value="<?php echo $password; ?>" size="25" /></td>
				</tr>

				<tr>
					<td><label for="status">Status</label>
					<td>:
					<td colspan="2">
						<input type="radio" name="status" id="status" checked="checked" value="Aktif" <?php if ($status == "Aktif") {
																											echo "checked";
																										} ?> />Aktif
						<input type="radio" name="status" id="status" value="Tidak Aktif" <?php if ($status == "Tidak Aktif") {
																								echo "checked";
																							} ?> />Tidak Aktif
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
						<input name="id_customer" type="hidden" id="id_customer" value="<?php echo $id_customer; ?>" />
						<input name="id_customer0" type="hidden" id="id_customer0" value="<?php echo $id_customer0; ?>" />
						<a href="?mnu=customer"><input class="btn btn-primary" name="Batal" type="button" id="Batal" value="Batal" /></a>
					</td>
				</tr>
			</table>
		</form>
	</div>

	<?php
	$sqlc = "select distinct(`status`) from `$tbcustomer` order by `status` asc";
	$jumc = getJum($conn, $sqlc);
	if ($jumc < 1) {
		echo "<h1>Maaf data customer belum tersedia</h1>";
	}
	$arrc = getData($conn, $sqlc);
	foreach ($arrc as $dc) {
		$status = $dc["status"];
	?>
		<h3>Data customer <?php echo $status ?>:</h3>
		<div>
			Cetak | <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT('<?php echo $status; ?>')"> |
			<table class="table table-bordered">
				<tr bgcolor="#cccccc">
					<th width="3%">No</td>
					<th width="7%">ID Customer</td>
					<th width="15%">Nama customer</td>
					<th width="7%">Telepon</td>
					<th width="20%">Alamat</td>
					<th width="5%">Status</td>
					<th width="20%">Keterangan</td>
					<th width="5%">Menu</td>
				</tr>
				<?php
				$sql = "select * from `$tbcustomer` where  `status`='$status' order by `id_customer` desc";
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
						$id_customer = $d["id_customer"];
						$nama_customer = ucwords($d["nama_customer"]);
						$username = $d["username"];
						$password = $d["password"];
						$telepon = $d["telepon"];
						$alamat = $d["alamat"];
						$email = $d["email"];
						$status = $d["status"];
						$keterangan = $d["keterangan"];
						$color = "#dddddd";
						if ($no % 2 == 0) {
							$color = "#eeeeee";
						}
						echo "<tr bgcolor='$color'>
				<td>$no</td>
				<td>$id_customer</td>
				<td><a href='mailto:$email'>$nama_customer</a></td>
				<td>$telepon</td>
				<td>$alamat</td>
				<td>$status</td>
				<td>$keterangan</td>
				<td><div align='center'>
<a href='?mnu=customer&pro=ubah&kode=$id_customer'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=customer&pro=hapus&kode=$id_customer'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus \"$nama_customer\" pada data customer ?..\")'></a></div></td>
				</tr>";
						$no++;
					} //for dalam
				} //if
				else {
					echo "<tr><td colspan='6'><blink>Maaf, Data customer belum tersedia...</blink></td></tr>";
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
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$prev&mnu=customer'>« Prev</a></span> ";
			} else {
				echo "<span class=disabled>« Prev</span> ";
			}

			for ($i = 1; $i <= $jmlhal; $i++)
				if ($i != $page) {
					echo "<a href='$_SERVER[PHP_SELF]?page=$i&mnu=customer'>$i</a> ";
				} else {
					echo " <span class=current>$i</span> ";
				}

			if ($page < $jmlhal) {
				$next = $page + 1;
				echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$next&mnu=customer'>Next »</a></span>";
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
			$id_customer = strip_tags($_POST["id_customer"]);
			$id_customer0 = strip_tags($_POST["id_customer0"]);
			$username = strip_tags($_POST["username"]);
			$nama_customer = strip_tags($_POST["nama_customer"]);
			$password = strip_tags($_POST["password"]);
			$telepon = strip_tags($_POST["telepon"]);
			$alamat = strip_tags($_POST["alamat"]);
			$email = strip_tags($_POST["email"]);
			$status = strip_tags($_POST["status"]);
			$keterangan = strip_tags($_POST["keterangan"]);

			if ($pro == "simpan") {
				$sql = " INSERT INTO `$tbcustomer` (
					`id_customer` ,
					`nama_customer` ,
					`username` ,
					`password` ,
					`telepon` ,
					`alamat` ,
					`email` ,
					`status` ,
					`keterangan`
					) VALUES (
					'$id_customer', 
					'$nama_customer',
					'$username',
					'$password', 
					'$telepon',
					'$alamat', 
					'$email',
					'$status',
					'$keterangan'
					)";

				$simpan = process($conn, $sql);
				if ($simpan) {
					echo "<script>alert('Data $nama_customer berhasil disimpan !');document.location.href='?mnu=customer';</script>";
				} else {
					echo "<script>alert('Data $nama_customer gagal disimpan...');document.location.href='?mnu=customer';</script>";
				}
			} else {
				$sql = "update `$tbcustomer` set 
					`nama_customer`='$nama_customer',
					`username`='$username',
					`password`='$password',
					`telepon`='$telepon' ,
					`alamat`='$alamat',
					`email`='$email',
					`status`='$status',
					`keterangan`='$keterangan'
					 where `id_customer`='$id_customer0'";
					 
				$ubah = process($conn, $sql);
				if ($ubah) {
					echo "<script>alert('Data $nama_customer berhasil diubah !');document.location.href='?mnu=customer';</script>";
				} else {
					echo "<script>alert('Data $nama_customer gagal diubah...');document.location.href='?mnu=customer';</script>";
				}
			} //else simpan
		}
		?>

		<?php
		if (isset($_GET["pro"]) && $_GET["pro"] == "hapus") {
			$id_customer = $_GET["kode"];
			$sql = "delete from `$tbcustomer` where `id_customer`='$id_customer'";
			$hapus = process($conn, $sql);
			if ($hapus) {
				echo "<script>alert('Data $id_customer berhasil dihapus !');document.location.href='?mnu=customer';</script>";
			} else {
				echo "<script>alert('Data $id_customer gagal dihapus...');document.location.href='?mnu=customer';</script>";
			}
		}
		?>