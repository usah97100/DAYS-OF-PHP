<html>
 <head>
   <title>
 Arithmetic Operators 
   </title>
 </head>
 <body>
  <h1 align="center"> Arithmetic Operators </h1>
   <table align="center" border="5" cellpadding="15%" width="20%">
    <tr> <th> Arithmetic symbol</th> <th> Meaning</th></tr>
	<tr align="center"> <td> + </td> <td> Addition </td></tr>
	<tr align="center"> <td> - </td> <td> Subraction </td> </tr>
	<tr align="center"> <td> * </td> <td> Multiplication </td></tr>
	<tr align="center"> <td> / </td> <td> Division </td> </tr>
	<tr align="center"> <td> % </td> <td> Modulus </td> </tr>
   </table>
   <?php
     $a=50;
	 $b=20;
	 $c=$a+$b;
	 echo "<br> Addition:$c";
	 $c=$a-$b;
	 echo "<br> Subraction:$c";
	 $c=$a*$b;
	 echo "<br> Multiplication:$c";
	 $c=$a/$b;
	 echo "<br> Division:$c";
	 $c=$a%$b;
	 echo "<br> Modulus : $c";
   ?>
 </body>
</html>