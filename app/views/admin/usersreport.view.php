<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Users Report</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    h1 {
        text-align: center;
    }

    table {
        width: 80%;
        margin: 0 auto;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 10px;
        border: 1px solid #ccc;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    tr:nth-child(even) {
        background-color: #fafafa;
    }
    </style>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Automatically trigger the report generation
        window.location.href = "<?=ROOT?>/ReportController/downloadPDF?path=Admin/userReport";
    });
    </script>
</head>

<body>

    <h1><?=htmlspecialchars($data['title'])?></h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <?php if(!empty($data['users'])):?>
        <tbody>
            <?php foreach($data['users'] as $user):?>
            <tr>
                <td><?=htmlspecialchars($user->UserID)?></td>
                <td><?=htmlspecialchars($user->UserName)?></td>
                <td><?=htmlspecialchars($user->Email)?></td>
                <td><?=htmlspecialchars($user->RoleName)?></td>
            </tr>
            <?php endforeach;?>
        </tbody>
        <?php else:?>
        <tbody>
            <tr>
                <td colspan="4" style="text-align: center;">No users found.</td>
            </tr>
        </tbody>
        <?php endif;?>
    </table>
</body>

</html>