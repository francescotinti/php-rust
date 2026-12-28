//! S-195, lot 72: SPL methods that were missing (ArrayObject/ArrayIterator sort family, flags, exchangeArray, iterator class; SplFileInfo stat getters and class setters).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn array_iterator_sort_family_and_flags() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $mk = fn() => new ArrayIterator(['b' => 3, 'a' => 1, 'c' => 2]); $o = $mk(); t(fn() => [$o->asort(), $o->getArrayCopy()]); $o = $mk(); t(fn() => [$o->ksort(), $o->getArrayCopy()]); $o = $mk(); t(fn() => [$o->uasort(fn($x, $y) => $y <=> $x), $o->getArrayCopy()]); $o = $mk(); t(fn() => [$o->uksort(fn($x, $y) => strcmp($y, $x)), $o->getArrayCopy()]); $o = new ArrayIterator(['img12.png', 'img10.png', 'IMG2.png', 'img1.png']); t(fn() => [$o->natsort(), $o->getArrayCopy()]); t(fn() => [$o->natcasesort(), $o->getArrayCopy()]); t(fn() => $o->uasort()); t(fn() => $o->asort(1, 2)); t(fn() => $o->natsort(1)); t(fn() => $o->ksort('x')); t(fn() => [$o->getFlags(), $o->setFlags(2), $o->getFlags()]); t(fn() => (new ArrayIterator([], 3))->getFlags()); $it = new ArrayIterator([3, 1, 2]); $it->rewind(); $it->next(); $it->asort(); t(fn() => [$it->key(), $it->current(), iterator_to_array($it)]);"##, r##"[true,{"a":1,"c":2,"b":3}]
[true,{"a":1,"b":3,"c":2}]
[true,{"b":3,"c":2,"a":1}]
[true,{"c":2,"b":3,"a":1}]
[true,{"2":"IMG2.png","3":"img1.png","1":"img10.png","0":"img12.png"}]
[true,{"3":"img1.png","2":"IMG2.png","1":"img10.png","0":"img12.png"}]
ArgumentCountError: ArrayIterator::uasort() expects exactly 1 argument, 0 given
ArgumentCountError: ArrayIterator::asort() expects at most 1 argument, 2 given
ArgumentCountError: ArrayIterator::natsort() expects exactly 0 arguments, 1 given
TypeError: ArrayIterator::ksort(): Argument #1 ($flags) must be of type int, string given
[0,null,2]
3
[2,2,{"1":1,"2":2,"0":3}]"##, 0);
}

#[test]
fn array_object_sort_family_flags_and_exchange_array() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $mk = fn() => new ArrayObject(['b' => 3, 'a' => 1, 'c' => 2]); $o = $mk(); t(fn() => [$o->asort(), $o->getArrayCopy()]); $o = $mk(); t(fn() => [$o->ksort(), $o->getArrayCopy()]); $o = $mk(); t(fn() => [$o->uasort(fn($x, $y) => $y <=> $x), $o->getArrayCopy()]); $o = $mk(); t(fn() => [$o->uksort(fn($x, $y) => strcmp($y, $x)), $o->getArrayCopy()]); t(fn() => $o->uksort(1, 2)); t(fn() => $o->setFlags('x')); t(fn() => (new ArrayObject([], 1))->getFlags()); $f = 1e100; t(fn() => new ArrayObject([1], $f)); t(fn() => (new ArrayObject([1], '1e2'))->getFlags()); $a = new ArrayObject(['x' => 1]); t(fn() => [$a->exchangeArray(['y' => 2, 'z' => 3]), $a->getArrayCopy(), count($a)]); t(fn() => $a->exchangeArray(5)); t(fn() => $a->exchangeArray()); t(function () { $a = new ArrayObject([3, 1, 2]); call_user_func_array([$a, 'uasort'], ['callback' => fn($x, $y) => $x <=> $y]); return $a->getArrayCopy(); });"##, r##"[true,{"a":1,"c":2,"b":3}]
[true,{"a":1,"b":3,"c":2}]
[true,{"b":3,"c":2,"a":1}]
[true,{"c":2,"b":3,"a":1}]
ArgumentCountError: ArrayObject::uksort() expects exactly 1 argument, 2 given
TypeError: ArrayObject::setFlags(): Argument #1 ($flags) must be of type int, string given
1
TypeError: ArrayObject::__construct(): Argument #2 ($flags) must be of type int, float given
100
[{"x":1},{"y":2,"z":3},2]
TypeError: ArrayObject::exchangeArray(): Argument #1 ($array) must be of type array, int given
ArgumentCountError: ArrayObject::exchangeArray() expects exactly 1 argument, 0 given
{"1":1,"2":2,"0":3}"##, 0);
}

