//! S-195, cure 125: a variable an included unit binds by reference reaches the scope the unit shares
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn unit_rebind_0() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$b = &\$GLOBALS[\"g\"]; \$b = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"b=5 pre=0 | F,pre,k,b | g=5"##, 0);
}

#[test]
fn unit_rebind_1() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"x="W" r="W" | g=0"##, 0);
}

#[test]
fn unit_rebind_2() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$b = &\$GLOBALS[\"g\"]; \$b = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"b=5 g=5 pre=0"##, 0);
}

#[test]
fn unit_rebind_3() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"x=2 r=2"##, 0);
}

#[test]
fn unit_rebind_4() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"x=2 r=2 pre=0 | F,pre,k,x,r | g=0"##, 0);
}

#[test]
fn unit_rebind_5() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"x=2 r=2 g=0 pre=0"##, 0);
}

#[test]
fn unit_rebind_6() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,x,r x=2 r=2"##, 0);
}

#[test]
fn unit_rebind_7() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$b = &\$GLOBALS[\"g\"]; \$b = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,b b=5"##, 0);
}

#[test]
fn unit_rebind_8() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$b = &\$GLOBALS[\"g\"]; \$b = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"b=5"##, 0);
}

#[test]
fn unit_rebind_9() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$arr = [1, 2]; \$e = &\$arr[1]; \$e = 9;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,arr,e arr=[1,9] e=9"##, 0);
}

#[test]
fn unit_rebind_10() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$arr = [1, 2]; \$e = &\$arr[1]; \$e = 9;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 arr=[1,9] e=9 pre=0"##, 0);
}

#[test]
fn unit_rebind_11() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$arr = [1, 2]; \$e = &\$arr[1]; \$e = 9;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"arr=[1,9] e=9"##, 0);
}

#[test]
fn unit_rebind_12() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$b = &\$GLOBALS[\"g\"]; \$b = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"b="W" | g="W""##, 0);
}

#[test]
fn unit_rebind_13() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$n = &\$fresh; \$n = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 n=3 fresh=3 pre=0"##, 0);
}

#[test]
fn unit_rebind_14() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$arr = [1, 2]; \$e = &\$arr[1]; \$e = 9;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"arr=[1,"W"] e="W" | g=0"##, 0);
}

#[test]
fn unit_rebind_15() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$arr = [1, 2]; \$e = &\$arr[1]; \$e = 9;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"arr=[1,9] e=9 pre=0 | F,pre,k,arr,e | g=0"##, 0);
}

#[test]
fn unit_rebind_16() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$n = &\$fresh; \$n = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"n=3 fresh=3"##, 0);
}

#[test]
fn unit_rebind_17() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = new stdClass; \$o->p = 1; \$q = &\$o->p; \$q = 4;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 q=4 pre=0"##, 0);
}

#[test]
fn unit_rebind_18() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$n = &\$fresh; \$n = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,n,fresh n=3 fresh=3"##, 0);
}

#[test]
fn unit_rebind_19() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$n = &\$fresh; \$n = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"n="W" fresh="W" | g=0"##, 0);
}

#[test]
fn unit_rebind_20() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$n = &\$fresh; \$n = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"n=3 fresh=3 pre=0 | F,pre,k,n,fresh | g=0"##, 0);
}

#[test]
fn unit_rebind_21() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "class_exists(\"K\") || eval(\"class K { static \\\$s = 1; }\"); \$t = &K::\$s; \$t = 8;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,t t=8"##, 0);
}

#[test]
fn unit_rebind_22() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "class_exists(\"K\") || eval(\"class K { static \\\$s = 1; }\"); \$t = &K::\$s; \$t = 8;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"t=8"##, 0);
}

#[test]
fn unit_rebind_23() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "class_exists(\"K\") || eval(\"class K { static \\\$s = 1; }\"); \$t = &K::\$s; \$t = 8;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"t=8 pre=0 | F,pre,k,t | g=0"##, 0);
}

#[test]
fn unit_rebind_24() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"rf\")) { function &rf() { static \$v = 1; return \$v; } } \$f = &rf(); \$f = 6;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"f=6 pre=0 | F,pre,k,f | g=0"##, 0);
}

