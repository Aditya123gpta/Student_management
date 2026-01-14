<?php
include 'dbconnect.php';

if (isset($_POST['add'])) {

    $fname       = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname       = mysqli_real_escape_string($conn, $_POST['lname']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $Address  = mysqli_real_escape_string($conn, $_POST['Address']);
    $birthdate   = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $gender      = mysqli_real_escape_string($conn, $_POST['gender']);
    $Experience        = mysqli_real_escape_string($conn, $_POST['Experience']);
    $Qualification = mysqli_real_escape_string($conn, $_POST['Qualification']);
    $Designation      = mysqli_real_escape_string($conn, $_POST['Designation']);
    $subject_assigned       = mysqli_real_escape_string($conn, $_POST['subject_assigned']);
    $mobile      = mysqli_real_escape_string($conn, $_POST['mobile']);

    $image       = $_FILES['image']['name'];
    $image_type  = $_FILES['image']['type'];
    $image_size  = $_FILES['image']['size'];
    $image_tmp   = $_FILES['image']['tmp_name'];

    /* ✅ IMAGE VALIDATION */
    if ($image_type != 'image/jpg' && $image_type != 'image/png' && $image_type != 'image/jpeg') {
        $match_err = "Invalid image format";
    }
    else if ($image_size > 2000000) {   // 2MB
        $type_error = "Image size is larger. Image size should be less than 2MB";
    }
    else {

        move_uploaded_file($image_tmp, "st_image/$image");

        /* ✅ FIXED SQL QUERY */
        $sql = "INSERT INTO teacher_detail
        (fname, lname, Address, email, mobile, gender, Qualification, Experience, subject_assigned, Designation, birthdate, photo)
        VALUES
        ('$fname', '$lname', 'Address', '$email', '$mobile', '$gender', '$Qualification', '$Experience', '$subject_assigned', '$Designation', '$birthdate', '$image')";

        $run = mysqli_query($conn, $sql);

        if ($run) {
            $success = "Teacher data submitted successfully";
        } else {
            $error = "Unable to submit data. Please try again";
        }
    }
}
?>
























<!DOCTYPE html>
<html>
<head>
    <title>Student management system</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        #wrap {
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            transition: margin 0.3s ease;
        }
        #wrap.toggled .sidebar {
            margin-left: -250px;
        }
    </style>
</head>

<body>

<div class="d-flex" id="wrap">

    <div class="sidebar bg-light border-right">
        <p class="text-center font-weight-bold p-3 mb-0 bg-light">
            Manage Students
        </p>

        <ul class="list-group list-group-flush">
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-user"></i>Dashboard</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-pencil"></i>Add Teacher Detail</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-eye"></i>View Teacher Detail</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-eraser"></i>Edit Teacher Detail</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-pencil"></i>Add Student Detail</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-eye"></i>View Student Detail</a>
            <a href="#" class="list-group-item list-group-item-action"><i class="fa fa-eraser"></i>Edit Student Detail</a>
            <a href="#" class="list-group-item list-group-item-action text-danger">Logout</a>
        </ul>
    </div>

    <div class="flex-fill p-4">
        <button class="btn btn-danger mb-3" id="toggler">
            <i class="fa fa-bars"></i>
        </button>
        <section id="main-form">
            <h2 class="text-center text-danger pt-3 font-weight-bold">Student management system</h2>
            <div class="container bg-danger" id="formsetting">
                <h3 class="text-center text-white pb-4 pt-2 font-weight-bold">Add Teacher Detail</h3>
                <form method="post" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-5 col-sm-5 col-12 m-auto">
                        <div class="form-group">
                        <label class="text-white">First name</label>
                        <input type="text" name="fname" placeholder="Enter your first name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Email</label>
                        <input type="email" name="email" placeholder="Enter your email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Address</label>
                        <input type="text" name="Address" placeholder="Enter your Address" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Gender</label>
                        <input type="radio" name="gender" value="male" class="form-check-input ml-2">
                        <label class="form-check-label text-white pl-4">Male</label>
                        <input type="radio" name="gender" value="female" class="form-check-input ml-2">
                        <label class="form-check-label text-white pl-4">Female</label>
                    </div>
                    

                    <div class="form-group">
                        <label class="text-white">Experience</label>
                        <input type="text" name="Experience" placeholder="Enter your Experience" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Designation</label>
                        <input type="text" name="Designation" placeholder="Enter your Designation" class="form-control">
                    </div>
                    </div>
                    <div class="col-md-5 col-sm-5 col-12 m-auto">
                        <div class="form-group">
                        <label class="text-white">Last name</label>
                        <input type="text" name="lname" placeholder="Enter your last name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">birthdate</label>
                        <input type="date" name="birthdate" placeholder="Enter your Birthdate" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">mobile</label>
                        <input type="text" name="mobile" placeholder="Enter your Mobilenumber" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Qualification</label>
                        <input type="text" name="Qualification" placeholder="Enter your Qualification" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Subject</label>
                        <input type="text" name="subject_assigned" placeholder="Enter your Subject" class="form-control">
                    </div>
                    <div class="input-group">
                        <label class="text-white">Teacher Photo</label>
                        <div class="input-group-prepend"><span class="input-group-text" id="inputGroupFileAddon01">Upload</spam></div>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                            aria-describedby="inputGroupFileAddon01" name="image">
                            <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                        </div>
                    </div>
                    <input type="submit" name="add" value="Add detail" class="btn btn-success px-5 mt-2">
                    <?php
if (isset($success)) {
    echo "<span class='text-success font-weight-bold'>$success</span>";
}
?>

                    </div>
</div>
</form>      
            </div>
            </section>
    </div>

</div>

<!-- JS FILES -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

<script>
jQuery(function($) {
    $('#toggler').on('click', function(e) {
        e.preventDefault();
        $('#wrap').toggleClass('toggled');
    });
});
</script>

</body>
</html>
