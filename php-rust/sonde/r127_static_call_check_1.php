<?php
class CG { function inst() { return 5; } static function s() { return self::inst(); } } try { var_dump(CG::s()); } catch (Error $e) { echo $e->getMessage(); }
