<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-4 rounded-4" style="max-width: 500px; width: 100%;">
    <h3 class="card-title text-center mb-4 text-primary">Login</h3>
    <form method="post" action="./Server/requests.php">

      <div class="form-floating mb-3">
        <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Email"
        name="email">
        <label for="exampleInputEmail1">Email address</label>
      </div>

      <div class="form-floating mb-3">
        <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password"
        name="password"
        >
        <label for="exampleInputPassword1">Password</label>
      </div>



      <button type="submit" name="login" class="btn btn-primary w-100 py-2">Submit</button>
    </form>
  </div>
</div>
