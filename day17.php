<html>
 <head>
  <title>dimension of array. </title>
 </head>
  <body>
    <dl>
	  <dt>single dimension of array and multy dimension of array. </dt>
	  <dd> The single dimension array has single address to connect with but in double has two address array has another array.<br>
	   and php has its own way of approach because it automatically fill the array value or address <br>
        insted of feeding by us, which really time saving process, give by php as predefined  process.</dd>
	</dl>
    <?php
	 $a=array();
	 $a[]="ram";
	 $a[]="sham";
	 $a[]="gopal";
	 echo"<pre>";
	 print_r($a);
	 $c= implode($a);
	 
	 echo"</pre>";
	 
	 $a="karthikeyan.";
	 echo $a;
	 $a="karthi, keyan, kumart , ragivi, sruthi, semozhi";
	  $b= explode(",",$a);
	  echo"<pre>";
	  print_r($b);
	  echo"</pre>"; 
	?>
  </body>
</html>