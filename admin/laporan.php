<?php
$pro="simpan";
$tanggal=WKT(date("Y-m-d"));
?>
<link type="text/css" href="<?php echo "$PATH/base/";?>ui.all.css" rel="stylesheet" />   
<script type="text/javascript" src="<?php echo "$PATH/";?>jquery-1.3.2.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/";?>ui/ui.core.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/";?>ui/ui.datepicker.js"></script>
<script type="text/javascript" src="<?php echo "$PATH/";?>ui/i18n/ui.datepicker-id.js"></script>
    
  <script type="text/javascript"> 
      $(document).ready(function(){
        $("#tanggal").datepicker({
					dateFormat  : "dd MM yy",        
          changeMonth : true,
          changeYear  : true					
        });
      });
    </script>
    
  <link rel="stylesheet" href="accordion/js_biasa/jquery-ui.css">
      <link rel="stylesheet" href="resources/demos/style.css">
      <script src="jsaccordion/js_biasa/jquery-1.12.4.js"></script>
      <script src="jsaccordion/js_biasa/jquery-ui.js"></script>
      <script>
      $( function() {
        $( "#accordion" ).accordion({
          collapsible: true
        });
      } );
      </script>	
	  
<script type="text/javascript"> 
function PRINT(){ 
win=window.open('pengujian/pengujian_printsession.php','win','width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0'); } 
</script>
<script language="JavaScript">
function buka(url) {window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');}
</script>

<?php
$pilih="tanggal";
$wkt=WKT(date("Y-m-d"));
$item=$ar[1]." ".$ar[0];

	
if(isset($_POST["Cari"])){
	$pilih=$_POST["pilih"];
	$item=$_POST["item"];
}
?>
<div id="accordion">
  <h3>Laporan Data Pemasukan</h3>
  <div>

<form action="" method="post" enctype="multipart/form-data">
<table class="table table-hover">


<tr>
<th><label for="id_masuk">Pencarian Berdasarkan:</label>
<th>

<select name="pilih" class="form-control" >
<option value="bt" <?php if($pilih=="bt"){echo"selected";}?>>Bulan Tahun</option>

<option value="id_karyawan" <?php if($pilih=="id_karyawan"){echo"selected";}?>>ID Karyawan</option>
<option value="nama_karyawan" <?php if($pilih=="nama_karyawan"){echo"selected";}?>>Nama Karyawan</option>
<option value="nama_jabatan" <?php if($pilih=="nama_jabatan"){echo"selected";}?>>Nama Jabatan</option>
<option value="periode" <?php if($pilih=="periode"){echo"selected";}?>>Periode</option>
<option value="tanggal" <?php if($pilih=="tanggal"){echo"selected";}?>>Tanggal</option>
<option value="bulan" <?php if($pilih=="bulan"){echo"selected";}?>>Bulan</option>
<option value="tahun" <?php if($pilih=="tahun"){echo"selected";}?>>Tahun</option>

</select>

<th>Item Dicari
<th>
<input name="item" class="form-control" type="text" id="item" value="<?php echo $item;?>" size="15" />
<th >
<input name="Cari" type="submit" class="btn btn-success" id="Cari" value="Cari" />
<a href="?mnu=laporan"><input name="Batal" class="btn btn-danger" type="button" id="Batal" value="Batal" /></a>
</th></tr>
</table>
</form>
<hr>


Data Laporan   : | <img src='ypathicon/print.png' title='PRINT' OnClick="PRINT()"> |
<br>

<table class="table table-bordered table-striped table-hover" width="100%">
  <tr bgcolor="#CCCCCC">
    <th width="3%">No</th>
	 <th width="10%">Gambar</td>
    <th width="10%">Id Karyawan</td>
    <th width="20%">Nama Karyawan</td>
    <th width="15%">Nama Jabatan</td>
    <th width="35%">Rekapitulasi</td>
    <th width="5%">Bobot</td>
 	<th width="15%">Keterangan</td>
  </tr>
<?php  
$sql="select * from `$tbpengujian`  order by `id_pengujian` asc";


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
$bulan=date("m");
$tahun=date("Y");
$awal="$tahun-$bulan-01";
$ahir="$tahun-$bulan-31";
if(isset($_POST["Cari"])){
	$pilih=$_POST["pilih"];
	$item=trim($_POST["item"]);
	
	if($pilih=="id_pengujian"){
		 $sql="select * from `$tbpengujian` where  `id_pengujian`='$item' order by `id_pengujian` asc";
	}
	else if($pilih=="bt"){
		$ar=explode(" ",$item);
		$bln=strtolower($ar[0]);
		$bulan=1;
		if($bln=="januari"|| $bln=="jan"){$bulan=1;}
		else if($bln=="februari"|| $bln=="feb"){$bulan=2;}
		else if($bln=="maret"|| $bln=="mar"){$bulan=3;}
		else if($bln=="april"|| $bln=="apr"){$bulan=4;}
		else if($bln=="mei"|| $bln=="mei"){$bulan=5;}
		else if($bln=="juni"|| $bln=="jun"){$bulan=6;}
		else if($bln=="juli"|| $bln=="jul"){$bulan=7;}
		else if($bln=="agustus"|| $bln=="agu"){$bulan=8;}
		else if($bln=="september"|| $bln=="sep"){$bulan=9;}
		else if($bln=="oktober"|| $bln=="okt"){$bulan=10;}
		else if($bln=="november"|| $bln=="nov"){$bulan=11;}
		else if($bln=="desember"|| $bln=="des"){$bulan=12;}
		
		$tahun=$ar[1];
		$awal="$tahun-$bulan-01";
		$ahir="$tahun-$bulan-31";
		 $sql="select * from `$tbpengujian` where `tanggal` between '$awal' and '$ahir' order by `id_pengujian` asc";
	}
	else 	if($pilih=="tanggal"){
		$item=BAL($item);
		 $sql="select * from `$tbpengujian` where  `tanggal`='$item' order by `id_pengujian` asc";
	}
	else if($pilih=="kategori"){
		 $sql="select * from `$tbpengujian` where  `kategori`='$item' order by `id_pengujian` asc";
	}
	else if($pilih=="id_admin"){
		 $sql="select * from `$tbpengujian` where  `id_admin` like '%$item%' order by `id_pengujian` asc";
	}
	else if($pilih=="nama_pengujian"){
		 $sql="select * from `$tbpengujian` where  `nama_pengujian` like '%$item%' order by `id_pengujian` asc";
	}
	else if($pilih=="status"){
		 $sql="select * from `$tbpengujian` where  `status` like '%$item%' order by `id_pengujian` asc";
	}
	
}//isset

//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
$_SESSION["cprint"]=$sql;
   $jum=getJum($conn,$sql);
		if($jum > 0){
			$no=1;
			//--------------------------------------------------------------------------------------------
			$batas   = 30;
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
								</tr>";
			
			$no++;
			}//for
		}//if
		else{echo"<tr><td colspan='7'><blink>Maaf, Data belum tersedia...</blink></td></tr>";}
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
		echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$prev&mnu=laporan'>« Prev</a></span> ";
	}
	else{echo "<span class=disabled>« Prev</span> ";}

	for($i=1;$i<=$jmlhal;$i++)
	if ($i != $page){echo "<a href='$_SERVER[PHP_SELF]?page=$i&mnu=laporan'>$i</a> ";}
	else{echo " <span class=current>$i</span> ";}

	if($page < $jmlhal){
		$next=$page+1;
		echo "<span class=prevnext><a href='$_SERVER[PHP_SELF]?page=$next&mnu=laporan'>Next »</a></span>";
	}
	else{ echo "<span class=disabled>Next »</span>";}
	echo "</div>";
	}//if jmldata

$jmldata = $jum;
echo "<p align=center>Total data <b>$jmldata</b> item</p>";
?>
</div>
</div>