#[test]
fn array_object_honours_its_iterator_class() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class MyIt extends ArrayIterator { public $tag = 'mine'; } class Ctor extends ArrayIterator { public $c = 0; function __construct() { $this->c++; echo "ctor called\n"; } } $a = new ArrayObject([1, 2, 3]); t(fn() => $a->getIteratorClass()); t(fn() => $a->setIteratorClass('MyIt')); t(fn() => [$a->getIteratorClass(), get_class($a->getIterator()), iterator_to_array($a->getIterator()), $a->getIterator()->tag]); t(fn() => $a->setIteratorClass('stdClass')); t(fn() => $a->setIteratorClass('Nope')); t(fn() => $a->setIteratorClass()); t(fn() => (new ArrayObject([1], 0, 'MyIt'))->getIteratorClass()); t(fn() => get_class((new ArrayObject([1], 0, 'myit'))->getIterator())); $a->setIteratorClass('Ctor'); t(fn() => [get_class($a->getIterator()), $a->getIterator()->c, iterator_to_array($a->getIterator())]); foreach ($a as $k => $v) { echo "$k=$v "; } echo "\n";"##, r##"'ArrayIterator'
NULL
["MyIt","MyIt",[1,2,3],"mine"]
TypeError: ArrayObject::setIteratorClass(): Argument #1 ($iteratorClass) must be a class name derived from ArrayIterator, stdClass given
TypeError: ArrayObject::setIteratorClass(): Argument #1 ($iteratorClass) must be a class name derived from ArrayIterator, Nope given
ArgumentCountError: ArrayObject::setIteratorClass() expects exactly 1 argument, 0 given
'MyIt'
'MyIt'
["Ctor",0,[1,2,3]]
0=1 1=2 2=3"##, 0);
}

#[test]
fn spl_file_info_stat_getters() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $f = tempnam(sys_get_temp_dir(), 'l72'); register_shutdown_function(fn() => @unlink($f)); $i = new SplFileInfo($f); $s = stat($f); t(fn() => [$i->getInode() === $s['ino'], $i->getGroup() === $s['gid'], $i->getOwner() === $s['uid'], $i->getATime() === $s['atime'], $i->getCTime() === $s['ctime'], $i->getType(), $i->isExecutable()]); $d = new SplFileInfo(sys_get_temp_dir()); t(fn() => [$d->getType(), $d->isExecutable()]); $m = new SplFileInfo('/nonexistent-l72/x'); foreach (['getInode', 'getGroup', 'getOwner', 'getATime', 'getCTime', 'getType', 'getLinkTarget'] as $fn) { t(fn() => $m->$fn()); } t(fn() => $m->isExecutable()); t(fn() => str_replace($f, 'F', (function () use ($i) { try { return $i->getLinkTarget(); } catch (Throwable $e) { return get_class($e) . ': ' . $e->getMessage(); } })()));"##, r##"[true,true,true,true,true,"file",false]
["dir",true]
RuntimeException: SplFileInfo::getInode(): stat failed for /nonexistent-l72/x
RuntimeException: SplFileInfo::getGroup(): stat failed for /nonexistent-l72/x
RuntimeException: SplFileInfo::getOwner(): stat failed for /nonexistent-l72/x
RuntimeException: SplFileInfo::getATime(): stat failed for /nonexistent-l72/x
RuntimeException: SplFileInfo::getCTime(): stat failed for /nonexistent-l72/x
RuntimeException: SplFileInfo::getType(): Lstat failed for /nonexistent-l72/x
RuntimeException: Unable to read link /nonexistent-l72/x, error: No such file or directory
false
'RuntimeException: Unable to read link F, error: Invalid argument'"##, 0);
}

#[test]
fn spl_file_info_class_setters() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class MyInfo extends SplFileInfo {} class MyFile extends SplFileObject {} $f = tempnam(sys_get_temp_dir(), 'l72'); register_shutdown_function(fn() => @unlink($f)); $i = new SplFileInfo($f); t(fn() => [get_class($i->getFileInfo()), (string) $i->getFileInfo() === $f, get_class($i->getPathInfo()), (string) $i->getPathInfo() === dirname($f), get_class($i->getFileInfo('MyInfo')), get_class($i->getPathInfo('MyInfo'))]); t(fn() => $i->setInfoClass('MyInfo')); t(fn() => [get_class($i->getFileInfo()), get_class($i->getPathInfo())]); t(fn() => $i->setInfoClass('stdClass')); t(fn() => $i->getFileInfo('stdClass')); t(fn() => $i->setInfoClass()); t(fn() => get_class($i->getFileInfo())); t(fn() => get_class($i->openFile())); t(fn() => $i->setFileClass('MyFile')); t(fn() => get_class($i->openFile('r'))); t(fn() => $i->setFileClass('stdClass')); t(fn() => $i->setFileClass()); t(fn() => get_class($i->openFile())); t(fn() => (new SplFileInfo(''))->getPathInfo()); t(fn() => (string) (new SplFileInfo('x.txt'))->getPathInfo());"##, r##"["SplFileInfo",true,"SplFileInfo",true,"MyInfo","MyInfo"]
NULL
["MyInfo","MyInfo"]
TypeError: SplFileInfo::setInfoClass(): Argument #1 ($class) must be a class name derived from SplFileInfo, stdClass given
TypeError: SplFileInfo::getFileInfo(): Argument #1 ($class) must be a class name derived from MyInfo or null, stdClass given
NULL
'SplFileInfo'
'SplFileObject'
NULL
'MyFile'
TypeError: SplFileInfo::setFileClass(): Argument #1 ($class) must be a class name derived from SplFileObject, stdClass given
NULL
'SplFileObject'
NULL
'.'"##, 0);
}
