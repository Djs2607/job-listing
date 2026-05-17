<!DOCTYPE html>
<html>
<head>
    <title>Jobs</title>
</head>
<body>

    <h1>Available Jobs:</h1>

    <ul>
        @foreach ($jobs as $job)
        <li>
            <a href="/jobs/{{ $job->id }}">
                {{ $job->title }} - {{ $job->salary }}
            </a>
        </li>
        @endforeach
    </ul>

</body>
</html>