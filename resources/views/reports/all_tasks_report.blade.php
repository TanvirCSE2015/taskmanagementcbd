<!DOCTYPE html>
<html>
<head>
    <title>টাস্ক রিপোর্ট</title>

    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }

        th {
            background: #eee;
        }

         .header {
            position: relative;
            text-align: center;
        }

        .header-left {
            position: absolute;
            left: 0;
            top: 0;
        }
        .logo {
            height: 60px;
        }


        .title h2 {
            margin: 0;
            font-size: 18px;
        }

        .title p {
            margin: 2px 0;
            font-size: 12px;
        }
        .text-left {
            text-align: left;
        }
        
         .summary-box {
            position: absolute;
            right: 0;
            top: 0;
            border: 1px solid #000;
            padding: 3px 5px;
            font-size: 11px;
            text-align: left;
            min-width: 100px;
        }

        .summary-box p {
            margin: 2px 0;
            margin-bottom: 4px;
            /* border-bottom: 1px solid #000; */
        }
    </style>

    @php
        // use Rakibhstu\Banglanumber\NumberToBangla;
        // $numto = new NumberToBangla();

        function en2bn($number): string
        {
            $en = ['0','1','2','3','4','5','6','7','8','9','January','February','March','April','May','June','July','August','September','October','November','December'];
            $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯','জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
            return str_replace($en, $bn, $number);
        }
        $statusText = [
            'pending' => 'পেন্ডিং',
            'in_progress' => 'চলমান',
            'completed' => 'সম্পন্ন',
        ];
    @endphp
</head>
<body>
<div class="header">
    <img src="{{ asset('images/logo.png') }}" class="logo">

    <div class="title">
        <h2>ঢাকা ক্যান্টনমেন্ট বোর্ড</h2>
        <p>শাখা: {{ $departmentName ?? 'সকল শাখা' }}</p>
        <p>
            {{-- Date: {{ \Carbon\Carbon::now()->format('d M Y') }}  --}}
        </p>
    </div>
    <div class="summary-box">
        <table>
            <tr>
                <td><b>সর্বমোট টাস্ক:  </b></td>
                <td>{{ en2bn($tasks->count()) }} টি</td>
            </tr>
            <tr>
                <td><b>চলমান টাস্ক: </b></td>
                <td>{{ en2bn($inProgress) }} টি</td> 
            </tr>
             <tr>
                <td><b>সম্পন্ন টাস্ক:</b></td>
                <td>{{ en2bn($completed) }} টি</td>
            </tr>
            <tr>
                <td><b>সম্পন্নতার হার:   </b></td>
                <td>{{ en2bn($percentage) }}%</td>
            </tr>
            {{-- <tr>
                <td><b>Total :   </b></td>
                <td>{{ $present + $late + $leave + $absent}}</td>
            </tr> --}}
        </table>
       
    </div>
</div>

{{-- <h3>Monthly Attendance Report</h3> --}}

<table style="margin-top: 10px;">
    <thead>
        <tr>
            <th>#.</th>
            <th>টাস্কের শিরোনাম</th>
            <th>শাখা</th>
            <th>সময়কাল</th>
            <th>অবস্থা</th>
            <th>সম্পূর্ণতার হার</th>
            <th>খরচ</th>
        </tr>
    </thead>

    <tbody>
       @foreach($tasks as $key => $task)
       

        <tr>
            <td>{{ en2bn($key + 1) }}</td>
            <td class="text-left">
               <b>{{ $task->task_name }}</b>
            </td>

            <td>{{ $task->department?->dept_name ?? '-' }}</td>

            <td><b>{{ en2bn(\Carbon\Carbon::parse($task->start_date)->format('d-m-Y')) . ' ইং থেকে ' . en2bn(\Carbon\Carbon::parse($task->end_date)->format('d-m-Y')) . ' ইং' }}</b></td>

            <td><b>{{ $statusText[$task->status] ?? '-' }}</b></td>

            <td><b>{{ en2bn($task->completion_percentage) }}%</b></td>

            <td><b>{{ en2bn($task->cost) }}</b></td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
    window.onload = function () {
        window.print();
        window.onafterprint = function () {
            window.close();
        };

    }
</script>

</body>
</html>