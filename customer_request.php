<?php
session_start();

$username = $_SESSION['username'] ?? '';
$selected = $_SESSION['choice'] ?? 'abdlhafiz';
if (!in_array($selected, ['abdlhafiz', 'aimiro'], true)) {
    $selected = 'abdlhafiz';
}

// Allowed option lists (for safe server-side validation)
$jobOptions = [
    'Abdlhafiz — Services' => [
        'coding'         => 'Coding & Website Development',
        'video_editing'  => 'Video Editing',
        'graphic_design' => 'Graphic Design (Posters, Logos, Thumbnails)',
    ],
    'Aimiro — Areas & Interests' => [
        'business'       => 'Business Collaboration / Consultation',
        'computer_skill' => 'Learning New Computer Skills',
        'programming'    => 'Technology & Computer Programming',
        'research'       => 'Research & Knowledge Discovery',
        'english'        => 'English Communication Practice',
        'science_books'  => 'Educational Science Book Study',
    ],
];

$flatJobs = [];
foreach ($jobOptions as $groupItems) {
    foreach ($groupItems as $key => $label) {
        $flatJobs[$key] = $label;
    }
}

$contactMethods = [
    'phone'    => 'Phone Call',
    'telegram' => 'Telegram',
    'email'    => 'Email',
];

$timelines = [
    'urgent'   => 'Urgent (1–3 days)',
    'week'     => 'Within 1 week',
    'month'    => 'Within 1 month',
    'flexible' => 'Flexible / No rush',
];

$budgets = [
    'under_1k' => 'Under 1,000 ETB',
    '1k_5k'    => '1,000 – 5,000 ETB',
    '5k_15k'   => '5,000 – 15,000 ETB',
    'over_15k' => '15,000+ ETB',
    'discuss'  => "Let's discuss",
];

$error = '';
$submitted = false;
$name = $username;
$phone = '';
$email = '';
$location = '';
$workWith = $selected;
$jobType = '';
$contactMethod = '';
$timeline = '';
$budget = '';
$message = '';
$agree = false;

function cleanLine(string $value): string {
    return trim((string) preg_replace('/[\r\n]+/', ' ', $value));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = cleanLine($_POST['name'] ?? '');
    $phone         = cleanLine($_POST['phone'] ?? '');
    $email         = cleanLine($_POST['email'] ?? '');
    $location      = cleanLine($_POST['location'] ?? '');
    $workWith      = $_POST['work_with'] ?? '';
    $jobType       = $_POST['job_type'] ?? '';
    $contactMethod = $_POST['contact_method'] ?? '';
    $timeline      = $_POST['timeline'] ?? '';
    $budget        = $_POST['budget'] ?? '';
    $message       = trim($_POST['message'] ?? '');
    $agree         = isset($_POST['agree']);

    if (strlen($name) < 2) {
        $error = 'Please enter your full name.';
    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $error = 'Please enter a valid phone number.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($location) < 2) {
        $error = 'Please enter your city or location (or write "Remote").';
    } elseif (!in_array($workWith, ['abdlhafiz', 'aimiro'], true)) {
        $error = 'Please choose who you want to work with (Abdlhafiz or Aimiro).';
    } elseif (!array_key_exists($jobType, $flatJobs)) {
        $error = 'Please select the job / service you need.';
    } elseif (!array_key_exists($contactMethod, $contactMethods)) {
        $error = 'Please choose your preferred contact method.';
    } elseif (!array_key_exists($timeline, $timelines)) {
        $error = 'Please select your expected deadline / timeline.';
    } elseif (!array_key_exists($budget, $budgets)) {
        $error = 'Please select your budget range.';
    } elseif (strlen($message) < 10) {
        $error = 'Please describe the work you need (at least 10 characters).';
    } elseif (!$agree) {
        $error = 'Please confirm that your details are accurate and agree to be contacted.';
    } else {
        $targetLabel = $workWith === 'aimiro' ? 'Aimiro' : 'Abdlhafiz';
        $entry = sprintf(
            "[%s] Name: %s | Phone: %s | Email: %s | Location: %s | Work With: %s | Job: %s | Contact Via: %s | Timeline: %s | Budget: %s | User: %s | Details: %s%s",
            date('Y-m-d H:i:s'),
            $name,
            $phone,
            $email,
            $location,
            $targetLabel,
            $flatJobs[$jobType],
            $contactMethods[$contactMethod],
            $timelines[$timeline],
            $budgets[$budget],
            $username !== '' ? $username : 'Guest',
            cleanLine($message),
            PHP_EOL
        );

        $saved = @file_put_contents(__DIR__ . '/customer_requests.txt', $entry, FILE_APPEND | LOCK_EX);
        if ($saved === false) {
            $error = 'Could not save your request. Please check folder permissions.';
        } else {
            $_SESSION['choice'] = $workWith;
            $submitted = true;
        }
    }
}

$portfolioUrl = $workWith === 'aimiro' ? 'aimiro.html' : 'index.html';
$portfolioName = $workWith === 'aimiro' ? 'Aimiro' : 'Abdlhafiz';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Details — Work Request</title>
    <link rel="stylesheet" href="ph.css">
</head>
<body>

