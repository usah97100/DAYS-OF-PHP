<html>
 <head>
  <title>
    Math in php.
  </title>
 </head>
 <body>
 <h1 align="center"> Math function in Php.</h1>
 <p>  Math function is common for calculating the complex math <br>
      in special cases, such a function are required in order to  <br>
	   calculate the Squareroot"sqrt" power"pow" Cuberoot "cbrt" and so on.</p>
  <?php
   $a=2;$b=2;
   $c=41;$d=51;$h=100;$w=1;
   echo "Power:".pow($a,$b);
   echo "<br>Squareroot:".sqrt(2.2);
   printf("<br> Squareroot:%.2lf",sqrt(1.1));
   echo "<br>Floor  ".floor(2.56);
   echo "<br>Round ".round(5.51);
   echo "<br> Round with decimal value ".round(4.12841,2);
   echo "<br> Maximum: ".max($c,$d,$h,$w,$a,$b);
   echo"<br> Minimum: ".min ($c,$d,$h,$w,$a,$b);
   echo"<br> Random No. ".rand(1,100);
   echo "<br> Decimal to binary ".decbin($d);
   echo "<br> Binary to decimal ".bindec(101);
   echo "<br> Decimal to Hexa decimal ".dechex(25);
   echo "<br> Decimal to octal ".decoct(25);
   echo "<br> Hexa decimal to decimal ".hexdec('A');
   echo "<br> octal to decimal ".octdec(30);
   echo "<br> pie:".pi();
   echo "<br> Log: ".log(2.565);
   echo "<br> Log10: ".log10(2.2);
   echo "<br> sin : ".sin(1);
   echo "<br> cos : ".cos(1);
   echo "<br> Tan : ".tan(1);
  ?>
 </body>
</html>