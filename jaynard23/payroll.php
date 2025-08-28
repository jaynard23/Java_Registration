<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Student Registration</h4>
        </div>
        <div class="card-body">
            <form action="payslip.php" method="POST">
                <!-- Full Name -->
                <div class="mb-3">
                    <label for="fullname" class="form-label">Employee Name</label>
                    <input type="text" name="employee name" id="fullname" class="form-control" placeholder="Enter your name" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Total Days of Work</label>
                    <input type="text" name="total days of work" id="email" class="form-control" placeholder="Enter your total days of work" required>
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label">daily rate</label>
                    <input type="text" name="daily rate" id="address" class="form-control"  placeholder="Enter your daily rate" required>
                </div>

                <!-- Birthdate -->
               <div class="mb-3">
                    <label for="address" class="form-label">Cash advance</label>
                    <input type="text" name="cash advance" id="address" class="form-control" placeholder="enter your cash advance" required>
                </div>


                

                <!-- Submit Button -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success">Generate payslip</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>



