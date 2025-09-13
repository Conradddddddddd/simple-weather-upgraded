<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = escapeshellarg($_POST["city"]);
    $receiver = escapeshellarg($_POST["receiver"]);

    // Full path to Python
    $python = "C:\\Users\\raymo\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";

    // Run Python script with arguments
    $command = "\"$python\" C:\\xampp\\htdocs\\pythonprajik\\integration.py $city $receiver";
    $output = shell_exec($command . " 2>&1");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Weather Notification Result</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light p-5">
<div class="container">
  <div class="card shadow p-4">
    <h2 class="mb-3">Weather Notification Result</h2>
    <?php if (isset($output)): ?>
      <?php if (strpos($output, "Weather update sent successfully") !== false): ?>
        <!-- Success Modal Trigger -->
        <button type="button" class="btn btn-success w-100 mb-3" data-bs-toggle="modal" data-bs-target="#successModal">
          Show Confirmation
        </button>
        <!-- Success Modal -->
        <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">Success!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <?php echo htmlspecialchars($output); ?>
              </div>
              <div class="modal-footer">
                <a href="weather_form.php" class="btn btn-success">Return</a>
              </div>
            </div>
          </div>
        </div>
        <script>
          // Auto show modal on page load
          window.onload = function() {
            var modal = new bootstrap.Modal(document.getElementById('successModal'));
            modal.show();
          }
        </script>
      <?php else: ?>
        <div class="alert alert-danger">
          <?php echo htmlspecialchars($output); ?>
        </div>
        <a href="weather_form.php" class="btn btn-primary w-100">Return</a>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div>
</body>
</html>