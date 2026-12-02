<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Catalog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f9fafb; color: #111827; }
        h1 { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #ffffff; }
        th, td { border: 1px solid #d1d5db; padding: 12px; text-align: left; }
        th { background: #1f2937; color: #ffffff; }
        tr:nth-child(even) { background: #f3f4f6; }
        a { color: #2563eb; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Course Catalog</h1>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Title</th>
                <th>Credits</th>
                <th>Instructor</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->code }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->credits }}</td>
                    <td>{{ $course->instructor->name }}</td>
                    <td><a href="{{ route('courses.show', $course->id) }}">View Course</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>