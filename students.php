            <?php
            // Start the session
            

            // Include the database connection from db.php
            include('db.php');

            // Fetch placed student details from the database
            $sql = "SELECT * FROM placed_students";
            $result = mysqli_query($conn, $sql);
            ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Placed Students</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
         
        </head>
            <body>
            <!-- Navigation Bar -->
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container-fluid">
                    <a class="navbar-brand" href="main.php">Placement Portal</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="company.php">Company</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="show_training.php">Training</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="students.php">Placed Students</a>
                            </li>
                            <li class="nav-item">
                    <a class="nav-link" href="about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact Us</a>
                </li>
                        </ul>
                    </div>
                    <div class="d-flex">
                        
                        <a href="login.php" class="btn btn-danger btn-sm">Login</a>
                    </div>
                </div>
            </nav>

            <!-- Placed Students Table -->
            <div class="container mt-5">
                <h2 class="text-center mb-4">Placed Students</h2>

                <!-- Check if there are any results to display -->
                <?php
                if (mysqli_num_rows($result) > 0) {
                    echo '<table class="table table-striped">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th scope="col">#</th>';
                    echo '<th scope="col">Student Name</th>';
                    echo '<th scope="col">Email</th>';
                    echo '<th scope="col">Mobile No.</th>';
                    echo '<th scope="col">Branch</th>';
                    echo '<th scope="col">Class</th>';
                    echo '<th scope="col">Placed Company</th>';
                    echo '<th scope="col">Package</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';

                    // Output data of each row
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $row['id'] . '</td>';
                        echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['mobile_no']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['branch']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['class']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['placed_company']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['package']) . '</td>';
                        echo '</tr>';
                    }

                    // Close the table
                    echo '</tbody>';
                    echo '</table>';
                } else {
                    echo '<p>No placed students available.</p>';
                }

                // Close the database connection
                mysqli_close($conn);
                ?>
               
                
    </div>
            </div>
            </body>
            </html>
