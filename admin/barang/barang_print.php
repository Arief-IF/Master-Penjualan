<style type="text/css">body {width: 100%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
include "../konmysqli.php";
echo"<link href='../ypathcss/$css' rel='stylesheet' type='text/css' />";
$YPATH="../ypathfile/";
$pk="";
$field="status";
$TB=$tbbarang;
$item="Barang";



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
					<th width="7%">ID Barang</td>
					<th width="15%">Nama Barang</td>
					<th width="20%">Deskripsi</td>
					<th width="7%">Harga</td>
					<th width="7%">kategori</td>
					<th width="7%">gambar</td>
					<th width="5%">status</td>
					<th width="20%">Keterangan</td>
  </tr>
<?php  
  $jum=getJum($conn,$sql);
  $no=0;
		if($jum > 0){
	$arr=getData($conn,$sql);
		foreach($arr as $d) {								
		$no++;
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
				
			
				$color="#dddddd";		
					if($no %2==0){$color="#eeeeee";}
echo"<tr bgcolor='$color'>
				<td>$no</td>
				<td>$id_barang</td>
 				<td>$nama_barang</td>
				<td>$deskripsi</td>
				<td>$harga</td>
				<td>$kategori</td>
				<td><div align='center'>";
				     echo"<a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar\")'>
                     <img src='../ypathfile/$gambar' width='40' height='40' /></a>
					 
					 <a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar1\")'>
                     <img src='../ypathfile/$gambar1' width='40' height='40' /></a>
					 
					 <a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar2\")'>
                     <img src='../ypathfile/$gambar2' width='40' height='40' /></a>
					 
					 <a href='#' onclick='buka(\"barang/zoom.php?id=$id_barang&gb=gambar3\")'>
                     <img src='../ypathfile/$gambar3' width='40' height='40' /></a>
					 </div>";
				echo"</td>				
				<td>$status</td>			
				<td>$keterangan</td>
				</tr>";
				}
		}//if
		else{echo"<tr><td colspan='7'><blink>Maaf, Data $item belum tersedia...</blink></td></tr>";}
	
	echo"</table>";
	?>