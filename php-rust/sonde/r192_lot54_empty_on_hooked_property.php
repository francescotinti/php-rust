<?php
class P { public $a { get { echo "ga\n"; return 1; } } public $z { get { echo "gz\n"; return 0; } } public $n { get => null; } public $bk = 0 { get => $this->bk; } public $bs = 5 { set => $value; } public $s { get => "0"; } public $arr { get => []; } }
$p = new P; var_dump(isset($p->a), empty($p->a), isset($p->z), empty($p->z), isset($p->n), empty($p->n), empty($p->bk), isset($p->bk), empty($p->bs), empty($p->s), empty($p->arr));
class V { public $v { get => $this->w; set { $this->w = $value; } } private $w; function inside() { return empty($this->v); } } $v = new V; var_dump(empty($v->v), isset($v->v), $v->inside()); $v->v = 3; var_dump(empty($v->v), isset($v->v), $v->inside());
class K extends P { public $a { get { echo "ka\n"; return 0; } } } var_dump(empty((new K)->a), !empty($p->a) && empty($p->z));
if (empty($p->a)) { echo "empty\n"; } else { echo "not empty\n"; } echo empty($p->z) ? "e" : "n", "\n";
