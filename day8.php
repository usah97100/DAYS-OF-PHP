<html>
  <head>
   <title>
    Swaping in php.
   </title>
   </head>
   <body>
    <?php
	$a=100;
	$b=500;
	echo"<br>Before swaping";
	echo"<br>A:$a";
	echo"<br>B:$b";
	$c=$a;
	$a=$b;
	$b=$c;
	echo "<br>A:$a";
	echo "<br>B:$b";
	?>
   </body>
</html>