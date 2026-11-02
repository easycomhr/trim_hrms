<?php

require_once 'reader.php';
$data = new Spreadsheet_Excel_Reader();
//Nhan add
$data->setOutputEncoding("UTF-8");// CP1251, UTF-8, US-ASCII
//$data->setUTFEncoder('iconv');//$encoder = 'iconv' or 'mb'

//$data->read('Senator.xls');
$data->read('shiift1.xls_1');

error_reporting(E_ALL ^ E_NOTICE);
echo "<table border='1'>";
echo "<tr><th>EmployeeID</th><th>FullName</th><th>Department</th><th>01</th><th>02</th><th>03</th><th>04</th><th>05</th><th>06</th><th>07</th><th>08</th><th>09</th><th>10</th><th>11</th><th>12</th><th>13</th><th>14</th><th>15</th><th>16</th></tr>";

for ($j = 1; $j <= $data->sheets[0]['numRows']; $j++)
		 {
echo "<tr>";
		
		
echo "<td>";
		echo $data->sheets[0]['cells'][$j+1][1];
echo "</td>";	
echo "<td>";	
		echo $data->sheets[0]['cells'][$j+1][2];
echo "</td>";

echo "<td>";
	
		echo $data->sheets[0]['cells'][$j+1][3];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][4];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][5];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][6];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][7];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][8];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][9];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][10];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][11];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][12];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][13];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][14];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][15];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][16];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][17];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][18];
echo "</td>";

echo "<td>";

		echo $data->sheets[0]['cells'][$j+1][19];
echo "</td>";
		//echo "<br>";

echo "</tr>";
		
		}

echo "</table>";
	
?>
