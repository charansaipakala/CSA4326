<? php

if(isset($_COOKIE['username'])){
echo"welcome".htmlspecialchars($_COOKIE['username']);
echo "</br>"."password".htmlspecialchars($_COOKIE['password']);
else{
echo"No cookies found";
}
?>