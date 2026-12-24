<?php
ini_set("zend.exception_ignore_args","1"); try { echo match(new stdClass) { 1 => 2 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(),"\n"; } try { echo match("abc") { 1 => 2 }; } catch (\UnhandledMatchError $e) { echo $e->getMessage(); }
