<html>
 <head>
   <title>test of form.</title>
 </head>
  <body>
  <form method="POST">
    <label>Give the Value</label><input type="num" name="d1" value="0">  
	<lable><br><br> Give the Value </label><input type="num" name="d2" value="0 ">
	<input type="submit" Value="submit">
	</form>
	
	<?php
	 $a=$_POST['d1'];
	 $b=$_POST['d2'];
	 if($a==$b){ die("<br><br>A and B are equal.");}
	 $c=$a>$b?$a:$b;
	 echo "<br><br>Greatest Value :$c";
	 ?>
  </body>
</html>