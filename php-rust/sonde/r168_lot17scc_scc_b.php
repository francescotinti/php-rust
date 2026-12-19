<?php
class A {} class B extends A { function __construct() { echo "ctor\n"; } function u() { parent::__construct(); } } try { (new B)->u(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { stdClass::__construct(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
