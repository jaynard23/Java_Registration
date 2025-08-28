<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Registration Successful</h4>
        </div>
        <div class="card-body">
       
             <?php

                if ($_server["request_method"] == 'post'){
                     $fullname = $_post['employeename'];
                     $totaldays = $_post ['total days of work'];
                     $rate = $_post ['daily rate'];
                     $advance = $_post ['cash advance'];

                     $grosspay = $rate * $totaldays;

                     $tax = $grosspay * 0.02;
                     $sss = $grosspay * 0.15;
                     $pagibig = 50;                     

                    $totaldeduc = $tax + $sss + $cashadv + $pagibig;

                    $netpay = $grosspay - $totaldeduc
                } else {
                    exit;
                }




             ?>
    

            <p class="lead">Here are the details you submitted:</p>
           
            <ul class="list-group">
                <li class="list-group-item"><strong>Full Name:</strong> - </li>
                <li class="list-group-item"><strong>total days of work:</strong> - </li>
                <li class="list-group-item"><strong>daily rate:</strong> - </li>
                <li class="list-group-item"><strong>gross pay:</strong> - </li>
                <li class="list-group-item"><strong>tax:</strong> - </li>
                <li class="list-group-item"><strong>sss (1.5%):</strong> - </li>  
                <li class="list-group-item"><strong>pag ibig (1.5%):</strong> - </li>
                <li class="list-group-item"><strong>cash advance (1.5%):</strong> - </li>
                <li class="list-group-item"><strong>total deduction (1.5%):</strong> - </li>
                <li class="list-group-item"><strong>net pay (1.5%):</strong> - </li>
            </ul>

            <div class="mt-4">
                <a href="yb.php" class="btn btn-primary">Register Another Student</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>