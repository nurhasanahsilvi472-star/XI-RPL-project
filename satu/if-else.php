<?php
$hari = "rabu";

if ($hari == "senin"){
   echo "Hari" . $hari . "<br>";
   echo "seragam : psas" . "<br>";
}elseif ($hari == "selasa" || $hari =="kamis"){
   echo"Hari" . $hari . "<br>";
   echo "seragam : jurusan" . "<br>";
}elseif ($hari == "rabu"){
   echo"Hari" . $hari . "<br>";
   echo "seragam : almet" . "<br>";
}elseif ($hari == "jumat"){
   echo"Hari" . $hari . "<br>";
   echo "seragam : almet" . "<br>";
}else {
    echo"Hari" . $hari . "<br>";
   echo "seragam : bebas atau libur" . "<br>";
}



//switch($hari){
   // case 'senin':
     //  echo  "Hari" . $hari . "<br>";
       //echo "seragam : psas";
       //break;
    //case ($hari == 'selasa' || $hari =='kamis'):
       //echo  "Hari" . $hari . "<br>";
       //echo "seragam : jurusan";
       //break;
    //case 'rabu':
      // echo  "Hari" . $hari . "<br>";
      // echo "seragam : almet";
      // break;
   // case 'jumat':
      // echo  "Hari" . $hari . "<br>";
      // echo "seragam : pramuka";
       //break;
    //default:
      // echo  "Hari" . $hari . "<br>";
       //echo "seragam : bebas atau libur";
      // break;
    
//}