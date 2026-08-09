<?php
function hashPassword($plaintext) {
    return password_hash($plaintext, PASSWORD_DEFAULT);
}

// Checks a submitted password against a stored value, supporting both
// hashed (password_hash output always starts with "$") and unhashed rows.
// Callers should re-save an unhashed match as a proper hash — see
// upgradeStoredPassword() below.
function verifyPassword($plaintext, $stored) {
    if ($stored !== '' && $stored[0] === '$') {
        return password_verify($plaintext, $stored);
    }
    return hash_equals($stored, $plaintext);
}

function isLegacyPlaintext($stored) {
    return $stored === '' || $stored[0] !== '$';
}

// Re-saves a member's or admin's password as a proper hash the first time
// they successfully log in with an unhashed password.
function upgradeStoredPassword($con, $table, $email, $plaintext) {
    $hash = hashPassword($plaintext);
    $stmt = mysqli_prepare($con, "UPDATE `$table` SET db_password = ? WHERE db_email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $hash, $email);
    mysqli_stmt_execute($stmt);
}
