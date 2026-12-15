<?php

declare(strict_types=1);

/**
 * Contact form validation for QuickPOS.
 *
 * Kept free of $_POST, sessions and output so it can be tested directly
 * from tests/ without filling in the website form.
 */

const CONTACT_NAME_MAX = 100;
const CONTACT_EMAIL_MAX = 254;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 2000;

/**
 * Validate raw contact-form input.
 *
 * @param array<string, mixed> $input Usually $_POST.
 * @return array{valid: bool, errors: array<string, string>, data: array{name: string, email: string, message: string}}
 */
function validate_contact(array $input): array
{
    $name = clean_field($input['name'] ?? '');
    $email = clean_field($input['email'] ?? '');
    $message = clean_field($input['message'] ?? '');

    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (text_length($name) > CONTACT_NAME_MAX) {
        $errors['name'] = 'Name must be ' . CONTACT_NAME_MAX . ' characters or fewer.';
    } elseif (preg_match('/[\x00-\x1F\x7F]/', $name) === 1) {
        $errors['name'] = 'Name must be on a single line.';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (text_length($email) > CONTACT_EMAIL_MAX || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address, like name@example.com.';
    }

    if ($message === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (text_length($message) < CONTACT_MESSAGE_MIN) {
        $errors['message'] = 'Message must be at least ' . CONTACT_MESSAGE_MIN . ' characters.';
    } elseif (text_length($message) > CONTACT_MESSAGE_MAX) {
        $errors['message'] = 'Message must be ' . CONTACT_MESSAGE_MAX . ' characters or fewer.';
    }

    return [
        'valid' => $errors === [],
        'errors' => $errors,
        'data' => ['name' => $name, 'email' => $email, 'message' => $message],
    ];
}

/**
 * Turn a submitted value into a trimmed string. Arrays (e.g. name[]=x) become ''.
 */
function clean_field(mixed $value): string
{
    if (!is_string($value)) {
        return '';
    }

    return trim($value);
}

/**
 * Character length of a UTF-8 string. Works whether or not mbstring is enabled.
 */
function text_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    return preg_match_all('/./us', $value) ?: strlen($value);
}
