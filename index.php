
<?php

$subjects = [
    "class-10-science" => "Class 10 Science",
    "class-10-mathematics" => "Class 10 Mathematics",
    "class-10-social-science" => "Class 10 Social Science",
    "class-11-micro-economics" => "Class 11 Micro Economics",
    "class-11-physics" => "Class 11 Physics",
    "class-11-chemistry" => "Class 11 Chemistry",
    "class-12-physics" => "Class 12 Physics",
    "class-12-mathematics" => "Class 12 Mathematics",
    "class-12-english" => "Class 12 English",
    "programming-it" => "Programming & IT"
];

$icons = [
    "🔬",
    "📐",
    "🌍",
    "📊",
    "⚛️",
    "🧪",
    "🚀",
    "➗",
    "📖",
    "💻"
];

$resources = [
    "syllabus" => [
        "name" => "Syllabus",
        "icon" => "📋",
        "description" => "Explore the complete subject syllabus."
    ],
    "notes" => [
        "name" => "Handwritten Notes",
        "icon" => "📝",
        "description" => "Read organised study notes."
    ],
    "questions" => [
        "name" => "Important Questions",
        "icon" => "🎯",
        "description" => "Prepare with important questions."
    ],
    "mindmaps" => [
        "name" => "Mind Maps",
        "icon" => "🧠",
        "description" => "Understand topics through visual learning."
    ]
];

$page = $_GET["page"] ?? "home";
$subject = $_GET["subject"] ?? "";
$resource = $_GET["resource"] ?? "";

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function renderSubjects($subjects, $icons) {
    $count = 0;

    foreach ($subjects as $slug => $name) {
        $icon = $icons[$count] ?? "📚";

        echo '
        <a class="subject-card" href="index.php?page=subject&subject=' . e($slug) . '">
            <div class="subject-icon">' . $icon . '</div>
            <h3>' . e($name) . '</h3>
            <p>Explore study materials</p>
            <span class="card-arrow">Explore →</span>
        </a>';

        $count++;
    }
}

