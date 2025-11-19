<?php

$TB=$tbpengujian;

$sql="truncate `$TB`";
$up=process($conn,$sql);

$JD=400;
for($i=0;$i<$JD;$i++){

  $sql="select `id_pengujian` from `$TB` order by `id_pengujian` desc";
  $q=mysqli_query($conn, $sql);
  $jum=mysqli_num_rows($q);
  $th=date("y");
  $bl=date("m")+0;if($bl<10){$bl="0".$bl;}

  $kd="PGJ".$th.$bl;//KEG1610001
  if($jum > 0){
   $d=mysqli_fetch_array($q);
   $idmax=$d["id_pengujian"];

   $bul=substr($idmax,5,2);
   $tah=substr($idmax,3,2);
    if($bul==$bl && $tah==$th){
     $urut=substr($idmax,7,3)+1;
     if($urut<10){$idmax="$kd"."00".$urut;}
     else if($urut<100){$idmax="$kd"."0".$urut;}
     else{$idmax="$kd".$urut;}
    }//==
    else{
     $idmax="$kd"."001";
     }   
   }//jum>0
  else{$idmax="$kd"."001";}
  $id_pengujian=$idmax;

	$tgl=rand(1,31);
	$bln=rand(1,12);
	$thn=rand(2000,2019);
		$tanggal="$thn-$bln-$tgl";
		$nama_pengujian="R-".date("YmdHis");
		$id_admin=$_SESSION["cid"];
		$jam=date("H:i:s");

		$rekapitulasi="";
		$bobot=rand(100,1000);
		$kategori=rand(1,3);
		$gambar="avatar.jpg";
		$keterangan="-";
		$status=0;

	$sql=" INSERT INTO `$tbpengujian` (
`id_pengujian` ,
`nama_pengujian` ,
`id_admin` ,
`tanggal` ,
`jam` ,
`rekapitulasi` ,
`bobot` ,
`kategori` ,
`keterangan`,
 `gambar`, 
`status` 
) VALUES (
'$id_pengujian', 
'$nama_pengujian',
'$id_admin',
'$tanggal',
'$jam', 
'$rekapitulasi',
'$bobot',
'$kategori' ,
'$keterangan',
'$gambar',
'$status'
)";

$simpan=process($conn,$sql);

}
echo "<script>alert('Generate $JD Data Berhasil !');document.location.href='?mnu=home';</script>";
?>