<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weather Checker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card shadow-lg rounded-3 p-4">
            <h2 class="mb-4 text-center">PHP cURL Weather Checker</h2>
            <form action="weather.php" method="GET" class="d-flex">
                <input type="text" name="city" class="form-control me-2" placeholder="Enter city name" required>
                <button class="btn btn-success">Check Weather</button>
            </form>
        </div>
    </div>
</body>
</html>
