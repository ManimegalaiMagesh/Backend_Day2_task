<?php
/* ========== PHP SECTION: logic ========== */
session_start();                          // keeps the last submission temporarily
date_default_timezone_set('Asia/Kolkata');

// Read one text field from POST safely
function field($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
// Escape output to prevent HTML/script injection
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$courses = ['BCA', 'B.Sc Computer Science', 'B.E CSE', 'B.Tech IT', 'MCA'];
$genders = ['Male', 'Female', 'Other'];
$modes   = ['Online', 'Offline'];
$skills  = ['HTML', 'CSS', 'PHP', 'JavaScript'];

$student_name = field('student_name');
$email        = field('email');
$age          = field('age');
$course       = field('course');
$phone        = field('phone');
$gender       = field('gender');
$mode         = field('mode');
$chosen       = isset($_POST['skills']) && is_array($_POST['skills'])
              ? array_values(array_intersect($skills, $_POST['skills'])) : [];

$errors = [];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    if ($student_name === '') $errors['student_name'] = 'Enter your name.';

    if ($email === '') $errors['email'] = 'Enter your email.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email, like name@example.com.';

    if ($age === '') $errors['age'] = 'Enter your age.';
    elseif (!ctype_digit($age)) $errors['age'] = 'Age must be a number.';
    elseif ($age < 5 || $age > 100) $errors['age'] = 'Age must be between 5 and 100.';

    if (!in_array($course, $courses, true)) $errors['course'] = 'Choose a course.';

    if ($phone === '') $errors['phone'] = 'Enter your phone number.';
    elseif (!preg_match('/^[0-9]{10}$/', $phone)) $errors['phone'] = 'Phone number must be 10 digits.';

    if (!in_array($gender, $genders, true)) $errors['gender'] = 'Choose a gender.';
    if (!in_array($mode, $modes, true)) $errors['mode'] = 'Choose a study mode.';
    if (!$chosen) $errors['skills'] = 'Tick at least one skill.';

    if (!$errors) {
        $_SESSION['student'] = [
            'Student Name' => $student_name,
            'Email'        => $email,
            'Age'          => (int) $age,
            'Course'       => $course,
            'Phone Number' => $phone,
            'Gender'       => $gender,
            'Study Mode'   => $mode,
            'Skills'       => implode(', ', $chosen),
        ];
    }
}
$student = $_SESSION['student'] ?? null;

// Show the error message under a field
function error($errors, $key) {
    if (isset($errors[$key])) echo '<small class="error">' . e($errors[$key]) . '</small>';
}

// Data type examples
$college   = 'ABC College';               // String
$semester  = 3;                           // Integer
$cgpa      = 8.45;                        // Float
$is_active = true;                        // Boolean
$subjects  = ['PHP', 'MySQL', 'HTML'];    // Array
$examples  = [
    ['String',  '$college',   $college,                    gettype($college)],
    ['Integer', '$semester',  $semester,                   gettype($semester)],
    ['Float',   '$cgpa',      $cgpa,                       gettype($cgpa)],
    ['Boolean', '$is_active', $is_active ? 'true' : 'false', gettype($is_active)],
    ['Array',   '$subjects',  implode(', ', $subjects),    gettype($subjects)],
];
?>
<!-- ========== HTML SECTION: page ========== -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Information Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Student Information Form</h1>
    <p>Today: <?= date('d-m-Y, h:i A') ?></p>

    <?php if ($errors): ?>
        <p class="notice bad">Please fix the errors below.</p>
    <?php elseif ($submitted): ?>
        <p class="notice good">Details submitted successfully.</p>
    <?php endif; ?>

    <!-- novalidate lets the PHP validation messages appear -->
    <form method="post" action="index.php" novalidate>
        <label for="student_name">Student Name</label>
        <input type="text" id="student_name" name="student_name" placeholder="Enter your full name" value="<?= e($student_name) ?>">
        <?php error($errors, 'student_name'); ?>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="name@example.com" value="<?= e($email) ?>">
        <?php error($errors, 'email'); ?>

        <label for="age">Age</label>
        <input type="text" inputmode="numeric" id="age" name="age" placeholder="20" value="<?= e($age) ?>">
        <?php error($errors, 'age'); ?>

        <label for="course">Course</label>
        <select id="course" name="course">
            <option value="">Select a course</option>
            <?php foreach ($courses as $c): ?>
                <option <?= $course === $c ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
        </select>
        <?php error($errors, 'course'); ?>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" value="<?= e($phone) ?>">
        <?php error($errors, 'phone'); ?>

        <label for="gender">Gender</label>
        <select id="gender" name="gender">
            <option value="">Select gender</option>
            <?php foreach ($genders as $g): ?>
                <option <?= $gender === $g ? 'selected' : '' ?>><?= $g ?></option>
            <?php endforeach; ?>
        </select>
        <?php error($errors, 'gender'); ?>

        <fieldset>
            <legend>Study Mode</legend>
            <?php foreach ($modes as $m): ?>
                <label class="choice"><input type="radio" name="mode" value="<?= $m ?>" <?= $mode === $m ? 'checked' : '' ?>> <?= $m ?></label>
            <?php endforeach; ?>
            <?php error($errors, 'mode'); ?>
        </fieldset>

        <fieldset>
            <legend>Skills</legend>
            <?php foreach ($skills as $s): ?>
                <label class="choice"><input type="checkbox" name="skills[]" value="<?= $s ?>" <?= in_array($s, $chosen) ? 'checked' : '' ?>> <?= $s ?></label>
            <?php endforeach; ?>
            <?php error($errors, 'skills'); ?>
        </fieldset>

        <button type="submit">Submit details</button>
    </form>

    <?php if ($student && !$errors): ?>
        <h2>Student Details</h2>
        <table>
            <?php foreach ($student as $label => $value): ?>
                <tr><th><?= e($label) ?></th><td><?= e($value) ?></td></tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <h2>PHP Data Types</h2>
    <table>
        <tr><th>Type</th><th>Variable</th><th>Value</th><th>gettype()</th></tr>
        <?php foreach ($examples as $row): ?>
            <tr><?php foreach ($row as $cell): ?><td><?= e($cell) ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
<?php
/* ========== SELF-REFLECTION ==========
Conceptual
1. A variable is a named container for a value. In PHP it starts with $.
2. Data types describe the kind of value: string, integer, float, boolean, array, object, null, resource.
3. GET sends data in the URL (visible, length-limited, good for searches).
   POST sends it in the request body (not shown in the URL, good for forms). POST alone is not encryption.
4. Validation stops empty or wrong data and reduces security risks.

Code understanding
1. PHP reads form data from the $_POST or $_GET arrays, using each input's name as the key.
2. Meaningful names make code easier to read, debug and maintain.

Critical thinking
1. The page responds to each user's input instead of showing fixed content.
2. Wrong data, errors, broken output and attacks such as script injection.
*/
