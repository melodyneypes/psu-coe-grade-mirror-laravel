<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class neypesGrade  extends Controller 
{
    public function neypesGrade(){

        $gradeFirstFirst = [

            'grade' => ['1.50', '1.25', '1.75', '1.75', '2.75', '2.00', '2.00'],
            'completion' => [' ',' ',' ',' ',' ',' ',' '],
            'code' => ['ALM_CC 101', 'ALM_CC 102', 'ALM_GE 5', 'ALM,GE 6','ALM_GE 7', 'ALM_NSTP 1', 'ALM_PE 1'],
            'description' => ['Introduction to Computing', 'Fundamentals of Programming', 'Contemporary World', 'Science, Technology and Society', 'Mathematics in the Modern World', 'CWTS 1/ ROTC 1', 'Movements Enhancement' ],
            'units' => ['3','3','3','3','3','3','2'],
            'term' => ['1s of 2022','1s of 2022','1s of 2022', '1s of 2022','1s of 2022', '1s of 2022','1s of 2022'],
            'requisite' => [' ',' ',' ', ' ', ' ', ' ', ' '],
            'remarks' => ['Passed','Passed','Passed','Passed','Passed','Passed','Passed'], 
        ];

        $gradeFirstSecond = [
            'grade' => ['1.50', '2.75', '1.75', '1.75', '1.50', '2.00', '2.00', '2.00', '1.75'],
            'completion' => [' ',' ', ' ',' ', ' ',' ',' ',' ', ' '],
            'code' => ['ALM_CC 103', 'ALM_CO 101', 'ALM_GE 1', 'ALM,GE 2','ALM_GE 3', 'ALM_GEE 3', 'ALM_MS 101', 'ALM_NSTP 2', 'ALM_PE 2'],
            'description' => ['Intermediate Programming', 'Computer Organization', 'Understanding the Self', 'Readings in the Philippine History', 'Art Appreciation', 'Reading Visual Arts', 'Discrete Mathematics','CWTS 2/ ROTC 2', 'Physical Education' ],
            'units' => ['3','3','3','3','3','3','2','2','2'],
            'term' => ['2s of 2022','2s of 2022','2s of 2022','2s of 2022','2s of 2022','2s of 2022','2s of 2022','2s of 2022','2s of 2022'],
            'requisite' => [' ',' ', ' ',' ', ' ',' ',' ',' ', ' '],
            'remarks' => ['Passed','Passed','Passed','Passed','Passed','Passed','Passed','Passed','Passed'], 
        ];

        $gradeSecondFirst = [
            'grade' => ['1.50', '1.50', '2.00', '1.50', '1.75', '1.50', '2.00'],
            'completion' => [' ',' ',' ',' ',' ',' ',' '],
            'code' => ['ALM_CC 103', 'ALM_GE 4', 'ALM_GEE 1', 'ALM_GEE 4','ALM_HCI 101', 'ALM_OOP101', 'ALM_PE 3'],
            'description' => ['Data Structure and Algorithm', 'Purposive Communication', 'Living in the IT Era', 'Global Citizenship', 'Human, Computer Interaction', 'Object-Oriented Programming', 'Physical Education 3' ],
            'units' => ['3','3','3','3','3','3','2'],
            'term' => ['1s of 2023','1s of 2023','1s of 2023', '1s of 2023','1s of 2023', '1s of 2023','1s of 2023'],
            'requisite' => [' ',' ',' ',' ',' ',' ',' '],
            'remarks' => ['Passed','Passed','Passed','Passed','Passed','Passed','Passed'], 
        ];
        
        $gradeSecondSecond =[
            'grade' => ['1.75', '1.25', '1.75', '1.50', '1.50', '1.75', '1.25','1.25'],
            'completion' => [' ',' ',' ',' ',' ',' ',' ',' '],
            'code' => ['ALM_CC 105', 'ALM_GE 9', 'ALM_HCI 102', 'ALM_MT 101','ALM_NET 101', 'ALM_PE 4','ALM_SAD 101', 'ALM_WD 101'],
            'description' => ['Data Structure and Algorithm', 'Purposive Communication', 'Living in the IT Era', 'Global Citizenship', 'Human, Computer Interaction', 'Object-Oriented Programming', 'Physical Education 3','Web Development 1' ],
            'units' => ['3','3','3','3','3','3','2','2'],
            'term' => ['2s of 2023','2s of 2023','2s of 2023','2s of 2023','2s of 2023','2s of 2023','2s of 2023','2s of 2023'],
            'requisite' => [' ',' ',' ',' ',' ',' ',' ',' '],
            'remarks' => ['Passed','Passed','Passed','Passed','Passed','Passed','Passed','Passed'], 
        ];

        $gradeThirdFirst =[
            'grade' => ['1.75', '1.50', '1.75', '1.75', '1.75', '1.50', '1.75','1.25','1,50'],
            'completion' => [' ', ' ',' ',' ',' ',' ',' ',' ',' '],
            'code' => ['ALM_CC 106', 'ALM_GEE 2', 'ALM_IM 102', 'ALM_MD 101','ALM_MS 102', 'ALM_NET 102','ALM_OS 101', 'ALM_SP 101','ALM_WS 101'],
            'description' => ['Application Development and Emerging Technology', 'The Entrepreneurial Mind', 'Information Management 2', 'Mobile Application 1', 'Quantitative Methods', 'Networking 2', 'Operating Sysrem Application', 'Social and Professional Issues', 'Web System and Technologies'],
            'units' => ['3','3','3','3','3','3','2','2','2'],
            'term' => ['1s of 2024','1s of 2024','1s of 2024','1s of 2024','1s of 2024','1s of 2024','1s of 2024','1s of 2024','1s of 2024'],
            'requisite' => [' ',' ',' ',' ',' ',' ',' ',' ',' '],
            'remarks' => ['Passed', 'Passed','Passed','Passed','Passed','Passed','Passed','Passed','Passed'], 
        ];

        $gradeThirdSecond = [
            'grade' => ['1.75', '1.00', '1.50', '1.75', '1.50', '1.50', '1.75', '1.50'],
            'completion' => [' ', ' ', ' ', ' ', ' ', ' ', ' ', ' '],
            'code' => ['ALM_CAP 101', 'ALM_ELEC 1', 'ALM_ELEC 2', 'ALM_GE 8', 'ALM_IAS 101', 'ALM_IC 1', 'ALM_IPT 101', 'ALM_TECH 101'],
            'description' => [
                'Capstone Project 1', 
                'Elective 1 (Web Systems and Technologies 2)', 
                'Elective 2 (Mobile Application Development 2)', 
                'Ethics', 
                'Information Assurance and Security 1', 
                'Personality Development', 
                'Integrated Programming and Technologies', 
                'Technopreneurship'
            ],
            'units' => ['3', '3', '3', '3', '3', '3', '3', '3'],
            'term' => ['2S of 2024', '2S of 2024', '2S of 2024', '2S of 2024', '2S of 2024', '2S of 2024', '2S of 2024', '2S of 2024'],
            'requisite' => [' ', ' ', ' ', ' ', ' ', ' ', ' ', ' '],
            'remarks' => ['Passed', 'Passed', 'Passed', 'Passed', 'Passed', 'Passed', 'Passed', 'Passed'],
        ];

        $gradeFourthFirst = [
            'grade' => ['1.75', '1.00', '1.75', '1.50', '1.50', '1.25'],
            'completion' => [' ', ' ', ' ', ' ', ' ', ' '],
            'code' => ['ALM_CAP 102', 'ALM_ELEC 3', 'ALM_ELEC 4', 'ALM_IAS 102', 'ALM_SA 101', 'ALM_SIA 101'],
            'description' => [
                'Capstone Project 2',
                'Elective 3 (Special Topics on Web and Mobile 1)',
                'Elective 4 (Special Topics on Web and Mobile 2)',
                'Information Assurance and Security 2',
                'System Administration and Maintenance',
                'System Integration and Architecture'
            ],
            'units' => ['3.00', '3.00', '3.00', '3.00', '3.00', '3.00'],
            'term' => ['1S of 2025', '1S of 2025', '1S of 2025', '1S of 2025', '1S of 2025', '1S of 2025'],
            'requisite' => [' ', ' ', ' ', ' ', ' ', ' '],
            'remarks' => ['Passed', 'Passed', 'Passed', 'Passed', 'Passed', 'Passed'],
        ];
        
        $gradeFourthSecond = [
            'grade' => ['NG'],
            'completion' => [' '],
            'code' => ['ALM_INTERN 101'],
            'description' => ['Internship/OJT/Practicum (at least 486 hours)'],
            'units' => ['6.00'],
            'term' => ['2S of 2025'],
            'requisite' => [' '],
            'remarks' => ['Subject Taken'],
        ];

        
        
        return view (
            'neypes-grade',
            [
                'gradeFirstFirst' => $gradeFirstFirst, 
                'gradeFirstSecond' => $gradeFirstSecond, 
                'gradeSecondFirst' => $gradeSecondFirst, 
                'gradeSecondSecond' => $gradeSecondSecond,
                'gradeThirdFirst' => $gradeThirdFirst,
                'gradeThirdSecond' => $gradeThirdSecond,
                'gradeFourthFirst' => $gradeFourthFirst,
                'gradeFourthSecond' => $gradeFourthSecond,
            ]
            );
    }



    public function accessGrade() { return view ('access-grade'); }


}


?>