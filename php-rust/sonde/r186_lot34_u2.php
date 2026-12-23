<?php
class a extends Exception { function __construct() { $this->line = 0; $this->file = ""; } } try { throw new a; } catch (Exception $e) { var_dump($e->getFile(), $e->getLine()); echo $e, "\n"; } throw new a;
