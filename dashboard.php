<?php
session_start();
include "DBconnection.php";

if(empty($_SESSION['uname'])){

    header("Location: login.php");
}

if(isset($_POST['userId'])){
    $_SESSION['userId'] = $_POST['userId']; // store student ID in session
    header("Location: view.php");          // redirect to view.php
    exit;
}

if(isset($_POST['logout'])){
  unset($_SESSION['uname']); // Remove the username session
  session_destroy(); // Destroy the session completely
  header('Location: login.php'); // Redirect to login page
  exit;
}




$studentQuery = "SELECT * FROM students";
$studentResult = mysqli_query($connect, $studentQuery);


$totalStudentsQuery = "SELECT COUNT(*) AS total FROM students";
$monthRegisterQuery = "SELECT COUNT(*) AS total FROM students  WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
$totalStudent = mysqli_fetch_assoc(mysqli_query($connect, $totalStudentsQuery));
$monthRegister = mysqli_fetch_assoc(mysqli_query($connect, $monthRegisterQuery));

$musicTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Music Society'";
$musicMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Music Society'";
$musicTotal = mysqli_fetch_assoc(mysqli_query($connect, $musicTotalQuery));
$musicMonth = mysqli_fetch_assoc(mysqli_query($connect, $musicMonthQuery));


$footballTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Football Club'";
$footballMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Football Club'";
$footballTotal = mysqli_fetch_assoc(mysqli_query($connect, $footballTotalQuery));
$footballMonth = mysqli_fetch_assoc(mysqli_query($connect, $footballMonthQuery));

$tennisTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Tennis Club'";
$tennisMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Tennis Club'";
$tennisTotal = mysqli_fetch_assoc(mysqli_query($connect, $tennisTotalQuery));
$tennisMonth = mysqli_fetch_assoc(mysqli_query($connect, $tennisMonthQuery));


$photographyTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Photography Club'";
$photographyMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Photography Club'";
$photographyTotal = mysqli_fetch_assoc(mysqli_query($connect, $photographyTotalQuery));
$photographyMonth = mysqli_fetch_assoc(mysqli_query($connect, $photographyMonthQuery));


$debateTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Debate Society'";
$debateMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Debate Society'";
$debateTotal = mysqli_fetch_assoc(mysqli_query($connect, $debateTotalQuery));
$debateMonth = mysqli_fetch_assoc(mysqli_query($connect, $debateMonthQuery));


$artTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Art Society'";
$artMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Art Society'";
$artTotal = mysqli_fetch_assoc(mysqli_query($connect, $artTotalQuery));
$artMonth = mysqli_fetch_assoc(mysqli_query($connect, $artMonthQuery));


$computerTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Computer Science Society'";
$computerMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Computer Science Society'";
$computerTotal = mysqli_fetch_assoc(mysqli_query($connect, $computerTotalQuery));
$computerMonth = mysqli_fetch_assoc(mysqli_query($connect, $computerMonthQuery));


$istudentTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'International Student Society'";
$istudentMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'International Student Society'";
$istudentTotal = mysqli_fetch_assoc(mysqli_query($connect, $istudentTotalQuery));
$istudentMonth = mysqli_fetch_assoc(mysqli_query($connect, $istudentMonthQuery));

