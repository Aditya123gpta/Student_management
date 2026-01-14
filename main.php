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
                <h3 class="text-center text-white pb-4 pt-2 font-weight-bold">Welcome to dashboard</h3>
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-12 m-auto ">
                        <a href='add_student.php' class="text-white text-center"><i class="fa fa-user"></i>
                        <h3>Add student details</a>
                    </div>
                    <div class="col-md-4 col-sm-4 col-12 m-auto ">
                        <a href='view_student.php' class="text-white text-center"><i class="fa fa-eye"></i>
                        <h3>View student details</a>
                    </div>
                    <div class="col-md-4 col-sm-4 col-12 m-auto ">
                        <a href='edit_student_detail.php' class="text-white text-center"><i class="fa fa-pencil"></i>
                        <h3>Edit student details</a>
                    </div>
                     <div class="col-md-4 col-sm-4 col-12 m-auto ">
                        <a href='add_teacher.php' class="text-white text-center"><i class="fa fa-user"></i>
                        <h3>Add teacher details</a>
                    </div>
                    <div class="col-md-4 col-sm-4 col-12 m-auto ">
                        <a href='view_teacher.php' class="text-white text-center"><i class="fa fa-eye"></i>
                        <h3>View teacher  details</a>
                    </div>
                    <div class="col-md-4 col-sm-4 col-12 m-auto ">
                        <a href='edit_teacher_detail.php' class="text-white text-center"><i class="fa fa-pencil"></i>
                        <h3>Edit teacher  details</a>
                    </div>
                </div>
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
