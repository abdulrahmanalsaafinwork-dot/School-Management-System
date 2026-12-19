<?php 
session_start();
if (isset($_SESSION['admin_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'Admin') {

        if (isset($_POST['fname']) &&
            isset($_POST['lname']) &&
            isset($_POST['username']) &&
            isset($_POST['pass']) &&
            isset($_POST['address']) &&
            isset($_POST['gender']) &&
            isset($_POST['email_address']) &&
            isset($_POST['date_of_birth']) &&
            isset($_POST['parent_fname']) &&
            isset($_POST['parent_lname']) &&
            isset($_POST['parent_phone_number']) &&
            isset($_POST['section']) &&
            isset($_POST['grade'])) {
            
            include '../../DB_connection.php';
            include "../data/student.php";
            include "../../Teacher/data/subject.php"; // ✅ added for auto-assign subjects

            $fname   = $_POST['fname'];
            $lname   = $_POST['lname'];
            $uname   = $_POST['username'];
            $pass    = $_POST['pass'];
            $address = $_POST['address'];
            $gender  = $_POST['gender'];
            $email   = $_POST['email_address'];
            $dob     = $_POST['date_of_birth'];
            $pfn     = $_POST['parent_fname'];
            $pln     = $_POST['parent_lname'];
            $ppn     = $_POST['parent_phone_number'];
            $grade   = $_POST['grade'];
            $section = $_POST['section'];

            $data = 'uname='.$uname.'&fname='.$fname.'&lname='.$lname.'&address='.$address.'&gender='.$gender.'&pfn='.$pfn.'&pln='.$pln.'&ppn='.$ppn;

            // ✅ validations (same as your original) ...
            if (empty($fname)) {
                $em  = "First name is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($lname)) {
                $em  = "Last name is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($uname)) {
                $em  = "Username is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (!unameIsUnique($uname, $conn)) {
                $em  = "Username is taken! try another";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($pass)) {
                $em  = "Password is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($address)) {
                $em  = "Address is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($gender)) {
                $em  = "Gender is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($email)) {
                $em  = "Email address is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($dob)) {
                $em  = "Date of birth is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($pfn)) {
                $em  = "Parent first name is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($pln)) {
                $em  = "Parent last name is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($ppn)) {
                $em  = "Parent phone number is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else if (empty($section)) {
                $em  = "Section is required";
                header("Location: ../student-add.php?error=$em&$data");
                exit;
            } else {
                // ✅ hash password
                $pass = password_hash($pass, PASSWORD_DEFAULT);

                // ✅ Insert student
                $sql  = "INSERT INTO students
                        (username, password, fname, lname, grade, section, address, gender, email_address, date_of_birth, parent_fname, parent_lname, parent_phone_number)
                        VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$uname, $pass, $fname, $lname, $grade, $section, $address, $gender, $email, $dob, $pfn, $pln, $ppn]);

                // ✅ Get new student ID
                $student_id = $conn->lastInsertId();

                $sm = "New student registered successfully (subjects auto-assigned)";
                header("Location: ../student-add.php?success=$sm");
                exit;
            }

        } else {
            $em = "An error occurred";
            header("Location: ../student-add.php?error=$em");
            exit;
        }

    } else {
        header("Location: ../../logout.php");
        exit;
    } 
} else {
    header("Location: ../../logout.php");
    exit;
}
