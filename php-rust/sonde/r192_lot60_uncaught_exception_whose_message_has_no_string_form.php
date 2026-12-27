<?php
class E extends Exception { function __construct() { $this->message = new stdClass; } } throw new E;
