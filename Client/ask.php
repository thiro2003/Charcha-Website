<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-4 rounded-4" style="max-width: 500px; width: 100%;">
    <h3 class="card-title text-center mb-4 text-primary">Ask A Question</h3>
    <form method="post" action="./Server/requests.php">

      <div class="form-floating mb-3">
        <input type="text" class="form-control" id="exampleInputTitle1" placeholder="Title"
        name="title">
        <label for="exampleInputTitle1">Title</label>
      </div>

      <div class="form-floating mb-3">
        <textarea type="text" class="form-control" 
        row="4"
        column="5"
        id="exampleInputDescription1" placeholder="Description"
        name="description"></textarea>
        <label for="exampleInputDescription1">Description</label>
      </div>


<div class="form-floating mb-3">
  <?php
    include('category.php')
  ?>
  <label for="floatingSelect">Category</label>
</div>


    



      <button type="submit" name="ask" class="btn btn-primary w-100 py-2">Ask Question</button>
    </form>
  </div>
</div>
