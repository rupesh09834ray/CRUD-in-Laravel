<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>University Student Full Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            text-align: center;
        }

        .add-button {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #f5f5f5;
        }

        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
        }

        .btn-view {
            background-color: #007bff;
        }

        .btn-edit {
            background-color: #ffc107;
            color: black;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .scroll-container {
            overflow-x: auto;
        }
    </style>
</head>

<body>

    <h2>University Student Full Details</h2>
    <button class="add-button">Add New Student</button>

    <div class="scroll-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Email</th>
                    <th>Contact</th>
                    <th>Class</th>
                    <th>Course</th>
                    <th>Country</th>

                    <!-- Parent Info -->
                    <th>Parent Name</th>
                    <th>Relationship</th>
                    <th>Parent Contact</th>
                    <th>Parent Email</th>

                    <!-- Emergency Contact -->
                    <th>Emergency Contact Name</th>
                    <th>Emergency Phone</th>
                    <th>Emergency Relation</th>

                    <!-- Previous Academic -->
                    <th>Previous School</th>
                    <th>Previous Course</th>
                    <th>Grade/Percentage</th>
                    <th>Year of Passing</th>

                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>2023101</td>
                    <td>Samantha Lee</td>
                    <td>Female</td>
                    <td>2003-03-12</td>
                    <td>samantha.lee@example.com</td>
                    <td>+1 (555) 345-6789</td>
                    <td>2nd Year</td>
                    <td>Psychology</td>
                    <td>USA</td>

                    <!-- Parent -->
                    <td>Michael Lee</td>
                    <td>Father</td>
                    <td>+1 (555) 123-4567</td>
                    <td>mlee@example.com</td>

                    <!-- Emergency -->
                    <td>Emily Lee</td>
                    <td>+1 (555) 987-6543</td>
                    <td>Sister</td>

                    <!-- Previous -->
                    <td>Lincoln High School</td>
                    <td>Science</td>
                    <td>89%</td>
                    <td>2021</td>

                    <td>
                        <button class="btn btn-view">View</button>
                        <button class="btn btn-edit">Edit</button>
                        <button class="btn btn-delete">Delete</button>
                    </td>
                </tr>

                <!-- Add more student rows as needed -->

            </tbody>
        </table>
    </div>

</body>

</html>
