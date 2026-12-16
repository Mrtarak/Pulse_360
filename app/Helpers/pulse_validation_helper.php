<?php

/**
 * PULSE 360 - COMMON VALIDATION HELPER
 */

/*
|--------------------------------------------------------------------------
| Validation Messages
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_validation_messages')) {
    function pulse_validation_messages(): array
    {
        return [
            'First_Name.required' =>
            'Please enter First Name.',
            'First_Name.name' =>
            'First Name can contain letters and spaces only.',
            'First_Name.max' =>
            'First Name cannot exceed 50 characters.',

            'Last_Name.required' =>
            'Please enter Last Name.',
            'Last_Name.name' =>
            'Last Name can contain letters and spaces only.',
            'Last_Name.max' =>
            'Last Name cannot exceed 50 characters.',

            'About.words' =>
            'About cannot exceed 500 words.',

            'Remarks.words' =>
            'Remarks cannot exceed 500 words.',

            'Address.words' =>
            'Address cannot exceed 500 words.',

            'Phone.phone' =>
            'Please enter a valid 10-digit phone number.',

            'Aadhaar_Number.aadhaar' =>
            'Please enter a valid 12-digit Aadhaar number.',

            'Email.email' =>
            'Please enter a valid email address.',
        ];
    }
}


/*
|--------------------------------------------------------------------------
| Name Validation
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_valid_name')) {
    function pulse_valid_name($value): bool
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return true;
        }

        return (bool) preg_match(
            '/^\p{L}+(?: +\p{L}+)*$/u',
            $value
        );
    }
}


/*
|--------------------------------------------------------------------------
| Word Counter
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_word_count')) {
    function pulse_word_count($value): int
    {
        $value = trim(strip_tags((string) ($value ?? '')));

        if ($value === '') {
            return 0;
        }

        preg_match_all('/\S+/u', $value, $matches);

        return count($matches[0]);
    }
}


/*
|--------------------------------------------------------------------------
| Maximum Word Validation
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_max_words')) {
    function pulse_max_words($value, int $limit = 500): bool
    {
        return pulse_word_count($value) <= $limit;
    }
}


/*
|--------------------------------------------------------------------------
| Indian Phone Validation
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_valid_phone')) {
    function pulse_valid_phone($value): bool
    {
        if (trim((string) ($value ?? '')) === '') {
            return true;
        }

        return (bool) preg_match(
            '/^[0-9]{10}$/',
            trim((string) $value)
        );
    }
}


/*
|--------------------------------------------------------------------------
| Aadhaar Validation
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_valid_aadhaar')) {
    function pulse_valid_aadhaar($value): bool
    {
        if (trim((string) ($value ?? '')) === '') {
            return true;
        }

        return (bool) preg_match(
            '/^[0-9]{12}$/',
            trim((string) $value)
        );
    }
}


/*
|--------------------------------------------------------------------------
| Email Validation
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_valid_email')) {
    function pulse_valid_email($value): bool
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return true;
        }

        return mb_strlen($value, 'UTF-8') <= 254
            && filter_var(
                $value,
                FILTER_VALIDATE_EMAIL
            ) !== false;
    }
}


/*
|--------------------------------------------------------------------------
| Common Field Validation
|--------------------------------------------------------------------------
*/

if (!function_exists('pulse_validate_common_fields')) {

    function pulse_validate_common_fields(array $data): array
    {
        $errors = [];

        // Name fields
        $nameFields = [
            'First_Name' => 'First Name',
            'Last_Name'  => 'Last Name',
        ];

        foreach ($nameFields as $field => $label) {

            if (!array_key_exists($field, $data)) {
                continue;
            }

            $value = trim((string) ($data[$field] ?? ''));

            if (mb_strlen($value, 'UTF-8') > 50) {
                $errors[$field] =
                    "$label cannot exceed 50 characters.";
            } elseif (!pulse_valid_name($value)) {
                $errors[$field] =
                    "$label can contain letters and spaces only.";
            }
        }

        // Text fields
        $textFields = [
            'About'   => 'About',
            'Remarks' => 'Remarks',
            'Address' => 'Address',
        ];

        foreach ($textFields as $field => $label) {

            if (!array_key_exists($field, $data)) {
                continue;
            }

            if (!pulse_max_words($data[$field], 500)) {
                $errors[$field] =
                    "$label cannot exceed 500 words.";
            }
        }

        // Phone
        if (
            array_key_exists('Phone', $data) &&
            !pulse_valid_phone($data['Phone'])
        ) {
            $errors['Phone'] =
                'Please enter a valid 10-digit phone number.';
        }

        // Aadhaar
        if (
            array_key_exists('Aadhaar_Number', $data) &&
            !pulse_valid_aadhaar($data['Aadhaar_Number'])
        ) {
            $errors['Aadhaar_Number'] =
                'Please enter a valid 12-digit Aadhaar number.';
        }

        // Email
        if (
            array_key_exists('Email', $data) &&
            !pulse_valid_email($data['Email'])
        ) {
            $errors['Email'] =
                'Please enter a valid email address.';
        }

        return $errors;
    }
}
