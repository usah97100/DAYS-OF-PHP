<html>
 <head>
  <title>foreach.</title>
 </head>
 <body>
   <?php
    $names=[
	       "karthi"=>[60,50,89,70,45],
		   "chandru"=>[60,70,50,47,67],
		   "gopal"=>[79,67,89,76,56],
		   "ravi"=>[89,67,56,90,56],
		   
		 		   
	];
	  
	  echo "<table border='5' cellpadding='10%' width='10%'>";
	  echo "<tr><th>Name</th><th>Tamil</th><th>English</th><th>Maths</th><th>Science</th><th>Social</th><th>Total</th><th>Average.</th></tr>";
	  foreach($names as $sname => $marks){
		  
		  echo "<tr><td>$sname</td>";
		  foreach($marks as $mark){
			  echo "<td>$mark</td>";			  
		  }
		    $total=array_sum($marks);
			$noofsub=count($marks);
			$average=number_format($total/$noofsub,3);
			
		  echo"<td>$total</td>";
		  echo"<td>$average</td></tr>";
		  
	  }
	  

   ?>
 </body>
</html>