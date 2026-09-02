<?php
/**
 * Input Validation Functions
 *
 * Server-side validation for all form inputs.
 * Always validate on server side; client-side validation is supplementary only.
 */

/**
 * Validate required field
 */
function validateRequired($value, $fieldName = 'Field') {
    if (empty($value) || (is_string($value) && trim($value) === '')) {
        return "$fieldName is required";
    }
    return null;
}

/**
 * Validate email
 */
function validateEmail($email, $fieldName = 'Email') {
    if (empty($email)) {
        return "$fieldName is required";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "$fieldName must be a valid email address";
    }
    return null;
}

/**
 * Validate phone number (basic)
 */
function validatePhone($phone, $fieldName = 'Phone') {
    if (empty($phone)) {
        return null; // Phone is often optional
    }
    if (!preg_match('/^[\d\s\+\-\(\)]{7,}$/', $phone)) {
        return "$fieldName must be a valid phone number";
    }
    return null;
}

/**
 * Validate URL
 */
function validateUrl($url, $fieldName = 'URL') {
    if (empty($url)) {
        return null; // URL often optional
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return "$fieldName must be a valid URL";
    }
    return null;
}

/**
 * Validate minimum length
 */
function validateMinLength($value, $minLength, $fieldName = 'Field') {
    if (empty($value)) {
        return "$fieldName is required";
    }
    if (strlen($value) < $minLength) {
        return "$fieldName must be at least $minLength characters";
    }
    return null;
}

/**
 * Validate maximum length
 */
function validateMaxLength($value, $maxLength, $fieldName = 'Field') {
    if (!empty($value) && strlen($value) > $maxLength) {
        return "$fieldName must not exceed $maxLength characters";
    }
    return null;
}

/**
 * Validate text length range
 */
function validateLength($value, $minLength, $maxLength, $fieldName = 'Field') {
    $error = validateMinLength($value, $minLength, $fieldName);
    if ($error) return $error;

    $error = validateMaxLength($value, $maxLength, $fieldName);
    if ($error) return $error;

    return null;
}

/**
 * Validate numeric value
 */
function validateNumeric($value, $fieldName = 'Field') {
    if (empty($value)) {
        return "$fieldName is required";
    }
    if (!is_numeric($value)) {
        return "$fieldName must be a number";
    }
    return null;
}

/**
 * Validate number range
 */
function validateRange($value, $min, $max, $fieldName = 'Field') {
    $error = validateNumeric($value, $fieldName);
    if ($error) return $error;

    $value = (float)$value;
    if ($value < $min || $value > $max) {
        return "$fieldName must be between $min and $max";
    }
    return null;
}

/**
 * Validate enum/choice
 */
function validateEnum($value, $allowedValues, $fieldName = 'Field') {
    if (empty($value)) {
        return "$fieldName is required";
    }
    if (!in_array($value, $allowedValues, true)) {
        return "$fieldName has an invalid value";
    }
    return null;
}

/**
 * Validate slug format
 */
function validateSlug($slug, $fieldName = 'Slug') {
    if (empty($slug)) {
        return "$fieldName is required";
    }
    if (!preg_match('/^[a-z0-9\-]+$/', $slug)) {
        return "$fieldName must contain only lowercase letters, numbers, and hyphens";
    }
    return null;
}

/**
 * Validate date format (YYYY-MM-DD)
 */
function validateDateFormat($date, $fieldName = 'Date') {
    if (empty($date)) {
        return "$fieldName is required";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return "$fieldName must be in YYYY-MM-DD format";
    }
    if (!strtotime($date)) {
        return "$fieldName must be a valid date";
    }
    return null;
}

/**
 * Validate time format (HH:MM:SS or HH:MM)
 */
function validateTimeFormat($time, $fieldName = 'Time') {
    if (empty($time)) {
        return "$fieldName is required";
    }
    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time)) {
        return "$fieldName must be in HH:MM or HH:MM:SS format";
    }
    return null;
}

/**
 * Validate boolean
 */
function validateBoolean($value, $fieldName = 'Field') {
    if (!is_bool($value) && !in_array($value, [0, 1, '0', '1', 'true', 'false'], true)) {
        return "$fieldName must be true or false";
    }
    return null;
}

/**
 * Validate array is not empty
 */
function validateArrayNotEmpty($array, $fieldName = 'Field') {
    if (!is_array($array) || empty($array)) {
        return "$fieldName must contain at least one item";
    }
    return null;
}

/**
 * Validate array has minimum items
 */
function validateArrayMinCount($array, $minCount, $fieldName = 'Field') {
    if (!is_array($array) || count($array) < $minCount) {
        return "$fieldName must contain at least $minCount items";
    }
    return null;
}

/**
 * Validate unique value in database
 */
function validateUnique($value, $table, $column, $fieldName = 'Field', $ignoreId = null) {
    $sql = "SELECT COUNT(*) FROM $table WHERE $column = ?";
    $params = [$value];

    if ($ignoreId) {
        $sql .= " AND id != ?";
        $params[] = $ignoreId;
    }

    $count = Database::fetchColumn($sql, $params);
    if ($count > 0) {
        return "$fieldName is already in use";
    }
    return null;
}

