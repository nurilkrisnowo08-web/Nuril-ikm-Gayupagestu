<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Light Modern</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: #ffffff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #222;
    }

    .login-wrap {
      background: #ffffff;
      border-radius: 16px;
      padding: 40px 30px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1);
      text-align: center;
      color: #333;
    }

    h2, h3 {
      margin: 0 0 20px 0;
      font-weight: 600;
      color: #222;
    }

    .form-group {
      margin-bottom: 25px;
      text-align: left;
      position: relative;
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 14px 18px;
      border-radius: 14px;
      border: 2px solid #ccc;
      background-color: #f9f9f9;
      color: #333;
      font-size: 16px;
      transition: border-color 0.3s ease, background-color 0.3s ease;
      box-sizing: border-box;
    }

    input[type="text"]:focus, input[type="password"]:focus {
      border-color: #667eea;
      background-color: #fff;
      box-shadow: 0 0 8px rgba(102,126,234,0.3);
      outline: none;
    }

    .field-icon {
      position: absolute;
      right: 18px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #aaa;
      font-size: 18px;
    }

    a.btn-primary {
      display: block;
      background: #667eea;
      color: white;
      text-align: center;
      padding: 10px 0;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.15s ease;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    a.btn-primary:hover {
      background: linear-gradient(45deg, #FFD700, #FFC700, #FFB800);
      box-shadow: 0 6px 20px rgba(255, 215, 0, 0.8);
      transform: translateY(-3px);
      color: #222;
      text-shadow: 0 0 6px #fff8a6;
    }

    a.btn-primary:active {
      background: #b38f00;
      box-shadow: 0 3px 10px rgba(179, 143, 0, 0.7);
      transform: translateY(0);
    }

    .d-md-flex {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 15px;
    }

    /* Checkbox styling */
    .checkbox-wrap {
      position: relative;
      padding-left: 44px;
      cursor: pointer;
      font-weight: 500;
      color: #333;
      user-select: none;
      font-size: 16px;
      display: inline-flex;
      align-items: center;
      height: 28px;
    }

    .checkbox-wrap input {
      position: absolute;
      opacity: 0;
      cursor: pointer;
      height: 0;
      width: 0;
    }

    .checkbox-wrap .checkmark {
      position: absolute;
      left: 0;
      top: 50%;
      transform: translateY(-50%);
      height: 28px;
      width: 28px;
      background-color: #f0f0f0;
      border: 2px solid #999;
      border-radius: 8px;
      transition: all 0.3s ease;
      box-sizing: border-box;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .checkbox-wrap:hover .checkmark {
      border-color: #667eea;
      background-color: #eaeaea;
      box-shadow: 0 0 6px #667eea;
    }

    .checkbox-wrap .checkmark svg {
      width: 18px;
      height: 22px;
      stroke: #333;
      stroke-width: 3.5;
      stroke-linecap: round;
      stroke-linejoin: round;
      display: none;
    }

    .checkbox-wrap input:checked ~ .checkmark {
      background-color: #667eea;
      border-color: #4455c4;
      box-shadow: 0 0 10px #667eea;
    }

    .checkbox-wrap input:checked ~ .checkmark svg {
      display: block;
      stroke: #fff;
    }

    .text-md-right a {
      color: #667eea;
      font-weight: 600;
      font-size: 15px;
      text-decoration: none;
    }

    .text-md-right a:hover {
      text-decoration: underline;
    }

    .social-login {
      margin-top: 30px;
      display: flex;
      gap: 16px;
      justify-content: center;
    }

    .social-login a {
      flex: 1 1 48%;
      max-width: 48%;
      text-decoration: none;
      padding: 10px 0;
      border-radius: 12px;
      font-weight: 600;
      font-size: 14px;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .social-login a.google {
      background: #DB4437;
    }

    .social-login a.google:hover {
      background: #a3362a;
    }

    .social-login a.facebook {
      background: #1877F2;
    }

    .social-login a.facebook:hover {
      background: #0f52b5;
    }

    .social-login a i {
      font-size: 18px;
      min-width: 22px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-wrap">
    <h2>Login</h2>
    <h3>Have an account?</h3>
    <form class="signin-form" onsubmit="event.preventDefault()">
      <div class="form-group">
        <input type="text" class="form-control" placeholder="Username" required />
      </div>
      <div class="form-group" style="position:relative;">
        <input id="password-field" type="password" class="form-control" placeholder="Password" required />
        <i class="fa fa-eye field-icon toggle-password" onclick="togglePassword()" aria-hidden="true"></i>
      </div>
      <div class="form-group">
        <a href="home.php" class="btn-primary" role="button">Login</a>
      </div>
      <div class="form-group d-md-flex">
        <label class="checkbox-wrap">
          <input type="checkbox" checked />
          <span class="checkmark">
            <svg viewBox="0 0 24 24" fill="none">
              <polyline points="20 6 9 17 4 12" />
            </svg>
          </span>
          Remember Me
        </label>
        <div class="text-md-right">
          <a href="#">Forgot Password?</a>
        </div>
      </div>
    </form>

    <div class="social-login">
      <a href="#" class="google" aria-label="Sign in with Google">
        <i class="fab fa-google"></i> Sign in with Google
      </a>
      <a href="#" class="facebook" aria-label="Sign in with Facebook">
        <i class="fab fa-facebook-f"></i> Sign in with Facebook
      </a>
    </div>
  </div>

  <script>
    function togglePassword() {
      const passField = document.getElementById('password-field');
      const icon = document.querySelector('.toggle-password');
      if (passField.type === 'password') {
        passField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        passField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }
  </script>
</body>
</html>
