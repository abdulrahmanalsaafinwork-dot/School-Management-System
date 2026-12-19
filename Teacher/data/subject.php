<?php
// Get all subjects
function getAllSubjects($conn){
   $sql = "SELECT * FROM subjects";
   $stmt = $conn->prepare($sql);
   $stmt->execute();

   if ($stmt->rowCount() >= 1) {
     return $stmt->fetchAll(PDO::FETCH_ASSOC);
   } else {
     return [];
   }
}

// Get subject by ID
function getSubjectById($subject_id, $conn){
   $sql = "SELECT * FROM subjects WHERE subject_id=?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$subject_id]);

   if ($stmt->rowCount() == 1) {
     return $stmt->fetch(PDO::FETCH_ASSOC);
   } else {
     return 0;
   }
}

// Get subjects by grade_id
// Get Subjects by Grade
function getSubjectByGrade($grade, $conn){
   $sql = "SELECT * FROM subjects
           WHERE grade=?";   // ✅ use 'grade' column from your table
   $stmt = $conn->prepare($sql);
   $stmt->execute([$grade]);

   if ($stmt->rowCount() > 0) {
     return $stmt->fetchAll();
   } else {
     return [];
   }
}

?>
