<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Discus Project</title>
  <?php 
    include('./Client/commonFiles.php')
  ?>
</head>
<body>
<?php 

session_start();

include("./Client/header.php");

$logged_in = isset($_SESSION['user']['username']);



if(isset($_GET['signup']) && !$logged_in){
    include("./Client/Signup.php");
}
elseif(isset($_GET['login']) && !$logged_in){
    include("./Client/Login.php");
}
else if(isset($_GET['ask'])){
    include("./Client/ask.php");

}
else if(isset($_GET['q-id'])){
  $qid=$_GET['q-id'];
  if($logged_in){
   include("./Client/questionDetails.php");
   
  }
  else{
   include("./Client/Login.php");

  }

}
else if(isset($_GET['c-id'])){
  $cid=$_GET['c-id'];
  include("./Client/questions.php");


}
else if(isset($_GET['myquestion'])){
  $cid=$_GET['myquestion'];
   include("./Client/myquestions.php");

}
else if(isset($_GET['search'])){
 $search=$_GET['search'];
 include("./Client/questions.php");


}
else{
  include("./Client/questions.php");
}

?>

<?php ?>


  
</body>
</html>