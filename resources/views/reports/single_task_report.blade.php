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

        .text-right {
            text-align: right;
        }

        
         /* .summary-box {
            position: relative;
            left: 0px;
            top: 10px;
            border: 1px solid #000;
            padding: 3px 5px;
            font-size: 13px;
            text-align: center;
            min-width: 100px;
            margin-bottom: 20px;
        } */
         .summary-box {
            display: flex;
            margin: 10px auto;
            border: 1px solid #000;
            padding: 3px 5px;
            font-size: 12px;
            text-align: center;
        }

        .summary-box p {
            margin: 2px 0;
            margin-bottom: 4px;
            /* border-bottom: 1px solid #000; */
        }
        .signature {
            margin-top: 50px;
            right: 0;
            display: flex;
            justify-content: flex-end;
            text-align: center;
            font-size: 12px;

        }

        .signature p {
            margin: 2px 0;
            margin-bottom: 4px;
        }
    </style>
    @php
        function en2bn($number): string
        {
            $en = ['0','1','2','3','4','5','6','7','8','9','January','February','March','April','May','June','July','August','September','October','November','December'];
            $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯','জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
            return str_replace($en, $bn, $number);
        }
    @endphp
</head>
<body>
<div class="header">
    <img src="{{ asset('images/logo.png') }}" class="logo">

    <div class="title">
         <h2>ঢাকা ক্যান্টনমেন্ট বোর্ড</h2>
        <p><b>টাস্ক রিপোর্ট</b></p>
        {{-- <p>
            <b>{{ en2bn(date('F', mktime(0, 0, 0, $month, 1))) .' - '. en2bn($year) }} ইং </b>
        </p> --}}
    </div>
    <div class="summary-box" style="max-width: 60%; justify-content: center;">
        <table>
            <tr>
                <td class="text-right"><b>শিরোনাম</b></td>
                <td><b>{{ $task->task_name }}</b></td>
            </tr>
            <tr>
                <td class="text-right"><b>সময়কাল</b></td>
                <td><b>{{ en2bn(\Carbon\Carbon::parse($task->start_date)->format('d-m-Y')) . ' ইং থেকে ' 
                . en2bn(\Carbon\Carbon::parse($task->end_date)->format('d-m-Y')) . ' ইং' }}</b></td>
            </tr>
            <tr>
                <td class="text-right"><b>বাজেট</b></td>
                <td><b>{{ en2bn($task->cost)}} টাকা</b></td>
            </tr>
            <tr>
                <td class="text-right"><b>লক্ষ্যমাত্রা </b></td>
                <td><b>{{ en2bn($task->target_qty) . ' ' . $task->unit->unit_name }}</b></td>
            </tr>
            {{-- <tr>
                <td class="text-right"><b>সর্বমোট অগ্রগতি </b></td>
                <td><b>{{ en2bn($task->current_progress) . ' ' . $task->unit->unit_name }}</b></td>
            </tr>
            <tr>
                <td class="text-right"><b>সম্পন্নের হার</b></td>
                <td><b>{{ en2bn($task->completion_percentage) }}%</b></td>
            </tr> --}}
             
        </table>
       
    </div>
</div>

{{-- <h3>Monthly Attendance Report</h3> --}}

<table>
    <thead>
        <tr>
            <th>ক্রম</th>
            <th>হালনাগাদের শিরোনাম</th>
            <th>অগ্রগতি বৃদ্ধি</th>
            <th>মোট অগ্রগতি</th>
            <th>সম্পন্নের হার</th>
            <th>হালনাগাদকারী</th>
            <th>তারিখ</th>   
        </tr>
    </thead>

    <tbody>
       @forelse($task->taskUpdates as $index => $record)
        

        <tr>
            <td><b>{{ en2bn($index + 1) }}</b></td>
            <td class="text-left"><b>{{ en2bn($record->update_title) }}</b></td>
            <td><b>{{ en2bn($record->progress_increment) . ' ' . $task->unit->unit_name}}</b></td>
            <td><b>{{ en2bn($record->current_total_progress . ' ' . $task->unit->unit_name) }}</b></td>
            <td><b>{{ en2bn(($record->current_total_progress/$task->target_qty) * 100) }}%</b></td>
            <td><b>{{ en2bn($record->taskUpdatedBy->name) }}</b></td>
            <td><b>{{ en2bn(\Carbon\Carbon::parse($record->created_at)->format('d-m-Y')) }} ইং</b></td>
        </tr>
         @empty
            <tr>
                <td colspan="5" class="text-center">কোন তথ্য পাওয়া যায় নি ।</td>
            </tr>
        @endforelse
         {{-- <tr>
            <td colspan="2" class="text-end"><b>মোট </b></td>
            <td><b> {{ $numto->bnCommaLakh($records->sum('total_invoices')) }}  </b></td>
            <td><b> {{ $numto->bnCommaLakh($records->sum('total_amount')) }}  </b></td>
            <td><b> {{ $numto->bnCommaLakh($records->sum('total_amount') * 0.25) }}  </b></td>
        </tr> --}}
        {{-- <tr>
            <td colspan="2" class="text-end">কথায়</td>
            <td colspan="3" class="text-end"> {{ $numto->bnWord($total) }} টাকা মাত্র </td>
        </tr> --}}
    </tbody>
</table>
{{-- <div class="summary-box" style="margin-top: 20px;">
    <table>
        <thead>
            <tr>
                <th>ইউনিটের নাম</th>
                <th>মামলার সংখ্যা</th>
                <th>জরিমানা আদায়</th>
                <th>২৫% হার</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><b>আর্মি এমপি ও লজিস্টিক এমপি</b></td>
                <td><b>{{ $numto->bnCommaLakh($temp->whereIn('office_id', [1,3, 4])->count()) }} টি</b></td>
                <td><b>{{ $numto->bnCommaLakh($temp->whereIn('office_id', [1,3, 4])->sum('pay_amount')) }} /=</b></td>
                <td><b>{{ $numto->bnCommaLakh($temp->whereIn('office_id', [1,3, 4])->sum('pay_amount') * 0.25) }} /=</b></td>
            </tr>
            <tr>
                <td><b>প্রভোস্ট ও নিরাপত্তা ইউনিট, বিমান বাহিনী</b></td>
                <td><b>{{ $numto->bnCommaLakh($temp->whereIn('office_id', [6])->count()) }} টি</b></td>
                <td><b>{{ $numto->bnCommaLakh($temp->whereIn('office_id', [6])->sum('pay_amount')) }} /=</b></td>
                <td><b>{{ $numto->bnCommaLakh($temp->whereIn('office_id', [6])->sum('pay_amount') * 0.25) }} /=</b></td>
            </tr>
        </tbody>
    </table>
</div> --}}
<div class="signature">
    <div class="">
        
        <p class="text-center" style="margin-bottom: 0rem;"><b>প্রস্তাতকারকঃ</b><br>{{$task->taskCreatedBy->name}}<br>
       {{ $task->taskCreatedBy->position->position_name }} <br>
    ঢাকা ক্যান্টনমেন্ট বোর্ড, ঢাকা-১২০৬</p>
        <p class="fs-6" style="font-size: 12px!important;">( সিস্টেম থেকে প্রিন্টকৃত কপি,কোন স্বাক্ষরের প্রয়োজন নেই )</p>
    </div>

</div>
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
