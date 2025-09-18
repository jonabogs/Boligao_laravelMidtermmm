<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Departments</h1>
    <ul>
        @foreach ($departments as $department)
            <li>{{ $department->name }}</li>
        @endforeach
    </ul>
    <h1>Employees</h1>
    <ul>
        @foreach ($employees as $employee)
            <li>{{ $employee->name }} - {{ $employee->position }} - {{ $employee->department->name ?? 'No Department' }}</li>
        @endforeach
    </ul>
</body>
</html>