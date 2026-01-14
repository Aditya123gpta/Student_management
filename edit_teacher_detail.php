<?php
include 'dbconnect.php';

// ======================
// CHECK TEACHER ID
// ======================
if (!isset($_GET['edit_teacher']) || empty($_GET['edit_teacher'])) {
    // Redirect to teacher list page instead of showing error
    header("Location: view_teacher.php");
    exit;
}

$edit_teacher_id = (int)$_GET['edit_teacher'];

// ======================
// FETCH TEACHER DATA
// ======================
$result = mysqli_query($conn, "SELECT * FROM teacher_detail WHERE teacher_id='$edit_teacher_id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Teacher not found in database!");
}

// ======================
// UPDATE TEACHER DATA
// ======================
if (isset($_POST['update'])) {

    $fname  = mysqli_real_escape_string($conn, $_POST['fname'] ?? '');
    $lname  = mysqli_real_escape_string($conn, $_POST['lname'] ?? '');
    $email  = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $Address = mysqli_real_escape_string($conn, $_POST['Address'] ?? '');
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate'] ?? '');
    $gender = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
    $Experience = mysqli_real_escape_string($conn, $_POST['Experience'] ?? '');
    $Qualification = mysqli_real_escape_string($conn, $_POST['Qualification'] ?? '');
    $Designation = mysqli_real_escape_string($conn, $_POST['Designation'] ?? '');
    $subject_assigned = mysqli_real_escape_string($conn, $_POST['subject_assigned'] ?? '');
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile'] ?? '');

    // IMAGE UPLOAD
    $image_sql = "";
    if (!empty($_FILES['image']['name'])) {

        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

        if (!in_array($image_ext, ['jpg', 'jpeg', 'png'])) {
            die("Invalid image format. Only jpg, jpeg, png allowed.");
        }

        $image_new = time() . '_' . $image_name;
        move_uploaded_file($image_tmp, "st_image/$image_new");

        $image_sql = ", photo='$image_new'";
    }

    $sql = "UPDATE teacher_detail SET 
            fname='$fname',
            lname='$lname',
            email='$email',
            Address='$Address',
            birthdate='$birthdate',
            gender='$gender',
            mobile='$mobile',
            Experience='$Experience',
            Qualification='$Qualification',
            Designation='$Designation',
            subject_assigned='$subject_assigned'
            $image_sql
            WHERE teacher_id='$edit_teacher_id'";

    mysqli_query($conn, $sql);

    header("Location: view_teacher.php?update_success=Teacher updated successfully");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher - Student Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        #wrap { min-height: 100vh; }
        .sidebar { width: 250px; transition: margin 0.3s ease; }
        #wrap.toggled .sidebar { margin-left: -250px; }
    </style>
</head>

<body>

<div class="d-flex" id="wrap">

    <!-- Sidebar -->
    <div class="sidebar bg-light border-right">
        <p class="text-center font-weight-bold p-3 mb-0 bg-light">Manage Students</p>
        <ul class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-user"></i> Dashboard</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-pencil"></i> Add Teacher Detail</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-eye"></i> View Teacher Detail</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-eraser"></i> Edit Teacher Detail</a>
            <a href="#" class="list-group-item list-group-item-action text-danger">Logout</a>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-fill p-4">
        <button class="btn btn-danger mb-3" id="toggler"><i class="fa fa-bars"></i></button>

        <section id="main-form">
            <h2 class="text-center text-danger pt-3 font-weight-bold">Edit Teacher Detail</h2>
            <div class="container bg-danger p-4 rounded">
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-white">First Name</label>
                                <input type="text" name="fname" class="form-control" value="<?php echo htmlspecialchars($row['fname']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Last Name</label>
                                <input type="text" name="lname" class="form-control" value="<?php echo htmlspecialchars($row['lname']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Address</label>
                                <input type="text" name="Address" class="form-control" value="<?php echo htmlspecialchars($row['Address']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Gender</label><br>
                                <input type="radio" name="gender" value="male" <?php if($row['gender']=='male') echo "checked"; ?>> Male
                                <input type="radio" name="gender" value="female" <?php if($row['gender']=='female') echo "checked"; ?>> Female
                            </div>

                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-white">Birthdate</label>
                                <input type="date" name="birthdate" class="form-control" value="<?php echo $row['birthdate']; ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Mobile</label>
                                <input type="text" name="mobile" class="form-control" value="<?php echo $row['mobile']; ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Experience</label>
                                <input type="text" name="Experience" class="form-control" value="<?php echo $row['Experience']; ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Designation</label>
                                <input type="text" name="Designation" class="form-control" value="<?php echo $row['Designation']; ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Qualification</label>
                                <input type="text" name="Qualification" class="form-control" value="<?php echo $row['Qualification']; ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Subject Assigned</label>
                                <input type="text" name="subject_assigned" class="form-control" value="<?php echo $row['subject_assigned']; ?>">
                            </div>

                            <div class="form-group">
                                <label class="text-white">Teacher Photo</label>
                                <input type="file" name="image" class="form-control-file">
                            </div>

                        </div>

                        <div class="col-12 text-center">
                            <input type="submit" name="update" value="Update Teacher" class="btn btn-success px-5 mt-3">
                        </div>

                    </div>
                </form>
            </div>
        </section>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script>
    jQuery(function($){
        $('#toggler').on('click', function(e){
            e.preventDefault();
            $('#wrap').toggleClass('toggled');
        });
    });
</script>

</body>
</html>
