<?php

declare(strict_types=1);

/**
 * Handles the contact form POST.
 * Invalid input: errors + old values go back to the form (Post/Redirect/Get).
 * Valid input: the submission is simulated (no email or database) and the
 * visitor is sent to the thank-you page.
 */

require __DIR__ . '/src/helpers.php';
require __DIR__ . '/src/ContactValidator.php';

start_session();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    redirect('index.php#contact');
}

if (!csrf_valid($_POST['csrf_token'] ?? null)) {
    $_SESSION['contact_errors'] = ['form' => 'Your session expired. Please submit the form again.'];
    redirect('index.php#contact');
}

$result = validate_contact($_POST);

if (!$result['valid']) {
    $_SESSION['contact_errors'] = $result['errors'];
    $_SESSION['contact_old'] = $result['data'];
    redirect('index.php#contact');
}

// Simulated submission: nothing is stored or emailed.
$_SESSION['contact_sent'] = ['name' => $result['data']['name']];
unset($_SESSION['csrf_token']); // one token per successful submission

redirect('thank-you.php');
