<html>

<body>
    <style>
        table td {
            border-collapse: collapse !important;
        }
    </style>

    <section class="section-pad">
        <center>
            <!-- Logo Section -->
            <table style="width: 40%; border-collapse: collapse !important;">
                <tr>
                    <td style="text-align: center; border: 1px solid #0066B3;">
                        <img style="margin-bottom: 10px;" height="150px"
                            src="https://getdemo.in/designer3/Talentverve/images/logo-new.png" alt="TalentVerve Logo" />
                    </td>
                </tr>
            </table>

            <!-- Contact Info Table -->
            <table style="width: 40%; border-collapse: collapse !important;">
                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; width: 32%; color: #0066B3; font-weight: bold;">Name</td>
                    <td style="width: 3%; color: #4CAF50;">:</td>
                    <td style="width: 72%; color: #333;">{{ $data['name'] }}</td>
                </tr>

                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; width: 32%; color: #0066B3; font-weight: bold;">Company Name</td>
                    <td style="width: 3%; color: #4CAF50;">:</td>
                    <td style="width: 72%; color: #333;">{{ $data['company_name'] }}</td>
                </tr>

                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; width: 25%; color: #0066B3; font-weight: bold;">Email</td>
                    <td style="width: 3%; color: #4CAF50;">:</td>
                    <td style="width: 72%; color: #333;">{{ $data['email'] }}</td>
                </tr>

                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; width: 25%; color: #0066B3; font-weight: bold;">Mobile</td>
                    <td style="width: 3%; color: #4CAF50;">:</td>
                    <td style="width: 72%; color: #333;">{{ $data['mobile'] }}</td>
                </tr>

                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; width: 25%; color: #0066B3; font-weight: bold;">Location</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data['location'] }}</td>
                </tr>

                <tr style="border: 1px solid #0066B3;">
                    <td style="padding: 6px 5px; width: 25%; color: #0066B3; font-weight: bold;">Remark</td>
                    <td style="color: #4CAF50;">:</td>
                    <td style="color: #333;">{{ $data['remark'] }}</td>
                </tr>



            </table>

        </center>
    </section>
</body>

</html>
