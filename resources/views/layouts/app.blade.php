<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Task Manager</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
  --primary-blue: #007EA7;
  --accent-green: #A8DCAB;
  --bg-light: #E0F7FA;
  --card-bg: #ffffff;
  --border-gray: #B0BEC5;
  --hover-light: rgba(0, 126, 167, 0.1);
}

body {
  background-color: var(--bg-light);
}

.navbar {
  background-color: var(--primary-blue);
}

.btn-primary {
  background-color: var(--primary-blue);
  border-color: var(--primary-blue);
  transition: background-color 0.3s ease;
}
.btn-primary:hover {
  background-color: var(--hover-light);
  color: var(--primary-blue);
}

.card {
  background-color: var(--card-bg);
  border: 1px solid var(--border-gray);
  border-radius: 12px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.table thead {
  background-color: var(--hover-light);
}

.badge-complete {
  background-color: #19c37d;  /* green */
  color: #ffffff;
}

.badge-pending {
  background-color: #fff3cd;  /* pale amber */
  color: #664d03;             /* dark amber text */
  border: 1px solid #ffe69c;  /* subtle outline so it’s visible on white */
}

  </style>
</head>
<body>
<nav class="navbar mb-4">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('tasks.index') }}">🗒️ Task Manager System</a>
  </div>
</nav>

<div class="container">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
