@php
    $function = App\Models\Functions::where([
        'iStatus' => 1,
        'isDelete' => 0,
        'functionId' => $data->function,
    ])->first();
    $sector = App\Models\SectorMaster::where(['iStatus' => 1, 'isDelete' => 0, 'iSectorId' => $data->sector])->first();
@endphp

<html>

<body>
    <section class="section-pad">
        <center>
            <!-- Logo -->
            <table style="width: 60%; border-collapse: collapse !important; margin-bottom:20px;">
                <tr>
                    <td style="text-align: center; border: 1px solid #0066B3; padding:10px;">
                        <img style="margin-bottom: 10px;" height="150px"
                            src="https://getdemo.in/designer3/Talentverve/images/logo-new.png" alt="TalentVerve Logo" />
                    </td>
                </tr>
            </table>

            <!-- Job Application Info -->
            <table style="width: 60%; border-collapse: collapse !important;">
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; width: 30%; color: #0066B3; font-weight: bold;">Full Name</td>
                    <td style="width: 3%; color: #4CAF50;">:</td>
                    <td style="width: 67%; color: #333;">{{ $data->first_name }} {{ $data->last_name }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Date of Birth</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ date('d-m-Y', strtotime($data->date_of_birth)) }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Email</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->email }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Phone</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->phone }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">State</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->state }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">City</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->city }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Education</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->education }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Experience (Years)</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->experience_years }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Current CTC (₹)</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->current_ctc }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Expected CTC (₹)</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->expected_ctc }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Last Company</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->last_company_name }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Last Designation</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->last_designation }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Function</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $function ? $function->functionName : '' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Sector</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $sector ? $sector->strSectorName : '' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">About Me</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->bio }}</td>
                </tr>
            </table>
        </center>
    </section>
</body>

</html>
