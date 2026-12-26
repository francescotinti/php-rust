<?php
class C { public $h { #[Deprecated] get => 1; #[Deprecated("msg", since: "1.0")] set { } } public $k { #[Deprecated] get { return $this->k; } } }
$o = new C; $x = $o->h; $o->h = 2; $y = $o->k; $o->h += 1; var_dump($x);
set_error_handler(function ($n, $s, $f, $l) { echo "H: $s @$l\n"; return true; });
$z = $o->h; foreach ($o as $k => $v) {} var_dump(json_encode($o));
restore_error_handler();
class P { public $a { #[\Deprecated] get => 1; } public $plain { get => 2; set { } } }
class Q extends P { public int $b {
    #[\Deprecated(since: "2.0")]
    set(int $v) { echo "set $v\n"; }
    get => 5;
} public function __construct(#[\SensitiveParameter] public $c = 3 { #[Deprecated("ctor")] get => $this->c; }) {} }
$q = new Q; echo $q->a, $q->plain, $q->b, "\n"; $q->b = 7; $q->plain = 1; echo $q->c, "\n";
var_dump(isset($q->a));
set_error_handler(function ($n, $s, $f, $l) { throw new Exception("thrown: $s @$l"); });
try { echo $q->a; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
try { $q->b = 1; } catch (Exception $e) { echo $e->getMessage(), "\n"; }
interface I { public $i { #[Deprecated] get; } } abstract class Ab { abstract public $j { #[Deprecated] get; } }
class Im extends Ab implements I { public $i { get => 1; } public $j { get => 2; } } $m = new Im; echo $m->i, $m->j, "\n";
