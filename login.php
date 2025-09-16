<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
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
      /* background: linear-gradient(135deg, #c2185b, #c234a1); */
      background: linear-gradient(135deg, #ff84b5ff, #ffcbf3ff);
    }

    .login-box {
      background-color: #fff;
      padding: 2.5rem 2rem;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 380px;
      animation: fadeIn 0.8s ease;
    }

    .login-box h1 {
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
    input[type="password"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1.2rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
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

    .login-box p {
      text-align: center;
      margin-top: 1rem;
      color: #555;
    }

    .login-box a {
      color: #c2185b;
      text-decoration: none;
      font-weight: bold;
    }

    .login-box a:hover {
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from {opacity:0; transform:translateY(-15px);}
      to {opacity:1; transform:translateY(0);}
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h1>Login</h1>
    <form action="proses_login.php" method="post">
      <label>Email</label>
      <input type="text" name="email">

      <label>Password</label>
      <input type="password" name="password">

      <input type="submit" value="Simpan">
      <p>Belum punya akun? <a href="register.php">Register</a></p>
    </form>
  </div>
</body>
</html>
