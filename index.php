<?php
require_once __DIR__ . '/config.php';
// Ensure table exists
ensure_students_table();

$pdo = getPDO();
// Fetch students
$stmt = $pdo->query('SELECT full_name, sex, age, year, semester, department, course, course_code, registration_number FROM students ORDER BY created_at DESC');
$students = $stmt->fetchAll();

// Flash message via GET
$flash = null;
if (!empty($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $flash = ['type' => 'success', 'text' => 'Student registered successfully.'];
    } elseif ($_GET['status'] === 'exists') {
        $flash = ['type' => 'error', 'text' => 'Registration number already exists.'];
    } elseif (!empty($_GET['error'])) {
        $flash = ['type' => 'error', 'text' => substr($_GET['error'], 0, 300)];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link rel="stylesheet" href="style.css">
    <style>/* small inline fix for table on mobile */
        @media (max-width: 768px) { table { font-size: 14px; } }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Registration System</h1>
            <p class="tagline">Register and manage student information efficiently</p>
        </header>

        <section class="form-section">
            <h2>Register Student</h2>

            <?php if ($flash): ?>
                <div id="message" class="message <?php echo e($flash['type']); ?>"><?php echo e($flash['text']); ?></div>
            <?php else: ?>
                <div id="message" class="message hidden"></div>
            <?php endif; ?>

            <form id="registrationForm" action="register.php" method="post">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter full name" required>
                    </div>

                    <div class="form-group">
                        <label>Sex</label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="male" name="sex" value="Male" checked>
                                <label for="male">Male</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="female" name="sex" value="Female">
                                <label for="female">Female</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="number" id="age" name="age" min="16" max="60" placeholder="Enter age" required>
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" placeholder="Enter address" required>
                    </div>

                    <div class="form-group">
                        <label for="year">Year</label>
                        <select id="year" name="year" required>
                            <option value="">Select Year</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                            <option value="5th Year">5th Year</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester" required>
                            <option value="">Select Semester</option>
                            <option value="1st Semester">1st Semester</option>
                            <option value="2nd Semester">2nd Semester</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <select id="department" name="department" required>
                            <option value="">Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Electrical Engineering">Electrical Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Medicine">Medicine</option>
                            <option value="Law">Law</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="course">Course</label>
                        <select id="course" name="course" required>
                            <option value="">Select Course</option>
                            <!-- Courses will be populated based on department selection -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="courseCode">Course Code</label>
                        <input type="text" id="courseCode" name="courseCode" placeholder="Course code will be auto-generated" readonly required>
                    </div>

                    <div class="form-group">
                        <label for="registrationNumber">Registration Number</label>
                        <input type="text" id="registrationNumber" name="registrationNumber" placeholder="Enter registration number" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" placeholder="Enter password" required>
                            <button type="button" class="password-toggle" id="togglePassword">Show</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <div class="password-container">
                            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm password" required>
                            <button type="button" class="password-toggle" id="toggleConfirmPassword">Show</button>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">Register Student</button>
                    <button type="button" class="btn btn-secondary" id="viewStudentsBtn">View Registered Students</button>
                </div>
            </form>
        </section>

        <section class="students-section" id="studentsSection">
            <h2>Registered Students</h2>
            <?php if (count($students) === 0): ?>
                <div id="noStudentsMessage" class="no-data">No students registered yet. Register a student to see them here.</div>
            <?php else: ?>
                <table id="studentsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Sex</th>
                        <th>Age</th>
                        <th>Year</th>
                        <th>Semester</th>
                        <th>Department</th>
                        <th>Course</th>
                        <th>Course Code</th>
                        <th>Reg. No.</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody">
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td><?php echo e($s['full_name']); ?></td>
                            <td><?php echo e($s['sex']); ?></td>
                            <td><?php echo e($s['age']); ?></td>
                            <td><?php echo e($s['year']); ?></td>
                            <td><?php echo e($s['semester']); ?></td>
                            <td><?php echo e($s['department']); ?></td>
                            <td><?php echo e($s['course']); ?></td>
                            <td><?php echo e($s['course_code']); ?></td>
                            <td><?php echo e($s['registration_number']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </section>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        try {
            // Small UI interactions: show students section
            const viewBtn = document.getElementById('viewStudentsBtn');
            const studentsSection = document.getElementById('studentsSection');
            if (viewBtn && studentsSection) {
                viewBtn.addEventListener('click', () => {
                    studentsSection.style.display = 'block';
                    window.scrollTo({ top: studentsSection.offsetTop - 20, behavior: 'smooth' });
                });
            }

            // Password toggles
            function toggle(id, btnId) {
                const i = document.getElementById(id);
                const b = document.getElementById(btnId);
                if (!i || !b) return;
                b.addEventListener('click', () => {
                    if (i.type === 'password') { i.type = 'text'; b.textContent = 'Hide'; }
                    else { i.type = 'password'; b.textContent = 'Show'; }
                });
            }
            toggle('password', 'togglePassword');
            toggle('confirmPassword', 'toggleConfirmPassword');

            // ===== Course selection and auto-generate course code =====
            // Mapping of departments to courses and their codes
            const coursesByDept = {
                'Computer Science': [
                    { name: 'BSc Computer Science', code: 'CS101' },
                    { name: 'Software Engineering', code: 'CS102' },
                    { name: 'Information Technology', code: 'IT103' }
                ],
                'Electrical Engineering': [
                    { name: 'BSc Electrical Engineering', code: 'EE101' },
                    { name: 'Power Systems', code: 'EE102' },
                    { name: 'Electronics and Communications', code: 'EE103' }
                ],
                'Mechanical Engineering': [
                    { name: 'BSc Mechanical Engineering', code: 'ME101' },
                    { name: 'Thermodynamics', code: 'ME102' },
                    { name: 'Manufacturing', code: 'ME103' }
                ],
                'Civil Engineering': [
                    { name: 'BSc Civil Engineering', code: 'CE101' },
                    { name: 'Structural Engineering', code: 'CE102' },
                    { name: 'Transportation Engineering', code: 'CE103' }
                ],
                'Business Administration': [
                    { name: 'BBA', code: 'BA101' },
                    { name: 'Accounting', code: 'BA102' },
                    { name: 'Marketing', code: 'BA103' }
                ],
                'Medicine': [
                    { name: 'MBBS', code: 'MD101' },
                    { name: 'Nursing', code: 'MD102' }
                ],
                'Law': [
                    { name: 'LLB', code: 'LW101' },
                    { name: 'International Law', code: 'LW102' }
                ]
            };

            const departmentSelect = document.getElementById('department');
            const courseSelect = document.getElementById('course');
            const courseCodeInput = document.getElementById('courseCode');

            if (!departmentSelect || !courseSelect || !courseCodeInput) {
                console.warn('Course selection: required elements not found', { departmentSelect, courseSelect, courseCodeInput });
                return;
            }

            // Populate courses when department changes
            function populateCoursesForDepartment(dept) {
                // Clear existing options
                courseSelect.innerHTML = '';
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'Select Course';
                courseSelect.appendChild(placeholder);

                if (!dept || !coursesByDept[dept]) {
                    courseCodeInput.value = '';
                    courseSelect.disabled = true;
                    return;
                }

                courseSelect.disabled = false;
                coursesByDept[dept].forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c.name;
                    opt.textContent = c.name;
                    opt.setAttribute('data-code', c.code);
                    courseSelect.appendChild(opt);
                });
            }

            // When course changes, set the course code
            function handleCourseChange() {
                const selected = courseSelect.options[courseSelect.selectedIndex];
                if (!selected || !selected.value) {
                    courseCodeInput.value = '';
                    return;
                }
                const code = selected.getAttribute('data-code') || '';
                courseCodeInput.value = code;
            }

            // Event listeners
            departmentSelect.addEventListener('change', (e) => {
                populateCoursesForDepartment(e.target.value);
                courseCodeInput.value = '';
            });

            courseSelect.addEventListener('change', handleCourseChange);

            // Initialize on page load if a department is pre-selected
            (function initCourseSection() {
                const dept = departmentSelect.value;
                if (dept) populateCoursesForDepartment(dept);
            })();
            // ==========================================================
        } catch (err) {
            console.error('Error initializing course selection script', err);
        }
    });
    </script>
</body>
</html>
