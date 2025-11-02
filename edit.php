<?php
include 'db.php';

$user_id = intval($_GET['user_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) {
  die("User not found");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_experience'])) {
        $stmt = $pdo->prepare("INSERT INTO experiences (user_id, name, description, startdate, enddate) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
          $user_id,
          $_POST['name'] ?? '',
          $_POST['description'] ?? '',
          $_POST['startdate'] ?? null,
          $_POST['enddate'] ?? null
        ]);
    }
    if (isset($_POST['update_experience'])) {
        $stmt = $pdo->prepare("UPDATE experiences SET name=?, description=?, startdate=?, enddate=? WHERE id=? AND user_id=?");
        $stmt->execute([
          $_POST['name'] ?? '',
          $_POST['description'] ?? '',
          $_POST['startdate'] ?? null,
          $_POST['enddate'] ?? null,
          intval($_POST['id'] ?? 0),
          $user_id
        ]);
    }
    if (isset($_POST['delete_experience'])) {
        $stmt = $pdo->prepare("DELETE FROM experiences WHERE id=? AND user_id=?");
        $stmt->execute([intval($_POST['id'] ?? 0), $user_id]);
    }

    if (isset($_POST['add_education'])) {
        $stmt = $pdo->prepare("INSERT INTO educations (user_id, name, description, startdate, enddate) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
          $user_id,
          $_POST['name'] ?? '',
          $_POST['description'] ?? '',
          $_POST['startdate'] ?? null,
          $_POST['enddate'] ?? null
        ]);
    }
    if (isset($_POST['update_education'])) {
        $stmt = $pdo->prepare("UPDATE educations SET name=?, description=?, startdate=?, enddate=? WHERE id=? AND user_id=?");
        $stmt->execute([
          $_POST['name'] ?? '',
          $_POST['description'] ?? '',
          $_POST['startdate'] ?? null,
          $_POST['enddate'] ?? null,
          intval($_POST['id'] ?? 0),
          $user_id
        ]);
    }
    if (isset($_POST['delete_education'])) {
        $stmt = $pdo->prepare("DELETE FROM educations WHERE id=? AND user_id=?");
        $stmt->execute([intval($_POST['id'] ?? 0), $user_id]);
    }

    if (isset($_POST['add_skill'])) {
        $stmt = $pdo->prepare("INSERT INTO skills (user_id, name, level) VALUES (?, ?, ?)");
        $stmt->execute([
          $user_id,
          $_POST['name'] ?? '',
          $_POST['level'] ?? 'Beginner'
        ]);
    }
    if (isset($_POST['update_skill'])) {
        $stmt = $pdo->prepare("UPDATE skills SET name=?, level=? WHERE id=? AND user_id=?");
        $stmt->execute([
          $_POST['name'] ?? '',
          $_POST['level'] ?? 'Beginner',
          intval($_POST['id'] ?? 0),
          $user_id
        ]);
    }
    if (isset($_POST['delete_skill'])) {
        $stmt = $pdo->prepare("DELETE FROM skills WHERE id=? AND user_id=?");
        $stmt->execute([intval($_POST['id'] ?? 0), $user_id]);
    }

    if (isset($_POST['add_interest'])) {
        $stmt = $pdo->prepare("INSERT INTO interests (user_id, name, description, icon) VALUES (?, ?, ?, ?)");
        $stmt->execute([
          $user_id,
          $_POST['name'] ?? '',
          $_POST['description'] ?? '',
          $_POST['icon'] ?? ''
        ]);
    }
    if (isset($_POST['update_interest'])) {
        $stmt = $pdo->prepare("UPDATE interests SET name=?, description=?, icon=? WHERE id=? AND user_id=?");
        $stmt->execute([
          $_POST['name'] ?? '',
          $_POST['description'] ?? '',
          $_POST['icon'] ?? '',
          intval($_POST['id'] ?? 0),
          $user_id
        ]);
    }
    if (isset($_POST['delete_interest'])) {
        $stmt = $pdo->prepare("DELETE FROM interests WHERE id=? AND user_id=?");
        $stmt->execute([intval($_POST['id'] ?? 0), $user_id]);
    }

    header("Location: edit.php?user_id=$user_id");
    exit;
}

$experiences = $pdo->prepare("SELECT * FROM experiences WHERE user_id=? ORDER BY startdate ASC");
$experiences->execute([$user_id]);
$experiences = $experiences->fetchAll();

$educations = $pdo->prepare("SELECT * FROM educations WHERE user_id=? ORDER BY startdate ASC");
$educations->execute([$user_id]);
$educations = $educations->fetchAll();

$skills = $pdo->prepare("SELECT * FROM skills WHERE user_id=? ORDER BY name ASC");
$skills->execute([$user_id]);
$skills = $skills->fetchAll();