#[test]
fn unit_rebind_25() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "class_exists(\"K\") || eval(\"class K { static \\\$s = 1; }\"); \$t = &K::\$s; \$t = 8;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"t="W" | g=0"##, 0);
}

#[test]
fn unit_rebind_26() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"rf\")) { function &rf() { static \$v = 1; return \$v; } } \$f = &rf(); \$f = 6;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 f=6 pre=0"##, 0);
}

#[test]
fn unit_rebind_27() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "class_exists(\"K\") || eval(\"class K { static \\\$s = 1; }\"); \$t = &K::\$s; \$t = 8;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 t=8 pre=0"##, 0);
}

#[test]
fn unit_rebind_28() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$list = [1, 2]; foreach (\$list as &\$it) { \$it *= 2; }" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,list,it list=[2,4] it=4"##, 0);
}

#[test]
fn unit_rebind_29() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$list = [1, 2]; foreach (\$list as &\$it) { \$it *= 2; }" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 list=[2,4] it=4 pre=0"##, 0);
}

#[test]
fn unit_rebind_30() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"rf\")) { function &rf() { static \$v = 1; return \$v; } } \$f = &rf(); \$f = 6;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"f="W" | g=0"##, 0);
}

#[test]
fn unit_rebind_31() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"rf\")) { function &rf() { static \$v = 1; return \$v; } } \$f = &rf(); \$f = 6;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,f f=6"##, 0);
}

#[test]
fn unit_rebind_32() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$list = [1, 2]; foreach (\$list as &\$it) { \$it *= 2; }" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"list=[2,"W"] it="W" | g=0"##, 0);
}

#[test]
fn unit_rebind_33() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$list = [1, 2]; foreach (\$list as &\$it) { \$it *= 2; }" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"list=[2,4] it=4 pre=0 | F,pre,k,list,it | g=0"##, 0);
}

#[test]
fn unit_rebind_34() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$list = [1, 2]; foreach (\$list as &\$it) { \$it *= 2; }" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"list=[2,4] it=4"##, 0);
}

#[test]
fn unit_rebind_35() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"rf\")) { function &rf() { static \$v = 1; return \$v; } } \$f = &rf(); \$f = 6;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"f=6"##, 0);
}

#[test]
fn unit_rebind_36() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "global \$gg; \$gg = 7;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"gg=7 pre=0 | F,pre,k,gg | g=0"##, 0);
}

#[test]
fn unit_rebind_37() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "global \$gg; \$gg = 7;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,gg gg=7"##, 0);
}

#[test]
fn unit_rebind_38() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = &\$x2; \$x2 = 11;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=11 x2=11"##, 0);
}

#[test]
fn unit_rebind_39() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "global \$gg; \$gg = 7;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"gg=7 | g=0"##, 0);
}

#[test]
fn unit_rebind_40() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "global \$gg; \$gg = 7;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"gg=7"##, 0);
}

#[test]
fn unit_rebind_41() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "global \$gg; \$gg = 7;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 gg=7 pre=0"##, 0);
}

#[test]
fn unit_rebind_42() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = &\$x2; \$x2 = 11;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=11 x2=11 | F,pre,k,x2 | g=0"##, 0);
}

#[test]
fn unit_rebind_43() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; unset(\$x); \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"r=2 g=0 pre=0"##, 0);
}

#[test]
fn unit_rebind_44() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$src = [1, 2]; [&\$la, \$lb] = \$src; \$la = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0 src=[5,2] la=5 lb=2"##, 0);
}

#[test]
fn unit_rebind_45() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$y = 2; \$z = &\$y; \$w = &\$z; \$w = 3;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0 y=3 z=3 w=3"##, 0);
}

#[test]
fn unit_rebind_46() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; unset(\$x); \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,r r=2"##, 0);
}

#[test]
fn unit_rebind_47() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; unset(\$x); \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"r=2 pre=0 | F,pre,k,r | g=0"##, 0);
}

#[test]
fn unit_rebind_48() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; unset(\$x); \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"r=2"##, 0);
}

#[test]
fn unit_rebind_49() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$x = 1; \$r = &\$x; unset(\$x); \$r = 2;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"r="W" | g=0"##, 0);
}

