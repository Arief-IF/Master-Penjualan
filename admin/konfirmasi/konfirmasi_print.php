<style type="text/css">body {width: 100%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
include "../konmysqli.php";
echo"<link href='../ypathcss/$css' rel='stylesheet' type='text/css' />";
$YPATH="../ypathfile/";
$pk="";
$field="status";
$TB=$tbkonfirmasi;
$item="Konfirmasi";



  $sql="select * from `$TB` order by `$field` asc";
  if(isset($_GET["pk"])){
	$pk=$_GET["pk"];
		$sql="select * from `$TB` where `$field`='$pk' order by `$field` asc";
  }

  echo "<h3><center>Laporan Data $item $pk</h3>";
  ?>


 

<table width="98%" border="0">
  <tr>
					<th width="3%">No</td>
					<th width="7%">ID Konfirmasi</td>
					<th width="15%">Tanggal order</td>
					<th width="25%">List Order</td>
					<th width="7%">Nominal</td>
					<th width="7%">Struk</td>
  </tr>
<?php  
  $jum=getJum($conn,$sql);
  $no=0;
		if($jum > 0){
	$arr=getData($conn,$sql);
		foreach($arr as $d) {								
		$no++;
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
			
				$color="#dddddd";		
					if($no %2==0){$color="#eeeeee";}
echo"<tr bgcolor='$color'>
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
				</tr>";
				}
		}//if
		else{echo"<tr><td colspan='7'><blink>Maaf, Data $item belum tersedia...</blink></td></tr>";}
	
	echo"</table>";
	?>