<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset ('css/neypes-style.css')}}">
    <title>NEYPES | COR</title>
  </head>
  <body>
    <div class="page">
      <div class="center">
      <img src="{{asset ('image/psu.png')}}" alt="PSU" class="logo">
        <p class="republic">Republic of the Philippines</p>
        <p class="psu">Pangasinan State University</p>
        <p class="acc">Alaminos Campus</p>
        <p class="pre">CERIFICATE OF REGISTRATION</p>
        <div class="second">
          <p class="sem">2nd Semester, 2024-2025</p>
          <div class="students">
            <p class="stud">Student No.:</p>
            <p class="id">&nbsp;&nbsp;&nbsp;22-AC-0396&nbsp;&nbsp;&nbsp;</p>
          </div>
        </div>
      </div>

      <br><br>
      <div class="name">
        <p class="title">Name(PRINT):</p>
        <p class="value">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;NEYPES &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        MELODY &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        CANTILLO&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp</p>
        </p>
        <p class="title">&nbsp;&nbsp;&nbsp;&nbsp;Sex: </p>
        <p class="value">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Female &nbsp;&nbsp;</p>
        <p class="title">&nbsp;&nbsp;Year/Section:</p>
        <p class="value">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
    </div>
    <p class="title2">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      SURNAME &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      FIRST NAME &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      MIDDLE NAME
    </p>
    <div class="name2">
        <p class="title">Course:</p>
        <p class="value">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        BS_IT &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        <p class="title">&nbsp;&nbsp;&nbsp;&nbsp;Major: </p>
        <p class="value">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        <p class="title">&nbsp;&nbsp;Address:</p>
        <p class="value">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; BARANGAY MAGSAYSAY 145399 AGNO &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        <p class="title">&nbsp;&nbsp;Contact No.:</p>
        <p class="value">09566395314</p>
      </div>

    <table cellspacing="0" cellpadding="5">
    <thead>
        <tr>
            <th rowspan="2"> Course Code</th>
            <th rowspan="2">Course Title</th>
            <th rowspan="2">Units</th>
            <th rowspan="2">ROOM</th>
            <th colspan="2">SCHEDULE</th> 
            <th rowspan="2">INSTRUCTOR</th>
        </tr>
        <tr>
            <th>DAY</th>
            <th>TIME</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($studentInfo['code'] as $index => $code)
        @php
            $textClass = ($studentInfo['units'][$index] == '2/1') ? 'red-text' : 'black-text';
        @endphp
        <tr>
            <td>{{ $code }}</td>
            <td>{{ $studentInfo['title'][$index] }}</td>
            <td class="{{ $textClass }}">
                {{ $studentInfo['units'][$index] }}
            </td>
            <td>{{ $studentInfo['room'][$index] }}</td>
            <td>{{ $studentInfo['schedule-day'][$index] }}</td>
            <td>{{ $studentInfo['schedule-time'][$index] }}</td>
            <td>{{ $studentInfo['instructor'][$index] }}</td>
        </tr>
    @endforeach
    </tbody>
    </table>

<p class="enrolled">ENROLLED</p>
<br> 

<p class="mamamo">Total Units: &nbsp;&nbsp;&nbsp;&nbsp;24</p>
<hr>
    <div class="watermarked">
      <div class="center">
        <p class="republic">Republic of the Philippines</p>
        <p class="psu">Pangasinan State University</p>
        <p class="acc">Alaminos Campus</p>
        <p class="pre">CERIFICATE OF REGISTRATION</p>
        <div class="second">
          <p class="sem">BS Information Technology</p>
        </div>
          <div class="students2">
            <p class="stud2">Student No.:</p>
          </div>
      </div>
        <p class="value2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;NEYPES &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        MELODY &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        CANTILLO&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        </p>
        <p class="lolamo">&nbsp;&nbsp;&nbsp;
          <u>&nbsp;&nbsp;&nbsp;Last Name&nbsp;&nbsp;&nbsp;</u>
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <u>&nbsp;&nbsp;&nbsp;First Name&nbsp;&nbsp;&nbsp;</u> 
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          <u>&nbsp;&nbsp;&nbsp;Middle Name&nbsp;&nbsp;&nbsp;</u>
        </p>
    </div>
  </body>
</html>