<?php
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Status</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
            min-height: 100vh;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .container {
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table-header {
            padding: 24px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-header h2 {
            font-size: 1.35rem;
            font-weight: 600;
            color: #1a202c;
        }

        .btn-back {
            display: inline-block;
            background-color: #edf2f7;
            color: #4a5568;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .btn-back:hover {
            background-color: #e2e8f0;
            color: #1a202c;
        }

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead tr {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        th {
            padding: 14px 20px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #718096;
            font-weight: 600;
        }

        td {
            padding: 16px 20px;
            font-size: 0.95rem;
            color: #2d3748;
            border-bottom: 1px solid #edf2f7;
        }

        tbody tr:hover {
            background-color: #fcfdfe;
        }

        .file-name {
            font-family: monospace;
            background: #f7fafc;
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            font-size: 0.85rem;
        }

        /* Status Badges */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background-color: #def7ec;
            color: #03543f;
        }

        .badge-pending {
            background-color: #fef08a;
            color: #713f12;
        }

        .empty-row {
            text-align: center;
            color: #a0aec0;
            padding: 36px;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="table-header">
        <h2>Submission Status List</h2>
        <a href="Assignment_Submition.html" class="btn-back">&larr; Back to Form</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>File Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM submission ORDER BY id DESC"; 
                $result = mysqli_query($conn, $sql);
                
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['subject']) . "</td>";
                        echo "<td><span class='file-name'>" . htmlspecialchars($row['filename']) . "</span></td>";
                        
                        if ($row['status'] == 'Submitted') {
                            echo "<td><span class='badge badge-success'>" . htmlspecialchars($row['status']) . "</span></td>";
                        } else {
                            echo "<td><span class='badge badge-pending'>" . htmlspecialchars($row['status']) . "</span></td>";
                        }
                        
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' class='empty-row'>No submission records found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>