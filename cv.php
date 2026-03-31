<?php
// Prevent direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.html');
  exit;
}

// Create uploads folder
$uploadDir = "uploads/";
if (!file_exists($uploadDir)) {
  mkdir($uploadDir, 0755, true);
}

// Upload settings
$allowedImageTypes = ['jpg','jpeg','png','gif'];
$maxFileSize = 5 * 1024 * 1024; // 5MB

$photo_src = '';
$errorMessage = '';

// Handle upload
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {

  $fileName = $_FILES['photo']['name'];
  $tempName = $_FILES['photo']['tmp_name'];
  $fileSize = $_FILES['photo']['size'];
  $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

  if (!in_array($fileExt, $allowedImageTypes)) {
    $errorMessage = "Invalid file type.";
  } 
  elseif ($fileSize > $maxFileSize) {
    $errorMessage = "File too large (max 5MB).";
  } 
  else {
    $newFileName = uniqid() . '.' . $fileExt;
    $targetPath  = $uploadDir . $newFileName;

    if (move_uploaded_file($tempName, $targetPath)) {
      $photo_src = $targetPath;
    } else {
      $errorMessage = "Upload failed.";
    }
  }
}

// Safe function
function safe($key) {
  return htmlspecialchars($_POST[$key] ?? '');
}

// Get form data
$name       = safe('full_name');
$job_title  = safe('job_title');
$email      = safe('email');
$phone      = safe('phone');
$address    = safe('address');
$about      = safe('about');
$education  = safe('education');
$experience = safe('experience');
$skills     = safe('skills');

// Skills array
$skills_list = array_filter(array_map('trim', explode(',', $skills)));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $name ?: 'CV' ?> — CV</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($errorMessage): ?>
  <div style="background:#fee;color:#c33;padding:15px;margin:20px;border:1px solid #fcc;border-radius:5px;">
    ⚠ <?= $errorMessage ?>
  </div>
<?php endif; ?>

<div class="cv-wrapper">

  <div class="cv-header">
    <?php if (!empty($photo_src)): ?>
      <img src="<?= htmlspecialchars($photo_src) ?>" class="cv-photo">
    <?php endif; ?>

    <div class="cv-identity">
      <h1><?= $name ?></h1>
      <p class="cv-jobtitle"><?= $job_title ?></p>
      <div class="cv-contact">
        <span>✉ <?= $email ?></span>
        <span>📞 <?= $phone ?></span>
        <span>📍 <?= $address ?></span>
      </div>
    </div>
  </div>

  <div class="cv-body">

    <div class="cv-section">
      <h2>About Me</h2>
      <p><?= nl2br($about ?? '') ?></p>
    </div>

    <div class="cv-section">
      <h2>Education</h2>
      <p><?= nl2br($education ?? '') ?></p>
    </div>

    <div class="cv-section">
      <h2>Work Experience</h2>
      <p><?= nl2br($experience ?? '') ?></p>
    </div>

    <div class="cv-section">
      <h2>Skills</h2>
      <div class="skills-list">
        <?php if (!empty($skills_list)): ?>
          <?php foreach ($skills_list as $skill): ?>
            <span class="skill-tag"><?= htmlspecialchars($skill) ?></span>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No skills provided</p>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <div class="cv-footer">
    <a href="index.html">← Go Back</a>
  </div>

</div>

</body>
</html>