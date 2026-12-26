<!DOCTYPE html>
<html lang="ja">
  <head>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'G-43LFLPHKYM');
        </script>

		<meta charset="UTF-8">
		<title></title>
		<link rel="stylesheet" href="runnable.css">
	</head>


	<body>
              <img src="data/indsearch_logo.png" align="center" style="width:300px;height:60px;"><BR>
	<?PHP
	session_start();
	require_once('conn.php');
    include('check_user.php');
	include('check_user_inactive.php');
	$username = $_SESSION['un'];
	$ename = $_SESSION['ename'];
	$role = $_SESSION['role'];
	$prog_name = $_SESSION['prog_name'];
	echo "<div style='color:#D82C08;'>&nbspWelcome ".$ename."</div>";
	echo "<div style='color:#D82C08;'>&nbspProgram : ".$prog_name."</div>";
	if ($role=="admin")
	{ ?>
        <form id="form1" name="form1" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System <sup>&#169;</sup></h2>
		<h3>Admin Menu</h3>
		<h3>Manage Users data</h3>
		<ul id="menu2" class="menu">
			<li><a href="manage_users.php?action">Add/Modify Users</a></li>
			<li><a href="manage_announcements.php?action">Manage announcements</a></li>
			<li><a href="display_announcements.php?action">Display Announcements</a></li>
       </ul>
		<h3>Manage Faculty data</h3>
		<ul id="menu2" class="menu">
			<li><a href="manage_employees.php?action">Add/Modify faculty data</a></li>
       </ul>
		<h3>Manage Students data</h3>
		<ul id="menu2" class="menu">
			<li><a href="manage_students.php?action">Add/Modify Students data</a></li>
            <li><a href="display_exemptions.php?action">Show students exemptions</a></li>
            <li><a href="post_attendance_exemptions.php?action">Update attendance exemptions</a></li>
            <li><a href="students_menu.php?action">Student related Queries</a></li>
       </ul>

		<h3>New Semester set up</h3>
		<ul id="menu3" class="menu">
			<li><a href="delete_old_trimester.php">Delete Old Trimester</a></li>
			<li><a href="import_new_batch_of_students.php">Import new batch of students</a></li>
			<li><a href="import_courses.php">Import Courses</a></li>
			<li><a href="import_faculty_allocation.php">Import Faculty Allocation</a></li>
			<li><a href="import_specialization_courses.php">Import Specialization wise Course</a></li>
			<li><a href="import_weekly_sessions.php">Import Week wise Sessions</a></li>
			<li><a href="import_seat_numbers.php">Import Seat numbers of Final Exam</a></li>
			<li><a href="manage_students_courses_batch_processing.php?action">Batch wise registration of Subjects</a></li>		
			<li><a href="import_students_courses.php">Import Student wise courses</a></li>
			<li><a href="manage_students_specializations.php?action">Update specialization of Student</a></li>		
			<li><a href="change_students_courses.php?action">Change the subject for a Student</a></li>		
			<li><a href="import_time_table.php">Import Time Tables for all programs</a></li>
			<li><a href="manage_students_courses.php?action">Individual registration of Subjects</a></li>		
			<li><a href="display_studentwise_courses.php?action">Show List of Subjects for a Student</a></li>		
			<li><a href="display_coursewise_students.php?action">Show List of Students for a Subject</a></li>		
        </ul>
		<h3>Modify courses/course allocation</h3>
		<ul id="menu4" class="menu">
			<li><a href="manage_courses.php?action">Add/Update Courses</a></li>
			<li><a href="manage_specialization_wise_courses.php?action">Add/Update Specialization Wise Courses</a></li>
			<li><a href="manage_course_allocation.php?action">Allocate Courses to Faculty</a></li>
		</ul>
        <h3>Management of Tasks and Issues</h3>
		<ul id="menu5" class="menu">
			<li><a href="report_issue.php?action">Add/Reopen Task or Issue</a></li>
			<li><a href="assign_issue.php?action">Assign Task or Issue</a></li>
			<li><a href="update_issue.php?action">Update Task or Issue</a></li>
			<li><a href="reassign_issue.php?action">Reassign Task or Issue</a></li>
			<li><a href="manage_issue_types.php?action">Manage Task or Issue types</a></li>
			<li><a href="list_closed_issues.php">List Closed Tasks or Issues</a></li>
			<li><a href="list_pending_issues.php">List Pending Tasks or Issues</a></li>
			<li><a href="list_all_issues.php?action">List/Close/Delete Tasks or Issues</a></li>
        </ul>
        <h3>Vendors and Service Providers</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_vendors.php?action">Add/Update Vendors</a></li>
			<li><a href="display_vendors.php?action">List of Vendors</a></li>
		</ul>
        <h3>Other options</h3>
		<ul id="menu8" class="menu">
			<li><a href="change_password.php">Change password</a></li>
			<li><a href="daily_sql_backup.php">Daily SQL backup</a></li>
			<li><a href="https://indsearch.edugrievance.com/">Edu Grievance Portal</a></li>
			<li><a href="show_computers_inventory.php">Computer Harware Inventory</a></li>
			<li><a href="show_licenses_amcs.php">Licenses and AMCs</a></li>
			<li><a href="show_telephone_directory.php">Indsearch Telephone Directory</a></li>
        </ul>
		<ul id="menu9" class="menu">
			<li><a href="user_login.php">Log Out</a></li>
			</ul>
		</form>
	<?PHP
	} 
	else 
        if ($role=="director")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Director Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
 			<li><a href="manage_announcements.php?action">Manage announcements</a></li>
			<li><a href="academics_menu.php?action">Academic Information</a></li>		
			<li><a href="https://drive.google.com/drive/folders/1azs9a7v_QvxAb7xc8eIgBkvRB0wtralG?usp=sharing">Quality Assurance Records </a></li>
         </ul>
		<ul id="menu2" class="menu">
			<li><a href="https://drive.google.com/open?id=1jzMv_5Nufrzhpv5kYBeF0HRGOjXwKok8">Faculty folders</a></li>
			<li><a href="employee_menu.php?action">Employee Sub Menu</a></li>		
        </ul>
		<h3>Students attendance recording and other queries</h3>
		<ul id="menu3" class="menu">
            <li><a href="manage_students_attendance_individual.php?action">Update students attendance</a></li>
            <li><a href="post_attendance_exemptions.php?action">Post attendance exemptions</a></li>
            <li><a href="display_students_attendance.php?action">Show course wise attendance</a></li>
            <li><a href="display_individual_attendance.php?action">Show individual students attendance</a></li>
            <li><a href="display_exemptions.php?action">Show students exemptions</a></li>
            <li><a href="display_attendance_below_threshold_consolidated.php?action">List of students below threshold attendance - Consolidated</a></li>
            <li><a href="students_menu.php?action">Student related Queries</a></li>
        </ul>
		<h3>Academic Administration</h3>
		<ul id="menu4" class="menu">
			<li><a href="modify_lectures.php?action">Update my Lectures Record</a></li>
			<li><a href="manage_lectures.php?action">Update Lectures Record for Any Faculty</a></li>
			<li><a href="faculty_wise_monthly_report.php?action">Faculty wise monthly report</a></li>	
			<li><a href="faculty_wise_detailed_report.php?action">Faculty wise detailed report</a></li>	
			<li><a href="faculty_wise_weekly_report.php?action">Faculty wise Weekly report</a></li>	
			<li><a href="individual_detailed_report.php">View my Detailed Report</a></li>
			<li><a href="facultywise_consolidated_report.php?action">Show my consolidated report</a></li>	
			<li><a href="weekly_report.php?action">Weekly report for all subjects</a></li>	
			<li><a href="consolidated_report.php?action">Consolidated report for all subjects</a></li>	
			<li><a href="display_facultywise_courses.php?action">Display faculty wise allotted subjects</a></li>	
 			<li><a href="manage_individual_timetable.php?action">Update my Time Table</a></li>	
 			<li><a href="faculty_wise_timetable.php?action">Display Faculty Wise Time Table</a></li>	
 			<li><a href="program_wise_timetable.php?action">Display Program Wise Time Table</a></li>	
 			<li><a href="daily_lectures_report.php?action">Display Daily Lectures Report</a></li>	
			</ul>
        <h3>Online Tutorials</h3>
		<ul id="menu5" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="select_trial_test.php">Conduct trial online tutorial/exam</a></li>
 			<li><a href="display_mock_exam_answers.php">Display Mock Exam Answers</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
			<li><a href="https://docs.google.com/spreadsheets/d/17mR9bmWJrgnvB7wS7PumI46G-R2male5r0Xt0IuMpT4/edit?usp=sharing">Display Library Assignments</a></li>
			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li> 
			<li><a href="display_assignments.php">Display Assignment/Tutorials/Exams Submissions</a></li>
			<li><a href="delete_assignment.php">Delete Assignment</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="copy_tutorial_results_to_exams.php?action">Copy Online Tutorial Results to Exams</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_consolidated_result.php?action">Display Subject wise Consolidated Result</a></li>
			<?php
			if($prog_name='MBA')
			 {
			?>
			<li><a href="dump_consolidated_result_MBA_trimester_system.php?action">Display Consolidated Result for all subjects</a></li>
            <?php
			 }
            ?>
			<li><a href="display_group_wise_total_result.php?action">Display Group wise Total Result</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
			<li><a href="display_marks_below_threshold.php">Display List of Students below threshold Marks</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
 			<li><a href="display_group_wise_grades.php">Display Semester wise Result for the Group</a></li>
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display Faculty wise Intellectual Contributions</a></li>
			<li><a href="display_all_intellectual_contributions.php?action">Display ALL Intellectual Contributions</a></li>
			<li><a href="https://scholar.google.com/citations?hl=en&user=yu4lIFYAAAAJ">Intellectual contributions by faculty members</a></li>	
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu7" class="menu">
			<h4>Alumni Record</h4>
			<li><a href="display_alumni_list.php?action">Display Alumni List</a></li>
			<h4>Update placement data</h4>
			<li><a href="manage_placement_data_companies.php?action">Update Companies Placement data</a></li>
			<li><a href="manage_internship_data_companies.php?action">Update Companies Internship data</a></li>
			<BR>
			<li><a href="manage_placement_data_students.php?action">Update Students Placement data</a></li>
			<li><a href="manage_internship_data_students.php?action">Update Students Internship data</a></li>
			<h4>Reports</h4>
			<li><a href="display_placement_data_students.php?action">Show batch wise students placement record</a></li>
			<li><a href="display_placement_summary.php">Batch wise placement summary</a></li>
			<li><a href="https://drive.google.com/drive/folders/16pJEaXrsGiJTWl1gmQiqhXZCzXH9dup2?usp=sharing">Offer letters of students</a></li>
			<li><a href="display_internship_data_students.php?action">Show batch wise students internship record</a></li>
			<li><a href="display_internship_summary.php">Batch wise internship summary</a></li>
			<BR>
			<li><a href="display_placement_data_companies.php?action">Show companies approached for placements</a></li>
			<li><a href="display_internship_data_companies.php?action">Show companies approached for internships</a></li>	
        </ul>
        <h3>Management of Tasks and Issues</h3>
		<ul id="menu5" class="menu">
			<li><a href="report_issue.php?action">Add/Reopen Task or Issue</a></li>
			<li><a href="assign_issue.php?action">Assign Task or Issue</a></li>
			<li><a href="update_issue.php?action">Update Task or Issue</a></li>
			<li><a href="reassign_issue.php?action">Reassign Task or Issue</a></li>
			<li><a href="manage_issue_types.php?action">Manage Task or Issue types</a></li>
			<li><a href="list_closed_issues.php">List Closed Tasks or Issues</a></li>
			<li><a href="list_pending_issues.php">List Pending Tasks or Issues</a></li>
			<li><a href="list_all_issues.php?action">List/Close/Delete Tasks or Issues</a></li>
        </ul>
        <h3>Other options</h3>
		<ul id="menu8" class="menu">
			<li><a href="data/NAAC">NAAC folder</a></li>
			<li><a href="manage_vendors.php?action">Add/Update Vendors</a></li>
			<li><a href="display_vendors.php?action">List of Vendors</a></li>
			<li><a href="change_password.php">Change password</a></li>
			<li><a href="https://indsearch.edugrievance.com/">Edu Grievance Portal</a></li>
			<li><a href="show_computers_inventory.php">Computer Harware Inventory</a></li>
			<li><a href="show_telephone_directory.php">Indsearch Telephone Directory</a></li>
		</ul>
		<ul id="menu9" class="menu">
			<li><a href="user_logout.php">Log Out</a></li>
		</ul>
		</form>
	<?PHP
	} 
	else 
        if ($role=="coordinator")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Coordinator Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
			<li><a href="academics_menu.php?action">Academic Information</a></li>		
			<li><a href="https://drive.google.com/drive/folders/1azs9a7v_QvxAb7xc8eIgBkvRB0wtralG?usp=sharing">Quality Assurance Records </a></li>
        </ul>
		<ul id="menu2" class="menu">
			<li><a href="employee_menu.php?action">Employee Sub Menu</a></li>		
        </ul>
		<h3>Registration of Subjects by Students</h3>
		<ul id="menu3" class="menu">
			<li><a href="manage_students_courses.php?action">Registration of Subjects</a></li>		
			<li><a href="manage_specializations.php?action">Change specialization of Student</a></li>		
			<li><a href="change_students_courses.php?action">Change the subject for a Student</a></li>		
			<li><a href="display_studentwise_courses.php?action">Show List of Subjects for a Student</a></li>		
			<li><a href="display_coursewise_students.php?action">Show List of Students for a Subject</a></li>		
        </ul>
	   <h3>Students attendance recording and other queries</h3>
		<ul id="menu4" class="menu">
            <li><a href="manage_students_attendance_individual.php?action">Update students attendance</a></li>
            <li><a href="post_attendance_exemptions.php?action">Post attendance exemptions</a></li>
            <li><a href="display_students_attendance.php?action">Show course wise attendance</a></li>
            <li><a href="display_exemptions.php?action">Show students exemptions</a></li>
            <li><a href="display_individual_attendance.php?action">Show individual students attendance</a></li>
            <li><a href="display_attendance_below_threshold_consolidated.php?action">List of students below threshold attendance - Consolidated</a></li>
 			<li><a href="display_placement_data_students.php?action">Show batch wise students placement record</a></li>
			<li><a href="display_internship_data_students.php?action">Show batch wise students internship record</a></li>
            <li><a href="students_menu.php?action">Student related Queries</a></li>
        </ul>
		<h3>Academic Administration</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_courses.php">Add/Update Courses</a></li>
			<li><a href="manage_course_allocation.php?action">Allocate Courses to Faculty</a></li>
			<li><a href="modify_lectures.php?action">Update my Lectures Record</a></li>
			<li><a href="manage_lectures.php?action">Update Lectures Record for Any Faculty</a></li>
			<li><a href="faculty_wise_monthly_report.php?action">Faculty wise monthly report</a></li>	
			<li><a href="faculty_wise_detailed_report.php?action">Faculty wise detailed report</a></li>	
			<li><a href="faculty_wise_weekly_report.php?action">Faculty wise Weekly report</a></li>	
			<li><a href="individual_detailed_report.php">View my Detailed Report</a></li>
			<li><a href="facultywise_consolidated_report.php?action">Show my consolidated report</a></li>	
			<li><a href="weekly_report.php?action">Weekly report for all subjects</a></li>	
			<li><a href="consolidated_report.php?action">Consolidated report for all subjects</a></li>	
			<li><a href="display_facultywise_courses.php?action">Display faculty wise allotted subjects</a></li>	
 			<li><a href="manage_individual_timetable.php?action">Update my Time Table</a></li>	
 			<li><a href="faculty_wise_timetable.php?action">Display Faculty Wise Time Table</a></li>	
 			<li><a href="program_wise_timetable.php?action">Display Program Wise Time Table</a></li>	
 			<li><a href="daily_lectures_report.php?action">Display Daily Lectures Report</a></li>	
			</ul>
        <h3>Online Tutorials</h3>
		<ul id="menu6" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="select_trial_test.php">Conduct trial online tutorial/exam</a></li>
 			<li><a href="display_mock_exam_answers.php">Display Mock Exam Answers</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
			<li><a href="https://docs.google.com/spreadsheets/d/17mR9bmWJrgnvB7wS7PumI46G-R2male5r0Xt0IuMpT4/edit?usp=sharing">Display Library Assignments</a></li>
			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li>
			<li><a href="display_assignments.php">Display Assignment/Tutorials/Exams Submissions</a></li>
			<li><a href="delete_assignment.php">Delete Assignment</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="copy_tutorial_results_to_exams.php?action">Copy Online Tutorial Results to Exams</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_consolidated_result.php?action">Display Subject wise Consolidated Result</a></li>
			<?php
			if($prog_name='MBA')
			 {
			?>
			<li><a href="dump_consolidated_result_MBA_trimester_system.php?action">Display Consolidated Result for all subjects</a></li>
            <?php
			 }
            ?>
			<li><a href="display_group_wise_total_result.php?action">Display Group wise Total Result</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
			<li><a href="display_marks_below_threshold.php">Display List of Students below threshold Marks</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
 			<li><a href="display_group_wise_grades.php">Display Semester wise Result for the Group</a></li>
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu7" class="menu">
			<h4>Alumni Record</h4>
			<li><a href="manage_alumni.php?action">Update Alumni Record</a></li>
			<li><a href="display_alumni_list.php?action">Display Alumni List</a></li>
			<h4>Update placement data</h4>
			<li><a href="manage_placement_data_companies.php?action">Update Companies Placement data</a></li>
			<li><a href="manage_internship_data_companies.php?action">Update Companies Internship data</a></li>
			<BR>
			<li><a href="manage_placement_data_students.php?action">Update Students Placement data</a></li>
			<li><a href="manage_internship_data_students.php?action">Update Students Internship data</a></li>
			<h4>Reports</h4>
			<li><a href="display_placement_data_students.php?action">Show batch wise students placement record</a></li>
			<li><a href="display_placement_summary.php">Batch wise placement summary</a></li>
			<li><a href="https://drive.google.com/drive/folders/16pJEaXrsGiJTWl1gmQiqhXZCzXH9dup2?usp=sharing">Offer letters of students</a></li>
			<li><a href="display_internship_data_students.php?action">Show batch wise students internship record</a></li>
			<li><a href="display_internship_summary.php">Batch wise internship summary</a></li>
			<BR>
			<li><a href="display_placement_data_companies.php?action">Show companies approached for placements</a></li>
			<li><a href="display_internship_data_companies.php?action">Show companies approached for internships</a></li>	
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display my Intellectual Contributions</a></li>
 			<li><a href="display_all_intellectual_contributions.php?action">Display ALL Intellectual Contributions</a></li>
			<li><a href="https://scholar.google.com/citations?hl=en&user=yu4lIFYAAAAJ">Intellectual contributions by faculty members</a></li>	
       </ul>
        <h3>Management of Tasks and Issues</h3>
		<ul id="menu5" class="menu">
			<li><a href="report_issue_individual.php?action">Add/Reopen Task or Issue</a></li>
			<li><a href="update_issue.php?action">Update Task or Issue</a></li>
			<li><a href="list_closed_issues_individual.php">List Closed Tasks or Issues</a></li>
			<li><a href="list_pending_issues_individual.php">List Pending Tasks or Issues</a></li>
        </ul>
        <h3>Other options</h3>
		<ul id="menu8" class="menu">
			<li><a href="manage_vendors.php?action">Add/Update Vendors</a></li>
			<li><a href="display_vendors.php?action">List of Vendors</a></li>
			<li><a href="change_password.php">Change password</a></li>
			<li><a href="https://indsearch.edugrievance.com/">Edu Grievance Portal</a></li>
			<li><a href="show_computers_inventory.php">Computer Harware Inventory</a></li>
			<li><a href="show_telephone_directory.php">Indsearch Telephone Directory</a></li>
		</ul>
		<ul id="menu9" class="menu">
			<li><a href="user_logout.php">Log Out</a></li>
		</ul>
		</form>
	<?PHP
	} 
  	else 
        if ($role=="faculty")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Employee Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
			<li><a href="academics_menu.php?action">Academic Information</a></li>		
			<li><a href="https://drive.google.com/drive/folders/1azs9a7v_QvxAb7xc8eIgBkvRB0wtralG?usp=sharing">Quality Assurance Records </a></li>
        </ul>
		<ul id="menu2" class="menu">
			<li><a href="employee_menu.php?action">Employee Sub Menu</a></li>		
               </ul>
		<h3>Students attendance recording and other queries</h3>
		<ul id="menu3" class="menu">
            <li><a href="manage_students_attendance_individual.php?action">Update students attendance</a></li>
            <li><a href="post_attendance_exemptions.php?action">Post attendance exemptions</a></li>
            <li><a href="display_students_attendance.php?action">Show course wise attendance</a></li>
			<li><a href="display_coursewise_students.php?action">Show List of Students registered for a Subject</a></li>		
 			<li><a href="display_placement_data_students.php?action">Show batch wise students placement record</a></li>
			<li><a href="display_internship_data_students.php?action">Show batch wise students internship record</a></li>
            <li><a href="students_menu.php?action">Student related Queries</a></li>
       </ul>
		<h3>Academic Administration</h3>
		<ul id="menu4" class="menu">
			<li><a href="modify_lectures.php?action">Update my Lectures Record</a></li>
			<li><a href="individual_weekly_report.php">View/Update my Weekly Report</a></li>
			<li><a href="individual_detailed_report.php">View my Detailed Report</a></li>
			<li><a href="facultywise_consolidated_report.php?action">View my consolidated report</a></li>	
			<li><a href="display_facultywise_courses.php?action">Display my allotted subjects</a></li>	
 			<li><a href="manage_individual_timetable.php?action">Update my Time Table</a></li>	
 			<li><a href="faculty_wise_timetable.php?action">Display Faculty Wise Time Table</a></li>	
 			<li><a href="program_wise_timetable.php?action">Display Program Wise Time Table</a></li>	
		</ul>
            <h3>Online Tutorials</h3>
		<ul id="menu5" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="select_trial_test.php">Conduct trial online tutorial/exam</a></li>
 			<li><a href="display_mock_exam_answers.php">Display Mock Exam Answers</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
			<li><a href="https://docs.google.com/spreadsheets/d/17mR9bmWJrgnvB7wS7PumI46G-R2male5r0Xt0IuMpT4/edit?usp=sharing">Display Library Assignments</a></li>
			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li>
			<li><a href="display_assignments.php">Display Assignment/Tutorials/Exams Submissions</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="copy_tutorial_results_to_exams.php?action">Copy Online Tutorial Results to Exams</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
 			<li><a href="display_group_wise_grades.php">Display Semester wise Result for the Group</a></li>
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display my Intellectual Contributions</a></li>
			<li><a href="display_all_intellectual_contributions.php?action">Display ALL Intellectual Contributions</a></li>
			<li><a href="https://scholar.google.com/citations?hl=en&user=yu4lIFYAAAAJ">Intellectual contributions by faculty members</a></li>	
        </ul>
        <h3>Management of Tasks and Issues</h3>
		<ul id="menu5" class="menu">
			<li><a href="report_issue_individual.php?action">Add/Reopen Task or Issue</a></li>
			<li><a href="update_issue.php?action">Update Task or Issue</a></li>
			<li><a href="list_closed_issues_individual.php">List Closed Tasks or Issues</a></li>
			<li><a href="list_pending_issues_individual.php">List Pending Tasks or Issues</a></li>
        </ul>
        <h3>Other options</h3>
		<ul id="menu7" class="menu">
			<li><a href="display_vendors.php?action">List of Vendors</a></li>
			<li><a href="change_password.php">Change password</a></li>
			<li><a href="https://indsearch.edugrievance.com/">Edu Grievance Portal</a></li>
			<li><a href="show_computers_inventory.php">Computer Harware Inventory</a></li>
			<li><a href="show_telephone_directory.php">Indsearch Telephone Directory</a></li>
		</ul>
		<ul id="menu8" class="menu">
			<li><a href="user_logout.php">Log Out</a></li>
		</ul>
		</form>
	<?PHP
	} 
  	else 
        if ($role=="placement_coordinator")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Employee Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
			<li><a href="academics_menu.php?action">Academic Information</a></li>	
			<li><a href="https://drive.google.com/drive/folders/1azs9a7v_QvxAb7xc8eIgBkvRB0wtralG?usp=sharing">Quality Assurance Records </a></li>
        </ul>
		<ul id="menu2" class="menu">
			<li><a href="employee_menu.php?action">Employee Sub Menu</a></li>		
               </ul>
		<h3>Students attendance recording and other queries</h3>
		<ul id="menu3" class="menu">
            <li><a href="manage_students_attendance_individual.php?action">Update students attendance</a></li>
            <li><a href="post_attendance_exemptions.php?action">Post attendance exemptions</a></li>
            <li><a href="display_students_attendance.php?action">Show course wise attendance</a></li>
			<li><a href="display_coursewise_students.php?action">Show List of Students registered for a Subject</a></li>		
            <li><a href="students_menu.php?action">Student related Queries</a></li>
                </ul>
		<h3>Academic Administration</h3>
		<ul id="menu4" class="menu">
			<li><a href="modify_lectures.php?action">Update my Lectures Record</a></li>
			<li><a href="individual_weekly_report.php">View/Update my Weekly Report</a></li>
			<li><a href="individual_detailed_report.php">View my Detailed Report</a></li>
			<li><a href="facultywise_consolidated_report.php?action">View my consolidated report</a></li>	
			<li><a href="display_facultywise_courses.php?action">Display my allotted subjects</a></li>	
 			<li><a href="manage_individual_timetable.php?action">Update my Time Table</a></li>	
 			<li><a href="faculty_wise_timetable.php?action">Display Faculty Wise Time Table</a></li>	
 			<li><a href="program_wise_timetable.php?action">Display Program Wise Time Table</a></li>	
		</ul>
        <h3>Online Tutorials</h3>
		<ul id="menu5" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="select_trial_test.php">Conduct trial online tutorial/exam</a></li>
 			<li><a href="display_mock_exam_answers.php">Display Mock Exam Answers</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
			<li><a href="https://docs.google.com/spreadsheets/d/17mR9bmWJrgnvB7wS7PumI46G-R2male5r0Xt0IuMpT4/edit?usp=sharing">Display Library Assignments</a></li>
			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li> 
 			<li><a href="display_assignments.php">Display Assignment/Tutorials/Exams Submissions</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="copy_tutorial_results_to_exams.php?action">Copy Online Tutorial Results to Exams</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
 			<li><a href="display_group_wise_grades.php">Display Semester wise Result for the Group</a></li>
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display my Intellectual Contributions</a></li>
			<li><a href="display_all_intellectual_contributions.php?action">Display ALL Intellectual Contributions</a></li>
			<li><a href="https://scholar.google.com/citations?hl=en&user=yu4lIFYAAAAJ">Intellectual contributions by faculty members</a></li>	
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu7" class="menu">
			<h4>Alumni Record</h4>
			<li><a href="manage_alumni.php?action">Update Alumni Record</a></li>
			<li><a href="display_alumni_list.php?action">Display Alumni List</a></li>
			<h4>Update placement data</h4>
			<li><a href="manage_placement_data_companies.php?action">Update Companies Placement data</a></li>
			<li><a href="manage_internship_data_companies.php?action">Update Companies Internship data</a></li>
			<BR>
			<li><a href="manage_placement_data_students.php?action">Update Students Placement data</a></li>
			<li><a href="manage_internship_data_students.php?action">Update Students Internship data</a></li>
			<h4>Reports</h4>
			<li><a href="display_placement_data_students.php?action">Show batch wise students placement record</a></li>
			<li><a href="display_placement_summary.php">Batch wise placement summary</a></li>
			<li><a href="https://drive.google.com/drive/folders/16pJEaXrsGiJTWl1gmQiqhXZCzXH9dup2?usp=sharing">Offer letters of students</a></li>
			<li><a href="display_internship_data_students.php?action">Show batch wise students internship record</a></li>
			<li><a href="display_internship_summary.php">Batch wise internship summary</a></li>
			<BR>
			<li><a href="display_placement_data_companies.php?action">Show companies approached for placements</a></li>
			<li><a href="display_internship_data_companies.php?action">Show companies approached for internships</a></li>	
        </ul>
        <h3>Management of Tasks and Issues</h3>
		<ul id="menu5" class="menu">
			<li><a href="report_issue_individual.php?action">Add/Reopen Task or Issue</a></li>
			<li><a href="update_issue.php?action">Update Task or Issue</a></li>
			<li><a href="list_closed_issues_individual.php">List Closed Tasks or Issues</a></li>
			<li><a href="list_pending_issues_individual.php">List Pending Tasks or Issues</a></li>
        </ul>
        <h3>Other options</h3>
		<ul id="menu8" class="menu">
			<li><a href="manage_vendors.php?action">Add/Update Vendors</a></li>
			<li><a href="display_vendors.php?action">List of Vendors</a></li>
			<li><a href="change_password.php">Change password</a></li>
			<li><a href="https://indsearch.edugrievance.com/">Edu Grievance Portal</a></li>
			<li><a href="show_computers_inventory.php">Computer Harware Inventory</a></li>
			<li><a href="show_telephone_directory.php">Indsearch Telephone Directory</a></li>
		</ul>
		<ul id="menu9" class="menu">
			<li><a href="user_logout.php">Log Out</a></li>
		</ul>
		</form>
	<?PHP
	} 
  	else 
        if ($role=="staff")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Staff Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
			<li><a href="employee_menu.php?action">Staff Sub Menu</a></li>		
            <li><a href="students_menu.php?action">Student related Queries</a></li>
 			<li><a href="faculty_wise_timetable.php?action">Display Time Table</a></li>	
        </ul>
		<h4>Placement Reports</h4>
		<ul id="menu7" class="menu">
			<li><a href="display_placement_data_students.php?action">Show batch wise students placement record</a></li>
			<li><a href="display_placement_summary.php">Batch wise placement summary</a></li>
			<li><a href="display_internship_data_students.php?action">Show batch wise students internship record</a></li>
			<li><a href="display_internship_summary.php">Batch wise internship summary</a></li>
		</ul>
        <h3>Other options</h3>
		<ul id="menu8" class="menu">
			<li><a href="display_vendors.php?action">List of Vendors</a></li>
			<li><a href="change_password.php">Change password</a></li>
		</ul>
		<ul id="menu9" class="menu">
			<li><a href="user_login.php">Log Out</a></li>
		</ul>
		</form>
	<?PHP
	} 
  	else 
        if ($role=="guest")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h2>Guest Menu</h2>
        <h3>Academic Information</h3>
		<ul id="menu1" class="menu">
			<li><a href="academics_menu_students.php?action">Academic Information</a></li>	
        </ul>
        <h3>Exit</h3>
		<ul id="menu4" class="menu">
			<li><a href="user_login.php">Log Out</a></li>
		</ul>		
        </form>
	<?PHP
	} 
  	else 
        if ($role=="placement_officer")
	{  ?>		
       <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Students Menu</h3>
        <h3>General Information</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>
            <li><a href="https://docs.google.com/forms/d/e/1FAIpQLSftXouDZA5pQeHeoX4KPKtYDvT3x9LJvhRDYqCDcZzBEHV7EA/viewform?usp=sf_link">Opinion Survey</a></li>			
			<li><a href="modify_student.php?action">Update my Profile</a></li>		
			<li><a href="academics_menu_students.php?action">Academic Information</a></li>		
 			<li><a href="program_wise_timetable.php?action">Show my Time Table</a></li>	
               </ul>
        <h3>Subjects and Attendance</h3>
		<ul id="menu2" class="menu">
<!--			<li><a href="manage_students_courses.php?action">Registration of Subjects</a></li>		-->
            <li><a href="display_studentwise_courses.php?action">Show my Registered Subjects</a></li>
            <li><a href="display_individual_attendance.php?action">Show my attendance record</a></li>
        </ul>
        <h3>Online Tutorials and Exams</h3>
		<ul id="menu3" class="menu">
 			<li><a href="select_test.php">Select and Start Tutorial</a></li><!--			<li><a href="display_individual_result.php">Display my Tutorial Results</a></li><BR> -->
<!-- 			<li><a href="display_mock_exam_answers.php">Display Mock Exam Answers</a></li> -->
            <li><a href="manage_assignments.php">Upload Tutorials/Exams</a></li>
            <li><a href="display_my_assignments.php">Display my Assignment/Exam Submissions</a></li>
			<p> </p>
<!--            <li><a href="https://script.google.com/macros/s/AKfycbxUVmVrfiG2oRXq3-E0i3CmoBgwEcfxSAfhN4Tl/exec">Upload Library Assignment</a></li>
            <p>
            <li><a href="https://script.google.com/macros/s/AKfycbxeM6q3ajy2PxfZX9OmBoYQKNibTttK8RXeuH8TKA4wVUv_zIEBBdoU0JxMfEccnJOI/exec">Upload Backlog Exam Answer Sheet</a></li> 
            </p> -->
			<p> </p>
 			<li><a href="display_student_wise_marks.php">Display my Exam Results</a></li>
<!-- 			<li><a href="display_student_wise_grades.php">Display Trimester/Semester wise Result</a></li>  -->
 			<li><a href="display_transcript.php">Display My Transcript</a></li>
 			<li><a href="display_final_exam_form.php">Show my Exam Form/Admit Card</a></li>
 			<li><a href="display_fees_and_form.php">Show my fees and admission form</a></li>
        </ul>
		<h3> Placement Cell </h3>
		<ul id="menu7" class="menu">
			<h4>Alumni Record</h4>
			<li><a href="manage_alumni.php?action">Update Alumni Record</a></li>
			<li><a href="display_alumni_list.php?action">Display Alumni List</a></li>
			<h4>Update placement data</h4>
			<li><a href="manage_placement_data_companies.php?action">Update Companies Placement data</a></li>
			<li><a href="manage_internship_data_companies.php?action">Update Companies Internship data</a></li>
			<BR>
			<li><a href="manage_placement_data_students.php?action">Update Students Placement data</a></li>
			<li><a href="manage_internship_data_students.php?action">Update Students Internship data</a></li>
 			<h4>Reports</h4>
            <li><a href="students_menu.php?action">Student related Queries</a></li>
			<li><a href="display_placement_data_students.php?action">Show batch wise students placement record</a></li>
			<li><a href="https://drive.google.com/drive/folders/16pJEaXrsGiJTWl1gmQiqhXZCzXH9dup2?usp=sharing">Offer letters of students</a></li>
			<li><a href="display_internship_data_students.php?action">Show batch wise students internship record</a></li>
			<BR>
			<li><a href="display_placement_data_companies.php?action">Show companies approached for placements</a></li>
			<li><a href="display_internship_data_companies.php?action">Show companies approached for internships</a></li>	       </ul>
        <h3>Other Options</h3>
		<ul id="menu5" class="menu">
			<li><a href="change_password.php">Change password</a></li>
			<li><a href="https://indsearch.edugrievance.com/">Edu Grievance Portal</a></li>
		</ul>
		<ul id="menu4" class="menu">
			<li><a href="user_login.php">Log Out</a></li>
		</ul>
		</form>		

	<?PHP
	} 
  	else 
        if ($role=="student" and $prog_name=="Corporate")
	{  ?>		
       <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Students Menu</h3>
        <h3>General Information</h3>
		<ul id="menu1" class="menu">
			<li><a href="academics_menu_students.php?action">Academic Information</a></li>		
               </ul>
        <h3>Online Tutorials and Exams</h3>
		<ul id="menu3" class="menu">
 			<li><a href="select_test.php">Select and Start Tutorial</a></li>
			<li><a href="display_individual_result.php">Display my Tutorial Results</a></li><BR>
        </ul>
        <h3>Other Options</h3>
		<ul id="menu5" class="menu">
			<li><a href="change_password.php">Change password</a></li>
		</ul>
		<ul id="menu4" class="menu">
			<li><a href="user_login.php">Log Out</a></li>
		</ul>
		</form>		
		<?PHP
           }
         else
          {   ?>
       <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Students Menu</h3>
        <h3>General Information</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>
<!--            <li><a href="https://docs.google.com/forms/d/e/1FAIpQLSftXouDZA5pQeHeoX4KPKtYDvT3x9LJvhRDYqCDcZzBEHV7EA/viewform?usp=sf_link">Opinion Survey</a></li>   -->
			<li><a href="modify_student.php?action">Update my Profile</a></li>		
			<li><a href="academics_menu_students.php?action">Academic Information</a></li>		
               </ul>
        <h3>Subjects and Attendance</h3>
		<ul id="menu2" class="menu">
<!--			<li><a href="manage_students_courses.php?action">Registration of Subjects</a></li>		-->
 			<li><a href="program_wise_timetable.php?action">Show my Time Table</a></li>	
            <li><a href="display_studentwise_courses.php?action">Show my Registered Subjects</a></li>
            <li><a href="display_individual_attendance.php?action">Show my attendance record</a></li>
        </ul>
        <h3>Online Tutorials and Exams</h3>
		<ul id="menu3" class="menu">
 			<li><a href="select_test.php">Select and Start Tutorial</a></li>
<!-- 			<li><a href="display_mock_exam_answers.php">Display Mock Exam Answers</a></li> -->
			<li><a href="display_individual_result.php">Display my Tutorial Results</a></li><BR>
            <li><a href="manage_assignments.php">Upload Assignment/Exam</a></li>
            <li><a href="display_my_assignments.php">Display my Assignment/Exam Submissions</a></li>
<!-- 			<p>
           <li><a href="https://script.google.com/macros/s/AKfycbxUVmVrfiG2oRXq3-E0i3CmoBgwEcfxSAfhN4Tl/exec">Upload Library Assignment</a></li>
            </p>
            <p>
            <li><a href="https://script.google.com/macros/s/AKfycbxeM6q3ajy2PxfZX9OmBoYQKNibTttK8RXeuH8TKA4wVUv_zIEBBdoU0JxMfEccnJOI/exec">Upload Backlog Exam Answer Sheet</a></li> 
            </p>  -->
			<p> </p>
 			<li><a href="display_student_wise_marks.php">Display my Exam Results</a></li>
<!-- 			<li><a href="display_student_wise_grades.php">Display Trimester/Semester wise Result</a></li>  -->
 			<li><a href="display_transcript.php">Display My Transcript</a></li>
 			<li><a href="display_final_exam_form.php">Show my Exam Form/Admit Card</a></li>
 			<li><a href="display_fees_and_form.php">Show my fees and admission form</a></li>
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu4" class="menu">
 		<li><a href="display_download_noc.php">Display and Download College NOC</a></li>
		<li><a href="manage_students_placements.php">Apply for Job Placements</a></li>
		<li><a href="https://drive.google.com/drive/folders/1-HUyivEimgGHi8HLEwXbA397zyj36zkp?usp=sharing">Career Guidance Sessions</a></li>
        </ul>
        <h3>Other Options</h3>
		<ul id="menu5" class="menu">
			<li><a href="change_password.php">Change password</a></li>
			<li><a href="https://indsearch.edugrievance.com/">Edu Grievance Portal</a></li>
		</ul>
		<ul id="menu4" class="menu">
			<li><a href="user_logout.php">Log Out</a></li>
		</ul>
		</form>
	   <?PHP } ?>
	</body>
</html>
