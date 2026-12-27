<?php
class E extends Error { function __construct() { $this->message = new stdClass; } } throw new E;
