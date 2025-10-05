<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Certificate Generator</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow p-4 mx-auto" style="max-width:500px;">
    <h3 class="text-center mb-4">Generate Certificate</h3>
    <form method="POST" action="generate.php">
      <div class="mb-3">
        <label for="name" class="form-label">Enter Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Generate PDF</button>
    </form>
  </div>
</div>

</body>
</html>
