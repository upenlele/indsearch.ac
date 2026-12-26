<!DOCTYPE html>
<html lang="ja">
  <head>
  	<meta charset="UTF-8">
		<title></title>
		<link rel="stylesheet" href="runnable.css">
	</head>
	<body>
              <img src="/data/indsearch_logo.png" align="center" style="width:300px;height:60px;">
	<?PHP
	session_start();
	require_once('conn.php');
	$username = $_SESSION['un'];
	$ename = $_SESSION['ename'];
	$role = $_SESSION['role'];
	echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspWelcome ".$ename."</br>";
	if ($role=="admin")
	{ ?>
        <form id="form1" name="form1" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Admin Menu</h3>
		<h3>Faculty and Staff Record</h3>
		<ul id="menu2" class="menu">
			<li><a href="send_mail.php">Send test mail</a></li>
			<li><a href="manage_users.php?action">Manage Users</a></li>
			<li><a href="manage_employees.php?action">Manage Employee data</a></li>
			<li><a href="https://drive.google.com/open?id=1jzMv_5Nufrzhpv5kYBeF0HRGOjXwKok8">Faculty folders</a></li>
			<li><a href="manage_students.php?action">Manage Students</a></li>
			<li><a href="manage_announcements.php?action">Manage announcements</a></li>
			<li><a href="search_employees.php?action">Telephone Directory</a></li>
			<li><a href="display_announcements.php?action">Display Announcements</a></li>
 			<li><a href="academics_menu.php?action">Acadmic Information</a></li>		
       </ul>
		<h3>Students attendance recording and other queries</h3>
		<ul id="menu3" class="menu">
            <li><a href="manage_students_attendance.php?action">Update students attendance</a></li>
            <li><a href="add_students_attendance_individual.php?action">Add individual student's attendance</a></li>
            <li><a href="display_students_attendance.php?action">Show course wise attendance</a></li>
            <li><a href="display_individual_attendance.php?action">Show individual students attendance</a></li>
            <li><a href="display_exemptions.php?action">Show students exemptions</a></li>
            <li><a href="post_attendance_exemptions.php?action">Update attendance exemptions</a></li>
            <li><a href="display_attendance_below_threshold_consolidated.php?action">List of students below threshold attendance - Consolidated</a></li>
			<li><a href="manage_students_courses.php?action">Registration of Subjects</a></li>		
			<li><a href="manage_students_courses_batch_processing.php?action">Batch wise Registration of Subjects</a></li>		
			<li><a href="manage_specializations.php?action">Change specialization of Student</a></li>		
			<li><a href="change_students_courses.php?action">Change the subject for a Student</a></li>		
			<li><a href="display_studentwise_courses.php?action">Show List of Subjects for a Student</a></li>		
			<li><a href="display_coursewise_students.php?action">Show List of Students for a Subject</a></li>		
            <li><a href="students_menu.php?action">Student related Queries</a></li>
        </ul>
		<h3>Academic Administration</h3>
		<ul id="menu4" class="menu">
			<li><a href="manage_courses.php">Add/Update Courses</a></li>
			<li><a href="manage_course_allocation.php?action">Allocate Courses to Faculty</a></li>
			<li><a href="manage_lectures.php">Update Lectures Record</a></li>
			<li><a href="faculty_wise_detailed_report.php?action">Faculty wise detailed report</a></li>	
			<li><a href="faculty_wise_weekly_report.php?action">Faculty wise Weekly report</a></li>	
			<li><a href="weekly_report.php?action">Weekly report for all subjects</a></li>	
			<li><a href="consolidated_report.php?action">Consolidated report for all subjects</a></li>	
			<li><a href="display_facultywise_courses.php?action">Display faculty wise allotted subjects</a></li>	
			</ul>
        <h3>Other information</h3>
		<ul id="menu5" class="menu">
            <li><a href="https://drive.google.com/open?id=1BRbTBOeE6SiWA0rF80vYArww2Fp-Qeqh">Link to Google Drive</a></li> 		
			<li><a href="data/Information about system.html">Information about the System</a></li>
			</ul>
        <h3>Online Tutorials</h3>
		<ul id="menu6" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li>
			<li><a href="display_assignments.php">Display Assignment Submissions</a></li>
			<li><a href="delete_assignment.php">Delete Assignment</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu7" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="copy_tutorial_results_to_exams.php?action">Copy Online Tutorial Results to Exams</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_consolidated_result.php?action">Display Subject wise Consolidated Result</a></li>
			<li><a href="display_group_wise_total_result.php?action">Display Group wise Total Result</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
			<li><a href="display_marks_below_threshold.php">Display List of Students below threshold Marks</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
 			<li><a href="display_group_wise_grades.php">Display Semester wise Result for the Group</a></li>
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu7" class="menu">
			<li><a href="manage_companies.php?action">Add/Update Companies</a></li>
			<li><a href="manage_placement_activities.php?action">Update Placement Activities</a></li>
			<li><a href="display_company_list.php?action">Display List of Companies</a></li>
			<li><a href="display_placement_activities.php?action">Display List of Activities</a></li>
			<li><a href="display_placement_budget.php?action">Display budget versus actuals</a></li>
			<p> </p>
			<li><a href="manage_students.php?action">Update Students Profiles</a></li>
			<li><a href="display_current_students_list.php?action">Display Current Students Profiles</a></li>
			<li><a href="display_alumni_list.php?action">Display Alumni</a></li>
			<p> </p>
			<li><a href="manage_jobs_offered.php?action">Add/Update Jobs offered by Companies</a></li>
			<li><a href="manage_students_placements.php?action">Add/Update Students Placements</a></li>
			<p> </p>
			<li><a href="display_overall_placement_report.php?action">Show Overall placement report</a></li>
			<li><a href="display_specialization_wise_jobs.php?action">Show Specialization wise Jobs offered</a></li>
			<li><a href="display_companywise_placement_status.php?action">Show Company wise placement status</a></li>
			<li><a href="display_placed_students.php?action">Show list of placed students</a></li>
			<li><a href="display_unplaced_students.php?action">Show list of students awaiting placement</a></li>
			<li><a href="display_placement_status_of_all_students.php?action">Show placement status of all students</a></li>
			<li><a href="display_student_wise_placement_report.php?action">Show student wise placement report</a></li>
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display Faculty wise Intellectual Contributions</a></li>
			<li><a href="display_all_intellectual_contributions.php?action">Display ALL Intellectual Contributions</a></li>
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
        <h3>Special functions</h3>
		<ul id="menu8" class="menu">
			<li><a href="change_password.php">Change password</a></li>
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
			<li><a href="academics_menu.php?action">Acadmic Information</a></li>		
         </ul>
		<ul id="menu2" class="menu">
			<li><a href="https://drive.google.com/open?id=1jzMv_5Nufrzhpv5kYBeF0HRGOjXwKok8">Faculty folders</a></li>
			<li><a href="employee_menu.php?action">Employee Sub Menu</a></li>		
        </ul>
		<h3>Students attendance recording and other queries</h3>
		<ul id="menu3" class="menu">
            <li><a href="manage_students_attendance_individual.php?action">Update students attendance</a></li>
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
			<li><a href="faculty_wise_detailed_report.php?action">Faculty wise detailed report</a></li>	
			<li><a href="faculty_wise_weekly_report.php?action">Faculty wise Weekly report</a></li>	
			<li><a href="facultywise_consolidated_report.php?action">Show my consolidated report</a></li>	
			<li><a href="weekly_report.php?action">Weekly report for all subjects</a></li>	
			<li><a href="consolidated_report.php?action">Consolidated report for all subjects</a></li>	
			<li><a href="display_facultywise_courses.php?action">Display faculty wise allotted subjects</a></li>	
			</ul>
        <h3>Online Tutorials</h3>
		<ul id="menu5" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
<!--			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li> -->
			<li><a href="display_assignments.php">Display Assignment Submissions</a></li>
			<li><a href="delete_assignment.php">Delete Assignment</a></li>
         </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_consolidated_result.php?action">Display Subject wise Consolidated Result</a></li>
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
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu7" class="menu">
			<li><a href="display_company_list.php?action">Display List of Companies</a></li>
			<li><a href="manage_placement_activities.php?action">Update Placement Activities</a></li>
			<li><a href="display_placement_activities.php?action">Display List of Activities</a></li>
			<li><a href="display_placement_budget.php?action">Display budget versus actuals</a></li>
            <p>  </p>
			<li><a href="display_overall_placement_report.php?action">Show Overall placement report</a></li>
			<li><a href="display_specialization_wise_jobs.php?action">Show Specialization wise Jobs offered</a></li>
			<li><a href="display_companywise_placement_status.php?action">Show Company wise placement status</a></li>
			<li><a href="display_placed_students.php?action">Show list of placed students</a></li>
			<li><a href="display_unplaced_students.php?action">Show list of students awaiting placement</a></li>
			<li><a href="display_placement_status_of_all_students.php?action">Show placement status of all students</a></li>
			<li><a href="display_student_wise_placement_report.php?action">Show student wise placement report</a></li>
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
        if ($role=="coordinator")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Coordinator Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
			<li><a href="academics_menu.php?action">Acadmic Information</a></li>		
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
            <li><a href="post_attendance_exemptions.php?action">Update attendance exemptions</a></li>
            <li><a href="display_students_attendance.php?action">Show course wise attendance</a></li>
            <li><a href="display_exemptions.php?action">Show students exemptions</a></li>
            <li><a href="display_individual_attendance.php?action">Show individual students attendance</a></li>
            <li><a href="display_attendance_below_threshold_consolidated.php?action">List of students below threshold attendance - Consolidated</a></li>
            <li><a href="students_menu.php?action">Student related Queries</a></li>
        </ul>
		<h3>Academic Administration</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_courses.php">Add/Update Courses</a></li>
			<li><a href="manage_course_allocation.php?action">Allocate Courses to Faculty</a></li>
			<li><a href="modify_lectures.php?action">Update my Lectures Record</a></li>
			<li><a href="manage_lectures.php?action">Update Lectures Record for Any Faculty</a></li>
			<li><a href="faculty_wise_detailed_report.php?action">Faculty wise detailed report</a></li>	
			<li><a href="faculty_wise_weekly_report.php?action">Faculty wise Weekly report</a></li>	
			<li><a href="facultywise_consolidated_report.php?action">Show my consolidated report</a></li>	
			<li><a href="weekly_report.php?action">Weekly report for all subjects</a></li>	
			<li><a href="consolidated_report.php?action">Consolidated report for all subjects</a></li>	
			<li><a href="display_facultywise_courses.php?action">Display faculty wise allotted subjects</a></li>	
			</ul>
        <h3>Online Tutorials</h3>
		<ul id="menu6" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
<!--			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li> -->
			<li><a href="display_assignments.php">Display Assignment Submissions</a></li>
			<li><a href="delete_assignment.php">Delete Assignment</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_consolidated_result.php?action">Display Subject wise Consolidated Result</a></li>
			<li><a href="display_group_wise_total_result.php?action">Display Group wise Total Result</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
			<li><a href="display_marks_below_threshold.php">Display List of Students below threshold Marks</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display my Intellectual Contributions</a></li>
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
        if ($role=="faculty")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Employee Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
			<li><a href="academics_menu.php?action">Acadmic Information</a></li>		
               </ul>
		<ul id="menu2" class="menu">
			<li><a href="employee_menu.php?action">Employee Sub Menu</a></li>		
               </ul>
		<h3>Students attendance recording and other queries</h3>
		<ul id="menu3" class="menu">
            <li><a href="manage_students_attendance_individual.php?action">Update students attendance</a></li>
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
		</ul>
            <h3>Online Tutorials</h3>
		<ul id="menu5" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
<!--			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li> -->
			<li><a href="display_assignments.php">Display Assignment Submissions</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display my Intellectual Contributions</a></li>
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
		</ul>
		<ul id="menu8" class="menu">
			<li><a href="user_login.php">Log Out</a></li>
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
			<li><a href="academics_menu.php?action">Acadmic Information</a></li>		
               </ul>
		<ul id="menu2" class="menu">
			<li><a href="employee_menu.php?action">Employee Sub Menu</a></li>		
               </ul>
		<h3>Students attendance recording and other queries</h3>
		<ul id="menu3" class="menu">
                       <li><a href="manage_students_attendance_individual.php?action">Update students attendance</a></li>
                       <li><a href="display_students_attendance.php?action">Show course wise attendance</a></li>
                       <li><a href="students_menu.php?action">Student related Queries</a></li>
                </ul>
		<h3>Academic Administration</h3>
		<ul id="menu4" class="menu">
			<li><a href="modify_lectures.php">Update my Lectures Record</a></li>
			<li><a href="individual_weekly_report.php">View/Update my Weekly Report</a></li>
			<li><a href="individual_detailed_report.php">View/Update my Detailed Report</a></li>
			<li><a href="display_facultywise_courses.php?action">Display my allotted subjects</a></li>	
		</ul>
        <h3>Online Tutorials</h3>
		<ul id="menu5" class="menu">
			<li><a href="import_test.php?action">Import Tutorial File</a></li>
			<li><a href="manage_tests.php?action">Assign/Unassign Tutorials</a></li>
			<li><a href="add_modify_delete_test.php?action">Add/Update Tutorial Questions</a></li>
			<li><a href="display_group_results.php">Display Tutorial Results for the Group</a></li>
			<li><a href="display_tutorial_results_detailed.php">Display Tutorial Results detailed for the Group</a></li>
			<li><a href="reset_test_status.php">Reset test status for a student</a></li><BR>
<!--			<li><a href="https://docs.google.com/spreadsheets/d/1R9wAfD-xsOoaM_wx1tDeRUGzIE09JfQ9Ual_mQSI9Kc/edit?usp=sharing">Display Backlog Exam Papers - Google Spreadsheet</a></li> -->
			<li><a href="display_assignments.php">Display Assignment Submissions</a></li>
        </ul>
        <h3>Conducting Exams</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_exams.php?action">Add/Update Exams for the Subject</a></li>
			<li><a href="import_exam_results.php?action">Import Exam Results for the Subject in CSV format</a></li>
			<li><a href="manage_exam_results.php?action">Update Exam Results for individual students</a></li>
			<li><a href="display_course_wise_marks.php?action">Display Subject wise Exam Marks</a></li>
			<li><a href="display_student_wise_marks.php">Display Exam Marks of a Student</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result for the student</a></li>
        </ul>
        <h3>Intellectual Contributions</h3>
		<ul id="menu5" class="menu">
			<li><a href="manage_intellectual_contributions.php?action">Add/Update Intellectual Contributions</a></li>
			<li><a href="display_intellectual_contributions.php?action">Display my Intellectual Contributions</a></li>
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu7" class="menu">
			<li><a href="manage_companies.php?action">Add/Update Companies</a></li>
			<li><a href="manage_placement_activities.php?action">Update Placement Activities</a></li>
			<li><a href="display_company_list.php?action">Display List of Companies</a></li>
			<li><a href="display_placement_activities.php?action">Display List of Activities</a></li>
			<li><a href="display_placement_budget.php?action">Display budget versus actuals</a></li>
			<p> </p>
			<li><a href="manage_students.php?action">Update Students Profiles</a></li>
			<li><a href="display_students_profiles.php?action">Display Current Students Profiles</a></li>
			<li><a href="display_alumni_list.php?action">Display Alumni</a></li>
			<p> </p>
			<li><a href="manage_jobs_offered.php?action">Add/Update Jobs offered by Companies</a></li>
			<li><a href="manage_students_placements.php?action">Add/Update Students Placements</a></li>
			<p> </p>
			<li><a href="display_overall_placement_report.php?action">Show Overall placement report</a></li>
			<li><a href="display_specialization_wise_jobs.php?action">Show Specialization wise Jobs offered</a></li>
			<li><a href="display_companywise_placement_status.php?action">Show Company wise placement status</a></li>
			<li><a href="display_placed_students.php?action">Show list of placed students</a></li>
			<li><a href="display_unplaced_students.php?action">Show list of students awaiting placement</a></li>
			<li><a href="display_placement_status_of_all_students.php?action">Show placement status of all students</a></li>
			<li><a href="display_student_wise_placement_report.php?action">Show student wise placement report</a></li>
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
        if ($role=="staff")
	{  ?>
        <form id="form2" name="form2" method="post" enctype="multipart/form-data">
		<h2>IndSearch Information System</h2>
		<h3>Staff Menu</h3>
		<ul id="menu1" class="menu">
			<li><a href="display_announcements.php?action">Important Announcements</a></li>		
			<li><a href="employee_menu.php?action">Staff Sub Menu</a></li>		
            <li><a href="students_menu.php?action">Student related Queries</a></li>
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
			<li><a href="academics_menu.php?action">Academic Information</a></li>		
               </ul>
        <h3>Subjects and Attendance</h3>
		<ul id="menu2" class="menu">
<!--			<li><a href="manage_students_courses.php?action">Registration of Subjects</a></li>		-->
            <li><a href="display_studentwise_courses.php?action">Show my Registered Subjects</a></li>
            <li><a href="display_individual_attendance.php?action">Show my attendance record</a></li>
        </ul>
        <h3>Online Tutorials and Exams</h3>
		<ul id="menu3" class="menu">
 			<li><a href="select_test.php">Select and Start Tutorial</a></li>
<!--			<li><a href="display_individual_result.php">Display my Tutorial Results</a></li><BR>    -->
            <li><a href="manage_assignments.php">Upload Assignment</a></li>
<!--            <li><a href="https://script.google.com/macros/s/AKfycbyJHl1BD69QuU_P2xbxLuj7CyU8DixHjRN1SeK3oBWWUVXZams/exec">Upload Backlog Exam Answer Sheet</a></li> -->
			<p> </p>
 			<li><a href="display_student_wise_marks.php">Display my Exam Results</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result</a></li>
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu4" class="menu">
	    	<li><a href="manage_students_placements.php">Apply for Job Placements</a></li>
  	        <p> </p>	
			<li><a href="manage_companies.php?action">Add/Update Companies</a></li>
			<li><a href="display_company_list.php?action">Display List of Companies</a></li>
			<p> </p>
			<li><a href="display_students_profiles.php?action">Display Current Students Profiles</a></li>
			<li><a href="display_alumni_list.php?action">Display Alumni</a></li>
			<p> </p>
			<li><a href="manage_jobs_offered.php?action">Add/Update Jobs offered by Companies</a></li>
			<p> </p>
			<li><a href="display_overall_placement_report.php?action">Show Overall placement report</a></li>
			<li><a href="display_specialization_wise_jobs.php?action">Show Specialization wise Jobs offered</a></li>
			<li><a href="display_companywise_placement_status.php?action">Show Company wise placement status</a></li>
			<li><a href="display_placed_students.php?action">Show list of placed students</a></li>
			<li><a href="display_unplaced_students.php?action">Show list of students awaiting placement</a></li>
			<li><a href="display_placement_status_of_all_students.php?action">Show placement status of all students</a></li>
     		<li><a href="display_student_wise_placement_report.php?action">Show student wise placement report</a></li>		
        </ul>
        <h3>Other functions</h3>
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
			<li><a href="academics_menu.php?action">Academic Information</a></li>		
               </ul>
        <h3>Subjects and Attendance</h3>
		<ul id="menu2" class="menu">
<!--			<li><a href="manage_students_courses.php?action">Registration of Subjects</a></li>		-->
            <li><a href="display_studentwise_courses.php?action">Show my Registered Subjects</a></li>
            <li><a href="display_individual_attendance.php?action">Show my attendance record</a></li>
        </ul>
        <h3>Online Tutorials and Exams</h3>
		<ul id="menu3" class="menu">
 			<li><a href="select_test.php">Select and Start Tutorial</a></li>
<!--			<li><a href="display_individual_result.php">Display my Tutorial Results</a></li><BR>    -->
            <li><a href="manage_assignments.php">Upload Assignment</a></li>
<!--            <li><a href="https://script.google.com/macros/s/AKfycbyJHl1BD69QuU_P2xbxLuj7CyU8DixHjRN1SeK3oBWWUVXZams/exec">Upload Backlog Exam Answer Sheet</a></li> -->
			<p> </p>
 			<li><a href="display_student_wise_marks.php">Display my Exam Results</a></li>
 			<li><a href="display_student_wise_grades.php">Display Semester wise Result</a></li>
        </ul>
        <h3>Placement Cell</h3>
		<ul id="menu4" class="menu">
		<li><a href="manage_students_placements.php">Apply for Job Placements</a></li>
        </ul>
        <h3>Other functions</h3>
		<ul id="menu5" class="menu">
			<li><a href="change_password.php">Change password</a></li>
		</ul>
		<ul id="menu4" class="menu">
			<li><a href="user_login.php">Log Out</a></li>
		</ul>
		</form>
	   <?PHP } ?>
	</body>
</html>