<html>
 <head>
   <title>splits anad merge in array. </title>
 </head>
 <body>
   <h1>Split and array. </h1>
   <?php
   $name[]="ram";
   $name[]="bal";
   $name[]="goal";
   $name[]="life";
   $name[]="time";
   echo"<pre>";
   print_r($name);
   
   $a=array_slice($name,3,4);
   print_r($a);
   $b[]="ravi";
   $b[]="bill";
   $b[]="yes";
   print_r($b);
   $total=array_merge($name,$b);
   print_r($total);
   $c[]=array('1'=>'apple','2'=>'orange','3'=>'rose','4'=>array('a','e','r','t'));
   print_r($c);
   $conv= array_flip($total);
   print_r($conv);
   $be=array_slice($total,2,3,4);
   
   print_r($be);
   echo"</pre>";
   $kar="rack,duck,mark,mix";
 
   $chan= explode(",",$kar); echo"<pre>";
    print_r($chan); 
   $chan= implode("," ,$chan);	
   echo "$chan";
   echo"</pre>"
   ?>
<p>This is php's array function, When we pring array using php, The php need some predefind functions.<br>
    those are firstly array, the array must optain [] angle bracks are show the consecutive way of <br>
    recording array values.  The most important property is printing the array, when printing array <br>
    , that act is closely relate to read function, so insted of printf here "special for php array's, <br>
	we are using print_r predifined function in php.  "
	
	<p> The print_r: function is used for printing the array and more inbuilt those are:<br>
	    array_merge fuction for merging the two different arrays into single variable. <br>
		next is flip function for flip the array's value into variable and variable value into array.
	</p>
	<p>
	  Explode is used for conver the strig into array, whereas implode is used for convert the array into string.
	</p>
</p>   
 </body>
</htlm>