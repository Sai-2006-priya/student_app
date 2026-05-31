<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="#">Student Portal</a>

        <div>
            <a href="/student/create" class="btn btn-success btn-sm">
                Add Student
            </a>

            <a href="/student/view" class="btn btn-primary btn-sm">
                Search Student
            </a>
        </div>
        <a href="/logout" class="btn btn-danger">
              Logout
        </a>

    </div>
</nav>

@yield('content')
</body>
</html>