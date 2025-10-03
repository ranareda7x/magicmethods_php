<?php
require_once "Validator.php";

class UserForm {
    private $data = [];
    private $errors = [];

    public function __set($name, $value) {
        if ($name === "name") {
            if (Validator::isString($value)) {
                $this->data[$name] = $value;
            } else {
                $this->errors[$name] = "❌ Name must be at least 3 characters.";
            }
        }

        if ($name === "age") {
            if (Validator::isNumber($value)) {
                $this->data[$name] = $value;
            } else {
                $this->errors[$name] = "❌ Age must be a positive number.";
            }
        }
    }

    public function __get($name) {
        return $this->data[$name] ?? null;
    }

    public function __call($name, $arguments) {
        return "⚠ Method '$name' not found! Args: " . implode(",", $arguments);
    }

    public static function __callStatic($name, $arguments) {
        return "⚠ Static method '$name' not found!";
    }

    public function __clone() {
        $this->data['cloned'] = true;
    }

    public function __toString() {
        if (empty($this->errors)) {
            return "✅ Valid User: " . json_encode($this->data);
        } else {
            return "⚠ Errors: " . json_encode($this->errors);
        }
    }

    public function __invoke() {
        return $this->__toString();
    }
}