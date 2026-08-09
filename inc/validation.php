<?php
// Returns true only for addresses ending in @gmail.com
function isValidGmail($email) {
    $email = trim($email);
    return (bool) preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $email);
}

// Returns true only for a birthdate that is not in the future and at least
// 12 years ago (i.e. the person is 12 or older, per site policy).
function isValidBirthdate($dateStr) {
    $date = DateTime::createFromFormat('Y-m-d', $dateStr);
    if (!$date || $date->format('Y-m-d') !== $dateStr) {
        return false;
    }
    $date->setTime(0, 0, 0);
    $today = new DateTime('today');
    if ($date > $today) {
        return false; // future date
    }
    $minBirthdate = (clone $today)->modify('-12 years');
    return $date <= $minBirthdate;
}

// The latest allowed birthdate (12 years ago), for use as the HTML "max" attribute.
function maxBirthdateForForm() {
    return (new DateTime('today'))->modify('-12 years')->format('Y-m-d');
}
