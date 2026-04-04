<?php
$arr=array(10,11,12,13,14,15);
for($i=0; $i<count($arr);$i++)
{
      if($arr[$i]%2==0){
            @$seven=$even+$arr[$i];
      }
      else{
            @$odd=$odd+$arr[$i];
      }
}
echo"sum of even =".$even."<br/>";
echo"sum of odd=".$odd;
?>