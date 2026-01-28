<html>
 <head>
   <title>testing</title>
 </head>
 <body>
 <?php
    $student=[
	  "karthi"=>[56,45,78,89,90],
	  "sumanth"=>[66,78,89,43,35],
	  "reka" => [89,67,45,54,66],
	  "jothi"=>[67,56,78,98,67],
	];
	  echo "<table border='5' cellpadding='20%' cellspacing='10%'>";
	  echo "<tr><th>Name</th><th>Tamil</th><th>English</th><th>Math</th><th>science</th><th>Social</th><th>Total</th><th>Average</th></tr>";
	 foreach($student as $the => $x)
	 {
		 echo "<tr><td>$the</td>";
		  foreach($x as $xs)
		  {
			echo "<td>$xs</td>";
			$total=array_sum($x);
			$count= count ($x);
			$average= number_format($total/$count,2);
		  }
		   
		  echo "<td>$total</td>";
		  echo "<td>$average</td>";
		 echo "</tr>";
		 
		
	 }
	  echo "</table>"; 
	?>
 </body>
</html>