<?php
$tanggal=WKT(date("Y-m-d"));
$pro="simpan";
$gambar0="avatar.jpg";
$status="Aktif";
//$PATH="ypathcss";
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

	<!-- Accordion -->
      <link rel="stylesheet" href="accordion/js_biasa/jquery-ui.css">
      <link rel="stylesheet" href="resources/demos/style.css">
      <script src="accordion/js_biasa/jquery-1.12.4.js"></script>
      <script src="accordion/js_biasa/jquery-ui.js"></script>
      <script>
	  var index=1;
      $( function() {
        $( "#accordion" ).accordion({
          collapsible: true
        });
      } );
      </script>	
	  <!-- Accordion -->

<script type="text/javascript"> 
function PRINT(){ 
win=window.open('user/print.php','win','width=1000, height=400, menubar=0, scrollbars=1, resizable=0, location=0, toolbar=0, status=0'); } 
</script>
<script language="JavaScript">
function buka(url) {window.open(url, 'window_baru', 'width=800,height=600,left=320,top=100,resizable=1,scrollbars=1');}
</script>
 <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<div id="accordion">
<?php  
$TB=$tbpengujian;
$KOLOM="bobot";


	$sql="select `tanggal` from `$TB` where not `tanggal`='0000-00-00' order by `tanggal` asc";
	$d=getField($conn,$sql);
				$tanggal1=$d["tanggal"];//2017-04-9

	$sql="select `tanggal` from `$TB`  where not `tanggal`='0000-00-00' order by `tanggal` desc";
	$d=getField($conn,$sql);
				$tanggal2=$d["tanggal"];//2019-07-12

$ar1=explode("-",$tanggal1);
$thn1=$ar1[0];
$bln1=$ar1[1];

$ar2=explode("-",$tanggal2);
$thn2=$ar2[0];
$bln2=$ar2[1];

$timeStart = strtotime($tanggal1);
$timeEnd = strtotime($tanggal2);
$sel = 1 + (date("Y",$timeEnd)-date("Y",$timeStart))*12;
//echo "<h1>$tanggal1 $tanggal2=$sel</h1><hr>";

$tahun=$thn1;
$bulan=$bln1;
//$gb="";
for($i=0;$i<$sel;$i++){
	$bulan=$bulan+0;
	$BLN="Januari";
	if($bulan==1){$BLN="Januari";}
	else if($bulan==2){$BLN="Februari";}
	else if($bulan==3){$BLN="Maret";}
	else if($bulan==4){$BLN="April";}
	else if($bulan==5){$BLN="mei";}
	else if($bulan==6){$BLN="Juni";}
	else if($bulan==7){$BLN="Juli";}
	else if($bulan==8){$BLN="Agustus";}
	else if($bulan==9){$BLN="September";}
	else if($bulan==10){$BLN="Oktober";}
	else if($bulan==11){$BLN="November";}
	else if($bulan==12){$BLN="Desember";}

	if($bulan>12){$tahun=$tahun+1;$bulan=1;}	
		if($bulan<10){$bulan="0".$bulan;}

	$ARR1[$i]="$tahun-$bulan-01";
	$ARR2[$i]="$tahun-$bulan-31";
	$ARR3[$i]="$BLN $tahun";
	//echo $i."#".$ARR1[$i]." - ".$ARR2[$i]."<br>";
	$bulan=$bulan+1;

}				

$color="#F8F8FF";	
$today=WKT(date("Y-m-d"));				

echo"<h3>Data Laporan $sel Bulan</h3><div>";
echo"<b>Sampai Dengan $today</b>";
echo"<table width='100%'>";
echo"<tr><td width='30%' valign='top'>";
$nom=0;
$mydata="";
$gab="<table border=\"1\" width=\"100%\">";
for($i=0;$i<$sel;$i++){
	$w1=$ARR1[$i];
	$w2=$ARR2[$i];

  $nom=$i+1;
   $sql="select sum(`$KOLOM`) as `jumlah` from `$TB` where `tanggal` between '$w1' and '$w2'";
	   $d=getField($conn,$sql);
	   $in=$d["jumlah"]+0;
		$mydata.="[$nom,$in],";
		$gab.="<tr><td>$nom<td>$ARR3[$i]<td>$in</tr>";
}//for
$gab.="</table>";
$mydata=substr($mydata,0,strlen($mydata)-1);

?> 

     <script type="text/javascript">
      google.charts.load('current', {'packages':['line']});
      google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
      var data = new google.visualization.DataTable();
      data.addColumn('number', 'Periode');
      data.addColumn('number', 'Pengujian');

      data.addRows([<?php echo $mydata;?>]);

      var options = {
        chart: {
          title: 'Grafik Laporan Bulanan',
          subtitle: 'Data Pengujian'
        },
        width: 800,
        height: 300
      };

      var chart = new google.charts.Line(document.getElementById("curve_chart1"));
		chart.draw(data, google.charts.Line.convertOptions(options));
		index=index+1;
	}

	   </script>
    <div id="curve_chart1" style="width: 800px; height: 300px"></div>
	<?php

echo "</td></tr>";
echo"</table><br>";	
echo"</div>";
echo $gab;
?>
</div>