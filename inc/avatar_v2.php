<?php
// Renders an avatar <img> or <div> for a member.
// $avatarFile: filename stored in members.db_avatar (or null/empty)
// $fullName: used for initials + a stable background color when there's no photo
// $avatarDir: path (relative to the including page) where avatar files live
// $size: pixel size (square)
function renderAvatar($avatarFile, $fullName, $avatarDir = "avatars/", $size = 44) {
    $fullName = trim($fullName) !== "" ? $fullName : "?";
    $initials = "";
    $parts = preg_split('/\s+/', $fullName);
    foreach (array_slice($parts, 0, 2) as $p) {
        if ($p !== "") $initials .= strtoupper($p[0]);
    }
    if ($initials === "") $initials = "?";

    // Deterministic color from the name so the same person always gets the same color
    $palette = ["#039BE5", "#002D62", "#FFB300", "#8E24AA", "#43A047", "#E53935", "#00897B"];
    $color = $palette[crc32($fullName) % count($palette)];

    $initialsHtml = '<div class="avatar-initials" style="display:none;width:' . $size . 'px;height:' . $size . 'px;line-height:' . $size . 'px;font-size:' . round($size * 0.4) . 'px;background:' . $color . ';">' . htmlspecialchars($initials) . '</div>';

    if (!empty($avatarFile)) {
        $src = htmlspecialchars($avatarDir . $avatarFile);
        // If the photo fails to load, hide the <img> and reveal the initials
        // div next to it instead of showing a broken-image icon.
        return '<span class="avatar-wrap" style="display:inline-block;position:relative;width:' . $size . 'px;height:' . $size . 'px;">'
             . '<img class="avatar-img" src="' . $src . '" alt="' . htmlspecialchars($fullName) . '" style="width:' . $size . 'px;height:' . $size . 'px;" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'block\';">'
             . $initialsHtml
             . '</span>';
    }

    // No photo at all — show the initials directly (not inside the wrapper span).
    return str_replace('display:none;', '', $initialsHtml);
}

// Displays a gender value for humans, falling back to a friendly
// placeholder for any unrecognized or unset value.
function formatGender($gender) {
    $gender = trim((string) $gender);
    if ($gender === '' || strtolower($gender) === 'on') {
        return 'Not specified';
    }
    return ucfirst($gender);
}
