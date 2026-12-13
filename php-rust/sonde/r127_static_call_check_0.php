<?php
class CG { function inst() { return 5; } } try { var_dump(CG::inst()); } catch (Error $e) { echo $e->getMessage(); }
