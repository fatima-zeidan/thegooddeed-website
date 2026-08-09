<?php
// Requires session_start() to already have run.

// Returns the current CSRF token, generating one if it doesn't exist yet.
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Outputs a hidden input field carrying the current CSRF token.
function csrf_field() {
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

// Verifies the submitted token matches the session's token. Call at the top
// of every POST handler. Redirects (or, for AJAX endpoints, returns a JSON
// error) on mismatch rather than silently continuing.
function csrf_verify_or_die($redirectTo = null) {
    $submitted = $_POST['csrf_token'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';

    if ($expected === '' || !hash_equals($expected, $submitted)) {
        if ($redirectTo) {
            header("location:$redirectTo?error=csrf");
            exit;
        }
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(["error" => "Invalid or expired form submission. Please refresh and try again."]);
        exit;
    }
}

// Same check for link-triggered (GET) actions, e.g. an admin delete button.
function csrf_verify_get_or_die($redirectTo) {
    $submitted = $_GET['csrf_token'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';

    if ($expected === '' || !hash_equals($expected, $submitted)) {
        header("location:$redirectTo?error=csrf");
        exit;
    }
}
