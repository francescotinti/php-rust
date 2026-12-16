<?php
class K { public $p = 1; function m() { $k = "this"; return $$k->p ?? "d"; } } echo (new K)->m(), "\n";
