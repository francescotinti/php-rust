//! S-195, lot 73: SplFileObject as a line iterator with CSV, GlobIterator, fgetcsv over an open enclosure, EOF of php://temp.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn spl_file_object_is_a_line_iterator() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $f = tempnam(sys_get_temp_dir(), 'l73'); register_shutdown_function(fn() => @unlink($f)); $w = function ($s) use ($f) { file_put_contents($f, $s); return new SplFileObject($f); }; t(fn() => [SplFileObject::DROP_NEW_LINE, SplFileObject::READ_AHEAD, SplFileObject::SKIP_EMPTY, SplFileObject::READ_CSV, (new SplFileObject($f)) instanceof SeekableIterator, (new SplFileObject($f)) instanceof RecursiveIterator]); $o = $w("a\nb\nc\n"); $r = []; foreach ($o as $k => $l) { $r[] = [$k, $l]; } t(fn() => $r); foreach ([1, 2, 3, 4, 6, 7] as $fl) { $o = $w("a\n\nb\r\n\nc\n"); $o->setFlags($fl); $r = []; foreach ($o as $k => $l) { $r[] = [$k, $l]; } t(fn() => [$fl, $o->getFlags(), $r]); } $o = $w("l0\nl1\nl2\nl3\n"); t(fn() => [$o->key(), $o->current(), $o->key(), $o->next(), $o->key(), $o->current(), $o->valid(), $o->eof()]); t(fn() => [$o->seek(2), $o->key(), $o->current()]); t(fn() => [$o->seek(100), $o->key(), $o->current(), $o->valid()]); t(fn() => $o->seek(-1)); t(fn() => $o->seek()); t(fn() => [$o->rewind(), $o->fgets(), $o->key(), $o->fgets(), $o->key(), $o->current(), $o->key()]); t(fn() => [$o->rewind(), $o->fgetc(), $o->key(), $o->fgetc(), $o->fgetc(), $o->key(), $o->current()]); t(fn() => [$o->rewind(), $o->getCurrentLine(), (string) $o, $o->key()]); t(fn() => [$o->getMaxLineLen(), $o->setMaxLineLen(3), $o->getMaxLineLen()]); t(fn() => $o->setMaxLineLen(-1)); t(fn() => [$o->hasChildren(), $o->getChildren()]); t(fn() => $o->setFlags('x')); class MyF extends SplFileObject { function getCurrentLine(): string { return 'X' . parent::fgets(); } } file_put_contents($f, "a\nb\n"); $m = new MyF($f); $r = []; foreach ($m as $k => $l) { $r[] = [$k, $l]; } t(fn() => $r);"##, r##"[1,2,4,8,true,true]
[[0,"a\n"],[1,"b\n"],[2,"c\n"],[3,""]]
[1,1,[[0,"a"],[1,""],[2,"b"],[3,""],[4,"c"],[5,""]]]
[2,2,[[0,"a\n"],[1,"\n"],[2,"b\r\n"],[3,"\n"],[4,"c\n"],[5,""]]]
[3,3,[[0,"a"],[1,""],[2,"b"],[3,""],[4,"c"],[5,""]]]
[4,4,[[0,"a\n"],[1,"\n"],[2,"b\r\n"],[3,"\n"],[4,"c\n"],[5,false]]]
[6,6,[[0,"a\n"],[1,"\n"],[2,"b\r\n"],[3,"\n"],[4,"c\n"]]]
[7,7,[[0,"a"],[1,"b"],[2,"c"]]]
[0,"l0\n",0,null,1,"l1\n",true,false]
[null,2,"l2\n"]
[null,4,false,false]
ValueError: SplFileObject::seek(): Argument #1 ($line) must be greater than or equal to 0
ArgumentCountError: SplFileObject::seek() expects exactly 1 argument, 0 given
[null,"l0\n",1,"l1\n",2,"l1\n",2]
[null,"l",0,"0","\n",1,"l1\n"]
[null,"l0\n","l0\n",1]
[0,null,3]
ValueError: SplFileObject::setMaxLineLen(): Argument #1 ($maxLength) must be greater than or equal to 0
[false,null]
TypeError: SplFileObject::setFlags(): Argument #1 ($flags) must be of type int, string given
[[2,"Xa\n"],[5,"Xb\n"],[8,"X"]]"##, 0);
}

