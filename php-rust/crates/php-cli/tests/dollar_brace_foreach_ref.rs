//! S-195 p.70 — `"${var}"` / `"${var[k]}"` / `"${expr}"` in strings (with their compile-time deprecations); a
//! by-reference `foreach` walks the live array; `match` without an arm throws UnhandledMatchError. Expected
//! output = PHP 8.5.7 on the same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn dollar_brace_forms_in_strings() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
$i = 5; $a = ['k' => 'v', 3 => 'w']; $n = 'i'; $o = new stdClass; $o->p = 'q';
echo "A ${i} B\n";
echo "A ${a['k']} ${a[3]} B\n";
echo "A ${$n} B\n";
echo "A ${n}th B\n";
echo <<<EOT
H ${i} ${a['k']}
EOT;
echo "\n";
echo "x{$a['k']}y{$o->p}z$o->p[0] $a[k] $a[3]\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 3

Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 4

Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 4

Deprecated: Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead in Command line code on line 5

Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 6

Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 8

Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 8
A 5 B
A v w B
A 5 B
A ith B
H 5 v
xvyqzq[0] v w"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_by_reference_foreach_walks_the_live_array() {
    let script = r##"function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { $a[] = 4; } $v++; } return $a; });
t(2, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { unset($a[1]); } $v++; } return $a; });
t(3, function(){ $a=[1,2,3]; $n=0; foreach ($a as $k => &$v) { if ($n++ < 5) { $a[] = $n; } } return $a; });
t(5, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 1) { unset($a[2]); $a[5] = 9; } $v++; } return $a; });
t(6, function(){ $a=['x'=>1,'y'=>2]; foreach ($a as $k => &$v) { if ($k == 'x') { $a['z'] = 3; unset($a['y']); } $v *= 10; } return $a; });
t(7, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 2) { unset($a[2]); } } return $a; });
t(8, function(){ $a=[1,2]; foreach ($a as $k => &$v) { if ($k == 1) { array_push($a, 5, 6); } $v++; } return $a; });
t(9, function(){ $a=[3,1,2]; foreach ($a as &$v) { if ($v == 3) { sort($a); } $v += 10; } return $a; });
t(12, function(){ $o = new stdClass; $o->l = [1,2]; foreach ($o->l as $k => &$v) { if ($k == 0) { $o->l[] = 3; } $v++; } return $o; });
t(13, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { $a[1] = 20; } $v++; } return $a; });
t(14, function(){ $a=[]; foreach ($a as &$v) {} $a[] = 1; return $a; });
t(15, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { foreach ($a as $k2 => &$w) { if ($k == 0 && $k2 == 0) { $a[] = 9; } $w++; } } return $a; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [2,3,4,5]
#2 {"0":2,"2":4}
#3 [1,2,3,1,2,3,4,5]
#5 {"0":2,"1":3,"5":10}
#6 {"x":10,"z":30}
#7 [1,2]
#8 [2,3,6,7]
#9 [1,12,23]
#12 {"l":[2,3,4]}
#13 [2,21,4]
#14 [1]
#15 [5,6,7,13]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn an_unhandled_match_throws_its_own_class() {
    let script = r##"function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),':',$e instanceof Error ? 'E' : 'x'; } echo "\n"; }
t(1, function(){ return match(5) { 1 => 'a' }; });
t(2, function(){ try { return match('x') { 1 => 'a' }; } catch (UnhandledMatchError $e) { return 'caught ' . $e->getMessage(); } });
t(3, function(){ return match(true) { false => 1 }; });
t(4, function(){ return match([1]) { 2 => 1 }; });
t(5, function(){ return match(new stdClass) { 2 => 1 }; });
t(6, function(){ return match(1.5) { 2 => 1 }; });
t(7, function(){ return match(null) { 2 => 1 }; });
t(8, function(){ return match(str_repeat('x', 30)) { 2 => 1 }; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 UnhandledMatchError:Unhandled match case 5:E
#2 "caught Unhandled match case 'x'"
#3 UnhandledMatchError:Unhandled match case true:E
#4 UnhandledMatchError:Unhandled match case of type array:E
#5 UnhandledMatchError:Unhandled match case of type stdClass:E
#6 UnhandledMatchError:Unhandled match case 1.5:E
#7 UnhandledMatchError:Unhandled match case NULL:E
#8 UnhandledMatchError:Unhandled match case 'xxxxxxxxxxxxxxx...':E"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
