<?php
require_once "koneksivar.php";

$conn = new mysqli($DBServer, $DBUser, $DBPass, $DBName);
if ($conn->connect_error) {
	trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
?>

<?php function RP($rupiah)
{
	return number_format($rupiah, "2", ",", ".");
} ?>

<?php
function WKT($sekarang)
{
	if ($sekarang == "0000-00-00") {
		$sekarang = date("Y-m-d");
	}

	$tanggal = substr($sekarang, 8, 2) + 0;
	$bulan = substr($sekarang, 5, 2);
	$tahun = substr($sekarang, 0, 4);

	$judul_bln = array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
	$wk = $tanggal . " " . $judul_bln[(int)$bulan] . " " . $tahun;
	return $wk;
}
?>
<?php
function WKTP($sekarang)
{
	$tanggal = substr($sekarang, 8, 2) + 0;
	$bulan = substr($sekarang, 5, 2);
	$tahun = substr($sekarang, 2, 2);

	$judul_bln = array(1 => "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des");
	$wk = $tanggal . " " . $judul_bln[(int)$bulan] . "'" . $tahun;
	return $wk;
}

function terbilang($i){
  $huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
  
  if ($i < 12) return " " . $huruf[$i];
  elseif ($i < 20) return terbilang($i - 10) . " Belas";
  elseif ($i < 100) return terbilang($i / 10) . " Puluh" . terbilang($i % 10);
  elseif ($i < 200) return " Seratus" . terbilang($i - 100);
  elseif ($i < 1000) return terbilang($i / 100) . " Ratus" . terbilang($i % 100);
  elseif ($i < 2000) return " Seribu" . terbilang($i - 1000);
  elseif ($i < 1000000) return terbilang($i / 1000) . " Ribu" . terbilang($i % 1000);
  elseif ($i < 1000000000) return terbilang($i / 1000000) . " Juta" . terbilang($i % 1000000);    
}

function terbilang2($i){
	$huruf = array("", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas");
	
	if ($i < 12) return " " . $huruf[$i];
	elseif ($i < 20) return terbilang($i - 10) . " Belas";
	elseif ($i < 100) return terbilang($i / 10) . " Puluh" . terbilang($i % 10);
	elseif ($i < 200) return " Seratus" . terbilang($i - 100);
	elseif ($i < 1000) return terbilang($i / 100) . " Ratus" . terbilang($i % 100);
	elseif ($i < 2000) return " Seribu" . terbilang($i - 1000);
	elseif ($i < 1000000) return terbilang($i / 1000) . " Ribu" . terbilang($i % 1000);
	elseif ($i < 1000000000) return terbilang($i / 1000000) . " Juta" . terbilang($i % 1000000);    
  }
?>

<?php
function process($conn, $sql)
{
	$s = false;
	$conn->autocommit(FALSE);
	try {
		$rs = $conn->query($sql);
		if ($rs) {
			$conn->commit();
			$last_inserted_id = $conn->insert_id;
			$affected_rows = $conn->affected_rows;
			$s = true;
		}
	} catch (Exception $e) {
		echo 'fail: ' . $e->getMessage();
		$conn->rollback();
	}
	$conn->autocommit(TRUE);
	return $s;
}

function getJum($conn, $sql)
{
	$rs = $conn->query($sql);
	$jum = $rs->num_rows;
	$rs->free();
	return $jum;
}

function getField($conn, $sql)
{
	$rs = $conn->query($sql);
	$rs->data_seek(0);
	$d = $rs->fetch_assoc();
	$rs->free();
	return $d;
}

function getData($conn, $sql)
{
	$rs = $conn->query($sql);
	$rs->data_seek(0);
	$arr = $rs->fetch_all(MYSQLI_ASSOC);
	//foreach($arr as $row) {
	//  echo $row['nama_kelas'] . '*<br>';
	//}

	$rs->free();
	return $arr;
}

function getCustomer($conn, $kode)
{
	$field = "nama_customer";
	$sql = "SELECT `$field` FROM `tb_customer` where `id_customer`='$kode'";
	$rs = $conn->query($sql);
	$rs->data_seek(0);
	$row = $rs->fetch_assoc();
	$rs->free();
	return $row[$field];
}

function getBarang($conn, $kode)
{
	$field = "nama_barang";
	$sql = "SELECT `$field` FROM `tb_barang` where `id_barang`='$kode'";
	$rs = $conn->query($sql);
	$rs->data_seek(0);
	$row = $rs->fetch_assoc();
	$rs->free();
	return $row[$field];
}

function getOrder($conn, $kode)
{
	$field = "id_customer";
	$sql = "SELECT `$field` FROM `tb_order` where `id_order`='$kode'";
	$rs = $conn->query($sql);
	$rs->data_seek(0);
	$row = $rs->fetch_assoc();
	$rs->free();
	return $row[$field];
}

function getDetail($conn,$kode){
	$sql="select * from `tb_detail` where id_order='$kode'";
	 $jum=getJum($conn,$sql);
	 $gab="";
			if($jum > 0){
				 $gab="<ol>";
				$no=1;
				$arr=getData($conn,$sql);
				foreach($arr as $d) {							
					$id_barang=$d["id_barang"];
					$jumlah=$d["jumlah"];
					$subtotal=RP($d["subtotal"]);
					$catatan=$d["catatan"];
					$tot+=$d["subtotal"];
					
					$sqlf="select * from `tb_barang` where `id_barang`='$id_barang'";
					$df=getField($conn,$sqlf);
					$nama_barang=$df["nama_barang"];
					$harga=$df["harga"];
						
					$gab.="<li>$nama_barang ($id_barang)
					<br><i>Catatan: $catatan</i>
					<br>$harga : $jumlah Item = $subtotal</li>";
				}//foreach
				$gab.="</ol>";
			}//jum
			else{
				$gab="Belum Ada Transaksi";
			}
			$ar[0]=$gab;
			$ar[1]=$tot;
			return $ar;
	}//function
		
	function getTotal($conn,$kode){
	$sql="select sum(`subtotal`) as `total` from `tb_detail` where id_order='$kode'";
	$total=0;
	$ada=getJum($conn,$sql);
	if($ada>0){
		$d=getField($conn,$sql);
		$total=$d["total"];
	}
	return $total;
	}//function

?>

