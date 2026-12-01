<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Enquiry</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <h2>New Property Enquiry</h2>

    <p>You have received a new enquiry through your website.</p>

    <table cellpadding="10" cellspacing="0" border="1"
        style="border-collapse: collapse; width: 100%;">

        <tr>
            <th align="left">Name</th>
            <td>{{ $enquiry->name }}</td>
        </tr>

        <tr>
            <th align="left">Email</th>
            <td>{{ $enquiry->email }}</td>
        </tr>

        <tr>
            <th align="left">Phone</th>
            <td>{{ $enquiry->phone ?? 'Not provided' }}</td>
        </tr>

        <tr>
            <th align="left">Interested In</th>
            <td>{{ $enquiry->help }}</td>
        </tr>

        <tr>
            <th align="left">Message</th>
            <td>{{ $enquiry->message }}</td>
        </tr>

        <tr>
            <th align="left">Submitted At</th>
            <td>{{ $enquiry->created_at }}</td>
        </tr>

    </table>

    <p>Please follow up with the customer.</p>

</body>
</html>