#[test]
fn unit_rebind_50() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"setr\")) { function setr(&\$p) { \$p = 12; } } setr(\$made);" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0 made=12"##, 0);
}

#[test]
fn unit_rebind_51() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "try { throw new Exception(\"m\"); } catch (Exception \$ex) {} \$cv = &\$ex;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0 ex={} cv={}"##, 0);
}

#[test]
fn unit_rebind_52() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "try { throw new Exception(\"m\"); } catch (Exception \$ex) {} \$cv = &\$ex;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 ex={} cv={} | F,pre,k,ex,cv | g=0"##, 0);
}

#[test]
fn unit_rebind_53() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "try { throw new Exception(\"m\"); } catch (Exception \$ex) {} \$cv = &\$ex;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"ex={} cv={}"##, 0);
}

#[test]
fn unit_rebind_54() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "try { throw new Exception(\"m\"); } catch (Exception \$ex) {} \$cv = &\$ex;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,ex,cv ex={} cv={}"##, 0);
}

#[test]
fn unit_rebind_55() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "try { throw new Exception(\"m\"); } catch (Exception \$ex) {} \$cv = &\$ex;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"ex={} cv={} | g=0"##, 0);
}

#[test]
fn unit_rebind_56() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"setr\")) { function setr(&\$p) { \$p = 12; } } setr(\$made);" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 made=12 | F,pre,k,made | g=0"##, 0);
}

#[test]
fn unit_rebind_57() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$a1 = 1; \$b1 = &\$a1; unset(\$a1); \$a1 = 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0 a1=5 b1=1"##, 0);
}

#[test]
fn unit_rebind_58() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"setr\")) { function setr(&\$p) { \$p = 12; } } setr(\$made);" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"made=12 | g=0"##, 0);
}

#[test]
fn unit_rebind_59() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"setr\")) { function setr(&\$p) { \$p = 12; } } setr(\$made);" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"made=12"##, 0);
}

#[test]
fn unit_rebind_60() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "if (!function_exists(\"setr\")) { function setr(&\$p) { \$p = 12; } } setr(\$made);" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,made made=12"##, 0);
}

#[test]
fn unit_rebind_61() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$keep = [1]; \$kr = &\$keep[0]; return 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,keep,kr keep=[1] kr=1"##, 0);
}

#[test]
fn unit_rebind_62() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$keep = [1]; \$kr = &\$keep[0]; return 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 keep=[1] kr=1 | F,pre,k,keep,kr | g=0"##, 0);
}

#[test]
fn unit_rebind_63() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = 1; \$oth = 2; \$tmp = &\$pre; \$pre2 = &\$oth; \$tmp = 10;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=10 oth=2 tmp=10 pre2=2"##, 0);
}

#[test]
fn unit_rebind_64() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$keep = [1]; \$kr = &\$keep[0]; return 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0 keep=[1] kr=1"##, 0);
}

#[test]
fn unit_rebind_65() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$pre = 1; \$oth = 2; \$tmp = &\$pre; \$pre2 = &\$oth; \$tmp = 10;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=10 oth=2 tmp=10 pre2=2 | F,pre,k,oth,tmp,pre2 | g=0"##, 0);
}

#[test]
fn unit_rebind_66() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$keep = [1]; \$kr = &\$keep[0]; return 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"keep=[1] kr=1"##, 0);
}

#[test]
fn unit_rebind_67() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$ob = new stdClass; \$ob2 = &\$ob; \$ob2 = null;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0"##, 0);
}

#[test]
fn unit_rebind_68() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$ob = new stdClass; \$ob2 = &\$ob; \$ob2 = null;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 | F,pre,k,ob,ob2 | g=0"##, 0);
}

#[test]
fn unit_rebind_69() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$ob = new stdClass; \$ob2 = &\$ob; \$ob2 = null;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"ob=null ob2=null | g=0"##, 0);
}

#[test]
fn unit_rebind_70() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$keep = [1]; \$kr = &\$keep[0]; return 5;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"keep=[1] kr=1 | g=0"##, 0);
}

#[test]
fn unit_rebind_71() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "static \$sv = 4; \$sv++;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } }"##, r##"g=0 pre=0 sv=5"##, 0);
}

