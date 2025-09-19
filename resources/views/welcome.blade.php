<!DOCTYPE html>
<!-- Coding By CodingNepal - codingnepalweb.com -->
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- ===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
    <!-- ===== CSS ===== -->
    <link rel="stylesheet" href="css/register.css" />
    <title>Task.cm | Login & Registration Form</title>
      <!-- Favicons -->
  <link href="img/fcon.png" rel="icon">
  </head>
  <body>
    <div class="container @if($errors->any()) active @endif">
        <!-- Logo -->
        <div class="logo-container">
            <img src="img/logo.png" alt="Logo" class="logo" />
          </div>


      <div class="forms">
        <div class="form login">
          <span class="title">Login</span>

            <!-- Display error message -->
    @if ($errors->any())
        <div class="error-messages">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

{{-- -----------------------login form------------ --}}

          <form action="{{ route('login') }}" method="POST">
            @csrf

            <div id="login_form" class="input-field">
                <!--email---->
              <input type="text" name="email" placeholder="Enter your email" required />
              <i class="uil uil-envelope icon"></i>
            </div>
            <div class="input-field">
                <!--password---->
              <input type="password" class="password" name="password" placeholder="Enter your password" required />
              <i class="uil uil-lock icon"></i>
              <i class="uil uil-eye-slash showHidePw"></i>
            </div>
            <div class="checkbox-text">
              <div class="checkbox-content">
                <input type="checkbox" id="logCheck" />
                <label for="logCheck" class="text">Remember me</label>
              </div>
              <a href="#" class="text">Forgot password?</a>
            </div>


            {{-- <div class="social-login">
                <p>Login with</p>
                <div class="social-buttons">
                <button class="social-btn facebook"><i class="uil uil-facebook-f"></i> Facebook</button>
                <button class="social-btn google"><i class="uil uil-google"></i> Google</button>
                </div>
            </div> --}}



            <div class="input-field button">
               <input type="submit" value="Login" />
            </div>

          </form>
          <div class="login-signup">
            <span class="text"
              >Not a member?
              <a href="#" class="text signup-link">Signup Now</a>
            </span>
          </div>
        </div>



        <!-- Registration Form -->
        <div class="form signup">
          <span class="title">Registration</span>
          @if ($errors->any())
          <div class="error-messages">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif

      <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="input-field">
                 <!-- Input for  Name -->

              <input type="text" name='name' placeholder="Enter your name"
              required />
              <i class="uil uil-user"></i>
            </div>


            <div class="input-field">
                <!-- Input for Email -->
              <input type="text" name='email' placeholder="Enter your email" required />
              <i class="uil uil-envelope icon"></i>
            </div>


            <div class="input-field">
                <!-- Input for Password -->
              <input type="password" name="password" class="password" placeholder="Create a password" required autocomplete="new-password" />
              <i class="uil uil-lock icon"></i>
            </div>

            <div class="input-field">
                  <!-- Input for Confirm Password -->
              <input type="password" class="password" name="password_confirmation" placeholder="Confirm a password" required autocomplete="new-password" />
              <i class="uil uil-lock icon"></i>
              <i class="uil uil-eye-slash showHidePw"></i>
            </div>
            <div class="checkbox-text">
              <div class="checkbox-content">
                <input type="checkbox" id="termCon" required />
                <label for="termCon" class="text"><a href="https://www.facebook.com/legal/terms/">I accepted all terms and conditions</a></label  >
              </div>

            </div>
             <!-- Submit button -->
            <div class="input-field button">
              <input type="submit" name="submit" value="Signup" />
            </div>
          </form>
          <div class="login-signup">
            <span class="text"
              >Already a member?
              <a href="#" class="text login-link">Login Now</a>
            </span>
          </div>
        </div>
      </div>
    </div>
    <script src="js/register.js"></script>
  </body>
</html>


