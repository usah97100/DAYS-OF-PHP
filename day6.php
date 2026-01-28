<html>
<head>
 <title>Logical operator </title>
</head>
 <body>
 <h1 align="center"> Logical operator</h1>
 <p> The logical operators are Add, or and if condions this </p>
 <p> Logical operator can works with major three type gets<br>
     && and , || or and ! Not,  These are the mostcommon <br>
	 way to represent logical operator in php as same as 
	 c programing and DOS similar.</p>
	 <?php
	  $english=67;
	  $tamil=78;
	  $math=89;
	  $science=98;
	  $social=20;
	     echo"<br>Average:".($english+$tamil+$math+$science+$social)/5;
	   if($english>=35&&$tamil>=35&&$math>=35&&$science>=35||$social>=35)
	   {
		   printf("<br> All the subjects are passed.");
		   echo "<br>Total:".$english+$tamil+$math+$science+$social;
		   printf("<br>Total: %.2lf",$english+$tamil+$math+$science+$social);
	   }
	   else{
		   printf("Fail");
	   }
	 ?>
 </body>
</html>