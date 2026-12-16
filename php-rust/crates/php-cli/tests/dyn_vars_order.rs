//! S-195, cure 126: names created at run time keep their creation order (get_defined_vars, destructors at frame death)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn dyn_vars_order_0() {
    check(r##"function f() { extract(["k3" => 1, "k1" => 2, "k2" => 3]); var_dump(compact(array_keys(get_defined_vars()))); } f();"##, r##"array(3) {
  ["k3"]=>
  int(1)
  ["k1"]=>
  int(2)
  ["k2"]=>
  int(3)
}"##, 0);
}

#[test]
fn dyn_vars_order_1() {
    check(r##"function f() { foreach (["zeta", "alpha", "mid", "b1", "a9", "q", "kk", "x0"] as $i => $n) { $$n = $i; } echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();"##, r##"n,i,zeta,alpha,mid,b1,a9,q,kk,x0"##, 0);
}

#[test]
fn dyn_vars_order_2() {
    check(r##"function f() { foreach (["w", "e", "r", "t", "y"] as $n) { $$n = $n; } foreach (get_defined_vars() as $k => $v) { echo $k, "=", is_scalar($v) ? $v : "?", " "; } } f();"##, r##"n=y w=w e=e r=r t=t y=y"##, 0);
}

#[test]
fn dyn_vars_order_3() {
    check(r##"function f() { extract(["zz" => 1, "aa" => 2]); extract(["mm" => 3, "aa" => 9, "bb" => 4]); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; var_dump($aa); } f();"##, r##"aa,zz,mm,bb
int(9)"##, 0);
}

#[test]
fn dyn_vars_order_4() {
    check(r##"function f() { for ($i = 0; $i < 40; $i++) { ${"v" . (($i * 7) % 40)} = $i; } echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();"##, r##"i,v0,v7,v14,v21,v28,v35,v2,v9,v16,v23,v30,v37,v4,v11,v18,v25,v32,v39,v6,v13,v20,v27,v34,v1,v8,v15,v22,v29,v36,v3,v10,v17,v24,v31,v38,v5,v12,v19,v26,v33"##, 0);
}

#[test]
fn dyn_vars_order_5() {
    check(r##"function f() { extract(["zz" => 1, "aa" => 2, "mm" => 3, "bb" => 4, "yy" => 5, "cc" => 6]); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();"##, r##"zz,aa,mm,bb,yy,cc"##, 0);
}

#[test]
fn dyn_vars_order_6() {
    check(r##"function f() { foreach (["p", "q", "r", "s"] as $n) { $$n = 1; } $n2 = "q"; unset($$n2); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; $$n2 = 2; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();"##, r##"n,n2,p,r,s
n,n2,p,r,s,q"##, 0);
}

#[test]
fn dyn_vars_order_7() {
    check(r##"$F = sys_get_temp_dir() . "/c126_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$zz = 3; \$aa = 4; \$mm = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { include $F; $late = 1; include $F; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } run($F);"##, r##"late,zz,aa,mm"##, 0);
}

#[test]
fn dyn_vars_order_8() {
    check(r##"$F = sys_get_temp_dir() . "/c126_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = 1; \$q = 2; \$zz = 3; \$aa = 4;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { $pre = 0; include $F; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } run($F);"##, r##"pre,o,q,zz,aa"##, 0);
}

#[test]
fn dyn_vars_order_9() {
    check(r##"$F = sys_get_temp_dir() . "/c126_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = new stdClass; \$o->p = 1; \$q = &\$o->p; \$zz = 3; \$aa = &\$zz;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { include $F; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } run($F);"##, r##"o,q,zz,aa"##, 0);
}

#[test]
fn dyn_vars_order_10() {
    check(r##"function f() { static $s = 1; ${"zz"} = 1; ${"aa"} = 2; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f(); f();"##, r##"s,zz,aa
s,zz,aa"##, 0);
}

#[test]
fn dyn_vars_order_11() {
    check(r##"$c = function () { ${"z1"} = 1; ${"a1"} = 2; ${"m1"} = 3; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; }; $c();"##, r##"z1,a1,m1"##, 0);
}

#[test]
fn dyn_vars_order_12() {
    check(r##"$F = sys_get_temp_dir() . "/c126_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$y = 2; \$z = &\$y; \$w = &\$z; \$w = 3; \$pre = &\$y;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { $pre = 0; include $F; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } run($F);"##, r##"pre,y,z,w"##, 0);
}

#[test]
fn dyn_vars_order_13() {
    check(r##"function f() { eval('$zz = 1; $aa = 2; $mm = 3;'); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();"##, r##"zz,aa,mm"##, 0);
}

#[test]
fn dyn_vars_order_14() {
    check(r##"function g() { foreach (["zz", "aa", "mm"] as $n) { $$n = 1; } yield 1; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } foreach (g() as $_) {}"##, r##"n,zz,aa,mm"##, 0);
}

#[test]
fn dyn_vars_order_15() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { foreach (["zz", "aa", "mm", "bb"] as $i => $n) { $$n = new D($i); } echo "end "; } f(); echo "after";"##, r##"end d0 d1 d2 d3 after"##, 0);
}

#[test]
fn dyn_vars_order_16() {
    check(r##"function f() { extract(["a" => 1, "b" => 2, "c" => 3, "d" => 4]); unset($b); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; $n = "b"; $$n = 5; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();"##, r##"a,c,d
b,n,a,c,d"##, 0);
}

#[test]
fn dyn_vars_order_17() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { $c1 = new D("c1"); foreach (["zz", "aa"] as $i => $n) { $$n = new D($i); } $c2 = new D("c2"); echo "end "; } f(); echo "after";"##, r##"end dc1 dc2 d0 d1 after"##, 0);
}

#[test]
fn dyn_vars_order_18() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { extract(["zz" => new D(0), "aa" => new D(1), "mm" => new D(2)]); echo "end "; } f(); echo "after";"##, r##"end d0 d1 d2 after"##, 0);
}

#[test]
fn dyn_vars_order_19() {
    check(r##"function f() { $a = []; parse_str("zz=1&aa=2&mm=3", $a); extract($a); echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } f();"##, r##"a,zz,aa,mm"##, 0);
}

#[test]
fn dyn_vars_order_20() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { foreach (["zz", "aa", "mm", "bb"] as $i => $n) { $$n = new D($i); } $k = "aa"; unset($$k); echo "| "; $$k = new D(9); echo "end "; } f(); echo "after";"##, r##"d1 | end d0 d2 d3 d9 after"##, 0);
}

#[test]
fn dyn_vars_order_21() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { foreach (["zz", "aa", "mm"] as $i => $n) { $$n = new D($i); } throw new Exception("x"); } try { f(); } catch (Exception $e) { echo "caught "; } echo "after";"##, r##"d0 d1 d2 caught after"##, 0);
}

#[test]
fn dyn_vars_order_22() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = new stdClass; \$o->p = 1; \$q = &\$o->p; \$q = 4;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"q=4 pre=0 | F,pre,k,o,q | g=0"##, 0);
}

#[test]
fn dyn_vars_order_23() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = new stdClass; \$o->p = 1; \$q = &\$o->p; \$q = 4;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"o={"p":4} q=4"##, 0);
}

#[test]
fn dyn_vars_order_24() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = new stdClass; \$o->p = 1; \$q = &\$o->p; \$q = 4;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,o,q o={"p":4} q=4"##, 0);
}

#[test]
fn dyn_vars_order_25() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = new stdClass; \$o->p = 1; \$q = &\$o->p; \$q = 4;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"o={"p":"W"} q="W" | g=0"##, 0);
}

#[test]
fn dyn_vars_order_26() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = &\$x2; \$x2 = 11;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,pre,x2 pre=11 x2=11"##, 0);
}

#[test]
fn dyn_vars_order_27() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = &\$x2; \$x2 = 11;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"pre=11 x2=11"##, 0);
}

#[test]
fn dyn_vars_order_28() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$src = [1, 2]; [&\$la, \$lb] = \$src; \$la = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,src,la,lb src=[5,2] la=5 lb=2"##, 0);
}

#[test]
fn dyn_vars_order_29() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$src = [1, 2]; [&\$la, \$lb] = \$src; \$la = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"src=[5,2] la=5 lb=2"##, 0);
}

#[test]
fn dyn_vars_order_30() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = &\$x2; \$x2 = 11;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"pre="W" x2="W" | g=0"##, 0);
}

#[test]
fn dyn_vars_order_31() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$src = [1, 2]; [&\$la, \$lb] = \$src; \$la = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 src=[5,2] la=5 lb=2 | F,pre,k,src,la,lb | g=0"##, 0);
}

#[test]
fn dyn_vars_order_32() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$src = [1, 2]; [&\$la, \$lb] = \$src; \$la = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"src=["W",2] la="W" lb=2 | g=0"##, 0);
}

