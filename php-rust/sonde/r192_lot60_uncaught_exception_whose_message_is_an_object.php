<?php
class M { function __toString() { return "Foobar"; } } class E extends Exception { function __construct() { $this->message = new M; } } throw new E;
