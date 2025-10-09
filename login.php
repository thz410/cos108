<?php
session_start();
include "DBconnection.php";

if(isset($_SESSION['uname'])){

    header("Location: dashboard.php");
}

if (isset($_POST['login'])) {
    $uname = htmlspecialchars($_POST['username']);
    $pwd   = htmlspecialchars($_POST['password']);

    $sql    = "SELECT * FROM admins WHERE username='$uname' AND password='$pwd'";
    $result = mysqli_query($connect, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['uname'] = $uname;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="./output.css" rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
      integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <title>BUC-Login</title>
  </head>
  <body>
    <section
      class="px-6 py-6 bg-gradient-to-b from-slate-100 to-slate-200 md:px-8 min-h-screen flex flex-col items-center justify-center"
    >
      <div class="max-w-md">
        <div class="flex gap-3 justify-center">
          <span><i class="fa-solid fa-graduation-cap text-2xl"></i></span>
          <h1 class="font-bold text-2xl flex items-center mb-6 lg:text-3xl">
            British United College
          </h1>
        </div>
        <h1 class="text-center font-bold text-3xl">Administrator Login</h1>
        <p class="mt-2 text-sm text-slate-600 text-center">
          Access the administrative dashboard
        </p>

        <!-- Form Start  -->
        <!-- Main  -->
        <div class="bg-white p-6 rounded-2xl mt-8 shadow-xl">
          <!-- First Part Start -->
          <div class="flex flex-col justify-center items-center pb-6">
            <div
              class="size-12 bg-primary/20 rounded-full flex items-center justify-center mb-4"
            >
              <i class="fa-solid fa-lock text-xl"></i>
            </div>
            <h1 class="font-bold mt-1 text-2xl">Sign in</h1>
            <p class="text-sm mt-1 text-slate-600 text-center">
              Enter your administrator credentials to continue
            </p>
          </div>
          <!-- First Part End  -->

          <!-- Second Part Start  -->
          <form action="<?php echo $_SERVER['PHP_SELF']; ?>"  method="POST">
               <?php if (!empty($error)) : ?>
                <p style="color:red; font-weight:bold;font-size:13px;"><?php echo $error; ?></p>
                <?php endif; ?>
            <!-- Username  -->
            <label for="username" class="text-sm font-medium text-slate-700"
              >Username</label
            >
            <input
              type="text"
              name="username"
              id="username"
              placeholder="Enter your username"
              class="placeholder:text-slate-600 focus-visible:outline-0 border border-slate-300 px-3 py-1.5 w-full rounded-xl text-start mt-2 text-sm focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 focus-visible:border-black"
              required
            />

            <!-- Password  -->
            <label
              for="password"
              class="text-sm font-medium text-slate-700 mt-6 block"
              >Password</label
            >
            <input
              type="password"
              name="password"
              id="password"
              placeholder="Enter your password"
              class="placeholder:text-slate-600 focus-visible:outline-0 border border-slate-300 px-3 py-1.5 w-full rounded-xl text-start mt-2 text-sm focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 focus-visible:border-black"
              required
            />

            <div class="mt-6 flex justify-between items-center">
              <div class="flex gap-3">
                <input type="checkbox" name="rememberMe" id="rememberMe" />
                <label for="rememberMe" class="text-secondary text-sm"
                  >Remember me</label
                >
              </div>
              <a
                href="#"
                class="text-primary text-sm font-medium hover:text-blue-600"
                >Forgot password?</a
              >
            </div>

            <button
              type="submit" name="login" class="py-1.5 px-4 text-lg font-semibold bg-primary mt-6 mb-6 rounded-md w-full text-white"
            >
              Sign in
            </button>

            <div
              class="p-4 bg-amber-50 border border-amber-200 rounded-lg relative"
            >
              <span class="absolute top-4 left-4"
                ><i
                  class="fa-solid fa-circle-exclamation text-amber-800 text-sm"
                ></i
              ></span>
              <span class="text-sm text-amber-800 inline-block pl-7">
                This is a secure area. Only authorized personnel should access
                this login page.
              </span>
            </div>
          </form>
          <!-- Second Part End  -->
        </div>
        <!-- Form End  -->

        <div class="text-center mt-8">
          <p class="text-xs text-slate-500">
            Protected by advanced security measures
          </p>
          <a
            href="home.html"
            class="mt-2 text-sm text-primary hover:text-blue-600"
            >&#129056; Back to main website</a
          >
        </div>
      </div>
    </section>
  </body>
  <script type="text/javascript">


  </script>
</html>
