<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #ff84b5ff, #ffcbf3ff);
    }

    .register-box {
      background-color: #fff;
      padding: 2.5rem 2rem;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
      animation: fadeIn 0.8s ease;
    }

    .register-box h1 {
      text-align: center;
      color: #c2185b;
      font-size: 1.8rem;
      margin-bottom: 1.5rem;
    }

    label {
      font-weight: 600;
      color: #444;
      display: block;
      margin-bottom: 0.4rem;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1.2rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: 0.3s;
    }

    input:focus {
      border-color: #c2185b;
      box-shadow: 0 0 6px rgba(194,24,91,0.4);
      outline: none;
    }

    input[type="submit"] {
      width: 100%;
      padding: 0.75rem;
      background-color: #c234a1;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #a41e73;
    }

    .register-box p {
      text-align: center;
      margin-top: 1rem;
      color: #555;
    }

    .register-box a {
      color: #c2185b;
      text-decoration: none;
      font-weight: bold;
    }

    .register-box a:hover {
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from {opacity:0; transform:translateY(-15px);}
      to {opacity:1; transform:translateY(0);}
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h1>Register</h1>
    <form action="proses_register.php" method="post">
      <label>Username</label>
      <input type="text" name="username">

      <label>Email</label>
      <input type="email" name="email">

      <label>Password</label>
      <input type="password" name="password">

      <input type="submit" value="Register">

      <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </form>
  </div>
</body>
</html>
