<?php
include 'dbconnect.php';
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
            <?php if (isset($_GET['update_success'])) { ?>
    <h3 class="text-center text-success">
        <?php echo htmlspecialchars($_GET['update_success']); ?>
    </h3>
<?php } ?>

<?php if (isset($_GET['delete_msg'])) { ?>
    <h3 class="text-center text-success">
        <?php echo htmlspecialchars($_GET['delete_msg']); ?>
    </h3>
<?php } ?>

<?php if (isset($_GET['update_error'])) { ?>
    <h3 class="text-center text-danger">
        <?php echo htmlspecialchars($_GET['update_error']); ?>
    </h3>
<?php } ?>


            <h2 class="text-center text-danger pt-3 font-weight-bold">Student management system</h2>
            <div class="container bg-danger" id="formsetting">
                <h3 class="text-center text-white pb-4 pt-2 font-weight-bold">View Teacher detail</h3>
                <div class="row">
                   <div class="col-md-12 col-sm-12 col-12">
                    <table class="table table-bordered text-white table-responsive">
                        <thead>
                            <tr>
                                <th>SNO.</th>
                                <th>Firstname</th>
                                <th>Lastname</th>
                                <th>Address</th>
                                <th>Email</th>
                                <th>Birthdate</th>
                                <th>Mobile</th>
                                <th>Gender</th>
                                <th>Experience</th>
                                <th>Qualification</th>
                                <th>Subject</th>
                                <th>Designation</th>
                                <th>Photo</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <?php
                        $sql="select * from teacher_detail";
                        $run=mysqli_query($conn,$sql);
                        $i=1;
                        while($row=mysqli_fetch_assoc($run))
                            {
                        ?>
                    <tbody>
                        <tr>
                            <td><?php echo $i++;  ?></td>
                            <td><?php echo $row['fname'];  ?></td>
                            <td><?php echo $row['lname'];  ?></td>
                            <td><?php echo $row['Address'];  ?></td>
                            <td><?php echo $row['email'];  ?></td>
                            <td><?php echo $row['birthdate'];  ?></td>
                            <td><?php echo $row['mobile'];  ?></td>
                            <td><?php echo $row['gender'];  ?></td>
                            <td><?php echo $row['Qualification'];  ?></td>
                            <td><?php echo $row['Experience'];  ?></td>
                            <td><?php echo $row['subject_assigned'];  ?></td>
                            <td><?php echo $row['Designation'];  ?></td>
                            <td>
                                <a href="st_image/<?php echo $row['photo']; ?>">
                            <img src="st_image/<?php echo $row['photo']; ?>" width="50" height="50"></a>

                            </td>
                            <td>
                                <a href="edit_teacher_detail.php?edit_teacher=<?php echo $row['teacher_id'];?>">Edit</a>  /
                                <a href="delete_teacher_detail.php?delete_teacher=<?php echo $row['teacher_id'];?>">Delete</a>  
                            </td>
                            </td>
                        </tr>
                    </tbody>
                    <?php } ?>
                    </table>
                </div> 
                </div>
            </div>
            </section>
    </div>

</div>
