<?php
// Function define karna
function checkVotingAge() {
    // $_POST se data catch karna (Name attribute match hona chahiye)
    if (isset($_POST['birth_year'])) {
        $name = $_POST['full_name'];
        $birthYear = $_POST['birth_year'];
        $currentYear = 2026;
        
        $age = $currentYear - $birthYear;

        echo "<div style='text-align: center; margin-top: 50px; font-family: Arial;'>";
        echo "<h3>User: $name</h3>";

        if ($age >= 18) {
            // Green message for 18+
            echo "<h1 style='color: green;'>Verification Successful</h1>";
            echo "<p>Welcome to the NADRA e-portal.</p>";
        } else {
            // Red message for under 18
            echo "<h1 style='color: red;'>Access Denied: Under 18</h1>";
            echo "<p>You are only $age years old.</p>";
        }
        echo "</div>";
    }
}

// Function ko call karna taaki code chale
checkVotingAge();
?>