<main class="customer-page" style="max-width: 680px;">
    <header class="customer-header">
        <p class="eyebrow">Step 2 &bull; Customer Details</p>
        <h1>Tell Us About Your <span class="name-glow">Job</span></h1>
        <p class="lead">
            <?php if ($username !== ''): ?>
                Welcome, <strong><?= htmlspecialchars($username) ?></strong>!
            <?php endif; ?>
            Fill in your contact details and choose the exact job option you need.
        </p>
    </header>

    <?php if ($submitted): ?>
        <section class="login-card">
            <div class="card-header">
                <h2>Request Saved!</h2>
                <p>Thank you, <?= htmlspecialchars($name) ?>. We received your job request.</p>
            </div>

            <div class="card-body">
                <div class="summary-box">
                    <p><strong>Name:</strong> <?= htmlspecialchars($name) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($location) ?></p>
                    <p><strong>Want to Work With:</strong> <?= htmlspecialchars($portfolioName) ?></p>
                    <p><strong>Job / Service:</strong> <?= htmlspecialchars($flatJobs[$jobType]) ?></p>
                    <p><strong>Contact Method:</strong> <?= htmlspecialchars($contactMethods[$contactMethod]) ?></p>
                    <p><strong>Timeline:</strong> <?= htmlspecialchars($timelines[$timeline]) ?></p>
                    <p><strong>Budget:</strong> <?= htmlspecialchars($budgets[$budget]) ?></p>
                    <p><strong>Project Details:</strong> <?= htmlspecialchars($message) ?></p>
                </div>
            </div>

            <div class="card-footer btn-row">
                <a href="<?= htmlspecialchars($portfolioUrl) ?>" class="btn-login" style="text-align: center; text-decoration: none;">
                    Open <?= htmlspecialchars($portfolioName) ?> Portfolio &rarr;
                </a>
                <a href="login.php" class="btn-outline-warm" style="margin-top: 0;">
                    Back to Portal
                </a>
            </div>
        </section>
    <?php else: ?>
        <form class="login-card" method="POST" action="customer_request.php">
            <div class="card-header">
                <h2>Your Job Request</h2>
                <p class="required-note">Fields marked with <span class="req">*</span> are mandatory</p>
            </div>

            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name <span class="req">*</span></label>
                        <input type="text" id="name" name="name" required minlength="2"
                               placeholder="Enter your full name"
                               value="<?= htmlspecialchars($name) ?>">
                    </div>

                    <div class="form-group">
                        <label for="location">City / Location <span class="req">*</span></label>
                        <input type="text" id="location" name="location" required minlength="2"
                               placeholder="e.g. Addis Ababa or Remote"
                               value="<?= htmlspecialchars($location) ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="req">*</span></label>
                        <input type="tel" id="phone" name="phone" required
                               placeholder="e.g. 0922481577"
                               value="<?= htmlspecialchars($phone) ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email" id="email" name="email" required
                               placeholder="you@example.com"
                               value="<?= htmlspecialchars($email) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Who Do You Want to Work With? <span class="req">*</span></label>
                    <div class="choice-group">
                        <label class="choice-option">
                            <input type="radio" name="work_with" value="abdlhafiz" required
                                   <?= $workWith === 'abdlhafiz' ? 'checked' : '' ?>>
                            <span class="choice-content">
                                <strong>Abdlhafiz</strong>
                                <small>Coding, Video Editing &amp; Design</small>
                            </span>
                        </label>

                        <label class="choice-option">
                            <input type="radio" name="work_with" value="aimiro" required
                                   <?= $workWith === 'aimiro' ? 'checked' : '' ?>>
                            <span class="choice-content">
                                <strong>Aimiro</strong>
                                <small>Business, Tech &amp; Learning</small>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="job_type">Select Job / Service Option <span class="req">*</span></label>
                    <select id="job_type" name="job_type" required>
                        <option value="">-- Choose a job / service --</option>
                        <?php foreach ($jobOptions as $groupLabel => $options): ?>
                            <optgroup label="<?= htmlspecialchars($groupLabel) ?>">
                                <?php foreach ($options as $val => $label): ?>
                                    <option value="<?= htmlspecialchars($val) ?>" <?= $jobType === $val ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_method">Preferred Contact <span class="req">*</span></label>
                        <select id="contact_method" name="contact_method" required>
                            <option value="">-- Select method --</option>
                            <?php foreach ($contactMethods as $val => $label): ?>
                                <option value="<?= htmlspecialchars($val) ?>" <?= $contactMethod === $val ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="timeline">Expected Timeline <span class="req">*</span></label>
                        <select id="timeline" name="timeline" required>
                            <option value="">-- Select timeline --</option>
                            <?php foreach ($timelines as $val => $label): ?>
                                <option value="<?= htmlspecialchars($val) ?>" <?= $timeline === $val ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="budget">Estimated Budget <span class="req">*</span></label>
                    <select id="budget" name="budget" required>
                        <option value="">-- Select budget range --</option>
                        <?php foreach ($budgets as $val => $label): ?>
                            <option value="<?= htmlspecialchars($val) ?>" <?= $budget === $val ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Project / Work Description <span class="req">*</span></label>
                    <textarea id="message" name="message" rows="3" required minlength="10"
                              placeholder="Explain what you want done (goals, style, references, or quantity)..."><?= htmlspecialchars($message) ?></textarea>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="agree" value="1" required <?= $agree ? 'checked' : '' ?>>
                    <span>I confirm that my details are accurate and agree to be contacted about this request. <span class="req">*</span></span>
                </label>
            </div>

            <div class="card-footer btn-row">
                <button type="submit" class="btn-login">Submit Request</button>
                <a href="login.php" class="btn-outline-warm" style="margin-top: 0;">Back</a>
            </div>
        </form>
    <?php endif; ?>
</main>

</body>
</html>
