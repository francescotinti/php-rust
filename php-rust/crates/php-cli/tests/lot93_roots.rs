//! S-195, lot 93: ArrayIterator::offsetUnset() follows the live table, and the constants of internal classes come in
//! Zend's order. Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn array_iterator_unset_follows_the_live_table() {
    check(
        r#"function t($n, $f) { try { echo "$n: ", json_encode($f()), "\n"; } catch (Throwable $e) { echo "$n: ", get_class($e), ": ", $e->getMessage(), "\n"; } } t('for unset cur', function () { $it = new ArrayIterator(range(0, 3)); $r = []; for ($it->rewind(), $n = 0; $it->valid() && $n < 8; $n++) { $r[] = $it->key() . '=>' . $it->current(); $it->offsetUnset($it->key()); } return [$r, count($it)]; }); t('before/after', function () { $it = new ArrayIterator(['a' => 1, 'b' => 2, 'c' => 3]); $it->rewind(); $it->next(); unset($it['a']); $r = [$it->key()]; unset($it['c']); $r[] = $it->key(); $it->next(); $r[] = $it->valid(); return $r; }); t('foreach ahead', function () { $it = new ArrayIterator([1, 2, 3]); $r = []; foreach ($it as $k => $v) { $r[] = $k; if ($k == 0) unset($it[1]); } return $r; }); t('foreach cur', function () { $it = new ArrayIterator([1, 2, 3, 4, 5]); $r = []; foreach ($it as $k => $v) { $r[] = $k; unset($it[$k]); } return [$r, $it->getArrayCopy()]; }); t('missing key', function () { $it = new ArrayIterator([1, 2]); $it->rewind(); @$it->offsetUnset(9); @$it->offsetUnset('x'); return [$it->key(), $it->current(), count($it)]; }); t('str int key', function () { $it = new ArrayIterator([5 => 'a', 6 => 'b', 7 => 'c']); $it->rewind(); $it->next(); unset($it['5']); $r = [$it->key()]; unset($it["6"]); $r[] = $it->key(); return $r; }); t('null key', function () { $it = new ArrayIterator(['' => 1, 'b' => 2]); $it->rewind(); @$it->offsetUnset(null); return [$it->key(), $it->getArrayCopy()]; }); t('unset before rewind', function () { $it = new ArrayIterator([1, 2, 3]); unset($it[0]); return [$it->key(), $it->current(), iterator_to_array($it)]; }); t('unset then set', function () { $it = new ArrayIterator([1, 2, 3]); $it->rewind(); unset($it[0]); $it[0] = 9; return [$it->key(), $it->getArrayCopy()]; }); t('unset last cur', function () { $it = new ArrayIterator([1, 2]); $it->rewind(); $it->next(); unset($it[1]); return [$it->valid(), $it->key(), $it->current()]; }); t('seek after unset', function () { $it = new ArrayIterator([1, 2, 3, 4]); $it->rewind(); unset($it[1]); $it->seek(2); return [$it->key(), $it->current()]; }); t('object backed', function () { $o = new stdClass; $o->a = 1; $o->b = 2; $o->c = 3; $it = @new ArrayIterator($o); $r = []; foreach ($it as $k => $v) { $r[] = $k; if ($k === 'a') unset($it['b']); } return [$r, $o]; }); t('recursive', function () { $it = new RecursiveArrayIterator([1, [2], 3]); $r = []; for ($it->rewind(), $n = 0; $it->valid() && $n < 9; $n++) { $r[] = $it->key(); $it->offsetUnset($it->key()); } return $r; }); t('bad key', function () { $it = new ArrayIterator([1]); $it->offsetUnset([]); }); t('untouched walk', function () { $it = new ArrayIterator(['x' => 1, 'y' => 2]); $r = []; foreach ($it as $k => $v) { $r[] = "$k$v"; } $it->rewind(); $it->next(); return [$r, $it->key(), count($it)]; });"#,
        r#"for unset cur: [["0=>0","1=>1","2=>2","3=>3"],0]
before/after: ["b","b",false]
foreach ahead: [0,2]
foreach cur: [[0,2,4],{"1":2,"3":4}]
missing key: [0,1,2]
str int key: [6,7]
null key: ["b",{"b":2}]
unset before rewind: [1,2,{"1":2,"2":3}]
unset then set: [1,{"1":2,"2":3,"0":9}]
unset last cur: [false,null,null]
seek after unset: [3,4]
object backed: [["a","c"],{"a":1,"c":3}]
recursive: [0,1,2]
bad key: bad key: TypeError: Cannot unset offset of type array on ArrayIterator
untouched walk: [["x1","y2"],"y",2]
"#,
        0,
    );
}

