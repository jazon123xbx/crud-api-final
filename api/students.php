<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

require_once "database.php";

$method = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {

    case "GET":
        if (isset($_GET["id"])) {
            $id = $_GET["id"];

            $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            $student = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($student) {
                echo json_encode($student);
            } else {
                echo json_encode(["message" => "Student not found"]);
            }
        } else {
            $stmt = $conn->prepare("SELECT * FROM students ORDER BY id DESC");
            $stmt->execute();

            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($students);
        }
        break;

    case "POST":
        if (
            empty($data["name"]) ||
            empty($data["email"]) ||
            empty($data["course"]) ||
            empty($data["year_level"])
        ) {
            echo json_encode(["message" => "All fields are required"]);
            exit;
        }

        $stmt = $conn->prepare("
            INSERT INTO students (name, email, course, year_level)
            VALUES (:name, :email, :course, :year_level)
        ");

        $stmt->bindParam(":name", $data["name"]);
        $stmt->bindParam(":email", $data["email"]);
        $stmt->bindParam(":course", $data["course"]);
        $stmt->bindParam(":year_level", $data["year_level"]);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Student added successfully"]);
        } else {
            echo json_encode(["message" => "Failed to add student"]);
        }
        break;

    case "PUT":
        if (!isset($_GET["id"])) {
            echo json_encode(["message" => "Student ID is required"]);
            exit;
        }

        $id = $_GET["id"];

        if (
            empty($data["name"]) ||
            empty($data["email"]) ||
            empty($data["course"]) ||
            empty($data["year_level"])
        ) {
            echo json_encode(["message" => "All fields are required"]);
            exit;
        }

        $stmt = $conn->prepare("
            UPDATE students
            SET name = :name,
                email = :email,
                course = :course,
                year_level = :year_level
            WHERE id = :id
        ");

        $stmt->bindParam(":name", $data["name"]);
        $stmt->bindParam(":email", $data["email"]);
        $stmt->bindParam(":course", $data["course"]);
        $stmt->bindParam(":year_level", $data["year_level"]);
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Student updated successfully"]);
        } else {
            echo json_encode(["message" => "Failed to update student"]);
        }
        break;

    case "DELETE":
        if (!isset($_GET["id"])) {
            echo json_encode(["message" => "Student ID is required"]);
            exit;
        }

        $id = $_GET["id"];

        $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
        $stmt->bindParam(":id", $id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Student deleted successfully"]);
        } else {
            echo json_encode(["message" => "Failed to delete student"]);
        }
        break;

    default:
        echo json_encode(["message" => "Invalid request method"]);
        break;
}
?>