<?php
include"../konmysqli.php";
$gb=$_GET["gb"];
echo"<link href='../$PATH/$css' rel='stylesheet' type='text/css' />";
$sql="SELECT `$gb` FROM `$tbbarang` WHERE `id_barang`='".$_GET["id"]."'";
if(getJum($conn,$sql)>0){
	$d = getField($conn,$sql);
	$gambar=$d["$gb"];
}
else{$gambar="avatar.jpg";	}
echo "<p align=center><img src='../$YPATH/$gambar' border='0' width='100%' height='100%'></p>";
/*+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++*/

?>
