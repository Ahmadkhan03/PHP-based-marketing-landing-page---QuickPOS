<?php

declare(strict_types=1);

/**
 * Automated tests for the contact-form validation (plain PHP, no framework).
 *
 * Run locally:   php tests/ContactValidatorTest.php
 * Exit code 0 = all passed, 1 = at least one assertion failed (fails CI).
 */

require __DIR__ . '/../src/ContactValidator.php';

$passed = 0;
$failed = 0;

function check(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "  PASS  {$name}\n";
        return;
    }

    $failed++;
    echo "  FAIL  {$name}" . ($detail !== '' ? " ({$detail})" : '') . "\n";
}

function valid_input(array $overrides = []): array
{
    return array_merge([
        'name' => 'Ayesha Khan',
        'email' => 'ayesha@example.com',
        'message' => 'I would like a demo of QuickPOS for my bakery.',
    ], $overrides);
}

echo "QuickPOS contact form validation tests\n";
echo str_repeat('-', 40) . "\n";

// 1. Empty name is rejected.
$r = validate_contact(valid_input(['name' => '']));
check('empty name is rejected', !$r['valid'] && isset($r['errors']['name']));

// 2. Name made only of spaces is treated as empty.
$r = validate_contact(valid_input(['name' => '    ']));
check('whitespace-only name is rejected', !$r['valid'] && isset($r['errors']['name']));

// 3. Invalid email format is rejected.
foreach (['not-an-email', 'ayesha@', '@example.com', 'ayesha@example', 'a b@example.com'] as $bad) {
    $r = validate_contact(valid_input(['email' => $bad]));
    check("invalid email '{$bad}' is rejected", !$r['valid'] && isset($r['errors']['email']));
}

// 4. Empty email is rejected with its own message.
$r = validate_contact(valid_input(['email' => '']));
check('empty email is rejected', !$r['valid'] && ($r['errors']['email'] ?? '') === 'Please enter your email address.');

// 5. Empty message is rejected.
$r = validate_contact(valid_input(['message' => '']));
check('empty message is rejected', !$r['valid'] && isset($r['errors']['message']));

// 6. Too-short message is rejected.
$r = validate_contact(valid_input(['message' => 'Hi']));
check('message under 10 characters is rejected', !$r['valid'] && isset($r['errors']['message']));

// 7. Over-long name is rejected.
$r = validate_contact(valid_input(['name' => str_repeat('a', CONTACT_NAME_MAX + 1)]));
check('name over 100 characters is rejected', !$r['valid'] && isset($r['errors']['name']));

// 8. Valid input is accepted with no errors.
$r = validate_contact(valid_input());
check('valid input is accepted', $r['valid'] && $r['errors'] === [], json_encode($r['errors']));

// 9. Values are trimmed before they are returned.
$r = validate_contact(valid_input(['name' => '  Ayesha Khan  ', 'email' => ' ayesha@example.com ']));
check('valid input is trimmed', $r['valid'] && $r['data']['name'] === 'Ayesha Khan' && $r['data']['email'] === 'ayesha@example.com');

// 10. All three fields missing reports all three errors.
$r = validate_contact([]);
check('missing fields report three errors', !$r['valid'] && count($r['errors']) === 3);

// 11. An array instead of a string (name[]=x) does not crash and is rejected.
$r = validate_contact(valid_input(['name' => ['x']]));
check('array value for name is rejected', !$r['valid'] && isset($r['errors']['name']));

// 12. A name with a line break is rejected (it must be a single line).
$r = validate_contact(valid_input(['name' => "Ayesha\nKhan"]));
check('name with a line break is rejected', !$r['valid'] && isset($r['errors']['name']));

echo str_repeat('-', 40) . "\n";
echo "{$passed} passed, {$failed} failed\n";

exit($failed === 0 ? 0 : 1);
