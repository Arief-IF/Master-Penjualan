<style type="text/css">body {width: 100%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
include "../konmysqli.php";
echo"<link href='../ypathcss/$css' rel='stylesheet' type='text/css' />";
$YPATH="../ypathfile/";
$pk="";
$field="status";
$TB=$tborder;
$item="Order";



  $sql="select * from `$TB` order by `$field` asc";
  if(isset($_GET["pk"])){
	$pk=$_GET["pk"];
		$sql="select * from `$TB` where `$field`='$pk' order by `$field` asc";
  }

  echo "<h3><center>Laporan Data $item $pk</h3>";
  ?>


 

<table width="98%" border="0">
  <tr>
  <th width="3%"><center>No</th>
  <th width="85%">Data Order</th>
  </tr>
<?php  
  $jum=getJum($conn,$sql);
  $no=0;
		if($jum > 0){
	$arr=getData($conn,$sql);
		foreach($arr as $d) {								
		$no++;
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
			
				$color="#dddddd";		
					if($no %2==0){$color="#eeeeee";}
echo"<tr bgcolor='$color'>
				<td>$no</td>
				<td><b>$nama | $tanggal_order - $jam_order WIB</b>
				<br>$gab
				<br><i>Catatan : $keterangan</i></td>
				</tr>";
				}
		}//if
		else{echo"<tr><td colspan='7'><blink>Maaf, Data $item belum tersedia...</blink></td></tr>";}
	
	echo"</table>";
	?>