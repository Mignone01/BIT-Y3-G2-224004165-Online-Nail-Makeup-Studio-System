<?php
// ---- services ----
function services(string $term = ''): array {
    $like = '%' . addcslashes($term, '%_') . '%';
    return q("SELECT * FROM services WHERE name LIKE ? OR category LIKE ? ORDER BY category, name", [$like, $like])->fetchAll();
}
function service(int $id) { return q("SELECT * FROM services WHERE service_id=?", [$id])->fetch(); }
function service_save(array $d, ?int $id): void {
    $p = [$d['name'], $d['category'], $d['price'], $d['duration']];
    if ($id) q("UPDATE services SET name=?, category=?, price=?, duration_minutes=? WHERE service_id=?", [...$p, $id]);
    else q("INSERT INTO services (name, category, price, duration_minutes) VALUES (?,?,?,?)", $p);
}
function service_delete(int $id): void { q("DELETE FROM services WHERE service_id=?", [$id]); }

// ---- staff ----
function staff_all(): array { return q("SELECT * FROM staff ORDER BY full_name")->fetchAll(); }
function staff_one(int $id) { return q("SELECT * FROM staff WHERE staff_id=?", [$id])->fetch(); }
function staff_save(array $d, ?int $id): void {
    $p = [$d['full_name'], $d['phone'], $d['specialization']];
    if ($id) q("UPDATE staff SET full_name=?, phone=?, specialization=? WHERE staff_id=?", [...$p, $id]);
    else q("INSERT INTO staff (full_name, phone, specialization) VALUES (?,?,?)", $p);
}
function staff_delete(int $id): void { q("DELETE FROM staff WHERE staff_id=?", [$id]); }

