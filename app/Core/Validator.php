<?php
class Validator {

    public static function required($value) {
        return !empty(trim($value));
    }

    public static function numeric($value) {
        return is_numeric($value);
    }
}
