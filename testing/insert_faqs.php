<?php
// insert_faqs.php
include 'ai_config.php';

$faqs = [
    // ==================== Admissions & Enrollment ====================
    ["Admissions & Enrollment", "How can I apply for admission?", "Go to the Admissions page on our website, fill out the online application form, and upload the required documents such as report card and birth certificate."],
    ["Admissions & Enrollment", "What are the requirements for new students?", "You’ll need a completed application form, latest report card, birth certificate, and 2x2 ID picture. Additional documents may be required depending on grade level."],
    ["Admissions & Enrollment", "Can I enroll online?", "Yes, our school offers online enrollment. Visit the Enrollment section and follow the step-by-step instructions."],
    ["Admissions & Enrollment", "When is the enrollment period?", "Enrollment usually starts in May and runs until the first week of classes. Announcements are posted on the official website and Facebook page."],

    // ==================== Tuition & Payments ====================
    ["Tuition & Payments", "How much is the tuition fee?", "Tuition fees vary by grade level and program. Please visit the Tuition Fee page or contact the Accounting Office for detailed information."],
    ["Tuition & Payments", "What payment methods are accepted?", "You may pay through bank transfer, GCash, or directly at the school cashier’s office."],
    ["Tuition & Payments", "Can I pay in installments?", "Yes, installment plans are available. You can coordinate with the Accounting Office to set up a payment schedule."],
    ["Tuition & Payments", "Where can I request an official receipt?", "Official receipts are issued by the Accounting Office after payment confirmation. For online payments, receipts are sent via email."],

    // ==================== Academics & Grades ====================
    ["Academics & Grades", "How can I view my grades?", "Log in to your Student Portal account, go to the 'Grades' section, and select the current semester or grading period."],
    ["Academics & Grades", "When are grades released?", "Grades are usually released two weeks after the end of each grading period. Notifications are posted in the portal."],
    ["Academics & Grades", "Can I request a grade correction?", "Yes. Submit a written request to your teacher or the Registrar’s Office with supporting documents."],
    ["Academics & Grades", "What should I do if I forgot my Student Portal password?", "Click the 'Forgot Password' link on the login page and follow the steps to reset your password using your registered email."],

    // ==================== School Facilities & Support ====================
    ["School Facilities & Support", "How can I contact the school?", "Go to the Home page, scroll down, and you’ll see the 'Contact Us' section. It includes our email, phone number, and Google Map location."],
    ["School Facilities & Support", "Where is the school located?", "Our campus is located at 123 College Avenue, Quezon City. The location is also shown on the 'Contact Us' page."],
    ["School Facilities & Support", "Does the school offer Wi-Fi for students?", "Yes, Wi-Fi access is available within campus premises for enrolled students with valid IDs."],
    ["School Facilities & Support", "Is there a library or online resources?", "Yes, students can access the physical library during school hours or use our e-library through the Student Portal."],

    // ==================== Accounts & Technical Support ====================
    ["Accounts & Technical Support", "How can I create a Student Portal account?", "Your Student Portal account is automatically created upon enrollment. Login credentials are sent to your registered email."],
    ["Accounts & Technical Support", "I can’t access my portal. What should I do?", "If you’re having trouble logging in, contact the IT Department through the 'Contact Us' page or email support@schoolportal.com."],
    ["Accounts & Technical Support", "Can parents also access the portal?", "Yes, parents can log in using their Parent Account to view grades, announcements, and billing information."],

    // ==================== Announcements & Events ====================
    ["Announcements & Events", "Where can I see school announcements?", "Announcements are posted on the Student Portal dashboard and on the official school Facebook page."],
    ["Announcements & Events", "How will I know about upcoming school events?", "You can check the 'Events' tab in the portal or the school bulletin board for upcoming activities and schedules."],
    ["Announcements & Events", "Do you offer scholarships or discounts?", "Yes, the school offers academic and financial assistance scholarships. Visit the Guidance Office or Scholarship page for more details."],
];

foreach ($faqs as $f) {
    $category = $conn->real_escape_string($f[0]);
    $question = $conn->real_escape_string($f[1]);
    $answer = $conn->real_escape_string($f[2]);

    $sql = "INSERT INTO faqs (category, question, answer) 
            VALUES ('$category', '$question', '$answer')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Inserted: $question <br>";
    } else {
        echo "❌ Error inserting $question: " . $conn->error . "<br>";
    }
}

$conn->close();
?>
