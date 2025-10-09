<?php
session_start();
include "DBconnection.php";

// Redirect if no user ID in session
if(empty($_SESSION['userId']) ){
    header("Location: dashboard.php");
    exit;
}

$userId = $_SESSION['userId'];

// Handle Update
if(isset($_POST['updateUser'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $club = $_POST['club'];

    $updateQuery = "UPDATE students SET fname=?, lname=?, email=?, phone=?, club=? WHERE student_id=?";
    $stmt = mysqli_prepare($connect, $updateQuery);
    mysqli_stmt_bind_param($stmt, "sssssi", $fname, $lname, $email, $phone, $club, $userId);
    mysqli_stmt_execute($stmt);

    header("Location: view.php"); // refresh to see updated data
    exit;
}

// Handle Delete
if(isset($_POST['deleteUser'])){
    $deleteQuery = "DELETE FROM students WHERE student_id=?";
    $stmt = mysqli_prepare($connect, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);

    // Remove session and redirect to dashboard
    unset($_SESSION['userId']);
    header("Location: dashboard.php");
    exit;
}

// Fetch student data
$query = "SELECT * FROM students WHERE student_id=?";
$stmt = mysqli_prepare($connect, $query);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 1){
    $student = mysqli_fetch_assoc($result);
} else {
    echo "User not found!";
    exit;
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
      crossorigin="anonymous"
    />
    <title>BUC-View User</title>
</head>
<body>
<header class="mx-auto p-6 bg-white">
    <h1 class="font-bold text-2xl mb-2 md:text-3xl">User Management Dashboard</h1>
    <p>Manage users and view details</p>
</header>

<main class="px-6 py-8 md:px-8">
<section class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    <!-- User Details -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6">
            <h1 class="text-2xl font-semibold">User Details</h1>
            <p class="text-sm text-slate-500">View and manage user information</p>
        </div>

        <div class="flex flex-col justify-center items-center space-y-5">
            <span class="size-24 rounded-full bg-gray-300 flex justify-center items-center">
                <i class="fa-regular fa-user text-6xl text-secondary"></i>
            </span>
            <p class="font-semibold text-xl mb-6"><?php echo $student['fname'].' '.$student['lname']; ?></p>
        </div>

        <section class="px-6">
            <div class="space-x-3 mb-4">
                <span><i class="fa-solid fa-envelope text-secondary"></i></span>
                <span><?php echo $student['email']; ?></span>
            </div>
            <div class="space-x-3 mb-4">
                <span><i class="fa-solid fa-phone text-secondary"></i></span>
                <span><?php echo $student['phone']; ?></span>
            </div>
            <div class="space-x-3 mb-4">
                <span><i class="fa-solid fa-people-group text-secondary"></i></span>
                <span><?php echo $student['club']; ?></span>
            </div>
            <div class="space-x-3 mb-6">
                <span><i class="fa-solid fa-calendar text-secondary"></i></span>
                <span>Joined <?php echo $student['created_at']; ?></span>
            </div>

            <!-- Delete Form -->
           <form method="POST" onsubmit="return confirmDelete();">
                <button type="submit" name="deleteUser" class="space-x-3 flex-1 bg-red-600 rounded-md py-2 w-full text-white">
                    <span><i class="fa-regular fa-trash-can"></i></span>
                    <span>Delete</span>
                </button>
            </form>
        </section>
    </div>

    <!-- Edit User -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 space-y-1.5 text-center">
            <h1 class="text-2xl font-semibold">Edit User</h1>
            <p class="text-sm text-slate-500 mt-1.5">Update user information</p>
        </div>

        <div class="px-6 pb-6 space-y-3">
            <form method="POST">
                <div>
                    <label for="fname" class="text-secondary text-sm font-medium">First Name</label>
                    <input type="text" name="fname" id="fname" value="<?php echo $student['fname']; ?>" required
                        class="focus-visible:outline-0 border border-slate-300 px-3 py-2 w-full rounded-md mt-2 text-sm"/>
                </div>

                <div>
                    <label for="lname" class="text-secondary text-sm font-medium">Last Name</label>
                    <input type="text" name="lname" id="lname" value="<?php echo $student['lname']; ?>" required
                        class="focus-visible:outline-0 border border-slate-300 px-3 py-2 w-full rounded-md mt-2 text-sm"/>
                </div>

                <div>
                    <label for="email" class="text-secondary text-sm font-medium">Email</label>
                    <input type="email" name="email" id="email" value="<?php echo $student['email']; ?>" required
                        class="focus-visible:outline-0 border border-slate-300 px-3 py-2 w-full rounded-md mt-2 text-sm"/>
                </div>

                <div>
                    <label for="phone" class="text-secondary text-sm font-medium">Phone</label>
                    <input type="number" name="phone" id="phone" value="<?php echo $student['phone']; ?>" required
                        class="focus-visible:outline-0 border border-slate-300 px-3 py-2 w-full rounded-md mt-2 text-sm"/>
                </div>

                <div>
                    <label for="club" class="text-secondary text-sm font-medium">Club</label>
                    <select name="club" id="club" required
                        class="focus-visible:outline-0 border border-slate-300 px-3 py-2 w-full rounded-md mt-2 text-sm">
                        <option <?php if($student['club'] == 'Music Society') echo "selected"; ?>>Music Society</option>
                        <option <?php if($student['club'] == 'Tennis Club') echo "selected"; ?>>Tennis Club</option>
                        <option <?php if($student['club'] == 'Football Club') echo "selected"; ?>>Football Club</option>
                        <option <?php if($student['club'] == 'Debate Society') echo "selected"; ?>>Debate Society</option>
                        <option <?php if($student['club'] == 'Photography Club') echo "selected"; ?>>Photography Club</option>
                        <option <?php if($student['club'] == 'Art Society') echo "selected"; ?>>Art Society</option>
                        <option <?php if($student['club'] == 'Computer Science Society') echo "selected"; ?>>Computer Science Society</option>
                        <option <?php if($student['club'] == 'International Student Society') echo "selected"; ?>>International Student Society</option>
                        <option <?php if($student['club'] == 'Volunteer Society') echo "selected"; ?>>Volunteer Society</option>
                    </select>
                </div>

                <button type="submit" name="updateUser" class="mt-3 py-2 px-8 bg-black rounded-md text-white w-full">
                    Save Changes
                </button>
            </form>
        </div>
    </div>

</section>
</main>
</body>
<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete this user? This action cannot be undone.");
}
</script>
</html>
