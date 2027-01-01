<?php
set_error_handler(function ($code, $message) { throw new Exception($message); });
try {
    class C extends ArrayObject {
        public function count() {}
        public function getFlags() {}
    }
} catch (Exception $e) {
    printf("%s: %s\n", $e::class, $e->getMessage());
}
var_dump(class_exists("C"));
