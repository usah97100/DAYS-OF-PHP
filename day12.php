<html>
 <head>
  <title>Looping</title>
 </head>
 <body>
   <h1 align="center"> Looping functions </h1>
   <p> Looping functions, which include while and do while are the most common loop in any <br>
       any loop functions and now you have doubt.  What is do while and how it is vary form <br>
	   normal while</p>
	   <table border="5" cellpadding="10%" width="20%"> 
	    <tr style="color:yellow"><th>While</th><td>Entry check </td></tr>
		<tr style="red"><th>Do while</th> <td> Exit check </td></tr>
	   </table>
	   <p> The word entery check is using While loop. when the while initiate right first <br>
           it has to check wheater the comman is true or false. if the comman true the <br>	   
		   then it will proceed.  Whereas in Exit check like Do while, when the program <br>
		   ends the do while would be check and if it trues then it allow the loop.</p>
		   <?php
		   
		    $a=1; //setps
			while($a<=10) //starting pind and ending point
			{
				echo" <br> while:$a"; //printing
				$a++; //processing point.
			}
			
		    do
		   {
			   echo"<br>Do while:$a";
			   $a=$a+2;
		   }
		   while($a<=20);
			   
		   
			   echo"<br>";
			   
			   
			   for($a=0;$a<=10;$a++)
			   {
				   echo"<br>for:$a";
			   }
			   echo"<br>";
			   
			   for($a=10;$a>=0;$a--)
			   {
				 echo"<br>for:$a";  
			   }
			   $sring=array("karthi","keyan","kumar","somu","gopal");
			   foreach($sring as $a){
				   echo"<br>string:$a";
				   
			   }
		   ?>
		   
 </body>
</html>