<style type="text/css">body {width: 100%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
include "../konmysqli.php";
echo"<link href='../ypathcss/$css' rel='stylesheet' type='text/css' />";
$YPATH="../ypathfile/";

$pk="";
$field="status";
$TB=$tbpengujian;
$item="pengujian";



  $sql="select * from `$TB` order by `$field` asc";
  if(isset($_GET["pk"])){
	$pk=$_GET["pk"];
		$sql="select * from `$TB` where `$field`='$pk' order by `$field` asc";
  }

  echo "<h3><center>Laporan Data $item $pk</h3>";
  ?>


 

<table width="98%" border="0">
  <tr bgcolor="#cccccc">
    <th width="3%">No</td>
	 <th width="10%">Gambar</td>
    <th width="10%">Id_pengujian</td>
    <th width="20%">Nama_pengujian</td>
    <th width="15%">Kategori</td>
    <th width="35%">Rekapitulasi</td>
    <th width="5%">Bobot</td>
 	<th width="15%">Keterangan</td>
	
  </tr>
<?php  
  $jum=getJumM($conn,$sql);
  $no=0;
		if($jum > 0){
	$arr=getDataM($conn,$sql);
		foreach($arr as $d) {
		$no++;
				$id_pengujian=$d["id_pengujian"];
				$gambar=$d["gambar"];
				$nama_pengujian=strtoupper($d["nama_pengujian"]);
				$tanggal=$d["tanggal"];
				$jam=$d["jam"];
				$rekapitulasi=$d["rekapitulasi"];
				$bobot=$d["bobot"];
				$kategori=$d["kategori"];
				$status=$d["status"];
				$keterangan=$d["keterangan"];
				
			
				$color="#dddddd";		
					if($no %2==0){$color="#eeeeee";}
echo"<tr bgcolor='$color'>
				<td>$no</td>
				<td><div align='center'>";
echo"
<img src='$YPATH/$gambar' width='40' height='40' /></div>";
				echo"</td>
				<td>$id_pengujian</td>
				<td><b>$nama_pengujian</b><br>$tanggal $jam </td>
				<td><i>$kategori</i></td>
				<td><i>$rekapitulasi</i></td>
				<td>$bobot</td>
				<td>$keterangan</td>
				</tr>";
				}
		}//if
		else{echo"<tr><td colspan='7'><blink>Maaf, Data $item belum tersedia...</blink></td></tr>";}
	
	echo"</table>";
	?>