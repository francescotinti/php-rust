<?php
class CG { function inst() { return isset($this) ? 1 : 2; } static function st() { return isset($this) ? 1 : 2; } } var_dump((new CG)->inst(), CG::st()); try { CG::inst(); } catch (Error $e) { echo $e->getMessage(); }