#[test]
fn spl_file_object_reads_past_the_end_like_zend() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $f = tempnam(sys_get_temp_dir(), 'l73'); register_shutdown_function(fn() => @unlink($f)); $w = function ($s) use ($f) { file_put_contents($f, $s); return new SplFileObject($f); }; $o = $w("l0\n"); t(function () use ($o, $f) { $o->seek(100); try { return $o->fgets(); } catch (RuntimeException $e) { return str_replace($f, 'F', $e->getMessage()); } }); t(fn() => $o->fread(0)); t(fn() => $o->ftruncate(-1)); t(function () use ($o) { $o->__construct('x'); }); t(fn() => new SplFileObject(sys_get_temp_dir())); set_error_handler(function ($n, $s) { echo "handler called\n"; return true; }); t(function () { try { new SplFileObject('/nonexistent-l73/x'); } catch (RuntimeException $e) { return $e->getMessage(); } }); t(fn() => [(new SplTempFileObject(-1))->getPathname(), (new SplTempFileObject(1024))->getPathname(), (new SplTempFileObject())->getPathname()]);"##, r##"'Cannot read from file F'
ValueError: SplFileObject::fread(): Argument #1 ($length) must be greater than 0
ValueError: SplFileObject::ftruncate(): Argument #1 ($size) must be greater than or equal to 0
Error: Cannot call constructor twice
LogicException: Cannot use SplFileObject with directories
'SplFileObject::__construct(/nonexistent-l73/x): Failed to open stream: No such file or directory'
["php:\/\/memory","php:\/\/temp\/maxmemory:1024","php:\/\/temp"]"##, 0);
}

