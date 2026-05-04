<?php

class Validate
{
    private $errors = [];
    public function required(string $value, string $fieldName)
    {
        if (empty($value)) {
            array_push($this->errors, [$fieldName => "the $fieldName is required !"]);
        }
    }


    public function minValue(string $value, string $fieldName, int $minValue)
    {
        if (strlen($value) <= $minValue) {
            $this->errors[] = [$fieldName => "the $fieldName must be more than $minValue characters !"];
        }
    }

    public function maxValue(string $value, string $fieldName, int $maxValue)
    {
        if (strlen($value) > $maxValue) {
            $this->errors[] = [$fieldName => "the $fieldName MUST BE less than $maxValue"];
        }
    }
    public function validateEmail(string $value, string $fieldName)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$fieldName][] = "Invalid email format";
        }
    }
    public function validatepassword(string $password, string $fieldName)
    {
        $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/";

if (!preg_match($pattern, $password)) {
    $this->errors[$fieldName][] = "Password must contain upper, lower, number & special char";
}
    }
    public function validateconfirmPassword(string $password, string $confirmPassword, string $fieldName)
    {
        if ($password !== $confirmPassword) {
            $this->errors[$fieldName][] = "Passwords do not match";
        }
    }
    public function validatephone(string $phone, string $fieldName)
    {
          if (!preg_match('/^01[0-2,5]{1}[0-9]{8}$/', $phone)) {
            $this->errors[$fieldName][] = "Invalid phone number format";
        }
    }
    public function getErrors()
    {
        return $this->errors;
    }

public function validate_url(string $url, string $fieldName)
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $this->errors[$fieldName][] = "Invalid URL format";
    }
}
}
