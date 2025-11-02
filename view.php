<?php
include 'db.php';

$user_id = intval($_GET['user_id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
  die("User not found");
}

$educations = $pdo->prepare("SELECT * FROM educations WHERE user_id = ? ORDER BY startdate ASC");
$educations->execute([$user_id]);
$educations = $educations->fetchAll();

$experiences = $pdo->prepare("SELECT * FROM experiences WHERE user_id = ? ORDER BY startdate ASC");
$experiences->execute([$user_id]);
$experiences = $experiences->fetchAll();

$skills = $pdo->prepare("SELECT * FROM skills WHERE user_id = ?");
$skills->execute([$user_id]);
$skills = $skills->fetchAll();

$interests = $pdo->prepare("SELECT * FROM interests WHERE user_id = ?");
$interests->execute([$user_id]);
$interests = $interests->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($user['firstname']." ".$user['lastname']) ?> - Resume</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
  <nav id="nav">
    <ul class="nav">
      <li><a href="#Profile">Profile</a></li>
      <li><a href="#Education">Education</a></li>
      <li><a href="#Experiences">Experiences</a></li>
      <li><a href="#Skills">Skills</a></li>
      <li><a href="#Interests">Interests</a></li>
      <li><a href="#ContactForm">Join Me</a></li>
    </ul>
  </nav>
</header>

<div id="cover" class="cover">
  <h3 class="name-fond"><?= htmlspecialchars($user['firstname']." ".$user['lastname']) ?></h3>
</div>

<div id="Profile" class="profile">
  <section class="id">
    <h3 class="name-space">
      <?= htmlspecialchars($user['firstname']." ".$user['lastname']) ?><br>
      Tech Student.
    </h3>
  </section>
  <div class="id-container">
    <article class="profile-contact">
      <p><strong>Email :</strong> <a href="mailto:<?= $user['email'] ?>"><?= $user['email'] ?></a></p>
    </article>
    <article class="profile-contact">
      <p><strong>Phone :</strong> <a href="tel:<?= $user['phone'] ?>"><?= $user['phone'] ?></a></p>
    </article>
    <?php if (!empty($user['picture'])): ?>
    <article class="profile-contact">
      <img src="<?= htmlspecialchars($user['picture']) ?>" alt="Portrait">
    </article>
    <?php endif; ?>
  </div>
</div>


<div id="Education" class="wrapper">
  <h2><strong>Education.</strong></h2>
  <div class="container">
    <?php foreach ($educations as $edu): ?>
      <section>
        <span><?= $edu['startdate']." - ".$edu['enddate'] ?></span>
        <h1><?= htmlspecialchars($edu['name']) ?></h1>
        <div class="col">
          <p><?= htmlspecialchars($edu['description']) ?></p>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</div>


<div id="Experiences">
  <h3><strong>Experiences.</strong></h3>
  <div class="experience-wrapper">
    <?php foreach ($experiences as $exp): ?>
      <div class="experience-panel">
        <h3><?= htmlspecialchars($exp['name']) ?></h3>
        <ul>
          <li><?= $exp['startdate']." - ".$exp['enddate'] ?></li>
        </ul>
        <p><?= htmlspecialchars($exp['description']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</div>


<div id="Skills">
  <h3><strong>More Skills.</strong></h3>
  <div class="skills-flex">
    <?php foreach ($skills as $s): ?>
      <section>
        <?= htmlspecialchars($s['name']) ?><br>
        <progress value="<?= $s['level']=='Expert'?100:($s['level']=='Proficient'?70:40) ?>" max="100"></progress><br>
        <?= htmlspecialchars($s['level']) ?>
      </section>
    <?php endforeach; ?>
  </div>
</div>


<div id="Interests">
  <h3 class="title"><strong>Interests.</strong></h3>
  <div class="interests-wrapper">
    <div class="interests-menu">
      <?php foreach ($interests as $i): ?>
        <button><?= $i['icon'] ?> <?= htmlspecialchars($i['name']) ?></button>
      <?php endforeach; ?>
    </div>
    <div class="interests-display">
      <?php if (!empty($interests)): ?>
        <p><?= htmlspecialchars($interests[0]['description']) ?></p>
      <?php endif; ?>
    </div>
  </div>
</div>


<div id="Contact-title">
  <h3><strong>Get in touch with <?= htmlspecialchars($user['firstname']) ?>.</strong></h3>
</div>
<div id="ContactForm">
  <form id="getintouch" action="contact.php" method="post">
    <label for="name">Name :</label>
    <input type="text" id="name" name="name" required>
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" required>
    <label for="message">Message :</label>
    <textarea id="message" name="message" required></textarea>
    <button type="submit">SEND MESSAGE</button>
  </form>
</div>

<footer class="footer">
  <?= date("Y") ?> - <?= htmlspecialchars($user['firstname']." ".$user['lastname']) ?> - DIGITAL RESUME
</footer>

</body>
</html>