$interests = $pdo->prepare("SELECT * FROM interests WHERE user_id=? ORDER BY name ASC");
$interests->execute([$user_id]);
$interests = $interests->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Edit resume<?= htmlspecialchars($user['firstname']." ".$user['lastname']) ?></title>
  <link rel="stylesheet" href="style.css">
  <style>
    body { padding:20px; font-family:Arial,sans-serif; }
    .grid { display:grid; gap:24px; }
    section.editor { border:1px solid #ddd; border-radius:12px; padding:16px; background:#fafafa; }
    section.editor h2 { margin:0 0 12px 0; }
    form.item { margin-bottom:12px; padding:12px; border:1px dashed #ccc; border-radius:10px; background:#fff; }
    form.item .row { display:grid; gap:8px; grid-template-columns: 1fr; }
    input[type="text"], input[type="date"], textarea, select {
      width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; font-size:14px;
    }
    textarea { min-height:90px; }
    .actions { margin-top:8px; display:flex; gap:8px; }
    button { padding:8px 12px; border:none; border-radius:8px; cursor:pointer; }
    button[name^="update_"] { background:#1878d3; color:#fff; }
    button[name^="delete_"] { background:#c62828; color:#fff; }
    button.add { background:#2e7d32; color:#fff; }
    .hint { font-size:12px; color:#666; margin-top:6px; }
  </style>
</head>
<body>
  <h1>Edit resume for<?= htmlspecialchars($user['firstname']." ".$user['lastname']) ?></h1>
  <p><a href="view.php?user_id=<?= $user_id ?>">See resume.</a></p>

  <div class="grid">

    <section class="editor" id="experiences">
      <h2>Experiences</h2>

      <?php foreach ($experiences as $exp): ?>
        <form class="item" method="post">
          <input type="hidden" name="id" value="<?= $exp['id'] ?>">
          <div class="row">
            <input type="text" name="name" value="<?= htmlspecialchars($exp['name']) ?>" placeholder="Job name">
            <input type="date" name="startdate" value="<?= $exp['startdate'] ?>">
            <input type="date" name="enddate" value="<?= $exp['enddate'] ?>">
            <textarea name="description" placeholder="Description"><?= htmlspecialchars($exp['description']) ?></textarea>
          </div>
          <div class="actions">
            <button type="submit" name="update_experience">Edit</button>
            <button type="submit" name="delete_experience">Delete</button>
          </div>
        </form>
      <?php endforeach; ?>

      <h3>Add experience</h3>
      <form class="item" method="post">
        <div class="row">
          <input type="text" name="name" placeholder="joob name" required>
          <input type="date" name="startdate" required>
          <input type="date" name="enddate">
          <textarea name="description" placeholder="Description"></textarea>
        </div>
        <button class="add" type="submit" name="add_experience">Add</button>
      </form>
    </section>

    <section class="editor" id="educations">
      <h2>Education</h2>

      <?php foreach ($educations as $edu): ?>
        <form class="item" method="post">
          <input type="hidden" name="id" value="<?= $edu['id'] ?>">
          <div class="row">
            <input type="text" name="name" value="<?= htmlspecialchars($edu['name']) ?>" placeholder="Education name">
            <input type="date" name="startdate" value="<?= $edu['startdate'] ?>">
            <input type="date" name="enddate" value="<?= $edu['enddate'] ?>">
            <textarea name="description" placeholder="Description"><?= htmlspecialchars($edu['description']) ?></textarea>
          </div>
          <div class="actions">
            <button type="submit" name="update_education">Edit</button>
            <button type="submit" name="delete_education">Delete</button>
          </div>
        </form>
      <?php endforeach; ?>

      <h3>Add education</h3>
      <form class="item" method="post">
        <div class="row">
          <input type="text" name="name" placeholder="Education name" required>
          <input type="date" name="startdate" required>
          <input type="date" name="enddate">
          <textarea name="description" placeholder="Description"></textarea>
        </div>
        <button class="add" type="submit" name="add_education">Add</button>
      </form>
    </section>

    <section class="editor" id="skills">
      <h2>Skills</h2>

      <?php foreach ($skills as $s): ?>
        <form class="item" method="post">
          <input type="hidden" name="id" value="<?= $s['id'] ?>">
          <div class="row">
            <input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>" placeholder="Skill name">
            <select name="level">
              <?php
                $levels = ['Beginner','Proficient','Expert'];
                foreach ($levels as $lvl) {
                  $sel = ($s['level'] === $lvl) ? 'selected' : '';
                  echo "<option $sel>$lvl</option>";
                }
              ?>
            </select>
          </div>
          <div class="actions">
            <button type="submit" name="update_skill">Edit</button>
            <button type="submit" name="delete_skill">Delete</button>
          </div>
        </form>
      <?php endforeach; ?>

      <h3>Add skill</h3>
      <form class="item" method="post">
        <div class="row">
          <input type="text" name="name" placeholder="Skill name" required>
          <select name="level">
            <option>Beginner</option>
            <option>Proficient</option>
            <option>Expert</option>
          </select>
        </div>
        <button class="add" type="submit" name="add_skill">Add</button>
      </form>
    </section>

    <section class="editor" id="interests">
      <h2>Interest</h2>

      <?php foreach ($interests as $i): ?>
        <form class="item" method="post">
          <input type="hidden" name="id" value="<?= $i['id'] ?>">
          <div class="row">
            <input type="text" name="name" value="<?= htmlspecialchars($i['name']) ?>" placeholder="Name">
            <input type="text" name="icon" value="<?= htmlspecialchars($i['icon']) ?>" placeholder="Icon">
            <textarea name="description" placeholder="Description"><?= htmlspecialchars($i['description']) ?></textarea>
          </div>
          <div class="actions">
            <button type="submit" name="update_interest">Edit</button>
            <button type="submit" name="delete_interest">Delete</button>
          </div>
          <p class="hint"></p>
        </form>
      <?php endforeach; ?>

      <h3>Add interest</h3>
      <form class="item" method="post">
        <div class="row">
          <input type="text" name="name" placeholder="Name" required>
          <input type="text" name="icon" placeholder="Icon">
          <textarea name="description" placeholder="Description"></textarea>
        </div>
        <button class="add" type="submit" name="add_interest">Add</button>
      </form>
    </section>

  </div>

  <hr>
  <p><a href="view.php?user_id=<?= $user_id ?>">See CV.</a></p>

</body>
</html>