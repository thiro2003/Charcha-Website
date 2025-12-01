<?php
// Signup
session_start();
include('../common/db.php');
echo "<br/>";
if(isset($_POST['signup'])){
  $username=$_POST['username'];
  $email=$_POST['email'];
  $password=$_POST['password'];
  $address=$_POST['address'];

  $user=$conn->prepare("Insert into `users`
  (`id`,`username`,`email`,`password`,`address`)
  values(NULL,'$username','$email','$password','$address')
  ");

  $result=$user->execute();
  $user-> insert_id;
 if ($result) {
    $last_id = $conn->insert_id;

    $_SESSION['user'] = [
        "username" => $username,
        "email" => $email,
        "user_id" => $last_id
    ];

    header("location: /demo/Discus");
    exit;
}

  else{
    echo "User Not Registered";
    
  }
}


else if(isset($_POST['login'])){
  echo "email is ".$_POST['email']."<br/>";
  echo "password is ".$_POST['password']."<br/>";

  $email=$_POST['email'];
  $password=$_POST['password'];
  $username="";
  $user_id=null;
  $query="select * from users where email='$email' and password='$password'";

  $result=$conn->query($query);
  

  if($result->num_rows==1){
    foreach($result as $row){
     $username=$row['username'];
     $user_id=$row['id'];
    }
    $_SESSION['user'] = [
    "username" => $username,
    "email" => $email,
    "user_id" => $user_id
];
header("location: /demo/Discus");
exit;

  }

}




else if(isset($_GET['logout'])){
  session_unset();
  header('location: /demo/discus');
}






else if(isset($_POST['ask'])){
  $title=$_POST['title'];
  $description=$_POST['description'];
  $category=$_POST['category'];
  $user_id=$_SESSION['user']['user_id'];



  $user=$conn->prepare("Insert into `questions`
  (`id`,`title`,`description`,`category_id`,`user_id`)
  values(NULL,'$title','$description','$category','$user_id')
  ");

  $result=$user->execute();
  $user-> insert_id;
 if ($result) {
    header("location: /demo/Discus");
    exit;
 }else{
    echo "User Not Registered";
    
  }




}
else if(isset($_POST['answer'])){
  $question_id=$_POST['question_id'];
  $qanswer=$_POST['answer'];
  $user_id=$_SESSION['user']['user_id'];



  $Answer=$conn->prepare("Insert into `answers`
  (`answer`,`question_id`,`user_id`)
  values(?,?,?)
  ");

  if(!$Answer){
    die("Prepare failed".$conn->error);

  }

  $Answer->bind_param('sii',$qanswer,$question_id,$user_id);


  $result=$Answer->execute();
 if ($result) {
    header("location: /demo/Discus/?q-id=$question_id");
    exit;
 }else{
    echo "Answer is not sumitted";
    
  }

}




?>