#[test]
fn inherited_constants_come_in_the_parents_order() {
    check(
        r#"foreach (['RecursiveArrayIterator', 'RecursiveTreeIterator', 'RecursiveDirectoryIterator', 'GlobIterator', 'ReflectionObject', 'ReflectionEnum', 'SplTempFileObject', 'SplQueue', 'RecursiveCachingIterator', 'RecursiveRegexIterator'] as $c) { $r = new ReflectionClass($c); echo $c, ' ', json_encode($r->getConstants()), ' ', implode(',', array_map(fn($x) => $x->class . '::' . $x->name, $r->getReflectionConstants())), "\n"; } class U1 { const A = 1; const B = 2; } class U2 extends U1 { const C = 3; const A = 4; } class U3 extends RecursiveArrayIterator { const MINE = 1; } class U4 extends U3 { const MORE = 2; } foreach (['U2', 'U3', 'U4'] as $c) { $r = new ReflectionClass($c); echo $c, ' ', json_encode($r->getConstants()), ' ', implode(',', array_map(fn($x) => $x->class . '::' . $x->name, $r->getReflectionConstants())), ' ', json_encode($r->getConstants(ReflectionClassConstant::IS_PUBLIC)), "\n"; }"#,
        r#"RecursiveArrayIterator {"STD_PROP_LIST":1,"ARRAY_AS_PROPS":2,"CHILD_ARRAYS_ONLY":4} ArrayIterator::STD_PROP_LIST,ArrayIterator::ARRAY_AS_PROPS,RecursiveArrayIterator::CHILD_ARRAYS_ONLY
RecursiveTreeIterator {"LEAVES_ONLY":0,"SELF_FIRST":1,"CHILD_FIRST":2,"CATCH_GET_CHILD":16,"BYPASS_CURRENT":4,"BYPASS_KEY":8,"PREFIX_LEFT":0,"PREFIX_MID_HAS_NEXT":1,"PREFIX_MID_LAST":2,"PREFIX_END_HAS_NEXT":3,"PREFIX_END_LAST":4,"PREFIX_RIGHT":5} RecursiveIteratorIterator::LEAVES_ONLY,RecursiveIteratorIterator::SELF_FIRST,RecursiveIteratorIterator::CHILD_FIRST,RecursiveIteratorIterator::CATCH_GET_CHILD,RecursiveTreeIterator::BYPASS_CURRENT,RecursiveTreeIterator::BYPASS_KEY,RecursiveTreeIterator::PREFIX_LEFT,RecursiveTreeIterator::PREFIX_MID_HAS_NEXT,RecursiveTreeIterator::PREFIX_MID_LAST,RecursiveTreeIterator::PREFIX_END_HAS_NEXT,RecursiveTreeIterator::PREFIX_END_LAST,RecursiveTreeIterator::PREFIX_RIGHT
RecursiveDirectoryIterator {"CURRENT_MODE_MASK":240,"CURRENT_AS_PATHNAME":32,"CURRENT_AS_FILEINFO":0,"CURRENT_AS_SELF":16,"KEY_MODE_MASK":3840,"KEY_AS_PATHNAME":0,"FOLLOW_SYMLINKS":16384,"KEY_AS_FILENAME":256,"NEW_CURRENT_AND_KEY":256,"OTHER_MODE_MASK":28672,"SKIP_DOTS":4096,"UNIX_PATHS":8192} FilesystemIterator::CURRENT_MODE_MASK,FilesystemIterator::CURRENT_AS_PATHNAME,FilesystemIterator::CURRENT_AS_FILEINFO,FilesystemIterator::CURRENT_AS_SELF,FilesystemIterator::KEY_MODE_MASK,FilesystemIterator::KEY_AS_PATHNAME,FilesystemIterator::FOLLOW_SYMLINKS,FilesystemIterator::KEY_AS_FILENAME,FilesystemIterator::NEW_CURRENT_AND_KEY,FilesystemIterator::OTHER_MODE_MASK,FilesystemIterator::SKIP_DOTS,FilesystemIterator::UNIX_PATHS
GlobIterator {"CURRENT_MODE_MASK":240,"CURRENT_AS_PATHNAME":32,"CURRENT_AS_FILEINFO":0,"CURRENT_AS_SELF":16,"KEY_MODE_MASK":3840,"KEY_AS_PATHNAME":0,"FOLLOW_SYMLINKS":16384,"KEY_AS_FILENAME":256,"NEW_CURRENT_AND_KEY":256,"OTHER_MODE_MASK":28672,"SKIP_DOTS":4096,"UNIX_PATHS":8192} FilesystemIterator::CURRENT_MODE_MASK,FilesystemIterator::CURRENT_AS_PATHNAME,FilesystemIterator::CURRENT_AS_FILEINFO,FilesystemIterator::CURRENT_AS_SELF,FilesystemIterator::KEY_MODE_MASK,FilesystemIterator::KEY_AS_PATHNAME,FilesystemIterator::FOLLOW_SYMLINKS,FilesystemIterator::KEY_AS_FILENAME,FilesystemIterator::NEW_CURRENT_AND_KEY,FilesystemIterator::OTHER_MODE_MASK,FilesystemIterator::SKIP_DOTS,FilesystemIterator::UNIX_PATHS
ReflectionObject {"IS_IMPLICIT_ABSTRACT":16,"IS_EXPLICIT_ABSTRACT":64,"IS_FINAL":32,"IS_READONLY":65536,"SKIP_INITIALIZATION_ON_SERIALIZE":8,"SKIP_DESTRUCTOR":16} ReflectionClass::IS_IMPLICIT_ABSTRACT,ReflectionClass::IS_EXPLICIT_ABSTRACT,ReflectionClass::IS_FINAL,ReflectionClass::IS_READONLY,ReflectionClass::SKIP_INITIALIZATION_ON_SERIALIZE,ReflectionClass::SKIP_DESTRUCTOR
ReflectionEnum {"IS_IMPLICIT_ABSTRACT":16,"IS_EXPLICIT_ABSTRACT":64,"IS_FINAL":32,"IS_READONLY":65536,"SKIP_INITIALIZATION_ON_SERIALIZE":8,"SKIP_DESTRUCTOR":16} ReflectionClass::IS_IMPLICIT_ABSTRACT,ReflectionClass::IS_EXPLICIT_ABSTRACT,ReflectionClass::IS_FINAL,ReflectionClass::IS_READONLY,ReflectionClass::SKIP_INITIALIZATION_ON_SERIALIZE,ReflectionClass::SKIP_DESTRUCTOR
SplTempFileObject {"DROP_NEW_LINE":1,"READ_AHEAD":2,"SKIP_EMPTY":4,"READ_CSV":8} SplFileObject::DROP_NEW_LINE,SplFileObject::READ_AHEAD,SplFileObject::SKIP_EMPTY,SplFileObject::READ_CSV
SplQueue {"IT_MODE_LIFO":2,"IT_MODE_FIFO":0,"IT_MODE_DELETE":1,"IT_MODE_KEEP":0} SplDoublyLinkedList::IT_MODE_LIFO,SplDoublyLinkedList::IT_MODE_FIFO,SplDoublyLinkedList::IT_MODE_DELETE,SplDoublyLinkedList::IT_MODE_KEEP
RecursiveCachingIterator {"CALL_TOSTRING":1,"CATCH_GET_CHILD":16,"TOSTRING_USE_KEY":2,"TOSTRING_USE_CURRENT":4,"TOSTRING_USE_INNER":8,"FULL_CACHE":256} CachingIterator::CALL_TOSTRING,CachingIterator::CATCH_GET_CHILD,CachingIterator::TOSTRING_USE_KEY,CachingIterator::TOSTRING_USE_CURRENT,CachingIterator::TOSTRING_USE_INNER,CachingIterator::FULL_CACHE
RecursiveRegexIterator {"USE_KEY":1,"INVERT_MATCH":2,"MATCH":0,"GET_MATCH":1,"ALL_MATCHES":2,"SPLIT":3,"REPLACE":4} RegexIterator::USE_KEY,RegexIterator::INVERT_MATCH,RegexIterator::MATCH,RegexIterator::GET_MATCH,RegexIterator::ALL_MATCHES,RegexIterator::SPLIT,RegexIterator::REPLACE
U2 {"C":3,"A":4,"B":2} U2::C,U2::A,U1::B {"C":3,"A":4,"B":2}
U3 {"MINE":1,"STD_PROP_LIST":1,"ARRAY_AS_PROPS":2,"CHILD_ARRAYS_ONLY":4} U3::MINE,ArrayIterator::STD_PROP_LIST,ArrayIterator::ARRAY_AS_PROPS,RecursiveArrayIterator::CHILD_ARRAYS_ONLY {"MINE":1,"STD_PROP_LIST":1,"ARRAY_AS_PROPS":2,"CHILD_ARRAYS_ONLY":4}
U4 {"MORE":2,"MINE":1,"STD_PROP_LIST":1,"ARRAY_AS_PROPS":2,"CHILD_ARRAYS_ONLY":4} U4::MORE,U3::MINE,ArrayIterator::STD_PROP_LIST,ArrayIterator::ARRAY_AS_PROPS,RecursiveArrayIterator::CHILD_ARRAYS_ONLY {"MORE":2,"MINE":1,"STD_PROP_LIST":1,"ARRAY_AS_PROPS":2,"CHILD_ARRAYS_ONLY":4}
"#,
        0,
    );
}

