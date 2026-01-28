<html>
 <head>
   <title>test in array dimansion.</title>
 </head>
 <body>
 <?php
    $a="this is ";
	echo $a;
	$a=("This is very impartent.");
	$c= explode (" ",$a);
	echo"<pre>";
	print_r($c);
	echo"</pre>";
	$c= implode ($c);
	echo ($c);
	$a=array();
	$a[]="This ";
	$a[]="is";
	$a[]='a';
	$a[]="real";
	$a[]="part";
	$a[]="life";
	echo "<pre>";
    $c=implode($a);
	echo $c;
	echo"</pre>";	
	$a["karthi"][0]="45";
    $a["karthi"][1]="65";	
	$a["karthi"][2]="67";
	$a["karthi"][3]="48";
	$a["karthi"][4]="53";
	
	$a["banu"][0]="54";
    $a["banu"][1]="56";	
	$a["banu"][2]="70";
	$a["banu"][3]="48";
	$a["banu"][4]="63";
	
	echo"<pre>";
	print_r ($a);
	echo "</pre>";
	
 ?>
 </body>
</html>