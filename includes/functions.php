<?php
/**
 * Sanitize a string input from user forms.
 *
 * @param string $value
 * @return string
 */
function sanitize_input(string $value): string
{
  return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

/**
 * Validate priority value and return a safe default if invalid.
 *
 * @param string $priority
 * @return string
 */
function validate_priority(string $priority): string
{
  $allowed = ['Low', 'Medium', 'High'];
  return in_array($priority, $allowed, true) ? $priority : 'Medium';
}