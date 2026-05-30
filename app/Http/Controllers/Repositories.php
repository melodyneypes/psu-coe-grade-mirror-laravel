<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Repositories extends Controller
{
    public function neypesCor(){
        
        $student = [
                'code' => ['ALM_ELEC2', 'ALM_IPT 101', 'ALM_ELEC 1', 'ALM_IAS 101', 'ALM_GE8', 'ALM_CAP101', 'ALM_TECH 101', 'ALM_IC 1'],
                'title' => ['Elective 2 (Mobile Application Development 2)', 'Integrated Programming And Technlogies', 'Elective 1 (Web Systems and Technologies 2', 'Information Assurance and Security 1', 'Ethics', 'Capstone Project 1','Technopreneurship', 'Personality Development'], 
                'units' => ['2/1','2/1','2/1','2/1','3','3','3','3'],
                'room' => ['COMLAB 2','COMLAB 2','COMLAB 2','COMLAB 2','N/A','N/A','N/A','N/A'],
                'schedule-day' => ['T,TH','F','M','T,W','T','W','TH','TH'],
                'schedule-time' => [
                    '08:00a - 09:00a', 
                    '08:00a - 09:30a', 
                    '09:30a - 11:00a', 
                    '09:00a - 10:00a', 
                    '09:00a - 10:30a', 
                    '11:00a - 12:00p', 
                    '01:00a - 02:30p', 
                    '02:30p - 04:00p', ],
                'instructor' => ['RUISSAN RAMOS', 'RODOLFO RABORAR', 'Mark Leslie Melendez', 'Instructor IT', 'BRANDY CELINO', 'Carlo Genster Camposagrado','Instructor IT','DANIELLE MADERO'],
        ];
        
        return view(
            'neypes-cor',
            [
                'studentInfo' => $student
            ]
        );
    }

    public function casipitCor(){
        
        $student = [
                'code' => ['ALM_ELEC2', 'ALM_IPT 101', 'ALM_ELEC 1', 'ALM_IAS 101', 'ALM_GE8', 'ALM_CAP101', 'ALM_TECH 101', 'ALM_IC 1'],
                'title' => ['Elective 2 (Mobile Application Development 2)', 'Integrated Programming And Technlogies', 'Elective 1 (Web Systems and Technologies 2', 'Information Assurance and Security 1', 'Ethics', 'Capstone Project 1','Technopreneurship', 'Personality Development'], 
                'units' => ['2/1','2/1','2/1','2/1','3','3','3','3'],
                'room' => ['COMLAB 2','COMLAB 2','COMLAB 2','COMLAB 2','N/A','N/A','N/A','N/A'],
                'schedule-day' => ['T,TH','F','M','T,W','T','W','TH','TH'],
                'schedule-time' => [
                    '08:00a - 09:00a', 
                    '08:00a - 09:30a', 
                    '09:30a - 11:00a', 
                    '09:00a - 10:00a', 
                    '09:00a - 10:30a', 
                    '11:00a - 12:00p', 
                    '01:00a - 02:30p', 
                    '02:30p - 04:00p', ],
                'instructor' => ['RUISSAN RAMOS', 'RODOLFO RABORAR', 'Mark Leslie Melendez', 'Instructor IT', 'BRANDY CELINO', 'Carlo Genster Camposagrado','Instructor IT','DANIELLE MADERO'],
        ];
        
        return view(
            'casipit-cor',
            [
                'studentInfo' => $student
            ]
        );
    }

    public function accessCor() { return view('access-cor'); }

    public function welcome() { return view('welcome'); }
}
