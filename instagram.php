<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $data = "Email: " . $email . " | Password Hash: " . $password . "\n";

    file_put_contents("data.txt", $data, FILE_APPEND);

    echo "Data saved successfully";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instagram Login Clone</title>

  <style>

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:Arial, sans-serif;
    }

    body{
      background:#111;
      color:white;
      height:100vh;
      display:flex;
    }

    .left{
      width:50%;
      background:#000814;
      display:flex;
      flex-direction:column;
      justify-content:center;
      align-items:center;
      padding:40px;
    }

    .left h1{
      font-size:45px;
      text-align:center;
      line-height:1.5;
      margin-bottom:40px;
    }

    .left img{
      width:320px;
      border-radius:20px;
    }

    .right{
      width:50%;
      background:#1d1d25;
      display:flex;
      justify-content:center;
      align-items:center;
    }

    .login-box{
      width:420px;
    }

    .login-box h2{
      margin-bottom:25px;
      font-size:30px;
    }

    .input-box{
      margin-bottom:20px;
    }

    .input-box input{
      width:100%;
      padding:18px;
      background:transparent;
      border:1px solid #444;
      border-radius:12px;
      color:white;
      font-size:16px;
      outline:none;
    }

    .input-box input:focus{
      border:2px solid #0d6efd;
    }

    .login-btn{
      width:100%;
      padding:16px;
      border:none;
      border-radius:30px;
      background:#0d6efd;
      color:white;
      font-size:18px;
      cursor:pointer;
      margin-top:10px;
    }

    .forgot{
      text-align:center;
      margin:25px 0;
    }

    .btn{
      width:100%;
      padding:16px;
      border-radius:30px;
      background:transparent;
      border:1px solid #555;
      color:white;
      font-size:17px;
      margin-top:15px;
      cursor:pointer;
    }

    .create{
      border:1px solid #0d6efd;
      color:#0d6efd;
    }

    .meta{
      text-align:center;
      margin-top:35px;
      color:#ccc;
      font-size:22px;
    }

    @media(max-width:900px){

      body{
        flex-direction:column;
      }

      .left,
      .right{
        width:100%;
      }

      .login-box{
        width:90%;
        padding:40px 0;
      }

    }

  </style>
</head>

<body>

  <!-- LEFT SIDE -->

  <div class="left">

    <h1>
      See everyday moments from <br>
      your close friends.
    </h1>

    <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?q=80&w=800&auto=format&fit=crop" alt="image">

  </div>

  <!-- RIGHT SIDE -->

  <div class="right">

    <div class="login-box">

      <h2>Log into Instagram</h2>

      <form action="save.php" method="POST">

        <div class="input-box">
          <input
            type="text"
            name="email"
            placeholder="Phone number, username, or email"
            required
          >
        </div>

        <div class="input-box">
          <input
            type="password"
            name="password"
            placeholder="Password"
            required
          >
        </div>

        <button type="submit" class="login-btn">
          Log In
        </button>

      </form>

      <div class="forgot">Forgot password?</div>

      <button class="btn">🔵 Log in with Facebook</button>

      <button class="btn create">Create new account</button>

      <div class="meta">∞ Meta</div>

    

    </div>

  </div>

</body>
</html>
```
