<div class="container">
  <h5>Answers:</h5>
  <?php

  $query="select * from answers where question_id=$qid";

  $answers=$conn->query($query);
  foreach($answers as $answer){
    echo "<div class='border p-2 m-2 rounded ms-3'>
    {$answer['answer']}.<br/>
    
    </div>";
  }
  
  ?>
</div>