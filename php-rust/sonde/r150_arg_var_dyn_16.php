<?php
class K { public $p = [2, 1]; function m() { $n = "this"; sort($$n->p); return implode(",", $this->p); } } echo (new K)->m(), "\n";
