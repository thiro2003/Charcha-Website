<select class="form-control" name="category" id="category">
  

  <?php
    include("./common/db.php");
    $query="select * from categories";
    $results=$conn->query($query);
    foreach($results as $result ){
      $name=$result['name'];
      $id=$result['id'];
      echo "<option value=$id>$name</option>";

    }


   
  ?>
</select>