// ---- appointments ----
function appointments(): array {
    return q("SELECT a.*, s.name AS service_name, s.price, st.full_name AS staff_name,
                     u.username AS account_username, u.email AS account_email
              FROM appointments a JOIN services s ON s.service_id=a.service_id JOIN staff st ON st.staff_id=a.staff_id
              LEFT JOIN users u ON u.user_id=a.client_user_id
              ORDER BY a.appointment_time DESC")->fetchAll();
}
function client_appointments(int $userId): array {
    return q("SELECT a.*, s.name AS service_name, s.price, st.full_name AS staff_name
              FROM appointments a JOIN services s ON s.service_id=a.service_id
              JOIN staff st ON st.staff_id=a.staff_id
              WHERE a.client_user_id=? ORDER BY a.appointment_time DESC", [$userId])->fetchAll();
}
function appointment(int $id) { return q("SELECT * FROM appointments WHERE appointment_id=?", [$id])->fetch(); }
function slot_taken(int $staff, string $time, int $ignore = 0, int $serviceId = 0): bool {
    $duration = (int)(service($serviceId)['duration_minutes'] ?? 0);
    if ($duration < 1) return true;
    return (int)q("SELECT COUNT(*) FROM appointments a JOIN services s ON s.service_id=a.service_id
        WHERE a.staff_id=? AND a.status<>'cancelled' AND a.appointment_id<>?
          AND a.appointment_time < DATE_ADD(?, INTERVAL ? MINUTE)
          AND DATE_ADD(a.appointment_time, INTERVAL s.duration_minutes MINUTE) > ?",
        [$staff, $ignore, $time, $duration, $time])->fetchColumn() > 0;
}
function available_slots(int $staffId, int $serviceId, string $day): array {
    $svc = service($serviceId);
    if (!$svc || !staff_one($staffId)) return [];
    $busy = q("SELECT a.appointment_time, s.duration_minutes FROM appointments a
        JOIN services s ON s.service_id=a.service_id
        WHERE a.staff_id=? AND a.status<>'cancelled' AND DATE(a.appointment_time)=?",
        [$staffId, $day])->fetchAll();
    $open = new DateTime($day . ' 09:00:00');
    $close = new DateTime($day . ' 18:00:00');
    $busyRanges = [];
    $candidateStarts = [$open->format('Y-m-d H:i:s') => clone $open];
    foreach ($busy as $a) {
        $start = new DateTime($a['appointment_time']);
        $end = (clone $start)->modify('+' . (int)$a['duration_minutes'] . ' minutes');
        $busyRanges[] = [$start, $end];
        if ($end >= $open && $end < $close) $candidateStarts[$end->format('Y-m-d H:i:s')] = $end;
    }
    $duration = (int)$svc['duration_minutes'];
    for ($start = (clone $open)->modify('+' . $duration . ' minutes'); $start < $close; $start->modify('+' . $duration . ' minutes')) {
        $candidateStarts[$start->format('Y-m-d H:i:s')] = clone $start;
    }
    $now = new DateTime();
    $slots = [];
    foreach ($candidateStarts as $start) {
        $end = (clone $start)->modify('+' . $duration . ' minutes');
        if ($end > $close || $start <= $now) continue;
        $free = true;
        foreach ($busyRanges as [$busyStart, $busyEnd]) {
            if ($start < $busyEnd && $end > $busyStart) { $free = false; break; }
        }
        if ($free) $slots[] = $start->format('H:i');
    }
    sort($slots);
    return array_values(array_unique($slots));
}
function appointment_save(array $d, ?int $id): void {
    $p = [$d['client_name'], $d['client_phone'], $d['service_id'], $d['staff_id'], $d['time'], $d['status']];
    if ($id) q("UPDATE appointments SET client_name=?, client_phone=?, service_id=?, staff_id=?, appointment_time=?, status=? WHERE appointment_id=?", [...$p, $id]);
    else q("INSERT INTO appointments (client_name, client_phone, service_id, staff_id, appointment_time, status) VALUES (?,?,?,?,?,?)", $p);
}
function appointment_create_for_user(array $d, int $userId): void {
    q("INSERT INTO appointments (client_user_id, client_name, client_phone, service_id, staff_id, appointment_time, status) VALUES (?,?,?,?,?,?,?)",
      [$userId, $d['client_name'], $d['client_phone'], $d['service_id'], $d['staff_id'], $d['time'], $d['status']]);
}
function appointment_delete(int $id): void { q("DELETE FROM appointments WHERE appointment_id=?", [$id]); }
function appointment_status_update(int $id, string $status): void { q("UPDATE appointments SET status=? WHERE appointment_id=?", [$status, $id]); }

// ---- users ----
function user_by_login(string $u) { return q("SELECT * FROM users WHERE username=? OR email=?", [$u, $u])->fetch(); }
function user_by_email(string $email) { return q("SELECT user_id, email FROM users WHERE email=?", [$email])->fetch(); }
function password_reset_create(int $userId, string $tokenHash): void {
    q("DELETE FROM password_resets WHERE user_id=?", [$userId]);
    q("INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))", [$userId, $tokenHash]);
}
function password_reset_delete_user(int $userId): void { q("DELETE FROM password_resets WHERE user_id=?", [$userId]); }
function password_reset_valid(string $tokenHash): bool {
    return (bool)q("SELECT reset_id FROM password_resets WHERE token_hash=? AND expires_at>NOW()", [$tokenHash])->fetch();
}
function password_reset_complete(string $tokenHash, string $passwordHash): bool {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $reset = q("SELECT user_id FROM password_resets WHERE token_hash=? AND expires_at>NOW() FOR UPDATE", [$tokenHash])->fetch();
        if (!$reset) { $pdo->rollBack(); return false; }
        q("UPDATE users SET password_hash=? WHERE user_id=?", [$passwordHash, $reset['user_id']]);
        q("DELETE FROM password_resets WHERE user_id=?", [$reset['user_id']]);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
function user_exists(string $username, string $email): bool {
    return (int)q("SELECT COUNT(*) FROM users WHERE username=? OR email=?", [$username, $email])->fetchColumn() > 0;
}
function user_create(string $username, string $email, string $hash, string $role = 'client'): void {
    q("INSERT INTO users (username, email, password_hash, role) VALUES (?,?,?,?)", [$username, $email, $hash, $role]);
}
function users_all(): array { return q("SELECT user_id, username, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll(); }
