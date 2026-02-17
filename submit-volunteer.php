<?php
ini_set('display_errors', 0); // Disable display errors to avoid breaking JSON
header('Content-Type: application/json');

include 'db_connect.php'; // Includes $conn

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect form data
    $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : '';
    $whatsapp = isset($_POST['whatsapp']) ? $conn->real_escape_string($_POST['whatsapp']) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
    $country = isset($_POST['country']) ? $conn->real_escape_string($_POST['country']) : '';
    $state = isset($_POST['state']) ? $conn->real_escape_string($_POST['state']) : '';
    $age = isset($_POST['age']) ? $conn->real_escape_string($_POST['age']) : '';
    $gender = isset($_POST['gender']) ? $conn->real_escape_string($_POST['gender']) : '';
    $job = isset($_POST['job']) ? $conn->real_escape_string($_POST['job']) : '';
    $team = isset($_POST['team']) ? $conn->real_escape_string($_POST['team']) : '';
    $media_team_skills = isset($_POST['media-team-skills']) ? $conn->real_escape_string($_POST['media-team-skills']) : '';
    $humanResources_team_skills = isset($_POST['humanResources-team-skills']) ? $conn->real_escape_string($_POST['humanResources-team-skills']) : '';
    $finance_team_skills = isset($_POST['finance-team-skills']) ? $conn->real_escape_string($_POST['finance-team-skills']) : '';
    $projects_team_skills = isset($_POST['projects-team-skills']) ? $conn->real_escape_string($_POST['projects-team-skills']) : '';
    $more_skills = isset($_POST['more-skills']) ? $conn->real_escape_string($_POST['more-skills']) : '';
    $type = isset($_POST['type']) ? $conn->real_escape_string($_POST['type']) : '';
    $domain = isset($_POST['domain']) ? $conn->real_escape_string($_POST['domain']) : '';
    $days = "";
    $workingType = isset($_POST['workingType']) ? $conn->real_escape_string($_POST['workingType']) : '';
    $hears = isset($_POST['hearing']) ? $conn->real_escape_string($_POST['hearing']) : '';
    $suggest = isset($_POST['suggest']) ? $conn->real_escape_string($_POST['suggest']) : '';

    if (!empty($_POST['days']) && is_array($_POST['days'])) {
        $days = implode(', ', $_POST['days']);
        $days = $conn->real_escape_string($days);
    } else {
        $days = "No days selected.";
    }

    // SQL query to insert data
    $stmt = $conn->prepare("INSERT INTO volunteers (name, email, phone, whatsapp, country, state, age, gender, job, team, media_team_skills, HR_team_skills, finance_team_skills, projects_team_skills, more_skills, type, domain, days, workingType, hears, suggest) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param(
            "sssssssssssssssssssss",
            $name,
            $email,
            $phone,
            $whatsapp,
            $country,
            $state,
            $age,
            $gender,
            $job,
            $team,
            $media_team_skills,
            $humanResources_team_skills,
            $finance_team_skills,
            $projects_team_skills,
            $more_skills,
            $type,
            $domain,
            $days,
            $workingType,
            $hears,
            $suggest
        );

        try {
            $stmt->execute();
            $response = ['status' => 'success'];
        } catch (mysqli_sql_exception $e) {
            // Check for duplicate entry error code (1062)
            if ($e->getCode() === 1062) {
                $response = ['status' => 'error', 'message' => 'This email or phone number is already registered.', 'code' => 'DUPLICATE_ENTRY'];
            } else {
                $response = ['status' => 'error', 'debug' => $e->getMessage()];
            }
        }
        $stmt->close();
    } else {
        $response = ['status' => 'error', 'message' => 'Preparation error: ' . $conn->error];
    }

    $conn->close();
}
echo json_encode($response);
?>