#[test]
fn unit_rebind_72() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$ob = new stdClass; \$ob2 = &\$ob; \$ob2 = null;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,ob,ob2 ob=null ob2=null"##, 0);
}

#[test]
fn unit_rebind_73() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$ob = new stdClass; \$ob2 = &\$ob; \$ob2 = null;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"ob=null ob2=null"##, 0);
}

#[test]
fn unit_rebind_74() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "static \$sv = 4; \$sv++;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { $pre = 0; include $F; foreach (["x","r","b","g","arr","e","n","fresh","q","t","f","list","it","gg","pre","x2","src","la","lb","y","z","w","ex","cv","made","a1","b1","oth","tmp","pre2","keep","kr","ob","ob2","sv"] as $k) { if (isset($$k)) { echo $k, "=", json_encode($$k), " "; } } echo "| ", implode(",", array_keys(get_defined_vars())); } run($F); echo " | g=", $g;"##, r##"pre=0 sv=5 | F,pre,k,sv | g=0"##, 0);
}

#[test]
fn unit_rebind_75() {
    check(r##"function run() { $x = 1; eval('$r = &$x; $r = 2;'); echo $x, isset($r) ? " set $r" : " unset"; $r = 9; echo " ", $x; } run();"##, r##"2 set 2 9"##, 0);
}

#[test]
fn unit_rebind_76() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "static \$sv = 4; \$sv++;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; foreach (["r","b","e","n","q","t","f","it","pre","la","z","w"] as $k) { if (isset($$k)) { $$k = "W"; } } foreach (get_defined_vars() as $k => $v) { if ($k !== "F" && $k !== "k") echo $k, "=", json_encode($v), " "; } } run($F); echo "| g=", json_encode($g);"##, r##"sv=5 | g=0"##, 0);
}

#[test]
fn unit_rebind_77() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "static \$sv = 4; \$sv++;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F) { include $F; include $F; echo implode(",", array_keys(get_defined_vars())), " "; foreach (get_defined_vars() as $k => $v) { if ($k !== "F") echo $k, "=", json_encode($v), " "; } } run($F);"##, r##"F,sv sv=5"##, 0);
}

#[test]
fn unit_rebind_78() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php $x = 1; $r = &$x; echo json_encode(get_defined_vars()["r"] ?? "none"), " ";'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { include $F; echo isset($r) ? "set" : "unset"; } run($F);"##, r##"1 set"##, 0);
}

#[test]
fn unit_rebind_79() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php $x = 1; $r = &$x; throw new Exception("e");'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { try { include $F; } catch (Exception $e) { echo isset($r) ? "set" : "unset", isset($x) ? " x" : " nox"; } } run($F);"##, r##"set x"##, 0);
}

#[test]
fn unit_rebind_80() {
    check(r##"$x = 1; eval('$r = &$x; $r = 2;'); echo $x, isset($r) ? " set $r" : " unset"; $r = 9; echo " ", $x;"##, r##"2 set 2 9"##, 0);
}

#[test]
fn unit_rebind_81() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "static \$sv = 4; \$sv++;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); $g = 0; function run($F, $F2) { include $F2; foreach (get_defined_vars() as $k => $v) { if ($k[0] !== "F") echo $k, "=", json_encode($v), " "; } } file_put_contents($F2 = $F . ".2.php", '<?php include ' . var_export($F, true) . ';'); run($F, $F2); unlink($F2);"##, r##"sv=5"##, 0);
}

#[test]
fn unit_rebind_82() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php function g() { $GLOBALS["q"] = &$GLOBALS["w"]; } g(); $w = 7;'); register_shutdown_function(function () use ($F) { @unlink($F); }); $q = 2; $w = 1; include $F; var_dump($q, $w);"##, r##"int(7)
int(7)"##, 0);
}

#[test]
fn unit_rebind_83() {
    check(r##"$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php function g() { unset($GLOBALS["q"]); $GLOBALS["w"] = 9; unset($GLOBALS["v"]); $GLOBALS["v"] = 4; } g();'); register_shutdown_function(function () use ($F) { @unlink($F); }); $q = 2; $w = 1; $v = 1; include $F; var_dump(isset($q), $w, $v);"##, r##"bool(false)
int(9)
int(4)"##, 0);
}
