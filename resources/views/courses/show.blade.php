<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->code }} - {{ $course->title }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f9fafb; color: #111827; }
        .card { background: #ffffff; border: 1px solid #d1d5db; padding: 24px; border-radius: 6px; margin-bottom: 24px; }
        a { color: #2563eb; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
        ul { line-height: 1.8; }
    </style>
</head>
<body>
    <p><a href="{{ route('courses.index') }}">&larr; Back to Course Catalog</a></p>

    <div class="card">
        <h1>{{ $course->code }}: {{ $course->title }}</h1>
        <p><strong>Credits:</strong> {{ $course->credits }}</p>
        <p><strong>Description:</strong> {{ $course->description ?? 'No description available.' }}</p>
    </div>

    <div class="card">
        <h2>Instructor Information</h2>
        <p><strong>Name:</strong> {{ $course->instructor->name }}</p>
        <p><strong>Email:</strong> {{ $course->instructor->email }}</p>
        <p><strong>Department:</strong> {{ $course->instructor->department ?? 'N/A' }}</p>

        <h3>Other Courses Taught by {{ $course->instructor->name }}</h3>
        <ul>
            @foreach ($course->instructor->courses as $otherCourse)
                <li>
                    @if ($otherCourse->id === $course->id)
                        <strong>{{ $otherCourse->code }} - {{ $otherCourse->title }} (Current)</strong>
                    @else
                        <a href="{{ route('courses.show', $otherCourse->id) }}">
                            {{ $otherCourse->code }} - {{ $otherCourse->title }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>