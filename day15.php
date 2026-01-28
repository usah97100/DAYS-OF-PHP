<html>
  <head>
   <title>Termination opperator </title>
   <style>
     span{
		 
	 }
   </style>
  </head>
   <body>
    <h1 align="center">Termination opperator </h1>
	<p > The termination opperator also known as conditonal opperator, which really using for creating condion <br>
	with-in a line, it is more effective contional  opperator ever.</p>
	<form method="POST">
	  <label align="center">Give the number:</label><input type="num" name="v1"><br><br>
	  <label align="center">Give the number:</label><input type="num" name="v2"><BR><BR>
	  <input type="submit" value="submit">
	  
	  
	</form>
	<?php
	  $a=$_POST ['v1'];
	  $b=$_POST ['v2'];
	  $c=$a>=$b?$a:$b;
	  echo"<br> Gratest Value : ".$c;
	   
	?>
   </body>
</html>