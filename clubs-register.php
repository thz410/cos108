<?php
include "DBconnection.php";

if (isset($_POST['register'])){
  //accept user data
  $id = $_POST["studentID"];
  $fname = $_POST["firstname"];
  $lname = $_POST["lastname"];
  $email = $_POST["email"];
  $phone = $_POST["phone"];
  $club = $_POST["club"];

  //db connection => Done

  //insert query
  $sql = "INSERT INTO students(student_id,fname,lname,email,phone,club) VALUES ($id,'$fname','$lname','$email','$phone','$club')";

  //execute
   if (mysqli_query($connect, $sql)) {
        echo "<script>
                alert('You have registered successfully!');
                window.location.href='index.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Registration failed: " . mysqli_error($connect) . "');
                window.history.back();
              </script>";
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
    <title>BUC-Clubs</title>
  </head>
  <body>
    <!-- Header Start -->
    <header
      class="px-6 h-16 bg-white flex items-center border-b border-slate-200"
    >
      <!-- Navigation Start  -->
      <nav class="flex w-full">
        <div class="flex gap-3">
          <span><i class="fa-solid fa-graduation-cap text-[32px]"></i></span>
          <h1 class="font-bold text-xl flex items-center lg:text-2xl">
            British United College
          </h1>
        </div>

        <div
          class="hidden md:flex flex-1 justify-end items-center gap-2 pr-2 font-medium text-slate-600 lg:gap-4 lg:text-xl *:hover:text-blue-700"
        >
          <a href="index.php">Home</a>
          <a href="#">About</a>
          <a href="#">Clubs & Activities</a>
          <a href="#">Contact</a>
          <a href="login.html">Admin</a>
        </div>
      </nav>
      <!-- Navigation End  -->
    </header>
    <!-- Header End -->

    <main>
      <!-- Section Start  -->
      <section class="bg-slate-50 px-6 py-16 md:px-8">
        <div class="text-center mb-8">
          <h1 class="text-3xl font-bold mb-4">Club Registration</h1>
          <p class="text-lg text-slate-600">
            Join a student club and enhance your university experience. Fill out
            the form below to get started.
          </p>
        </div>

        <div class="bg-white px-6 rounded-lg shadow-lg border border-slate-200">
          <div class="p-6 space-y-1.5">
            <h3 class="text-secondary font-semibold text-2xl">
              Registration Form
            </h3>
            <p class="text-sm text-slate-600">
              Please provide your information to register for a student club.
            </p>
          </div>

          <div class="px-6">
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" name="clubRegister" onsubmit="return validate()" method="POST" class="space-y-6">
              <h3
                class="text-secondary text-lg font-semibold border-b border-slate-200 pb-2"
              >
                Personal Information
              </h3>

              <!-- First & Last Name Start -->
              <div class="md:flex md:gap-3">
                <div class="md:flex md:flex-col md:flex-1">
                  <label for="fname" class="text-secondary text-sm font-medium"
                    >First Name *</label
                  >
                  <input type="text" name="firstname" id="fname"
                  class="focus-visible:outline-0 border border-slate-300 px-3
                  py-2 w-full rounded-md text-start mt-2 text-sm
                  focus-visible:ring-2 focus-visible:ring-slate-300
                  focus-visible:ring-offset-2 focus-visible:border-black" required>
                  
                </div>

                <div class="md:flex md:flex-col md:flex-1">
                  <label for="lname" class="text-secondary text-sm font-medium"
                    >Last Name *</label
                  >
                  <input type="text" name="lastname" id="lname" required
                  class="focus-visible:outline-0 border border-slate-300 px-3
                  py-2 w-full rounded-md text-start mt-2 text-sm
                  focus-visible:ring-2 focus-visible:ring-slate-300
                  focus-visible:ring-offset-2 focus-visible:border-black">
                </div>
              </div>
              <!-- First & Last Name End  -->

              <div>
                 
                <label for="email" class="text-secondary text-sm font-medium"
                  >Email Address *</label
                >
                 <span id="emailError" class="text-red-500 text-sm"></span>
                <input type="email" name="email" id="email" required
                class="focus-visible:outline-0 border border-slate-300 px-3 py-2
                w-full rounded-md text-start mt-2 text-sm focus-visible:ring-2
                focus-visible:ring-slate-300 focus-visible:ring-offset-2
                focus-visible:border-black">
              </div>

              <!-- Student ID & Phone Number Start  -->
              <div class="md:flex md:gap-3">
                <div class="md:flex md:flex-col md:flex-1">
                  <label
                    for="studentID"
                    class="text-secondary text-sm font-medium"
                    >Student ID *</label
                  >
                  <input type="text" name="studentID" id="studentID"
                  class="focus-visible:outline-0 border border-slate-300 px-3
                  py-2 w-full rounded-md text-start mt-2 text-sm
                  focus-visible:ring-2 focus-visible:ring-slate-300
                  focus-visible:ring-offset-2 focus-visible:border-black" required>
                </div>
                <div class="md:flex md:flex-col md:flex-1">
                  
                  <label for="phone" class="text-secondary text-sm font-medium"
                    >Phone Number *</label
                  >
                   <span id="phoneError" class="text-red-500 text-sm"></span>
                  <input type="number" name="phone" id="phone"
                  class="focus-visible:outline-0 border border-slate-300 px-3
                  py-2 w-full rounded-md text-start mt-2 text-sm
                  focus-visible:ring-2 focus-visible:ring-slate-300
                  focus-visible:ring-offset-2 focus-visible:border-black" required>
                </div>
              </div>
              <!-- Student ID & Phone Number End  -->

              <h3
                class="text-secondary text-lg font-semibold border-b border-slate-200 pb-2"
              >
                Academic Information
              </h3>

              <div class="md:flex md:gap-3">
                <div class="md:flex md:flex-col md:flex-1">
                  <label
                    for="academicYear"
                    class="text-secondary text-sm font-medium"
                    >Academic Year</label
                  >
                  <select
                    name="academicYear"
                    id="academicYear"
                    class="focus-visible:outline-0 border border-slate-300 px-3 py-2 w-full rounded-md text-start mt-2 text-sm focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 focus-visible:border-black" required
                  >
                    <option value="">Select your year</option>
                    <option value="foundation">Foundation</option>
                    <option value="diploma">Higher Diploma</option>
                    <option value="bachelor">Bachelor</option>
                  </select>
                </div>
                <div class="md:flex md:flex-col md:flex-1">
                  <label
                    for="programStudy"
                    class="text-secondary text-sm font-medium"
                    >Program of Study</label
                  >
                  <input type="text" name="studyProgram" id="programStudy"
                  placeholder="e.g., Computer Science, Business Administration"
                  class="placeholder:text-slate-500 focus-visible:outline-0
                  border border-slate-300 px-3 py-2 w-full rounded-md text-start
                  mt-2 text-sm focus-visible:ring-2 focus-visible:ring-slate-300
                  focus-visible:ring-offset-2 focus-visible:border-black" required>
                </div>
              </div>

              <h3
                class="text-secondary text-lg font-semibold border-b border-slate-200 pb-2"
              >
                Club Selection
              </h3>

              <label for="club" class="text-secondary text-sm font-medium"
                >Select Club *</label
              >
              <select
                name="club"
                id="club"
                class="focus-visible:outline-0 border border-slate-300 px-3 py-2 w-full rounded-md text-start mt-2 text-sm focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 focus-visible:border-black" required
              >
                <option value="">Choose a club to join</option>
                <option value="Music Society">Music Society</option>
                <option value="Tennis Club">Tennis Club</option>
                <option value="Football Club">Football Club</option>
                <option value="Debate Society">Debate Society</option>
                <option value="Photography Club">Photography Club</option>
                <option value="Art Society">Art Society</option>
                <option value="Computer Science Society">Computer Science Society</option>
                <option value="International Student Society">International Student Society</option>
                <option value="Volunteer Society">Volunteer Society</option>
              </select>

              <label for="experience" class="text-secondary text-sm font-medium"
                >Previous Experience (Optional)</label
              >
              <textarea
                name="experience"
                id="experience"
                rows="5"
                cols="33"
                placeholder="Tell us about any relevant experience or skills you have..."
                class="placeholder:text-slate-500 focus-visible:outline-hidden border border-slate-300 px-3 py-2 w-full rounded-md text-start mt-2 text-sm focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 focus-visible:border-black min-h-[80px]"
              ></textarea>

              <label for="why" class="text-secondary text-sm font-medium"
                >Why do you want to join this club?</label
              >
              <textarea
                name="whyjoin"
                id="why"
                rows="5"
                cols="33"
                placeholder="Share your motivation and what you hope to gain from joining.."
                class="placeholder:text-slate-500 focus-visible:outline-hidden border border-slate-300 px-3 py-2 w-full rounded-md text-start mt-2 text-sm focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 focus-visible:border-black min-h-[80px]"
              ></textarea>

              <div class="flex gap-2 items-start">
                <input type="checkbox" name="agree" id="agree" />
                <label
                  for="agree"
                  class="text-secondary text-sm cursor-pointer font-semibold"
                  >I agree to the
                  <span class="text-primary">Terms and Conditions</span> and
                  <span class="text-primary">Privacy Policy</span> *</label
                >
              </div>

              <button
                type="submit" name="register" class="py-1.5 px-4 text-lg font-semibold bg-primary hover:bg-blue-800 mt-6 mb-6 rounded-md w-full text-white"
              >
                Register for Club
              </button>
            </form>
          </div>
        </div>

        <div class="text-center pt-10">
          <span class="text-sm text-slate-500">Need help?</span>
          <a href="home.html" class="text-sm text-primary hover:text-blue-600">
            Contact our support team</a
          >
        </div>
      </section>
      <!-- Section End  -->
    </main>
   
  </body>
<script type="text/javascript">
function validate() {
  let valid = true;
  let firstErrorElement = null;

  // clear old errors
  document.getElementById("emailError").innerText = "";
  document.getElementById("phoneError").innerText = "";

  let emailFormat = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z]{2,3}$/;
  let email = document.forms["clubRegister"]["email"].value.trim();
  let phone = document.forms["clubRegister"]["phone"].value.trim();

  // email check
  if (!emailFormat.test(email)) {
    document.getElementById("emailError").innerText = "Invalid email address.";
    if (!firstErrorElement) firstErrorElement = document.getElementById("email");
    valid = false;
  }

  // phone check
  if (phone === "" || isNaN(phone)) {
    document.getElementById("phoneError").innerText = "Phone number must be numeric.";
    if (!firstErrorElement) firstErrorElement = document.getElementById("phone");
    valid = false;
  }

  // scroll to first error
  if (!valid && firstErrorElement) {
    firstErrorElement.scrollIntoView({ behavior: "smooth", block: "center" });
    firstErrorElement.focus();
  }

  return valid;
}
</script>

</html>
