<?php
require_once 'dbconnect.php';

if (isset($_POST['update'])) {

    if (!isset($_GET['edit_student'])) {
        header("Location: view_student.php?update_error=Invalid student ID");
        exit;
    }

    $edit_st_id = (int)$_GET['edit_student'];

    $fname        = mysqli_real_escape_string($conn, $_POST['fname']);
    $lname        = mysqli_real_escape_string($conn, $_POST['lname']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $father_name  = mysqli_real_escape_string($conn, $_POST['father_name']);
    $birthdate    = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $gender       = mysqli_real_escape_string($conn, $_POST['gender']);
    $city         = mysqli_real_escape_string($conn, $_POST['city']);
    $district     = mysqli_real_escape_string($conn, $_POST['district']);
    $nation       = mysqli_real_escape_string($conn, $_POST['nation']);
    $state        = mysqli_real_escape_string($conn, $_POST['state']);
    $mobile       = mysqli_real_escape_string($conn, $_POST['mobile']);

    if (!empty($_FILES['image']['name'])) {

        $image_name = $_FILES['image']['name'];
        $image_tmp  = $_FILES['image']['tmp_name'];
        $image_size = $_FILES['image']['size'];
        $image_ext  = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

        if (!in_array($image_ext, ['jpg','jpeg','png'])) {
            header("Location: view_student.php?update_error=Invalid image format");
            exit;
        }

        if ($image_size > 2000000) {
            header("Location: view_student.php?update_error=Image must be under 2MB");
            exit;
        }

        $image_new = time().'_'.$image_name;
        move_uploaded_file($image_tmp, "st_image/$image_new");

        $sql = "UPDATE student_detail SET
            fname='$fname', lname='$lname', email='$email',
            father_name='$father_name', birthdate='$birthdate',
            gender='$gender', mobile='$mobile',
            city='$city', district='$district',
            state='$state', nation='$nation',
            photo='$image_new'
            WHERE st_id='$edit_st_id'";
    } else {

        $sql = "UPDATE student_detail SET
            fname='$fname', lname='$lname', email='$email',
            father_name='$father_name', birthdate='$birthdate',
            gender='$gender', mobile='$mobile',
            city='$city', district='$district',
            state='$state', nation='$nation'
            WHERE st_id='$edit_st_id'";
    }

    mysqli_query($conn, $sql);

    header("Location: view_student.php?update_success=Student data updated successfully");
    exit;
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
                <h3 class="text-center text-white pb-4 pt-2 font-weight-bold">Edit student Detail</h3>
                <?php
                if(isset($_GET['edit_student'])){
                    $edit_st_id=$_GET['edit_student'];
                    $query="select *from student_detail where st_id='$edit_st_id'";
                    $run=mysqli_query($conn,$query);
                    while($row=mysqli_fetch_assoc($run))
                        {

                ?>
                <form method="post" action="" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-5 col-sm-5 col-12 m-auto">
                        <div class="form-group">
                        <label class="text-white">First name</label>
                        <input type="text" name="fname" placeholder="Enter your first name" class="form-control"
                        value="<?php echo $row['fname']; ?>">

                    </div>
                    <div class="form-group">
                        <label class="text-white">Email</label>
                        <input type="email" name="email" placeholder="Enter your email" class="form-control"
                        value="<?php echo $row['email']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Father name</label>
                        <input type="text" name="father_name" placeholder="Enter your Fathername" class="form-control"
                        value="<?php echo $row['father_name']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="text-white">Gender</label>
                        <input type="radio" name="gender" value="male" class="form-check-input ml-2"
                        <?php if($row['gender']=='male') echo "checked"; ?>>
                        <label class="form-check-label text-white pl-4">Male</label>
                        <input type="radio" name="gender" value="female" class="form-check-input ml-2"
                        <?php if($row['gender']=='female') echo "checked"; ?>>
                        <label class="form-check-label text-white pl-4">Female</label>
                    </div>
                    

                    <div class="form-group">
                        <label class="text-white">City</label>
                        <input type="text" name="city" placeholder="Enter your City name" class="form-control"
                        value="<?php echo $row['city']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="text-white">nation</label>
                        <input type="text" name="nation" placeholder="Enter your Nationality" class="form-control"
                        value="<?php echo $row['nation']; ?>">
                    </div>
                    </div>
                    <div class="col-md-5 col-sm-5 col-12 m-auto">
                        <div class="form-group">
                        <label class="text-white">Last name</label>
                        <input type="text" name="lname" placeholder="Enter your last name" class="form-control"
                        value="<?php echo $row['lname']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="text-white">birthdate</label>
                        <input type="date" name="birthdate" placeholder="Enter your Birthdate" class="form-control"
                        value="<?php echo $row['birthdate']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="text-white">mobile</label>
                        <input type="text" name="mobile" placeholder="Enter your Mobilenumber" class="form-control"
                        value="<?php echo $row['mobile']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="text-white">District</label>
                        <input type="text" name="district" placeholder="Enter your District" class="form-control"
                        value="<?php echo $row['district']; ?>">
                    </div>
                    <div class="form-group">
                        <label class="text-white">State</label>
                        <input type="text" name="state" placeholder="Enter your State" class="form-control"
                        value="<?php echo $row['state']; ?>">
                    </div>
                    <div class="input-group">
                        <label class="text-white">Student Photo</label>
                        <div class="input-group-prepend"><span class="input-group-text" id="inputGroupFileAddon01">Upload</spam></div>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                            aria-describedby="inputGroupFileAddon01" name="image">
                            <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                        </div>
                        <?php  }} ?>
                    </div>
                    <input type="submit" name="update" value="Update detail" class="btn btn-success px-5 mt-2">
                    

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


