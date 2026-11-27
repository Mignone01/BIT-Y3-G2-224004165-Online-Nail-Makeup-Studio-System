<?php
const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

// ---------- public pages ----------
function c_home() { render('home', ['services' => array_slice(services(), 0, 4)]); }
function c_services() { render('services', ['services' => services(trim($_GET['q'] ?? ''))]); }
function c_api_services() {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(services(trim($_GET['q'] ?? '')), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}
function c_api_availability() {
    header('Content-Type: application/json; charset=utf-8');
    $day = (string)($_GET['day'] ?? '');
    $date = DateTime::createFromFormat('!Y-m-d', $day);
    $validDay = $date && $date->format('Y-m-d') === $day;
    $serviceId = (int)($_GET['service_id'] ?? 0);
    if (!$validDay || !$serviceId) {
        echo json_encode(['staff' => [], 'message' => 'Choose a service and day to check staff availability.']);
        return;
    }
    $availability = [];
    foreach (staff_all() as $member) {
        $slots = available_slots((int)$member['staff_id'], $serviceId, $day);
        $availability[] = ['staff_id' => (int)$member['staff_id'], 'name' => $member['full_name'],
            'specialization' => $member['specialization'], 'available' => (bool)$slots, 'slots' => $slots];
    }
    echo json_encode(['staff' => $availability]);
}

// ---------- services (admin CRUD) ----------
function c_service_form() {
    $s = isset($_GET['id']) ? service((int)$_GET['id']) : null;
    render('service_form', ['s' => $s, 'errors' => []]);
}
function c_service_save() {
    $id = (int)post('id');
    $d = ['name' => post('name'), 'category' => post('category'), 'price' => post('price'), 'duration' => post('duration')];
    $err = [];
    if (mb_strlen($d['name']) < 2 || mb_strlen($d['name']) > 100) $err[] = 'Name must be 2 to 100 characters.';
    if (!in_array($d['category'], ['nail', 'makeup'], true)) $err[] = 'Choose nail or makeup.';
    if (!is_numeric($d['price']) || $d['price'] < 0) $err[] = 'Price must be a number, 0 or more.';
    if (!ctype_digit($d['duration']) || $d['duration'] < 5 || $d['duration'] > 480) $err[] = 'Duration must be 5 to 480 minutes.';
    if ($err) { render('service_form', ['s' => ['service_id' => $id, 'name' => $d['name'], 'category' => $d['category'], 'price' => $d['price'], 'duration_minutes' => $d['duration']], 'errors' => $err]); return; }
    service_save($d, $id ?: null);
    flash('Service saved.'); redirect('services');
}
function c_service_delete() {
    try { service_delete((int)post('id')); flash('Service deleted.'); }
    catch (PDOException $ex) { flash('Cannot delete: this service has appointments.'); }
    redirect('services');
}

// ---------- staff (admin CRUD) ----------
function c_staff() { render('staff', ['staff' => staff_all()]); }
function c_staff_form() {
    $s = isset($_GET['id']) ? staff_one((int)$_GET['id']) : null;
    render('staff_form', ['s' => $s, 'errors' => []]);
}
function c_staff_save() {
    $id = (int)post('id');
    $d = ['full_name' => post('full_name'), 'phone' => post('phone'), 'specialization' => post('specialization')];
    $err = [];
    if (mb_strlen($d['full_name']) < 2 || mb_strlen($d['full_name']) > 100) $err[] = 'Full name must be 2 to 100 characters.';
    if (!preg_match('/^\+?[0-9 ]{9,15}$/', $d['phone'])) $err[] = 'Enter a valid phone number (9 to 15 digits).';
    if ($d['specialization'] === '' || mb_strlen($d['specialization']) > 100) $err[] = 'Specialization is required (max 100 characters).';
    if ($err) { render('staff_form', ['s' => $d + ['staff_id' => $id], 'errors' => $err]); return; }
    staff_save($d, $id ?: null);
    flash('Staff member saved.'); redirect('staff');
}
function c_staff_delete() {
    try { staff_delete((int)post('id')); flash('Staff member deleted.'); }
    catch (PDOException $ex) { flash('Cannot delete: this staff member has appointments.'); }
    redirect('staff');
}

// ---------- appointments ----------
function validate_appt(array $d, int $ignore = 0): array {
    $err = [];
    if (mb_strlen($d['client_name']) < 2 || mb_strlen($d['client_name']) > 100) $err[] = 'Name must be 2 to 100 characters.';
    if (!preg_match('/^\+?[0-9 ]{9,15}$/', $d['client_phone'])) $err[] = 'Enter a valid phone number (9 to 15 digits).';
    if (!service((int)$d['service_id'])) $err[] = 'Choose a valid service.';
    if (!staff_one((int)$d['staff_id'])) $err[] = 'Choose a valid staff member.';
    if (!in_array($d['status'], STATUSES, true)) $err[] = 'Invalid status.';
    $dt = DateTime::createFromFormat('Y-m-d\TH:i', $d['time']);
    if (!$dt) $err[] = 'Choose a valid date and time.';
    elseif ($dt <= new DateTime() && !$ignore) $err[] = 'The appointment must be in the future.';
    elseif (!$err && slot_taken((int)$d['staff_id'], $dt->format('Y-m-d H:i:00'), $ignore, (int)$d['service_id']) && $d['status'] !== 'cancelled') $err[] = 'That staff member is already booked for part of this appointment time.';
    return $err;
}
function appt_input(): array {
    return ['client_name' => post('client_name'), 'client_phone' => post('client_phone'), 'service_id' => post('service_id'),
            'staff_id' => post('staff_id'), 'time' => post('time'), 'status' => post('status') ?: 'pending'];
}
function c_book() {
    render('book', ['services' => services(), 'staff' => staff_all(), 'errors' => [], 'old' => ['service_id' => $_GET['service'] ?? '']]);
}
function c_book_save() {
    $d = appt_input(); $d['status'] = 'pending';
    $err = validate_appt($d);
    if (!$err) {
        $dt = DateTime::createFromFormat('Y-m-d\\TH:i', $d['time']);
        $slots = available_slots((int)$d['staff_id'], (int)$d['service_id'], $dt->format('Y-m-d'));
        if (!in_array($dt->format('H:i'), $slots, true)) $err[] = 'That time is not available. Choose one of the available times shown.';
    }
    if ($err) { render('book', ['services' => services(), 'staff' => staff_all(), 'errors' => $err, 'old' => $d]); return; }
    $d['time'] = DateTime::createFromFormat('Y-m-d\TH:i', $d['time'])->format('Y-m-d H:i:00');
    appointment_create_for_user($d, (int)user()['id']);
    flash('Booking received. The studio will confirm it shortly.'); redirect('my_appointments');
}
function c_appointments() { render('appointments', ['rows' => appointments()]); }
function c_my_appointments() { render('my_appointments', ['rows' => client_appointments((int)user()['id'])]); }
function c_appt_edit() {
    $a = appointment((int)($_GET['id'] ?? 0));
    if (!$a) { http_response_code(404); exit('Appointment not found.'); }
    $a['time'] = (new DateTime($a['appointment_time']))->format('Y-m-d\TH:i');
    render('appt_form', ['a' => $a, 'services' => services(), 'staff' => staff_all(), 'errors' => []]);
}
function c_appt_update() {
    $id = (int)post('id'); $d = appt_input();
    $err = validate_appt($d, $id);
    if ($err) { render('appt_form', ['a' => $d + ['appointment_id' => $id], 'services' => services(), 'staff' => staff_all(), 'errors' => $err]); return; }
    $d['time'] = DateTime::createFromFormat('Y-m-d\TH:i', $d['time'])->format('Y-m-d H:i:00');
    appointment_save($d, $id);
    flash('Appointment updated.'); redirect('appointments');
}
function c_appt_status() {
    $id = (int)post('id');
    $status = post('status');
    if (!$id || !in_array($status, ['pending', 'confirmed', 'completed'], true)) {
        flash('Choose a valid appointment status.');
        redirect('appointments');
    }
    if (!appointment($id)) { http_response_code(404); exit('Appointment not found.'); }
    appointment_status_update($id, $status);
    flash('Appointment status updated.');
    redirect('appointments');
}
function c_appt_delete() { appointment_delete((int)post('id')); flash('Appointment deleted.'); redirect('appointments'); }

// ---------- auth ----------
function c_login() { render('login', ['errors' => []]); }
function c_forgot_password() { render('forgot_password', ['errors' => []]); }
function c_forgot_password_send() {
    $email = strtolower(post('email'));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        render('forgot_password', ['errors' => ['Enter a valid email address.']]);
        return;
    }
    $account = user_by_email($email);
    if ($account) {
        $token = bin2hex(random_bytes(32));
        password_reset_create((int)$account['user_id'], hash('sha256', $token));
        $cfg = $GLOBALS['cfg'];
        $link = rtrim($cfg['base_url'], '?') . '?r=reset_password&token=' . rawurlencode($token);
        $subject = 'Reset your Gloria Nails & Makeup Studio password';
        $message = "We received a request to reset your password. Open this link within 30 minutes:\n\n" . $link . "\n\nIf you did not request this, you can ignore this email.";
        $headers = 'From: ' . $cfg['mail_from'] . "\r\n" . 'Content-Type: text/plain; charset=UTF-8';
        if (!mail($account['email'], $subject, $message, $headers)) {
            password_reset_delete_user((int)$account['user_id']);
            error_log('Password reset email could not be sent. Check PHP mail configuration.');
        }
    }
    flash('If an account uses that email, a password reset link has been sent.');
    redirect('forgot_password');
}
function c_reset_password() {
    $token = (string)($_GET['token'] ?? '');
    $valid = preg_match('/^[a-f0-9]{64}$/', $token) && password_reset_valid(hash('sha256', $token));
    render('reset_password', ['token' => $valid ? $token : '', 'errors' => [], 'valid' => $valid]);
}
function c_reset_password_save() {
    $token = post('token');
    $password = $_POST['password'] ?? '';
    $errors = [];
    if (!preg_match('/^[a-f0-9]{64}$/', $token) || !password_reset_valid(hash('sha256', $token))) $errors[] = 'This reset link is invalid or has expired. Request a new one.';
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) $errors[] = 'Password must have at least 8 characters, including a letter and a number.';
    if ($password !== ($_POST['confirm'] ?? '')) $errors[] = 'Passwords do not match.';
    if ($errors) { render('reset_password', ['token' => $token, 'errors' => $errors, 'valid' => password_reset_valid(hash('sha256', $token))]); return; }
    if (!password_reset_complete(hash('sha256', $token), password_hash($password, PASSWORD_DEFAULT))) {
        render('reset_password', ['token' => '', 'errors' => ['This reset link is invalid or has expired. Request a new one.'], 'valid' => false]);
        return;
    }
    flash('Your password has been changed. You can now log in.');
    redirect('login');
}
function c_login_do() {
    $u = user_by_login(post('login'));
    if (!$u || !password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        render('login', ['errors' => ['Wrong username or password.']]); return;
    }
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $u['user_id'], 'username' => $u['username'], 'role' => $u['role']];
    flash('Welcome back, ' . $u['username'] . '.');
    redirect($u['role'] === 'client' ? 'my_appointments' : 'appointments');
}
function c_register() { render('register', ['errors' => [], 'old' => []]); }
function c_register_do() {
    $name = post('username'); $mail = post('email'); $pw = $_POST['password'] ?? ''; $err = [];
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $name)) $err[] = 'Username: 3 to 30 letters, numbers or underscores.';
    if (!filter_var($mail, FILTER_VALIDATE_EMAIL) || strlen($mail) > 120) $err[] = 'Enter a valid email address.';
    if (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) $err[] = 'Password: at least 8 characters with a letter and a number.';
    if ($pw !== ($_POST['confirm'] ?? '')) $err[] = 'Passwords do not match.';
    if (!$err && user_exists($name, $mail)) $err[] = 'That username or email is already registered.';
    if ($err) { render('register', ['errors' => $err, 'old' => ['username' => $name, 'email' => $mail]]); return; }
    user_create($name, $mail, password_hash($pw, PASSWORD_DEFAULT), 'client');
    flash('Account created. You can log in now.'); redirect('login');
}
function c_logout() { $_SESSION = []; session_destroy(); session_start(); flash('You are logged out.'); redirect('home'); }
function c_users() { render('users', ['users' => users_all()]); }
