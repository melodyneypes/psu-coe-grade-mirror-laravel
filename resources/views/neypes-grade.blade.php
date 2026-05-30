<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEYPES | GRADE</title>
    <link rel="stylesheet" href="{{ asset ('css/grade.css')}}">
</head>
<body>

<p class="run-date">Run Date 2025-02-18 10:18:10 22-AC-0396</p>

<div class="center">
        <p class="psu">PANGASINAN STATE UNIVERSITY</p>
        <p class="acc">Alvear St., Lingayen, Pangasinan, Philippines</p>
        <br>
        <p class="id">22-AC-0396 - MELODY C. NEYPES</p>
        <p>BS Information Technology (ALM_BSIT 2021)</p>
</div>

<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="first">
            <th colspan="9">First Year, 1st Semester</th>
        </tr>
        <tr>
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gradeFirstFirst['grade'] as $index => $grade )
        <tr>
            <td>{{ $grade }}</td>
            <td>{{ $gradeFirstFirst['completion'][$index] }}</td>
            <td>{{ $gradeFirstFirst['code'][$index] }}</td>
            <td>{{ $gradeFirstFirst['description'][$index] }}</td>
            <td>{{ $gradeFirstFirst['units'][$index] }}</td>
            <td>{{ $gradeFirstFirst['term'][$index] }}</td>
            <td>{{ $gradeFirstFirst['requisite'][$index] }}</td>
            <td>{{ $gradeFirstFirst['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>
<br> <br>
<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="first">
            <th colspan="9">First Year, 2nd Semester</th>
        </tr>
        <tr>
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gradeFirstSecond['grade'] as $index => $grade )
        <tr>
            <td>{{ $grade }}</td>
            <td>{{ $gradeFirstSecond['completion'][$index] }}</td>
            <td>{{ $gradeFirstSecond['code'][$index] }}</td>
            <td>{{ $gradeFirstSecond['description'][$index] }}</td>
            <td>{{ $gradeFirstSecond['units'][$index] }}</td>
            <td>{{ $gradeFirstSecond['term'][$index] }}</td>
            <td>{{ $gradeFirstSecond['requisite'][$index] }}</td>
            <td>{{ $gradeFirstSecond['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>
<br><br>
<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="first">
            <th colspan="9">Second Year, 1st Semester</th>
        </tr>
        <tr>
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>

        </tr>
    </thead>
    <tbody>
        @foreach ($gradeSecondFirst['grade'] as $index => $grade )
        <tr>
            <td>{{ $grade }}</td>
            <td>{{ $gradeSecondFirst['completion'][$index] }}</td>
            <td>{{ $gradeSecondFirst['code'][$index] }}</td>
            <td>{{ $gradeSecondFirst['description'][$index] }}</td>
            <td>{{ $gradeSecondFirst['units'][$index] }}</td>
            <td>{{ $gradeSecondFirst['term'][$index] }}</td>
            <td>{{ $gradeSecondFirst['requisite'][$index] }}</td>
            <td>{{ $gradeSecondFirst['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>
<br><br>
<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="first">
            <th colspan="9">Second Year, 2nd Semester</th>
        </tr>
        <tr >
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gradeSecondSecond['grade'] as $index => $grade )
        <tr>
            <td>{{ $grade }}</td>
            <td>{{ $gradeSecondSecond['completion'][$index] }}</td>
            <td>{{ $gradeSecondSecond['code'][$index] }}</td>
            <td>{{ $gradeSecondSecond['description'][$index] }}</td>
            <td>{{ $gradeSecondSecond['units'][$index] }}</td>
            <td>{{ $gradeSecondSecond['term'][$index] }}</td>
            <td>{{ $gradeSecondSecond['requisite'][$index] }}</td>
            <td>{{ $gradeSecondSecond['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>
<br><br>

<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="first">
            <th colspan="9">Third Year, 1st Semester</th>
        </tr>
        <tr>
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gradeThirdFirst['grade'] as $index => $grade )
        <tr class="data">
            <td>{{ $grade }}</td>
            <td>{{ $gradeThirdFirst['completion'][$index] }}</td>
            <td>{{ $gradeThirdFirst['code'][$index] }}</td>
            <td>{{ $gradeThirdFirst['description'][$index] }}</td>
            <td>{{ $gradeThirdFirst['units'][$index] }}</td>
            <td>{{ $gradeThirdFirst['term'][$index] }}</td>
            <td>{{ $gradeThirdFirst['requisite'][$index] }}</td>
            <td>{{ $gradeThirdFirst['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>
<br><br>
<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="first">
            <th colspan="9">Third Year, 2nd Semester</th>
        </tr>
        <tr>
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gradeThirdSecond['grade'] as $index => $grade )
        <tr>
            <td>{{ $grade }}</td>
            <td>{{ $gradeThirdSecond['completion'][$index] }}</td>
            <td>{{ $gradeThirdSecond['code'][$index] }}</td>
            <td>{{ $gradeThirdSecond['description'][$index] }}</td>
            <td>{{ $gradeThirdSecond['units'][$index] }}</td>
            <td>{{ $gradeThirdSecond['term'][$index] }}</td>
            <td>{{ $gradeThirdSecond['requisite'][$index] }}</td>
            <td>{{ $gradeThirdSecond['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>
<br><br>
<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="forth">
            <th colspan="9">Fourth Year, 1st Semester</th>
        </tr>
        <tr>
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gradeFourthFirst['grade'] as $index => $grade )
        <tr>
            <td>{{ $grade }}</td>
            <td>{{ $gradeFourthFirst['completion'][$index] }}</td>
            <td>{{ $gradeFourthFirst['code'][$index] }}</td>
            <td>{{ $gradeFourthFirst['description'][$index] }}</td>
            <td>{{ $gradeFourthFirst['units'][$index] }}</td>
            <td>{{ $gradeFourthFirst['term'][$index] }}</td>
            <td>{{ $gradeFourthFirst['requisite'][$index] }}</td>
            <td>{{ $gradeFourthFirst['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>

<br> <br>

<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="fourth">
            <th colspan="9">Fourth Year, 2nd Semester</th>
        </tr>
        <tr>
            <th rowspan="2"><b>GRADE</b></th>
            <th rowspan="2"><b>COMPLETION</b></th>
            <th rowspan="2"><b>CODE (M_)</b></th>
            <th rowspan="2"><b>DESCRIPTION</b></th>
            <th rowspan="2"><b>UNITS</b></th>
            <th rowspan="2"><b>TERM TAKEN</b></th>
            <th rowspan="2"><b>PRE-REQUISITE/CO-REQUISITE</b></th>
            <th rowspan="2"><b>REMARKS</b></th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($gradeFourthSecond['grade'] as $index => $grade )
        <tr>
            <td>{{ $grade }}</td>
            <td>{{ $gradeFourthSecond['completion'][$index] }}</td>
            <td>{{ $gradeFourthSecond['code'][$index] }}</td>
            <td>{{ $gradeFourthSecond['description'][$index] }}</td>
            <td>{{ $gradeFourthSecond['units'][$index] }}</td>
            <td>{{ $gradeFourthSecond['term'][$index] }}</td>
            <td>{{ $gradeFourthSecond['requisite'][$index] }}</td>
            <td>{{ $gradeFourthSecond['remarks'][$index] }}</td>
            <td class="black"></td>
        </tr>
        @endforeach
    </tbody>
</table>
<br><br>
<p class="name">MELODY C. NEYPES</p>

<table cellspacing="0" cellpadding="3">
    <thead>
        <tr class="first">
            <th colspan="9">SUBJECT TAKEN WITH NO ALIAS IN THE CURRICULUM</th>
        </tr>
        <tr>
            <th><b>GRADE</b></th>
            <th><b>COMPLETION</b></th>
            <th><b>CODE</b></th>
            <th><b>DESCRIPTION</b></th>
            <th><b>UNITS</b></th>
            <th><b>TERM TAKEN</b></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td colspan="9"><u>***- Subject has been completed in the OLD Completion Grade Routine.Cannot specify completion date.</u></td>
        </tr>
    </tbody>
</table>
<br><br>
<p class="name">MELODY C. NEYPES</p>

</body>
</html>