$formSuccess = "";
$formError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && $page === "contact") {

    require_once "config/database.php";

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $course_class = trim($_POST["course_class"] ?? "");
    $doubt = trim($_POST["doubt"] ?? "");
    $feedback = trim($_POST["feedback"] ?? "");

    if ($full_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $formError = "Please enter your name and a valid email address.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO registrations
            (full_name, email, mobile, course_class, doubt, feedback)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            $stmt->bind_param(
                "ssssss",
                $full_name,
                $email,
                $mobile,
                $course_class,
                $doubt,
                $feedback
            );

            if ($stmt->execute()) {
                $formSuccess = "Thank you! Your submission has been received.";
            } else {
                $formError = "Unable to submit your details. Please try again.";
            }

            $stmt->close();

        } else {

            $formError = "Unable to process your submission right now.";

        }

        $conn->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <link rel="icon" href="assets/images/fevicons.png">

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CodeHive Shubham | Learn • Practice • Grow</title>

    <meta name="description" content="Explore subjects, study notes, important questions and learning resources at CodeHive Shubham.">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

<header class="navbar">

    <a href="index.php" class="logo">
        <span class="logo-icon">&lt;/&gt;</span>
        <span>CodeHive <strong>Shubham</strong></span>
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
        ☰
    </button>

    <nav class="nav-links" id="navLinks">

        <a href="index.php" class="<?= $page === 'home' ? 'active' : '' ?>">
            Home
        </a>

        <a href="index.php?page=explore" class="<?= $page === 'explore' ? 'active' : '' ?>">
            Explore
        </a>

        <a href="index.php?page=about" class="<?= $page === 'about' ? 'active' : '' ?>">
            About
        </a>

        <a href="index.php?page=contact" class="<?= $page === 'contact' ? 'active' : '' ?>">
            Contact
        </a>

    </nav>

</header>

<main>

<?php if ($page === "home"): ?>

<section class="hero">

    <div class="hero-content">

        <div class="eyebrow">
            <span class="eyebrow-dot"></span>
            LEARN • PRACTICE • GROW
        </div>

        <h1>
            Build Your Future With
            <span class="highlight">Knowledge.</span>
        </h1>

        <p>
            Your personal learning space to explore subjects,
            access study materials and develop new skills.
        </p>

        <div class="hero-buttons">

            <a href="index.php?page=explore" class="btn btn-primary">
                Explore Subjects →
            </a>

            <a href="index.php?page=about" class="btn btn-outline">
                Learn More
            </a>

        </div>

        <div class="hero-stats">

            <div>
                <strong>10+</strong>
                <span>Learning Areas</span>
            </div>

            <div>
                <strong>4</strong>
                <span>Resource Types</span>
            </div>

            <div>
                <strong>1</strong>
                <span>Learning Hub</span>
            </div>

        </div>

    </div>

    <div class="hero-visual">

        <div class="visual-glow"></div>

        <div class="floating-card card-one">
            <span>📚</span>
            <strong>Learn</strong>
            <small>Build knowledge</small>
        </div>

        <div class="floating-card card-two">
            <span>💻</span>
            <strong>Practice</strong>
            <small>Develop skills</small>
        </div>

        <div class="floating-card card-three">
            <span>🚀</span>
            <strong>Grow</strong>
            <small>Reach your goals</small>
        </div>

        <div class="code-symbol">&lt;/&gt;</div>

    </div>

</section>

<section class="section">

    <div class="section-heading">

        <span class="section-label">START LEARNING</span>

        <h2>
            Explore Your
            <span class="highlight">Learning Hub</span>
        </h2>

        <p>
            Choose your subject and find the resources you need.
        </p>

    </div>

    <div class="subject-grid">
        <?php renderSubjects($subjects, $icons); ?>
    </div>

    <div class="center-action">

        <a href="index.php?page=explore" class="btn btn-primary">
            View All Subjects →
        </a>

    </div>

</section>

<section class="feature-section">

    <div class="section-heading">

        <span class="section-label">STUDY SMARTER</span>

        <h2>
            Everything You Need to
            <span class="highlight">Learn</span>
        </h2>

        <p>Organised resources to make studying easier.</p>

    </div>

    <div class="feature-grid">

        <div class="feature-card">
            <span>📋</span>
            <h3>Complete Syllabus</h3>
            <p>Understand your subjects and study topics systematically.</p>
        </div>

        <div class="feature-card">
            <span>📝</span>
            <h3>Handwritten Notes</h3>
            <p>Access organised notes for your learning journey.</p>
        </div>

        <div class="feature-card">
            <span>🎯</span>
            <h3>Important Questions</h3>
            <p>Prepare for examinations with selected questions.</p>
        </div>

        <div class="feature-card">
            <span>🧠</span>
            <h3>Mind Maps</h3>
            <p>Understand complex topics through visual learning.</p>
        </div>

    </div>

</section>

<?php elseif ($page === "explore"): ?>

<section class="page-banner">

    <span class="section-label">DISCOVER AND LEARN</span>

    <h1>
        Explore
        <span class="highlight">Subjects</span>
    </h1>

    <p>Find your subject and start learning today.</p>

</section>

<section class="section">

    <div class="subject-grid">
        <?php renderSubjects($subjects, $icons); ?>
    </div>

</section>

<?php elseif ($page === "subject"): ?>

<?php if (isset($subjects[$subject])): ?>

<section class="page-banner">

    <span class="section-label">YOUR STUDY SPACE</span>

    <h1><?= e($subjects[$subject]) ?></h1>

    <p>Choose the study resource you want to explore.</p>

</section>

<section class="section">

    <div class="resource-grid">

        <?php foreach ($resources as $key => $item): ?>

        <a class="resource-card" href="index.php?page=resource&subject=<?= e($subject) ?>&resource=<?= e($key) ?>">

            <div class="resource-icon">
                <?= $item["icon"] ?>
            </div>

            <h3><?= e($item["name"]) ?></h3>

            <p><?= e($item["description"]) ?></p>

            <span class="card-arrow">Open Resource →</span>

        </a>

        <?php endforeach; ?>

    </div>

    <a href="index.php?page=explore" class="back-link">
        ← Back to Subjects
    </a>

</section>

<?php else: ?>

<section class="empty-state">
    <h2>Subject not found</h2>
    <a href="index.php?page=explore" class="btn btn-primary">Explore Subjects</a>
</section>

<?php endif; ?>

<?php elseif ($page === "resource"): ?>

<?php if (isset($subjects[$subject]) && isset($resources[$resource])): ?>

<section class="page-banner">

    <span class="section-label"><?= e($subjects[$subject]) ?></span>

    <h1><?= e($resources[$resource]["name"]) ?></h1>

    <p><?= e($resources[$resource]["description"]) ?></p>

</section>

<section class="section">

    <div class="resource-content">

        <div class="resource-icon large-icon">
            <?= $resources[$resource]["icon"] ?>
        </div>

        <h2>Study Material Coming Soon</h2>

        <p>
            This section is ready for your <?= e($resources[$resource]["name"]) ?>.
            You can add PDFs, images and learning materials here.
        </p>

        <a href="index.php?page=subject&subject=<?= e($subject) ?>" class="btn btn-primary">
            ← Back to Resources
        </a>

    </div>

</section>

<?php else: ?>

<section class="empty-state">
    <h2>Resource not found</h2>
    <a href="index.php?page=explore" class="btn btn-primary">Explore Subjects</a>
</section>

<?php endif; ?>

<?php elseif ($page === "about"): ?>

<section class="page-banner">

    <span class="section-label">OUR PURPOSE</span>

    <h1>
        About
        <span class="highlight">CodeHive Shubham</span>
    </h1>

    <p>
        A learning platform designed to organise knowledge and encourage growth.
    </p>

</section>

<section class="section">

    <div class="about-card">

        <h2>Learn. Practice. Grow.</h2>

        <p>
            CodeHive Shubham is a learning resource platform where
            students can explore different subjects and access organised
            educational materials.
        </p>

        <p>
            Our aim is to make learning simple, accessible and structured.
        </p>

    </div>

</section>

<?php elseif ($page === "contact"): ?>

<section class="page-banner">

    <span class="section-label">GET IN TOUCH</span>

    <h1>
        Contact
        <span class="highlight">Us</span>
    </h1>

    <p>Have a question or suggestion? Get in touch.</p>

</section>

<section class="section">

    <div class="contact-card">

        <h2>Let's Connect</h2>

        <p>For questions, suggestions and collaboration:</p>

        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=shubhamkmandal21@gmail.com"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-primary">
            Send an Email →
        </a>

    </div>

    <div class="contact-card">

        <h2>Registration & Enquiry Form</h2>

        <p>Fill in the details below. We'll receive your submission.</p>

        <?php if ($formSuccess !== ""): ?>

            <p class="form-success"><?= e($formSuccess) ?></p>

        <?php endif; ?>

        <?php if ($formError !== ""): ?>

            <p class="form-error"><?= e($formError) ?></p>

        <?php endif; ?>

        <form action="index.php?page=contact" method="POST" class="contact-form">

            <div class="form-group">

                <label for="full_name">Full Name</label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    placeholder="Enter your full name"
                    maxlength="100"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    maxlength="150"
                    required
                >

            </div>

            <div class="form-group">

                <label for="mobile">Mobile Number</label>

                <input
                    type="tel"
                    id="mobile"
                    name="mobile"
                    placeholder="Enter your mobile number"
                    maxlength="15"
                >

            </div>

            <div class="form-group">

                <label for="course_class">Course / Class</label>

                <input
                    type="text"
                    id="course_class"
                    name="course_class"
                    placeholder="Example: Class 12 / Data Analytics"
                    maxlength="100"
                >

            </div>

            <div class="form-group">

                <label for="doubt">Doubt / Query</label>

                <textarea
                    id="doubt"
                    name="doubt"
                    placeholder="Write your question or doubt here..."
                    rows="4"
                ></textarea>

            </div>

            <div class="form-group">

                <label for="feedback">Feedback</label>

                <textarea
                    id="feedback"
                    name="feedback"
                    placeholder="Share your feedback..."
                    rows="4"
                ></textarea>

            </div>

            <button type="submit" class="btn btn-primary">
                Submit Details →
            </button>

        </form>

    </div>

</section>

<?php else: ?>

<section class="empty-state">

    <h2>Page not found</h2>

    <a href="index.php" class="btn btn-primary">
        Go Home
    </a>

</section>

<?php endif; ?>

</main>

<footer class="footer">

    <a href="index.php" class="footer-logo">
        CodeHive <span>Shubham</span>
    </a>

    <p>Learn • Practice • Grow</p>

    <p class="copyright">
        © <?= date("Y") ?> CodeHive Shubham. All rights reserved.
    </p>

</footer>

<script src="assets/js/script.js"></script>

</body>
</html>