/**
 * Validate password strength
 * Requires: at least 8 chars, one uppercase, one lowercase, one number, one special char
 */
function validatePasswordStrength($password, $fieldName = 'Password') {
    if (empty($password)) {
        return "$fieldName is required";
    }

    if (strlen($password) < 8) {
        return "$fieldName must be at least 8 characters";
    }

    if (!preg_match('/[A-Z]/', $password)) {
        return "$fieldName must contain at least one uppercase letter";
    }

    if (!preg_match('/[a-z]/', $password)) {
        return "$fieldName must contain at least one lowercase letter";
    }

    if (!preg_match('/[0-9]/', $password)) {
        return "$fieldName must contain at least one number";
    }

    if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};:,.<>?]/', $password)) {
        return "$fieldName must contain at least one special character";
    }

    return null;
}

/**
 * Validate password confirmation
 */
function validatePasswordMatch($password, $confirmation, $fieldName = 'Password') {
    if ($password !== $confirmation) {
        return "$fieldName confirmation does not match";
    }
    return null;
}

/**
 * Sanitize string input
 */
function sanitizeString($value) {
    if (!is_string($value)) {
        return $value;
    }
    return trim(stripslashes($value));
}

/**
 * Sanitize email
 */
function sanitizeEmail($email) {
    return filter_var($email, FILTER_SANITIZE_EMAIL);
}

/**
 * Sanitize URL
 */
function sanitizeUrl($url) {
    return filter_var($url, FILTER_SANITIZE_URL);
}

/**
 * Sanitize integer
 */
function sanitizeInt($value) {
    return (int)$value;
}

/**
 * Sanitize float
 */
function sanitizeFloat($value) {
    return (float)$value;
}

/**
 * Sanitize array (recursively)
 */
function sanitizeArray(&$array) {
    foreach ($array as &$value) {
        if (is_array($value)) {
            sanitizeArray($value);
        } elseif (is_string($value)) {
            $value = sanitizeString($value);
        }
    }
    return $array;
}

/**
 * Batch validate form data
 * Returns array of errors (empty if all valid)
 *
 * Example:
 * $rules = [
 *     'email' => [
 *         ['type' => 'required'],
 *         ['type' => 'email'],
 *         ['type' => 'unique', 'table' => 'profiles', 'column' => 'email']
 *     ],
 *     'password' => [
 *         ['type' => 'required'],
 *         ['type' => 'minLength', 'min' => 8]
 *     ]
 * ];
 * $errors = validateForm($_POST, $rules);
 */
function validateForm(&$data, $rules) {
    $errors = [];

    foreach ($rules as $fieldName => $fieldRules) {
        $value = isset($data[$fieldName]) ? $data[$fieldName] : '';

        foreach ($fieldRules as $rule) {
            $type = $rule['type'] ?? null;
            $displayName = $rule['name'] ?? ucfirst($fieldName);

            $error = null;

            switch ($type) {
                case 'required':
                    $error = validateRequired($value, $displayName);
                    break;
                case 'email':
                    $error = validateEmail($value, $displayName);
                    break;
                case 'phone':
                    $error = validatePhone($value, $displayName);
                    break;
                case 'url':
                    $error = validateUrl($value, $displayName);
                    break;
                case 'minLength':
                    $error = validateMinLength($value, $rule['min'] ?? 1, $displayName);
                    break;
                case 'maxLength':
                    $error = validateMaxLength($value, $rule['max'] ?? 255, $displayName);
                    break;
                case 'numeric':
                    $error = validateNumeric($value, $displayName);
                    break;
                case 'range':
                    $error = validateRange($value, $rule['min'] ?? 0, $rule['max'] ?? 100, $displayName);
                    break;
                case 'enum':
                    $error = validateEnum($value, $rule['values'] ?? [], $displayName);
                    break;
                case 'slug':
                    $error = validateSlug($value, $displayName);
                    break;
                case 'date':
                    $error = validateDateFormat($value, $displayName);
                    break;
                case 'time':
                    $error = validateTimeFormat($value, $displayName);
                    break;
                case 'passwordStrength':
                    $error = validatePasswordStrength($value, $displayName);
                    break;
                case 'passwordMatch':
                    $confirmField = $rule['confirmField'] ?? $fieldName . '_confirm';
                    $confirmValue = isset($data[$confirmField]) ? $data[$confirmField] : '';
                    $error = validatePasswordMatch($value, $confirmValue, $displayName);
                    break;
                case 'unique':
                    $ignoreId = $rule['ignoreId'] ?? null;
                    $error = validateUnique($value, $rule['table'] ?? '', $rule['column'] ?? '', $displayName, $ignoreId);
                    break;
            }

            if ($error) {
                $errors[$fieldName] = $error;
                break; // Stop on first error for this field
            }
        }
    }

    return $errors;
}
