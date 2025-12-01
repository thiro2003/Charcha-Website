<div class="container text-center">
  <h1>My Questions</h1>
  <div class="container mt-4">
    <?php
  include('./common/db.php');
  if (isset($_SESSION['user']['username'])) {

    $user_id = $_SESSION['user']['user_id'];

    $query = "SELECT * FROM Questions WHERE user_id = ?";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Connection disconnected: " . $conn->error);
    }

    $stmt->bind_param('i', $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
    echo "<p class='text-danger fs-4 mt-5 fw-bold'>You have no questions.</p>";
}


    while ($Question = $result->fetch_assoc()) {

        $id = $Question['id'];
        $title = $Question['title'];

        echo "
        <div class='border text-start p-3 rounded mb-2'>
            <a href='?q-id=$id' class='text-decoration-none text-dark'>$title</a>
        </div>";
    }
}

  ?>
  </div>
</div>