#[test]
fn dyn_vars_order_33() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$y = 2; \$z = &\$y; \$w = &\$z; \$w = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 y=3 z=3 w=3 | F,pre,k,y,z,w | g=0"##, 0);
}

#[test]
fn dyn_vars_order_34() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$y = 2; \$z = &\$y; \$w = &\$z; \$w = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,y,z,w y=3 z=3 w=3"##, 0);
}

#[test]
fn dyn_vars_order_35() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$y = 2; \$z = &\$y; \$w = &\$z; \$w = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"y=3 z=3 w=3"##, 0);
}

#[test]
fn dyn_vars_order_36() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$y = 2; \$z = &\$y; \$w = &\$z; \$w = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"y="W" z="W" w="W" | g=0"##, 0);
}

#[test]
fn dyn_vars_order_37() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$a1 = 1; \$b1 = &\$a1; unset(\$a1); \$a1 = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"a1=5 b1=1"##, 0);
}

#[test]
fn dyn_vars_order_38() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$a1 = 1; \$b1 = &\$a1; unset(\$a1); \$a1 = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"a1=5 b1=1 | g=0"##, 0);
}

#[test]
fn dyn_vars_order_39() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$a1 = 1; \$b1 = &\$a1; unset(\$a1); \$a1 = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 a1=5 b1=1 | F,pre,k,a1,b1 | g=0"##, 0);
}

#[test]
fn dyn_vars_order_40() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = 1; \$oth = 2; \$tmp = &\$pre; \$pre2 = &\$oth; \$tmp = 10;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,pre,oth,tmp,pre2 pre=10 oth=2 tmp=10 pre2=2"##, 0);
}

#[test]
fn dyn_vars_order_41() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = 1; \$oth = 2; \$tmp = &\$pre; \$pre2 = &\$oth; \$tmp = 10;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"pre=10 oth=2 tmp=10 pre2=2"##, 0);
}

#[test]
fn dyn_vars_order_42() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = 1; \$oth = 2; \$tmp = &\$pre; \$pre2 = &\$oth; \$tmp = 10;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"pre="W" oth=2 tmp="W" pre2=2 | g=0"##, 0);
}
