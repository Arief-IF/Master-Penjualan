<?php

$tanggal=WKT(date("Y-m-d"));
$jam=date("H:i:s");
$pro="simpan";
$gambar0="avatar.jpg";
$gambar="avatar.jpg";
$status="Aktif";


?>
<link type="text/css" href="<?php echo "$PATH/base/";?>ui.all.css" rel="stylesheet" />   
<script type="text/javascript" src="<?php echo "$PATH/";?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/";?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/";?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/";?>ui/i18n/ui.datepicker-id.js"></script>
<script type="text/javascript" src="jscripts/tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
   tinyMCE.init({
		mode : "textareas",
		theme : "advanced",
   }); 
</script>
  <script type="text/javascript"> 
      $(document).ready(function(){
        $("#tanggal").datepicker({
					dateFormat  : "dd MM yy",        
          changeMonth : true,
          changeYear  : true					
        });
      });
    </script>    

<script type="text/javascript"> 
function PRINT(pk){ 
win=window.open('pengujian/pengujian_printcop.php?pk='+pk,'win','width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0'); } 

</script>
<script language="JavaScript">
function buka(url) {window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');}
</script>

<?php
  $sql="select `id_pengujian` from `$tbpengujian` order by `id_pengujian` desc";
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
?>


<?php
if($_GET["pro"]=="ubah"){
	$id_pengujian=$_GET["kode"];
	$sql="select * from `$tbpengujian` where `id_pengujian`='$id_pengujian'";
	$d=getField($conn,$sql);
				$id_pengujian=$d["id_pengujian"];
				$id_pengujian0=$d["id_pengujian"];
				$nama_pengujian=$d["nama_pengujian"];
				$tanggal=WKT($d["tanggal"]);
				$jam=$d["jam"];
				$rekapitulasi=$d["rekapitulasi"];
				$id_admin=$d["id_admin"];
				$bobot=$d["bobot"];
				$kategori=$d["kategori"];
				$keterangan=$d["keterangan"];
				$gambar=$d["gambar"];
				$gambar0=$d["gambar"];
				$status=$d["status"];
				$pro="ubah";		
}
?>
 <link rel="stylesheet" href="jsacordeon/jquery-ui.css">
  <link rel="stylesheet" href="resources/demos/style.css">
<script src="jsacordeon/jquery-1.12.4.js"></script>
  <script src="jsacordeon/jquery-ui.js"></script>
  <script>
  $( function() {
    $( "#accordion" ).accordion({
      collapsible: true
    });
  } );
  </script>
	
	
    <div id="accordion">
  <h3>Input Data Pengujian</h3>
  <div>
			
<form action="" method="post" enctype="multipart/form-data">
<table width="51%" >
<tr>
<th width="30%"><label for="id_pengujian">Id_Pengujian</label>
<th width="1%">:
<th colspan="2"><b><?php echo $id_pengujian;?></b></tr>
<tr>
<td><label for="nama_pengujian">nama_pengujian</label>
<td>:<td colspan="2"><input required style="width: 250px;"  class="form-control" name="nama_pengujian" type="text" id="nama_pengujian" value="<?php echo $nama_pengujian;?>" size="25" />
</td>
</tr>

<tr>
<td height="24"><label for="kategori">kategori</label>
<td>:<td  colspan="2">
<select  class="form-control" name="kategori">
	<option value="Lokal" <?php if($kategori=="Lokal"){echo"selected";}?>>Lokal</option>
	<option value="Nasional" <?php if($kategori=="Nasional"){echo"selected";}?>>Nasional</option>
	<option value="Internasional" <?php if($kategori=="Internasional"){echo"selected";}?>>Internasional</option>
	
</select>
</td>
</tr>

<tr>
<td height="24"><label for="id_admin">Pilih admin</label>
<td>:<td>
<select class="form-control" name="id_admin">

<?php  
  $sql="select * from `$tbadmin`";
	$arr=getData($conn,$sql);
		foreach($arr as $d) {						
				$id_admin0=$d["id_admin"];
				$nama_admin=strtoupper($d["nama_admin"]);
	echo "<option value='$id_admin0'"; if($id_admin0==$id_admin){echo"selected";} echo">$nama_admin ($id_admin0)</option>";
				}
				?>

	
</select>
</td>
</tr>
<tr>
<td height="24"><label for="rekapitulasi">rekapitulasi</label>
<td>:<td  colspan="2"><input name="rekapitulasi" type="text" required="required" class="form-control" id="rekapitulasi" value="<?php echo $rekapitulasi;?>" size="25" />
</td>
</tr>

<tr>
<td height="24"><label for="bobot">Bobot</label>
<td>:<td><input  required  class="form-control" name="bobot" type="text" id="bobot" value="<?php echo $bobot;?>" size="25" />
</td>
</tr>


<tr>
  <td height="24">gambar
    <td>:<td colspan="2"><label for="gambar"></label>
        <input class="form-control" name="gambar" type="file" id="gambar" size="20" /> 
      => <a href='#' onclick='buka("admin/zoom.php?id=<?php echo $kode_admin;?>")'><?php echo $gambar0;?></a></td>
</tr>
<tr>
<td height="24"><label for="tanggal">tanggal</label>
<td>:<td><input required  class="form-control" style="width: 150px;" name="tanggal" type="text" id="tanggal" value="<?php echo $tanggal;?>" size="25" /></td>
</tr>

<tr>
<td height="24"><label for="jam">jam</label>
<td>:<td><input  required   class="form-control" style="width: 150px;"  name="jam" type="time" id="jam" value="<?php echo $jam;?>" size="25" /></td>
</tr>

<tr>
<td><label for="status">Status</label>
<td>:<td colspan="2">
<input type="radio" name="status" id="status"  checked="checked" value="Aktif" <?php if($status=="Aktif"){echo"checked";}?>/>Aktif 
<input type="radio" name="status" id="status" value="Tidak Aktif" <?php if($status=="Tidak Aktif"){echo"checked";}?>/>Tidak Aktif
</td></tr>

<tr>
<td height="24"><label for="keterangan">Keterangan</label>
<td>:<td>
<textarea name="keterangan" cols="55" rows="2"><?php echo $keterangan;?></textarea>
</td>
</tr>

<tr>
<td>
<td>
<td colspan="2"><input name="Simpan" type="submit" id="Simpan" value="Simpan" />
        <input name="pro" type="hidden" id="pro" value="<?php echo $pro;?>" />
        <input name="gambar0" type="hidden" id="gambar0" value="<?php echo $gambar0;?>" />
        <input name="id_pengujian" type="hidden" id="id_pengujian" value="<?php echo $id_pengujian;?>" />
        <input name="id_pengujian0" type="hidden" id="id_pengujian0" value="<?php echo $id_pengujian0;?>" />
        <a href="?mnu=pengujian"><input name="Batal" type="button" id="Batal" value="Batal" /></a>
</td></tr>
</table>
</form>
<br />
</div>



<?php  
  $sqlc="select distinct(`status`) from `$tbpengujian` order by `status` asc";
  $jumc=getJum($conn,$sqlc);
		if($jumc <1){
		echo"<h1>Maaf data pengujian belum tersedia</h1>";
		}
	$arrc=getData($conn,$sqlc);
		foreach($arrc as $dc) {						
				$status=$dc["status"];
				?>
<h3>Data pengujian <?php echo $status?>:</h3>
<div>				
 
| <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT('<?php echo $status;?>')"> |
<br>

<table width="100%" border="0">
  <tr bgcolor="#cccccc">
    <th width="3%">No</td>
	 <th width="10%">Gambar</td>
    <th width="10%">Id_pengujian</td>
    <th width="20%">Nama_pengujian</td>
    <th width="15%">Kategori</td>
    <th width="35%">Rekapitulasi</td>
    <th width="5%">Bobot</td>
 	<th width="15%">Keterangan</td>
		<th width="15%">Menu</td>
  </tr>
<?php  
  $sql="select * from `$tbpengujian` where  `status`='$status' order by `id_pengujian` desc";
  $jum=getJum($conn,$sql);
		if($jum > 0){
//--------------------------------------------------------------------------------------------
$batas   = 10;
$page = $_GET['page'];
if(empty($page)){$posawal  = 0;$page = 1;}
else{$posawal = ($page-1) * $batas;}

$sql2 = $sql." LIMIT $posawal,$batas";
$no = $posawal+1;
//--------------------------------------------------------------------------------------------									
	$arr=getData($conn,$sql2);
		foreach($arr as $d) {						
				$id_pengujian=$d["id_pengujian"];
				$gambar=$d["gambar"];
				$nama_pengujian=strtoupper($d["nama_pengujian"]);
				$tanggal=WKT($d["tanggal"]);
				$jam=$d["jam"];
				$rekapitulasi=$d["rekapitulasi"];
				$bobot=$d["bobot"];
				$kategori=$d["kategori"];
				$status=$d["status"];
				$keterangan=$d["keterangan"];
				$id_admin=$d["id_admin"];
				$nm=getAdmin($conn,$id_admin);
			
				$color="#dddddd";		
					if($no %2==0){$color="#eeeeee";}
echo"<tr bgcolor='$color'>
				<td><a href='downloadget.php?nf=$gambar'>$no</a></td>
				<td><div align='center'>";
echo"<a href='#' onclick='buka(\"pengujian/zoom.php?id=$id_pengujian\")'>
<img src='$YPATH/$gambar' width='40' height='40' /></a></div>";
				echo"</td>
				<td>$id_pengujian</td>
				<td><b>$nama_pengujian #$nm</b><br>$tanggal $jam </td>
				<td><i>$kategori</i></td>
				<td><i>$rekapitulasi</i></td>
				<td>$bobot</td>
				<td>$keterangan</td>
				<td><div align='center'>
<a href='?mnu=pengujian&pro=ubah&kode=$id_pengujian'><img src='ypathicon/ub.png' title='ubah'></a>
<a href='?mnu=pengujian&pro=hapus&kode=$id_pengujian'><img src='ypathicon/ha.png' title='hapus' 
onClick='return confirm(\"Apakah Anda benar-benar akan menghapus $nama pada data pengujian ?..\")'></a></div></td>
				</tr>";
				
			$no++;
			}//for dalam
		}//if
		else{echo"<tr><td colspan='6'><blink>Maaf, Data pengujian belum tersedia...</blink></td></tr>";}
?>
</table>

<?php
$jmldata = $jum;
if($jmldata>0){
	if($batas<1){$batas=1;}
	$jmlhal  = ceil($jmldata/$batas);
	echo "<div class=paging>";
	if($page > 1){
		$prev=$page-1;
		echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$prev&mnu=pengujian'>« Prev</a></span> ";
	}
	else{echo "<span class=disabled>« Prev</span> ";}

	for($i=1;$i<=$jmlhal;$i++)
	if ($i != $page){echo "<a href='$_SERVER[PHP_SELF]?page=$i&mnu=pengujian'>$i</a> ";}
	else{echo " <span class=current>$i</span> ";}

	if($page < $jmlhal){
		$next=$page+1;
		echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$next&mnu=pengujian'>Next »</a></span>";
	}
	else{ echo "<span class=disabled>Next »</span>";}
	echo "</div>";
	}//if jmldata

$jmldata = $jum;
echo "<p align=center>Total data <b>$jmldata</b> item</p>";

echo"</div>";
}//for atas
?>
</div>

<?php
if(isset($_POST["Simpan"])){
	$pro=strip_tags($_POST["pro"]);
	$id_pengujian=strip_tags($_POST["id_pengujian"]);
	$nama_pengujian=strip_tags($_POST["nama_pengujian"]);
	$tanggal=BAL(strip_tags($_POST["tanggal"]));
	$jam=strip_tags($_POST["jam"]);
	$rekapitulasi=strip_tags($_POST["rekapitulasi"]);
	$bobot=strip_tags($_POST["bobot"]);
	$kategori=strip_tags($_POST["kategori"]);
	$status=strip_tags($_POST["status"]);
	$keterangan=strip_tags($_POST["keterangan"]);
	$id_admin=strip_tags($_POST["id_admin"]);
	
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
	
if($pro=="simpan"){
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
	if($simpan) {echo "<script>alert('Data $id_pengujian berhasil disimpan !');document.location.href='?mnu=pengujian';</script>";}
		else{echo"<script>alert('Data $id_pengujian gagal disimpan...');document.location.href='?mnu=pengujian';</script>";}
	}
	else{
	$sql="update `$tbpengujian` set 
	`id_pengujian`='$id_pengujian',
	`id_admin`='$id_admin',
	`nama_pengujian`='$nama_pengujian',
	`tanggal`='$tanggal',
	`jam`='$jam',
	`rekapitulasi`='$rekapitulasi' ,
	`bobot`='$bobot',
	`kategori`='$kategori',
	`gambar`='$gambar',
	`status`='$status',
	`keterangan`='$keterangan'
	 where `id_pengujian`='$id_pengujian0'";
	$ubah=process($conn,$sql);
		if($ubah) {echo "<script>alert('Data $id_pengujian berhasil diubah !');document.location.href='?mnu=pengujian';</script>";}
		else{echo"<script>alert('Data $id_pengujian gagal diubah...');document.location.href='?mnu=pengujian';</script>";}
	}//else simpan
}
?>

<?php
if($_GET["pro"]=="hapus"){
$id_pengujian=$_GET["kode"];
$sql="delete from `$tbpengujian` where `id_pengujian`='$id_pengujian'";
$hapus=process($conn,$sql);
	if($hapus) {echo "<script>alert('Data $id_pengujian berhasil dihapus !');document.location.href='?mnu=pengujian';</script>";}
	else{echo"<script>alert('Data $id_pengujian gagal dihapus...');document.location.href='?mnu=pengujian';</script>";}
}
?>

