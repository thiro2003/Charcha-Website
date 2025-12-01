<div class="container-fluid">
  <div class="row text-center mt-4">

    <!-- Categories Column -->
    <div class="col-lg-6 col-md-12 mb-4 order-1 order-lg-2">
      <?php
        include('categories.php');
        $query = "SELECT * FROM categories"; 
        $stmt = $conn->prepare($query);

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->execute();
        $results = $stmt->get_result();


        
        while ($row = $results->fetch_assoc()) {
          $cat_id=$row['id'];
            echo "
            <div class='border p-2 mt-2 rounded'>
              <a href='?c-id=$cat_id' class='text-decoration-none text-dark'>{$row['name']}</a>
            </div>";
        }
      ?>
    </div>

    <!-- Questions Column -->
    <div class="col-lg-6 col-md-12 mb-4 order-2 order-lg-1">
      <?php
        include("./common/db.php");
        if(isset($_GET['c-id'])){
          $cid=$_GET['c-id'];

        $query = "SELECT * FROM Questions where category_id=$cid";
       
        $results = $conn->query($query);

        echo "<h1 class='heading mb-3'>Questions</h1>";

        foreach ($results as $result) {
            $title = $result['title'];
            $id = $result['id'];
            $description = $result['description'];

            echo "
            <div class='border text-start p-3 rounded mb-2'>
              <a href='?q-id=$id' class='text-decoration-none text-dark'>$title</a>
            </div>";
        }



        }else if(isset($_GET['search'])){
    $search = $_GET['search']; // Make sure you get the search term
    $query = "SELECT * FROM Questions WHERE title LIKE '%$search%'";
    $results = $conn->query($query);

    if($results && $results->num_rows > 0){
        echo "<h1 class='heading mb-3'>Questions</h1>";

        while($result = $results->fetch_assoc()){
            $title = $result['title'];
            $id = $result['id'];
            $description = $result['description'];

            echo "
            <div class='border text-start p-3 rounded mb-2'>
              <a href='?q-id=$id' class='text-decoration-none text-dark'>$title</a>
            </div>";
        }
    }
  }
        
        else{

        $query = "SELECT * FROM Questions";
        $results = $conn->query($query);

        echo "<h1 class='heading mb-3'>Questions</h1>";

        foreach ($results as $result) {
            $title = $result['title'];
            $id = $result['id'];
            $description = $result['description'];

            echo "
            <div class='border text-start p-3 rounded mb-2'>
              <a href='?q-id=$id' class='text-decoration-none text-dark'>$title</a>
            </div>";
        }
      }
      ?>
    </div>

  </div>
</div>
