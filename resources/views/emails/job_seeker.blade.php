@php
    $function = App\Models\Functions::where([
        'iStatus' => 1,
        'isDelete' => 0,
        'functionId' => $data->function,
    ])->first();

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
                    <td style="padding: 6px 5px; width: 40%; color: #0066B3; font-weight: bold;"> Name</td>
                    <td style="width: 3%; color: #4CAF50;">:</td>
                    <td style="width: 67%; color: #333;">{{ $data->name }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Email</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->email }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Date of Birth</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ date('d-m-Y', strtotime($data->date_of_birth)) }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Gender</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->gender ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Phone</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->phone ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Qualification </td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->qualification ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Total Experience (years)</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->total_experience_years ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Current Location</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->current_location ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Looking for which pharma function
                    </td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $function->functionName ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Current Company</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->current_company ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Current Position</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->current_position ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Current CTC (₹)</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->current_ctc ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Expected CTC (₹)</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->expected_ctc ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Preferred Location</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->preferred_location ?? '-' }}</td>
                </tr>
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; color: #0066B3; font-weight: bold;">Previous Employer</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data->previous_employer ?? '-' }}</td>
                </tr>

            </table>
        </center>
    </section>
</body>

</html>
