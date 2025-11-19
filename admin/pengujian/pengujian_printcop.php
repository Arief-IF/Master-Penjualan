<style type="text/css">body {width: 100%;} </style> 
<body OnLoad="window.print()" OnFocus="window.close()"> 
<?php
include "../konmysqli.php";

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

  ?>

<table width="100%" border="0">
    <tr>
      <td width="3%" height="135" rowspan="4"></td>
      <td width="13%" rowspan="4" valign="top"><img src="../ypathfile/avatar.jpg" width="142" height="150" /></td>
      <td colspan="4" align="center" valign="top"><h2>YAYASAN LEMBAGA PEDULI PENDIDIKA MASYARAKAT ARAY</h2></td>
      <td width="2%" rowspan="4"></td>
    </tr>
    <tr>
      <td colspan="4" align="center" valign="top"><span class="fadeOut">Jl.Raya Lenteng Agung Timur No.6</td>
    </tr>
    <tr>
      <td colspan="4" align="center" valign="top">Kelurahan Serangseng Sawah, Kecamatan Jagakarsa, Jakarata Selatan 12640</td>
    </tr>
    <tr>
      <td height="24" colspan="4" align="center" valign="top"><img src="../ypathicon/icon012.jpg" width="19" height="21" />021-22712148/0852-7995-9498/0812-9474-9521</td>
    </tr>
    <tr>
      <td colspan="7"><hr></td>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <td width="41%"></td>
      <td width="14%"></td>
      <td width="26%" align="right">Jakarta, Agustus 2020</td>
      <td></td>
    </tr>
    <tr>
      <td></td>
      <td>No</td>
      <td>:</td>
      <td>03/SE-LP2MA/VIII/2020</td>
      <td></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>Perihal</td>
      <td>:</td>
      <td>Nota Pengeluaran </td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>Kepada</td>
      <td>:</td>
      <td>Seluruh staff Adm &amp; Siswa/i LP2M Aray</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td width="1%">&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td height="121">&nbsp;</td>
      <td colspan="5" align="center" valign="top">
 

<table bgcolor="#666666" width="98%" border="1">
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
	  </td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td colspan="5">&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td colspan="4">&nbsp;</td>
      <td align="center" valign="top"><p>TTD</p>
      <p>&nbsp;</p>
      <p>____________________</p></td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td colspan="5">&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>