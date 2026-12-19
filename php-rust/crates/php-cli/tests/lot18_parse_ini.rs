//! S-195, lot 18: parse_ini_string() / parse_ini_file(): the three scanner modes, sections, offsets
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18pin_a() {
    check(r##"$ini = "a = 1\nb = on\nc = \"q\"\nn = null\nf = 1.5\n[s1]\nx = yes\ny = none\n[s2]\nk[] = 1\nk[] = 2\nm[a] = b\nm[3] = c\n[12]\nz = E_ALL & ~E_NOTICE\n"; foreach ([INI_SCANNER_NORMAL, INI_SCANNER_RAW, INI_SCANNER_TYPED] as $m) { var_dump(parse_ini_string($ini, true, $m)); } var_dump(parse_ini_string($ini));"##, r##"array(8) {
  ["a"]=>
  string(1) "1"
  ["b"]=>
  string(1) "1"
  ["c"]=>
  string(1) "q"
  ["n"]=>
  string(0) ""
  ["f"]=>
  string(3) "1.5"
  ["s1"]=>
  array(2) {
    ["x"]=>
    string(1) "1"
    ["y"]=>
    string(0) ""
  }
  ["s2"]=>
  array(2) {
    ["k"]=>
    array(2) {
      [0]=>
      string(1) "1"
      [1]=>
      string(1) "2"
    }
    ["m"]=>
    array(2) {
      ["a"]=>
      string(1) "b"
      [3]=>
      string(1) "c"
    }
  }
  [12]=>
  array(1) {
    ["z"]=>
    string(5) "30711"
  }
}
array(8) {
  ["a"]=>
  string(1) "1"
  ["b"]=>
  string(2) "on"
  ["c"]=>
  string(1) "q"
  ["n"]=>
  string(4) "null"
  ["f"]=>
  string(3) "1.5"
  ["s1"]=>
  array(2) {
    ["x"]=>
    string(3) "yes"
    ["y"]=>
    string(4) "none"
  }
  ["s2"]=>
  array(2) {
    ["k"]=>
    array(2) {
      [0]=>
      string(1) "1"
      [1]=>
      string(1) "2"
    }
    ["m"]=>
    array(2) {
      ["a"]=>
      string(1) "b"
      [3]=>
      string(1) "c"
    }
  }
  [12]=>
  array(1) {
    ["z"]=>
    string(17) "E_ALL & ~E_NOTICE"
  }
}
array(8) {
  ["a"]=>
  int(1)
  ["b"]=>
  bool(true)
  ["c"]=>
  string(1) "q"
  ["n"]=>
  NULL
  ["f"]=>
  float(1.5)
  ["s1"]=>
  array(2) {
    ["x"]=>
    bool(true)
    ["y"]=>
    bool(false)
  }
  ["s2"]=>
  array(2) {
    ["k"]=>
    array(2) {
      [0]=>
      int(1)
      [1]=>
      int(2)
    }
    ["m"]=>
    array(2) {
      ["a"]=>
      string(1) "b"
      [3]=>
      string(1) "c"
    }
  }
  [12]=>
  array(1) {
    ["z"]=>
    int(30711)
  }
}
array(10) {
  ["a"]=>
  string(1) "1"
  ["b"]=>
  string(1) "1"
  ["c"]=>
  string(1) "q"
  ["n"]=>
  string(0) ""
  ["f"]=>
  string(3) "1.5"
  ["x"]=>
  string(1) "1"
  ["y"]=>
  string(0) ""
  ["k"]=>
  array(2) {
    [0]=>
    string(1) "1"
    [1]=>
    string(1) "2"
  }
  ["m"]=>
  array(2) {
    ["a"]=>
    string(1) "b"
    [3]=>
    string(1) "c"
  }
  ["z"]=>
  string(5) "30711"
}"##, 0);
}

#[test]
fn lot18pin_b() {
    check(r##"$ini = "1=\"foo\"\n2=\"bar\" ; comment\n3= baz \n4= \"foo;bar\"\n5= \"foo\" ; bar ; baz\n6= foo\"bar ; \"ok\n7 = 'x' 'y'\n8 = a b ; c\n9 = x;y\n; whole\nbare\nk =\n"; var_dump(parse_ini_string($ini, false, INI_SCANNER_RAW), parse_ini_string($ini));"##, r##"array(10) {
  [1]=>
  string(3) "foo"
  [2]=>
  string(3) "bar"
  [3]=>
  string(3) "baz"
  [4]=>
  string(7) "foo;bar"
  [5]=>
  string(3) "foo"
  [6]=>
  string(7) "foo"bar"
  [7]=>
  string(7) "'x' 'y'"
  [8]=>
  string(3) "a b"
  [9]=>
  string(1) "x"
  ["k"]=>
  string(0) ""
}
array(10) {
  [1]=>
  string(3) "foo"
  [2]=>
  string(3) "bar"
  [3]=>
  string(3) "baz"
  [4]=>
  string(7) "foo;bar"
  [5]=>
  string(3) "foo"
  [6]=>
  string(11) "foobar ; ok"
  [7]=>
  string(3) "x y"
  [8]=>
  string(3) "a b"
  [9]=>
  string(1) "x"
  ["k"]=>
  string(0) ""
}"##, 0);
}

