<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Horizontal Student Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-save {
            background-color: #008CBA;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .horizontal-form {
            display: grid;
            grid-template-columns: 1fr 2fr;
            /* label column + input column */
            column-gap: 20px;
            row-gap: 15px;
            align-items: center;
        }

        .horizontal-form label {
            text-align: right;
            padding-right: 10px;
            font-weight: bold;
        }

        .horizontal-form input,
        .horizontal-form select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        @media (max-width: 600px) {
            .horizontal-form {
                grid-template-columns: 1fr;
                /* on small screens stack them */
            }

            .horizontal-form label {
                text-align: left;
                padding-right: 0;
            }
        }
    </style>
</head>

<body>

    <div class="form-header">

        <button class="btn  float-end">Enter Student Detail's</button>
    </div>

    <div class="form-container">
        <form action="{{ Route('student.store') }}" method="POST">
            @csrf
            <div class="horizontal-form">
                <label for="student_name">Student Name:</label>
                <input type="text" id="student_name" name="name" placeholder="Enter student name">

                <label for="class">Class:</label>
                <input type="text" id="class" name="class" placeholder="Enter class">

                <label for="contact_no">Contact No.:</label>
                <input type="tel" id="contact_no" name="contact" placeholder="Enter contact number">

                <label for="courses">Courses:</label>
                <select id="courses" name="courses">
                    <option value="">-- Select Course --</option>
                    <option value="math">Mathematics</option>
                    <option value="science">Science</option>
                    <option value="history">History</option>
                </select>

                <label for="country">Country Name:</label>
                <input type="text" id="country" name="country" placeholder="Enter country name">

                <button class="btn btn-save">Save</button>
                <a href="{{ Route('student.index') }}" class="btn btn-primary"> Back</a>

            </div>
        </form>
    </div>

</body>

</html>
