<?php
class Validator {
    public static function isString($value) {
        return is_string($value) && strlen(trim($value)) > 2;
    }

    public static function isNumber($value) {
        return is_numeric($value) && $value > 0;
    }
}