#[test]
fn lot18pin_c() {
    check(r##"$ini = "a = PHP_VERSION\nb = 1|2\nc = !0\nd = (1|4)^5\ne = ~5\nf = Undefined_Const\ng = \"dq \\\" e \\\\ x\"y'z'\nh = \"multi\nline\"\ni = /p/a.txt\nj = 010\nk = -5\nl = 12abc\nm = \${L18_NOPE:-dflt}\n"; var_dump(parse_ini_string($ini), parse_ini_string($ini, false, INI_SCANNER_TYPED));"##, r##"array(13) {
  ["a"]=>
  string(5) "8.5.7"
  ["b"]=>
  string(1) "3"
  ["c"]=>
  string(1) "1"
  ["d"]=>
  string(1) "0"
  ["e"]=>
  string(2) "-6"
  ["f"]=>
  string(15) "Undefined_Const"
  ["g"]=>
  string(12) "dq " e \ xyz"
  ["h"]=>
  string(10) "multi
line"
  ["i"]=>
  string(8) "/p/a.txt"
  ["j"]=>
  string(3) "010"
  ["k"]=>
  string(2) "-5"
  ["l"]=>
  string(5) "12abc"
  ["m"]=>
  string(4) "dflt"
}
array(13) {
  ["a"]=>
  string(5) "8.5.7"
  ["b"]=>
  int(3)
  ["c"]=>
  int(1)
  ["d"]=>
  int(0)
  ["e"]=>
  int(-6)
  ["f"]=>
  string(15) "Undefined_Const"
  ["g"]=>
  string(12) "dq " e \ xyz"
  ["h"]=>
  string(10) "multi
line"
  ["i"]=>
  string(8) "/p/a.txt"
  ["j"]=>
  int(10)
  ["k"]=>
  int(-5)
  ["l"]=>
  string(5) "12abc"
  ["m"]=>
  string(4) "dflt"
}"##, 0);
}

#[test]
fn lot18pin_d() {
    check(r##"set_error_handler(function ($n, $m) { echo "W: ", str_replace("\n", "|", $m), "\n"; return true; }); foreach (["a = yes sir", "a = b=c", "a[b][c] = 1", "a = (\n", "a = \"open\n", "= v", "[open\na=1", "a & b = 1", "a = \${X\n", "a = b &\n"] as $ini) { var_dump(parse_ini_string($ini)); } var_dump(parse_ini_string("a=1", false, 9), parse_ini_string(""));"##, r##"W: syntax error, unexpected TC_CONSTANT in Unknown on line 1|
bool(false)
W: syntax error, unexpected '=' in Unknown on line 1|
bool(false)
W: syntax error, unexpected TC_SECTION, expecting '=' in Unknown on line 1|
bool(false)
W: syntax error, unexpected END_OF_LINE in Unknown on line 2|
bool(false)
W: syntax error, unexpected end of file, expecting TC_DOLLAR_CURLY or TC_QUOTED_STRING or '"' in Unknown on line 2|
bool(false)
W: syntax error, unexpected '=' in Unknown on line 1|
bool(false)
W: syntax error, unexpected end of file, expecting ']' in Unknown on line 1|
bool(false)
W: syntax error, unexpected '&' in Unknown on line 1|
bool(false)
W: syntax error, unexpected end of file, expecting TC_FALLBACK or '}' in Unknown on line 1|
bool(false)
W: syntax error, unexpected END_OF_LINE in Unknown on line 2|
bool(false)
W: Invalid scanner mode
bool(false)
array(0) {
}"##, 0);
}

#[test]
fn lot18pin_e() {
    check(r##"$f = sys_get_temp_dir() . "/phpr_l18_" . getmypid() . ".tmp"; register_shutdown_function(function () use ($f) { @unlink($f); }); file_put_contents($f, "[sec]\na = 1\nb[] = x\n"); var_dump(parse_ini_file($f, true, INI_SCANNER_TYPED), parse_ini_file($f)); try { parse_ini_file(""); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } var_dump(@parse_ini_file($f . ".none"), @parse_ini_file($f, false, 7));"##, r##"array(1) {
  ["sec"]=>
  array(2) {
    ["a"]=>
    int(1)
    ["b"]=>
    array(1) {
      [0]=>
      string(1) "x"
    }
  }
}
array(2) {
  ["a"]=>
  string(1) "1"
  ["b"]=>
  array(1) {
    [0]=>
    string(1) "x"
  }
}
parse_ini_file(): Argument #1 ($filename) must not be empty
bool(false)
bool(false)"##, 0);
}