$volunteerTotalQuery = "SELECT COUNT(*) AS total FROM students WHERE club = 'Volunteer Society'";
$volunteerMonthQuery = "SELECT COUNT(*) AS month_total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) AND club = 'Volunteer Society'";
$volunteerTotal = mysqli_fetch_assoc(mysqli_query($connect, $volunteerTotalQuery));
$volunteerMonth = mysqli_fetch_assoc(mysqli_query($connect, $volunteerMonthQuery));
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
    <title>BUC-Dashboard</title>
  </head>
  <body>
    <header
      class="px-6 h-16 bg-white flex items-center border-b border-slate-200"
    >
      <nav class="flex w-full">
        <div class="flex gap-3 flex-1">
          <span><i class="fa-solid fa-graduation-cap text-2xl"></i></span>
          <h1 class="font-bold text-xl flex items-center lg:text-2xl">
            BUC Admin
          </h1>
        </div>
        <form method="POST" action="" class="inline">
          <button type="submit" name="logout" class="bg-transparent border-0 p-0">
            <span
            ><i
              class="fa-solid fa-arrow-right-from-bracket text-2xl text-secondary"
            ></i
          ></span>
          </button>
        </form>
      </nav>
    </header>
    <main class="bg-slate-50 px-6 py-8 md:px-8">
      <section>
        <h1 class="text-3xl font-bold">Dashboard</h1>
        <p class="mt-2 mb-8 text-slate-600">
          Manage student club registrations and activities
        </p>
        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2">
          <div class="bg-white rounded-lg border border-slate-200 shadow-2xs">
            <div class="p-6 pb-2 flex justify-between">
              <p class="text-sm text-slate-600 font-medium">Total Students</p>
              <span
                ><i class="fa-solid fa-users text-sm text-slate-400"></i
              ></span>
            </div>
            <div class="px-6 pb-6">
              <h1 class="text-2xl font-bold"><?php echo $totalStudent['total'];?></h1>
              <p class="text-xs text-slate-500">+12% from last month</p>
            </div>
          </div>

          <!-- <div class="bg-white rounded-lg border border-slate-200 shadow-2xs">
            <div class="p-6 pb-2 flex justify-between">
              <p class="text-sm text-slate-600 font-medium">Active Clubs</p>
              <span
                ><i class="fa-solid fa-calendar text-sm text-slate-400"></i
              ></span>
            </div>
            <div class="px-6 pb-6">
              <h1 class="text-2xl font-bold">24</h1>
              <p class="text-xs text-slate-500">2 new this semester</p>
            </div>
          </div> -->

          <div class="bg-white rounded-lg border border-slate-200 shadow-2xs">
            <div class="p-6 pb-2 flex justify-between">
              <p class="text-sm text-slate-600 font-medium">
                New Registrations
              </p>
              <span
                ><i class="fa-solid fa-user-plus text-sm text-slate-400"></i
              ></span>
            </div>
            <div class="px-6 pb-6">
              <h1 class="text-2xl font-bold"><?php echo $monthRegister['total'];?></h1>
              <p class="text-xs text-slate-500">This month</p>
            </div>
          </div>

          <!-- <div class="bg-white rounded-lg border border-slate-200 shadow-2xs">
            <div class="p-6 pb-2 flex justify-between">
              <p class="text-sm text-slate-600 font-medium">Engagement Rate</p>
              <span
                ><i
                  class="fa-solid fa-arrow-trend-up text-sm text-slate-400"
                ></i
              ></span>
            </div>
            <div class="px-6 pb-6">
              <h1 class="text-2xl font-bold">87%</h1>
              <p class="text-xs text-slate-500">+5% from last month</p>
            </div>
          </div> -->
        </div>
      </section>

      <section class="grid grid-cols-1 lg:grid-cols-3 gap-5 max-h-[80vh]">
        <div class="bg-white rounded-lg lg:col-span-2">
          <div class="p-6">
            <h1 class="text-2xl font-semibold">Recent Registrations</h1>
            <p class="text-sm text-slate-500">
              Latest student club registration requests
            </p>
          </div>

          <div class="px-6 pb-4 overflow-auto max-h-[492px]">
            <table class="w-full">
              <thead class="w-full">
                <tr
                  class="*:text-start *:text-slate-500 *:text-sm *:font-medium *:p-3 border-b border-slate-300"
                >
                  <th>Student</th>
                  <th>Phone Number</th>
                  <th>Club</th>
                  <th>Date</th>
                  <th>Actions</th>
                </tr>
              </thead>

              <tbody class="w-full">
                <?php
                    if(mysqli_num_rows($studentResult) > 0){
                        while($student = mysqli_fetch_assoc($studentResult)){
    

                            echo '<tr class="*:p-3 *:text-sm border-b border-slate-300">';
                            echo '<td>
                                    <p class="font-medium">'.$student['fname'].' '.$student['lname'].'</p>
                                    <p class="text-slate-500">'.$student['email'].'</p>
                                  
                                  </td>';
                            echo '<td><p class="font-medium">'.$student['phone'].'</p></td>';
                            echo '<td><p class="font-medium">'.$student['club'].'</p></td>';
                            echo '<td><p>'.$student['created_at'].'</p></td>';
                            echo '<td>
                                    <form method="POST" action="">
                                        <input type="hidden" name="userId" value="'.$student['student_id'].'">
                                          <button type="submit" class="font-medium px-3 py-1.5 border border-slate-300 rounded-md text-secondary">
                                              View
                                          </button>
                                    </form>
                                  </td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center text-slate-500">No students found</td></tr>';
                    }
                ?>

                
              </tbody>
            </table>
          </div>
        </div>

        <div class="bg-white rounded-lg">
          <div class="p-6 space-y-1.5">
            <h1 class="text-2xl font-semibold">Club Statics</h1>
            <p class="text-sm text-slate-500 mt-1.5">
              Overview of all student clubs
            </p>
          </div>

          <div class="px-6 pb-6 space-y-3  max-h-[492px] overflow-auto">
            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Music Society</h3>
                <p class="text-sm text-slate-500"><?php echo $musicTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="text-sm font-medium text-green-600">+<?php echo $musicMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Football Club</h3>
                <p class="text-sm text-slate-500"><?php echo $footballTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="text-sm font-medium text-green-600">+<?php echo $footballMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Tennis Club</h3>
                <p class="text-sm text-slate-500"><?php echo $tennisTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="text-sm font-medium text-green-600">+<?php echo $tennisMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Photography Club</h3>
                <p class="text-sm text-slate-500"><?php echo $photographyTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="texxt-sm font-medium text-green-600">+<?php echo $photographyMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Debate Society</h3>
                <p class="text-sm text-slate-500"><?php echo $debateTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="texxt-sm font-medium text-green-600">+<?php echo $debateMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Art Society</h3>
                <p class="text-sm text-slate-500"><?php echo $artTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="texxt-sm font-medium text-green-600">+<?php echo $artMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Computer Science Society</h3>
                <p class="text-sm text-slate-500"><?php echo $computerTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="texxt-sm font-medium text-green-600">+<?php echo $computerMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>


            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">International Student Society</h3>
                <p class="text-sm text-slate-500"><?php echo $istudentTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="texxt-sm font-medium text-green-600">+<?php echo $istudentMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            <div
              class="bg-slate-50 rounded-lg p-3 flex justify-between items-center"
            >
              <div>
                <h3 class="text-secondary font-medium">Volunteer Society</h3>
                <p class="text-sm text-slate-500"><?php echo $volunteerTotal['total']; ?> members</p>
              </div>
              <div class="flex flex-col items-end">
                <p class="texxt-sm font-medium text-green-600">+<?php echo $volunteerMonth['month_total']; ?></p>
                <p class="text-xs text-slate-500">this month</p>
              </div>
            </div>

            
          </div>
        </div>
      </section>

      <!-- <section class="p-6 bg-white rounded-lg">
        <div class="pb-6">
          <h1 class="text-2xl font-semibold">Quick Actions</h1>
          <p class="mt-1.5 text-sm text-slate-500">
            Common administrative tasks
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="bg-primary rounded-lg w-full text-center space-y-1.5">
            <span
              ><i class="fa-solid fa-user-plus text-white text-sm"></i
            ></span>
            <p class="text-white font-semibold text-sm">Add New Club</p>
          </div>
        </div>
      </section> -->
    </main>
  </body>
</html>
