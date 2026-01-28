<html>
 <head>
   <title>sort and Rsort.</title>
 </head>
  <body>
     
     
  <?php
     
     $name[]= "ram";
	 $name[]="sham";
	 $name[]="sara";
	 $name[]="swath";
	 $name[]="bala";
	 echo "<h5>Before sort function. <h/5><br><br>";
	 echo "<table border='5' cellpadding='15%' width='10%'>";
	  echo "<tr><th> Name </th> </tr>";
	 echo "<pre>";
	 foreach($name as $x){
		 echo "<tr><td>$x </td> </tr>";
	 }
	echo "</table>";
	
	echo "After sort function. ";
	echo "<table border='5' cellpadding='15%' width='10%'>";
	echo "<tr><th>Name</th></tr>";
	 sort($name);
     foreach($name as $x){
		 echo"<tr><td>$x</td></tr>";
	 }
		echo "</table>";
	 rsort($name);
	 echo "<br><br>After the Rsort.<br><br>";
	 echo "<table border='5' cellpadding='15%' width='10%'>";
	 echo "<tr><th>Name</th></tr>";
	 foreach($name as $r){
		 echo "<tr><td>$r</td></tr>";
	 }
	 
	 echo "</table>";
	 ?>
	 <h1> Sort and Rsort </h1>
        <dl>
		 <dt></dt>
		 <dd> Sort and rsort are noting but ascending and discending order or arange the string based on alphbetical order.</dd>
		</dl>
  </body>
</html>