#[test]
fn internal_class_constants_are_declared_in_zends_order() {
    check(
        r#"foreach (['FilesystemIterator', 'SplPriorityQueue', 'ReflectionClass', 'ReflectionFunction', 'ReflectionMethod', 'ReflectionProperty'] as $c) { $r = new ReflectionClass($c); echo $c, ' ', json_encode($r->getConstants()), ' ', implode(',', array_map(fn($x) => $x->class . '::' . $x->name, $r->getReflectionConstants())), "\n"; } echo ReflectionFunction::IS_DEPRECATED, ' ', FilesystemIterator::KEY_AS_FILENAME, ' ', SplPriorityQueue::EXTR_BOTH, ' ', ReflectionProperty::IS_VIRTUAL, ' ', ReflectionMethod::IS_ABSTRACT;"#,
        r#"FilesystemIterator {"CURRENT_MODE_MASK":240,"CURRENT_AS_PATHNAME":32,"CURRENT_AS_FILEINFO":0,"CURRENT_AS_SELF":16,"KEY_MODE_MASK":3840,"KEY_AS_PATHNAME":0,"FOLLOW_SYMLINKS":16384,"KEY_AS_FILENAME":256,"NEW_CURRENT_AND_KEY":256,"OTHER_MODE_MASK":28672,"SKIP_DOTS":4096,"UNIX_PATHS":8192} FilesystemIterator::CURRENT_MODE_MASK,FilesystemIterator::CURRENT_AS_PATHNAME,FilesystemIterator::CURRENT_AS_FILEINFO,FilesystemIterator::CURRENT_AS_SELF,FilesystemIterator::KEY_MODE_MASK,FilesystemIterator::KEY_AS_PATHNAME,FilesystemIterator::FOLLOW_SYMLINKS,FilesystemIterator::KEY_AS_FILENAME,FilesystemIterator::NEW_CURRENT_AND_KEY,FilesystemIterator::OTHER_MODE_MASK,FilesystemIterator::SKIP_DOTS,FilesystemIterator::UNIX_PATHS
SplPriorityQueue {"EXTR_BOTH":3,"EXTR_PRIORITY":2,"EXTR_DATA":1} SplPriorityQueue::EXTR_BOTH,SplPriorityQueue::EXTR_PRIORITY,SplPriorityQueue::EXTR_DATA
ReflectionClass {"IS_IMPLICIT_ABSTRACT":16,"IS_EXPLICIT_ABSTRACT":64,"IS_FINAL":32,"IS_READONLY":65536,"SKIP_INITIALIZATION_ON_SERIALIZE":8,"SKIP_DESTRUCTOR":16} ReflectionClass::IS_IMPLICIT_ABSTRACT,ReflectionClass::IS_EXPLICIT_ABSTRACT,ReflectionClass::IS_FINAL,ReflectionClass::IS_READONLY,ReflectionClass::SKIP_INITIALIZATION_ON_SERIALIZE,ReflectionClass::SKIP_DESTRUCTOR
ReflectionFunction {"IS_DEPRECATED":2048} ReflectionFunction::IS_DEPRECATED
ReflectionMethod {"IS_STATIC":16,"IS_PUBLIC":1,"IS_PROTECTED":2,"IS_PRIVATE":4,"IS_ABSTRACT":64,"IS_FINAL":32} ReflectionMethod::IS_STATIC,ReflectionMethod::IS_PUBLIC,ReflectionMethod::IS_PROTECTED,ReflectionMethod::IS_PRIVATE,ReflectionMethod::IS_ABSTRACT,ReflectionMethod::IS_FINAL
ReflectionProperty {"IS_STATIC":16,"IS_READONLY":128,"IS_PUBLIC":1,"IS_PROTECTED":2,"IS_PRIVATE":4,"IS_ABSTRACT":64,"IS_PROTECTED_SET":2048,"IS_PRIVATE_SET":4096,"IS_VIRTUAL":512,"IS_FINAL":32} ReflectionProperty::IS_STATIC,ReflectionProperty::IS_READONLY,ReflectionProperty::IS_PUBLIC,ReflectionProperty::IS_PROTECTED,ReflectionProperty::IS_PRIVATE,ReflectionProperty::IS_ABSTRACT,ReflectionProperty::IS_PROTECTED_SET,ReflectionProperty::IS_PRIVATE_SET,ReflectionProperty::IS_VIRTUAL,ReflectionProperty::IS_FINAL
2048 256 3 512 64"#,
        0,
    );
}
