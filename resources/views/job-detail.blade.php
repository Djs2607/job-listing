<!DOCTYPE html>
<html>
<head>
    <title>Job Detail</title>
</head>
<body>

    <h1>{{ $job->title }}</h1>

    <p>Salary: {{ $job->salary }}</p>
    <p>Description: {{ $job->description }}</p>

    <a href="/jobs">Back to job list</a>

</body>
</html>