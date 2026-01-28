<html>
  <head><title>dimension test </title></head>
  <body>
 
    <?php

	 $student=[
	        "gopal" => [45,34,67,45],
			"priya" => [67,56,87,56],
			"ram"   => [90,78,89,67],
	 ]; 	 
	   foreach($student as $name => $x){
		   echo "$name <br>";
	   }
	   foreach($student as $x){
		   print_r($x);
		   echo "<br>";
	   }
		   foreach($student as $name=> $marks){
			   echo $name. "  : ";
			    
			    
			   foreach($marks as $mark )
			   {
				 echo $mark."  |  ";				 
			   }
			   echo "<br>";
		   } 
		    echo " <table border='4' cellpadding='10%' width='15%'>";
          echo "<tr><th>Name</th><th>Total</th><th>Average.</th></tr>";
		   
	   foreach($student as $name => $marks)
	   {
		   $total=array_sum($marks);
		   $count= count($marks);
		   $average= number_format($total/$count,2);
		 
		   
		  echo "<tr> <td> $name</td>"; 
		   echo "<td>$total</td>";
           echo "<td> $average</td>";		   
            echo "</tr>";		   
	   }
	   echo "</table>";
	?>
  </body>
</html>