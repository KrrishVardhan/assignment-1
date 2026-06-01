<?php
$employees = [
   [
      "name" => "Rahul Sharma",
      "pfp"=> "./assets/pfp.jpg",
      "status" => "Active",
      "workplace" => "Hybrid",
      "role" => "Developer",
      "salary" => 55000,
      "bonus" => 6000,
      "tax" => 3000,
      "experience" => "4 Years",
      "performance" => "92%",
      "access" => "Full Access"
   ],

   [
      "name" => "Priya Mehta",
      "pfp" => "./assets/pfp.jpg",
      "status" => "Active",
      "workplace" => "On-site",
      "role" => "HR",
      "salary" => 45000,
      "bonus" => 4000,
      "tax" => 2000,
      "experience" => "2 Years",
      "performance" => "81%",
      "access" => "HR Access"
   ],

   [
      "name" => "Arjun Verma",
      "pfp" => "./assets/pfp.jpg",
      "status" => "Inactive",
      "workplace" => "On-site",
      "role" => "Designer",
      "salary" => 50000,
      "bonus" => 5000,
      "tax" => 2500,
      "experience" => "3 Years",
      "performance" => "88%",
      "access" => "Project Access"
   ],

   [
      "name" => "Neha Kapoor",
      "pfp" => "./assets/pfp.jpg",
      "status" => "Leadership",
      "workplace" => "Hybrid",
      "role" => "Team Lead",
      "salary" => 70000,
      "bonus" => 9000,
      "tax" => 5000,
      "experience" => "6 Years",
      "performance" => "95%",
      "access" => "Leadership Access"
   ],

   [
      "name" => "Karan Singh",
      "pfp" => "./assets/pfp.jpg",
      "status" => "Intern",
      "workplace" => "WFH",
      "role" => "Intern",
      "salary" => 20000,
      "bonus" => 1000,
      "tax" => 500,
      "duration" => "6 Months",
      "mentorship" => "Neha Kapoor",
      "progress" => "65%",
      "access" => "Training Access"
   ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="./style/style.css">
</head>

<body>
    <header>
        <h1>Employee Workspace Portal</h1>
        <div class="green-badge">Session Active</div>
    </header>
    <main>
        <?php
            $currentEmployee = $employees[0];
        ?>
        <section class="employee-info">
            <h3>Search Employee</h3>

            <small>Employee username</small>
            <input type="text" id="search-input" placeholder="Rahul Sharma">

            <div id="employee-list">
                <ul>
                    <li>
                        <div class="employee-card">
                            <span class="employee-name">
                                <?php echo $employees[0]['name']; ?>
                            </span>
                            <span class="employee-role">
                                <?php echo $employees[0]['role']; ?>
                            </span>
                        </div><br>
                        <div class="pill green-pill">
                            <?php echo $employees[0]['status']; ?>
                        </div>
                    </li>
                    <li>
                        <div class="employee-card">
                            <span class="employee-name">
                                <?php echo $employees[1]['name']; ?>
                            </span>
                            <span class="employee-role">
                                <?php echo $employees[1]['role']; ?>
                            </span>
                        </div><br>
                        <div class="pill green-pill">
                            <?php echo $employees[1]['status']; ?>
                        </div>
                    </li>
                    <li>
                        <div class="employee-card">
                            <span class="employee-name">
                                <?php echo $employees[2]['name']; ?>
                            </span>
                            <span class="employee-role">
                                <?php echo $employees[2]['role']; ?>
                            </span>
                        </div><br>
                        <div class="pill">
                            <?php echo $employees[2]['status']; ?>
                        </div>
                    </li>
                    </li>
                    <li>
                        <div class="employee-card">
                            <span class="employee-name">
                                <?php echo $employees[3]['name']; ?>
                            </span>
                            <span class="employee-role">
                                <?php echo $employees[3]['role']; ?>
                            </span>
                        </div><br>
                        <div class="pill">
                            <?php echo $employees[3]['status']; ?>
                        </div>
                    </li>
                    <li>
                        <div class="employee-card">
                            <span class="employee-name">
                                <?php echo $employees[4]['name']; ?>
                            </span>
                            <span class="employee-role">
                                <?php echo $employees[4]['role']; ?>
                            </span>
                        </div><br>
                        <div class="pill">
                            <?php echo $employees[4]['status']; ?>
                        </div>
                    </li>
                </ul>
                <div id="buttons-panel">
                    <button id="view-details-btn" class="btn details">View Employee Details</button>
                    <button id="clear-panel-btn" class="btn">Clear Panel</button>
                </div>
            </div>
        </section>
        <section class="employee-details">
            <div id="employee-details">
                <img src="./assets/icon.svg" height="80px">
                <h3>Search an Employee</h3>
                <small>Enter an employee username to view their details and payroll information.</small>
            </div>
        </section>
    </main>
    <script>
        const employees = <?php echo json_encode($employees); ?>;
    </script>
    <script src="./scripts/script.js"></script>
</body>

</html>