#[test]
fn spl_file_object_csv() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $f = tempnam(sys_get_temp_dir(), 'l73'); register_shutdown_function(fn() => @unlink($f)); $w = function ($s) use ($f) { file_put_contents($f, $s); return new SplFileObject($f); }; set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); $o = $w("a,b,\"c d\"\n1,\"x\ny\",3\n\n4;5\n"); t(fn() => $o->getCsvControl()); t(fn() => [$o->fgetcsv(), $o->key(), $o->fgetcsv(), $o->key(), $o->fgetcsv(), $o->fgetcsv(';', '"', '\\'), $o->fgetcsv(), $o->eof()]); foreach ([8, 8 | 1, 8 | 2 | 4, 8 | 1 | 2 | 4, 8 | 4] as $fl) { $o = $w("a,b\n1,2\n\n3,4\n"); $o->setFlags($fl); $o->setCsvControl(',', '"', ''); $r = []; foreach ($o as $k => $l) { $r[] = [$k, $l]; } t(fn() => [$fl, $r]); } $o = $w("a|b\n"); t(fn() => [$o->setCsvControl('|'), $o->getCsvControl(), $o->fgetcsv()]); t(fn() => $o->setCsvControl('ab')); t(fn() => $o->setCsvControl(',', 'ab')); t(fn() => $o->setCsvControl(',', '"', 'ab')); t(fn() => $o->fgetcsv('ab')); $t = new SplTempFileObject(); t(fn() => [$t->fputcsv(['a', 'b c', 'd"e', 'f,g']), $t->fputcsv(['x', 'y'], ';', "'", '\\', "\r\n"), $t->rewind(), $t->fread(100)]); t(fn() => $t->fputcsv(['a'], 'ab')); t(fn() => $t->fputcsv());"##, r##"[",","\"","\\"]
[8192] SplFileObject::fgetcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()
[8192] SplFileObject::fgetcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()
[8192] SplFileObject::fgetcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()
[8192] SplFileObject::fgetcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()
[["a","b","c d"],0,["1","x\ny","3"],1,[null],["4","5"],[null],true]
[8,[[0,["a","b"]],[1,["1","2"]],[2,[null]],[3,["3","4"]],[4,[null]]]]
[9,[[0,["a","b"]],[1,["1","2"]],[2,[null]],[3,["3","4"]],[4,[null]]]]
[14,[[0,["a","b"]],[1,["1","2"]],[2,[null]],[3,["3","4"]]]]
[15,[[0,["a","b"]],[1,["1","2"]],[3,["3","4"]]]]
[12,[[0,["a","b"]],[1,["1","2"]],[2,[null]],[3,["3","4"]],[4,false]]]
[8192] SplFileObject::setCsvControl(): the $escape parameter must be provided as its default value will change
[8192] SplFileObject::fgetcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()
[null,["|","\"","\\"],["a","b"]]
ValueError: SplFileObject::setCsvControl(): Argument #1 ($separator) must be a single character
ValueError: SplFileObject::setCsvControl(): Argument #2 ($enclosure) must be a single character
ValueError: SplFileObject::setCsvControl(): Argument #3 ($escape) must be empty or a single character
ValueError: SplFileObject::fgetcsv(): Argument #1 ($separator) must be a single character
[8192] SplFileObject::fputcsv(): the $escape parameter must be provided, as its default value will change, either explicitly or via SplFileObject::setCsvControl()
[21,5,null,"a,\"b c\",\"d\"\"e\",\"f,g\"\nx;y\r\n"]
ValueError: SplFileObject::fputcsv(): Argument #2 ($separator) must be a single character
ArgumentCountError: SplFileObject::fputcsv() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn glob_iterator_exists() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $d = sys_get_temp_dir() . '/l73d-' . getmypid(); mkdir($d); foreach (['b.txt', 'a.txt', 'c.log'] as $n) { touch("$d/$n"); } register_shutdown_function(function () use ($d) { array_map('unlink', glob("$d/*")); rmdir($d); }); $g = new GlobIterator("$d/*.txt"); t(fn() => [count($g), $g->count(), get_parent_class($g), $g instanceof Countable]); $r = []; foreach ($g as $k => $v) { $r[] = [str_replace($d, 'D', $k), get_class($v), $v->getFilename()]; } t(fn() => $r); $g = new GlobIterator("$d/*.txt", FilesystemIterator::KEY_AS_FILENAME | FilesystemIterator::CURRENT_AS_PATHNAME); $r = []; foreach ($g as $k => $v) { $r[] = [$k, str_replace($d, 'D', $v)]; } t(fn() => $r); $g = new GlobIterator("$d/*.nope"); t(fn() => [count($g), iterator_to_array($g)]); t(fn() => new GlobIterator());"##, r##"[2,2,"FilesystemIterator",true]
[["D\/a.txt","SplFileInfo","a.txt"],["D\/b.txt","SplFileInfo","b.txt"]]
[["a.txt","D\/a.txt"],["b.txt","D\/b.txt"]]
[0,[]]
ArgumentCountError: GlobIterator::__construct() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn fgetcsv_reads_on_while_an_enclosure_is_open() {
    check(r##"$h = fopen('php://memory', 'w+'); fwrite($h, "a,b\n1,\"x\ny\",3\n\"p\"\"q\nr\",s\nz\n\"open\nnever closed\n"); rewind($h); while (($r = fgetcsv($h, null, ',', '"', '\\')) !== false) { echo json_encode($r), "\n"; } var_dump(feof($h));"##, r##"["a","b"]
["1","x\ny","3"]
["p\"q\nr","s"]
["z"]
["open\nnever closed\n"]
bool(true)"##, 0);
}

#[test]
fn php_temp_is_at_eof_after_its_last_line() {
    check(r##"foreach (['php://temp', 'php://memory', 'php://temp/maxmemory:64'] as $u) { foreach (["x\n", "x\ny\n", "x\ny", "x"] as $s) { foreach (['fgets', 'fgetc'] as $fn) { $h = fopen($u, 'w+'); fwrite($h, $s); rewind($h); $r = []; for ($i = 0; $i < 4; $i++) { $l = $fn($h); $r[] = json_encode($l) . ':' . (feof($h) ? 'E' : '-'); } echo $u, ' ', json_encode($s), ' ', $fn, ' ', implode(' ', $r), "\n"; } } } $t = new SplTempFileObject(); $t->fwrite("x\ny\n"); $t->rewind(); echo json_encode(iterator_to_array($t)), "\n";"##, r##"php://temp "x\n" fgets "x\n":E false:E false:E false:E
php://temp "x\n" fgetc "x":- "\n":- false:E false:E
php://temp "x\ny\n" fgets "x\n":- "y\n":E false:E false:E
php://temp "x\ny\n" fgetc "x":- "\n":- "y":- "\n":-
php://temp "x\ny" fgets "x\n":- "y":E false:E false:E
php://temp "x\ny" fgetc "x":- "\n":- "y":- false:E
php://temp "x" fgets "x":E false:E false:E false:E
php://temp "x" fgetc "x":- false:E false:E false:E
php://memory "x\n" fgets "x\n":- false:E false:E false:E
php://memory "x\n" fgetc "x":- "\n":- false:E false:E
php://memory "x\ny\n" fgets "x\n":- "y\n":- false:E false:E
php://memory "x\ny\n" fgetc "x":- "\n":- "y":- "\n":-
php://memory "x\ny" fgets "x\n":- "y":E false:E false:E
php://memory "x\ny" fgetc "x":- "\n":- "y":- false:E
php://memory "x" fgets "x":E false:E false:E false:E
php://memory "x" fgetc "x":- false:E false:E false:E
php://temp/maxmemory:64 "x\n" fgets "x\n":E false:E false:E false:E
php://temp/maxmemory:64 "x\n" fgetc "x":- "\n":- false:E false:E
php://temp/maxmemory:64 "x\ny\n" fgets "x\n":- "y\n":E false:E false:E
php://temp/maxmemory:64 "x\ny\n" fgetc "x":- "\n":- "y":- "\n":-
php://temp/maxmemory:64 "x\ny" fgets "x\n":- "y":E false:E false:E
php://temp/maxmemory:64 "x\ny" fgetc "x":- "\n":- "y":- false:E
php://temp/maxmemory:64 "x" fgets "x":E false:E false:E false:E
php://temp/maxmemory:64 "x" fgetc "x":- false:E false:E false:E
["x\n","y\n"]"##, 0);
}
