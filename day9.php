<html>
 <head>
 <title> if condition in Php. </title>
 </head>
  <body>
   <table align="center" border="5" cellpadding="10%" width="20%">
    <tr>
	 <th>Operators</th><td>Operations</td>
	</tr>
	<tr><td> > </td> <td> Greater Than symbol</td></tr>
	<tr><td> <  </td> <td> Less Than symbol </td></tr>
	<tr> <td> >= </td> <td> Greater Than or Equal  </td></tr>
	<tr> <td> <= </td> <td> Less Than or Equal </td></tr>
	<tr> <td> == </td> <td> Equal </td></tr>
	<tr> <td> === </td> <td> Identical </td></tr>
	<tr> <td> !=</td> <td> Not Equal </td></tr>
   </table>
   <h3 align="center"> If a condition contain the condition inside into it called <br>
                        Nested If conditions. </h3>
   <?php
      $a=13.00;
	  $b=13;
	  if($a>=$b){
		 echo "<br>A is greater than b";
	  }
	  else{
		 echo "<br> B is greater than A";
	  }
	  if($a===$b)
	  {
	    echo "<br>Both are same data type";
	  }
	  else{
		  echo "<br> Both are not same data type.";
	  }
	     if($a==$b && $a>=10)
		 { 
	     echo "<br>Setp one works";
			 if($a===$b||$a>=100)
			 {
				 echo "<br>Step two is working";
			 }
			 else{
				 echo "<br> Step two is not working.";
			 }
		 }
   ?>
  </body>
</html>