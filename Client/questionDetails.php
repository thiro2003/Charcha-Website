<div class="container mt-4">

  <div class="row g-4">

    <!-- LEFT SIDE : QUESTION DETAILS -->
    <div class="col-12 col-md-6">
      <h1 class='heading mb-3'>Question Details</h1>

      <?php
      include("./common/db.php");
      $query = "SELECT * FROM questions WHERE id = ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("i", $qid);
      $stmt->execute();
      $result = $stmt->get_result();
      $row = $result->fetch_assoc();
      ?>

      <h4><?php echo $row['title']; ?></h4>
      <p><?php echo $row['description']; ?></p>

      <?php include("answers.php"); ?>

      <!-- ANSWER FORM -->
      <form action="./Server/requests.php" method="POST">
          <input type="hidden" name="question_id" value="<?php echo $qid; ?>">

          <div class="form-floating mb-3">
              <textarea 
                  class="form-control"
                  rows="4"
                  id="answerField"
                  placeholder="Type Your Answer"
                  name="answer"></textarea>
              <label for="answerField">Answer</label>
          </div>

          <button 
              type="submit" 
              name="submit_answer" 
              class="btn btn-primary w-100 py-2">
              Answer the Question
          </button>
      </form>
    </div>


    <!-- RIGHT SIDE : SIMILAR QUESTIONS -->
    <div class="col-12 col-md-6">
      <h3 class="mb-3">Similar Questions</h3>

      <?php

      $query = "SELECT * FROM Questions WHERE id = ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("i", $qid);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($row = $result->fetch_assoc()) {
          $cat_id = $row['category_id'];
      }

      $query = "SELECT * FROM Questions WHERE category_id = ? AND id != ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("ii", $cat_id, $qid);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          while ($q = $result->fetch_assoc()) {
              echo "
              <div class='border text-start p-3 rounded mb-2'>
                  <a href='?q-id={$q['id']}' class='text-decoration-none text-dark'>
                      {$q['title']}
                  </a>
              </div>";
          }
      } else {
          echo "<p>No similar questions found.</p>";
      }
      ?>

    </div>

  </div>

</div>
