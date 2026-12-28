//! S-195, lot 74: the SPL containers keep their state outside the property table (dump, serialize, unserialize), judge their arguments, and serialize() keeps the order of the array __serialize() returns.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn spl_fixed_array_keeps_its_elements_outside_the_properties() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class F extends SplFixedArray { public $p = 1; } $a = new SplFixedArray(3); $a[0] = 1; $a[2] = 'z'; t(fn() => serialize($a)); t(fn() => print_r($a, true)); t(fn() => json_encode($a)); t(fn() => [$a instanceof IteratorAggregate, $a instanceof Iterator, $a instanceof JsonSerializable, method_exists($a, 'current')]); $f = new F(2); $f[1] = 'v'; t(fn() => serialize($f)); $u = unserialize(serialize($f)); t(fn() => [get_class($u), $u->getSize(), $u->toArray(), $u->p]); $r = []; foreach ($a as $k => $v) { foreach ($a as $k2 => $v2) { $r[] = "$k$k2"; } } t(fn() => $r); foreach ([-1, 3, 'x', '1', '01', true, [], new stdClass] as $k) { t(fn() => $a[$k]); t(fn() => isset($a[$k])); t(function () use ($a, $k) { $a[$k] = 5; return 'set'; }); t(function () use ($a, $k) { unset($a[$k]); return 'unset'; }); } t(fn() => new SplFixedArray(-1)); t(fn() => new SplFixedArray('x')); t(fn() => new SplFixedArray([])); t(fn() => (new SplFixedArray('4'))->getSize()); t(fn() => $a->setSize(-1)); t(fn() => [$a->setSize(1), $a->toArray()]); t(fn() => SplFixedArray::fromArray([3 => 'a', 1 => 'b'])->toArray()); t(fn() => SplFixedArray::fromArray([3 => 'a', 1 => 'b'], false)->toArray()); t(fn() => SplFixedArray::fromArray(['a' => 1])); t(fn() => SplFixedArray::fromArray([-1 => 1])); t(fn() => SplFixedArray::fromArray([PHP_INT_MAX => 1])); t(fn() => SplFixedArray::fromArray([])->getSize()); $n = new SplFixedArray(); $n->__unserialize([0 => 'a', 1 => 'b']); t(fn() => [$n->getSize(), $n->toArray()]);"##, r##"'O:13:"SplFixedArray":3:{i:0;i:1;i:1;N;i:2;s:1:"z";}'
'SplFixedArray Object
(
    [0] => 1
    [1] => 
    [2] => z
)
'
'[1,null,"z"]'
[true,false,true,false]
'O:1:"F":3:{i:0;N;i:1;s:1:"v";s:1:"p";i:1;}'
["F",2,[null,"v"],1]
["00","01","02","10","11","12","20","21","22"]
OutOfBoundsException: Index invalid or out of range
false
OutOfBoundsException: Index invalid or out of range
OutOfBoundsException: Index invalid or out of range
OutOfBoundsException: Index invalid or out of range
false
OutOfBoundsException: Index invalid or out of range
OutOfBoundsException: Index invalid or out of range
TypeError: Cannot access offset of type string on SplFixedArray
TypeError: Cannot access offset of type string on SplFixedArray
TypeError: Cannot access offset of type string on SplFixedArray
TypeError: Cannot access offset of type string on SplFixedArray
NULL
false
'set'
'unset'
TypeError: Cannot access offset of type string on SplFixedArray
TypeError: Cannot access offset of type string on SplFixedArray
TypeError: Cannot access offset of type string on SplFixedArray
TypeError: Cannot access offset of type string on SplFixedArray
NULL
false
'set'
'unset'
TypeError: Cannot access offset of type array on SplFixedArray
TypeError: Cannot access offset of type array on SplFixedArray
TypeError: Cannot access offset of type array on SplFixedArray
TypeError: Cannot access offset of type array on SplFixedArray
TypeError: Cannot access offset of type stdClass on SplFixedArray
TypeError: Cannot access offset of type stdClass on SplFixedArray
TypeError: Cannot access offset of type stdClass on SplFixedArray
TypeError: Cannot access offset of type stdClass on SplFixedArray
ValueError: SplFixedArray::__construct(): Argument #1 ($size) must be greater than or equal to 0
TypeError: SplFixedArray::__construct(): Argument #1 ($size) must be of type int, string given
TypeError: SplFixedArray::__construct(): Argument #1 ($size) must be of type int, array given
4
ValueError: SplFixedArray::setSize(): Argument #1 ($size) must be greater than or equal to 0
[true,[1]]
[null,"b",null,"a"]
["a","b"]
InvalidArgumentException: array must contain only positive integer keys
InvalidArgumentException: array must contain only positive integer keys
InvalidArgumentException: integer overflow detected
0
[2,["a","b"]]"##, 0);
}

#[test]
fn spl_doubly_linked_list_serializes_and_judges_its_arguments() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $l = new SplDoublyLinkedList; $l->push(1); $l->push('b'); t(fn() => serialize($l)); t(fn() => $l->serialize()); t(fn() => print_r($l, true)); t(fn() => $l->__serialize()); t(fn() => [(new SplQueue)->getIteratorMode(), (new SplStack)->getIteratorMode(), $l->getIteratorMode()]); $q = new SplQueue; $q->push(1); $s = new SplStack; $s->push(1); $s->push(2); t(fn() => [serialize($q), serialize($s), $s->serialize()]); t(fn() => $q->setIteratorMode(SplDoublyLinkedList::IT_MODE_LIFO)); t(fn() => [$q->setIteratorMode(SplDoublyLinkedList::IT_MODE_DELETE), $q->getIteratorMode()]); t(fn() => $s->setIteratorMode(SplDoublyLinkedList::IT_MODE_FIFO)); t(fn() => [$s->setIteratorMode(3), $s->getIteratorMode()]); $u = unserialize(serialize($s)); t(fn() => [get_class($u), $u->getIteratorMode(), $u->pop(), count($u)]); foreach (['1', 'x', true, [], 5, -1] as $k) { t(fn() => $l[$k]); t(fn() => isset($l[$k])); t(function () use ($l, $k) { $l[$k] = 'v'; return 'set'; }); t(function () use ($l, $k) { $l->add($k, 'a'); return 'add'; }); t(function () use ($l, $k) { unset($l[$k]); return 'unset'; }); } $n = new SplDoublyLinkedList; $n->unserialize('i:2;:i:1;:s:1:"x";'); t(fn() => [$n->getIteratorMode(), count($n), $n->top()]); $n->unserialize('i:0;:i:7;'); t(fn() => [count($n), $n->top()]); t(fn() => (new SplDoublyLinkedList)->unserialize('garbage')); t(fn() => (new SplDoublyLinkedList)->__unserialize([])); t(fn() => (new SplDoublyLinkedList)->__unserialize(['a', 1, 2])); $d = new SplDoublyLinkedList; $d->push(1); $d->push(2); $d->push(3); $r = []; foreach ($d as $v) { $d->setIteratorMode(SplDoublyLinkedList::IT_MODE_LIFO); $r[] = $v; } t(fn() => $r);"##, r##"'O:19:"SplDoublyLinkedList":3:{i:0;i:0;i:1;a:2:{i:0;i:1;i:1;s:1:"b";}i:2;a:0:{}}'
'i:0;:i:1;:s:1:"b";'
'SplDoublyLinkedList Object
(
    [flags:SplDoublyLinkedList:private] => 0
    [dllist:SplDoublyLinkedList:private] => Array
        (
            [0] => 1
            [1] => b
        )

)
'
[0,[1,"b"],[]]
[4,6,0]
["O:8:\"SplQueue\":3:{i:0;i:4;i:1;a:1:{i:0;i:1;}i:2;a:0:{}}","O:8:\"SplStack\":3:{i:0;i:6;i:1;a:2:{i:0;i:1;i:1;i:2;}i:2;a:0:{}}","i:6;:i:1;:i:2;"]
RuntimeException: Iterators' LIFO/FIFO modes for SplStack/SplQueue objects are frozen
[5,5]
RuntimeException: Iterators' LIFO/FIFO modes for SplStack/SplQueue objects are frozen
[7,7]
["SplStack",7,2,1]
'b'
true
'set'
'add'
'unset'
TypeError: SplDoublyLinkedList::offsetGet(): Argument #1 ($index) must be of type int, string given
TypeError: SplDoublyLinkedList::offsetExists(): Argument #1 ($index) must be of type int, string given
TypeError: SplDoublyLinkedList::offsetSet(): Argument #1 ($index) must be of type ?int, string given
TypeError: SplDoublyLinkedList::add(): Argument #1 ($index) must be of type int, string given
TypeError: SplDoublyLinkedList::offsetUnset(): Argument #1 ($index) must be of type int, string given
'v'
true
'set'
'add'
'unset'
TypeError: SplDoublyLinkedList::offsetGet(): Argument #1 ($index) must be of type int, array given
TypeError: SplDoublyLinkedList::offsetExists(): Argument #1 ($index) must be of type int, array given
TypeError: SplDoublyLinkedList::offsetSet(): Argument #1 ($index) must be of type ?int, array given
TypeError: SplDoublyLinkedList::add(): Argument #1 ($index) must be of type int, array given
TypeError: SplDoublyLinkedList::offsetUnset(): Argument #1 ($index) must be of type int, array given
OutOfRangeException: SplDoublyLinkedList::offsetGet(): Argument #1 ($index) is out of range
false
OutOfRangeException: SplDoublyLinkedList::offsetSet(): Argument #1 ($index) is out of range
OutOfRangeException: SplDoublyLinkedList::add(): Argument #1 ($index) is out of range
OutOfRangeException: SplDoublyLinkedList::offsetUnset(): Argument #1 ($index) is out of range
OutOfRangeException: SplDoublyLinkedList::offsetGet(): Argument #1 ($index) is out of range
false
OutOfRangeException: SplDoublyLinkedList::offsetSet(): Argument #1 ($index) is out of range
OutOfRangeException: SplDoublyLinkedList::add(): Argument #1 ($index) is out of range
OutOfRangeException: SplDoublyLinkedList::offsetUnset(): Argument #1 ($index) is out of range
[2,2,"x"]
[1,7]
UnexpectedValueException: Error at offset 0 of 7 bytes
UnexpectedValueException: Incomplete or ill-typed serialization data
UnexpectedValueException: Incomplete or ill-typed serialization data
[1,2,3]"##, 0);
}

#[test]
fn spl_object_storage_serializes_seeks_and_hashes() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class H extends SplObjectStorage { public function getHash($o): string { return get_class($o); } } class B extends SplObjectStorage { #[\ReturnTypeWillChange] public function getHash($o) { return 5; } } $o = new SplObjectStorage; $a = new stdClass; $b = new ArrayObject; $o[$a] = 1; $o[$b] = [2]; t(fn() => serialize($o)); t(fn() => $o->serialize()); t(fn() => print_r($o, true)); $u = unserialize(serialize($o)); t(fn() => [count($u), get_class($u)]); $n = new SplObjectStorage; $n->unserialize('x:i:1;O:8:"stdClass":0:{},i:5;;m:a:0:{}'); t(fn() => [count($n), $n[$n->current()]]); foreach (['garbage', 'x:rubbish', 'x:i:2;i:0;,i:1;;m:a:0:{}', 'x:i:1;O:8:"stdClass":0:{},N;;m:s:1:"a";', 12345] as $blob) { t(fn() => (new SplObjectStorage)->unserialize($blob)); } t(fn() => (new SplObjectStorage)->__unserialize([])); t(fn() => (new SplObjectStorage)->__unserialize([[new stdClass], []])); t(fn() => (new SplObjectStorage)->__unserialize([[1, 2], []])); t(function () use ($o) { $o['x'] = 1; }); t(fn() => isset($o['x'])); t(fn() => $o['x']); t(function () use ($o) { unset($o['x']); }); t(fn() => $o[new stdClass]); t(fn() => [$o->key(), $o->current() === $a, $o->getInfo()]); t(fn() => [$o->seek(1), $o->key(), $o->getInfo()]); t(fn() => $o->seek(5)); t(fn() => $o->seek(-1)); t(fn() => (new SplObjectStorage)->current()); $h = new H; $h[new stdClass] = 1; $h[new stdClass] = 2; $h[new ArrayObject] = 3; t(fn() => [count($h), $h[new stdClass]]); t(function () { $x = new B; $x[new stdClass] = 1; });"##, r##"'O:16:"SplObjectStorage":2:{i:0;a:4:{i:0;O:8:"stdClass":0:{}i:1;i:1;i:2;O:11:"ArrayObject":4:{i:0;i:0;i:1;a:0:{}i:2;a:0:{}i:3;N;}i:3;a:1:{i:0;i:2;}}i:1;a:0:{}}'
'x:i:2;O:8:"stdClass":0:{},i:1;;O:11:"ArrayObject":4:{i:0;i:0;i:1;a:0:{}i:2;a:0:{}i:3;N;},a:1:{i:0;i:2;};m:a:0:{}'
'SplObjectStorage Object
(
    [storage:SplObjectStorage:private] => Array
        (
            [0] => Array
                (
                    [obj] => stdClass Object
                        (
                        )

                    [inf] => 1
                )

            [1] => Array
                (
                    [obj] => ArrayObject Object
                        (
                            [storage:ArrayObject:private] => Array
                                (
                                )

                        )

                    [inf] => Array
                        (
                            [0] => 2
                        )

                )

        )

)
'
[2,"SplObjectStorage"]
[1,5]
UnexpectedValueException: Error at offset 0 of 7 bytes
UnexpectedValueException: Error at offset 2 of 9 bytes
UnexpectedValueException: Error at offset 6 of 24 bytes
UnexpectedValueException: Error at offset 39 of 39 bytes
UnexpectedValueException: Error at offset 0 of 5 bytes
UnexpectedValueException: Incomplete or ill-typed serialization data
UnexpectedValueException: Odd number of elements
UnexpectedValueException: Non-object key
TypeError: SplObjectStorage::offsetSet(): Argument #1 ($object) must be of type object, string given
TypeError: SplObjectStorage::offsetExists(): Argument #1 ($object) must be of type object, string given
TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, string given
TypeError: SplObjectStorage::offsetUnset(): Argument #1 ($object) must be of type object, string given
UnexpectedValueException: Object not found
[0,true,1]
[null,1,[2]]
OutOfBoundsException: Seek position 5 is out of range
OutOfBoundsException: Seek position -1 is out of range
RuntimeException: Called current() on invalid iterator
[2,2]
TypeError: B::getHash(): Return value must be of type string, int returned"##, 0);
}

#[test]
fn spl_heap_and_priority_queue_serialize_lock_and_corrupt() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $h = new SplMaxHeap; $h->insert(3); $h->insert(9); $h->insert(1); t(fn() => serialize($h)); t(fn() => print_r($h, true)); $u = unserialize(serialize($h)); t(fn() => [get_class($u), $u->extract(), count($u)]); foreach ([[], [[], []], [[], ['flags' => 0]], [[], ['flags' => 'x', 'heap_elements' => []]], ['x', ['flags' => 0, 'heap_elements' => []]]] as $d) { t(fn() => (new SplMinHeap)->__unserialize($d)); } $n = new SplMinHeap; $n->__unserialize([[], ['flags' => 0, 'heap_elements' => [5, 1, 7]]]); t(fn() => [$n->top(), count($n)]); class B extends SplMinHeap { function compare($a, $b): int { if ($a === 'boom' || $b === 'boom') { throw new Exception('cmp'); } return parent::compare($a, $b); } } $b = new B; $b->insert(1); $b->insert(2); t(fn() => $b->insert('boom')); t(fn() => [$b->isCorrupted(), count($b)]); t(fn() => serialize($b)); t(fn() => $b->top()); t(fn() => $b->extract()); t(fn() => $b->next()); t(fn() => [$b->valid(), $b->current(), $b->key()]); t(fn() => [$b->recoverFromCorruption(), $b->isCorrupted()]); class W extends SplMinHeap { public $op; function compare($a, $b): int { try { ($this->op)($this); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } return parent::compare($a, $b); } } foreach (['insert' => fn($h) => $h->insert(5), 'extract' => fn($h) => $h->extract(), 'next' => fn($h) => $h->next(), 'top' => fn($h) => print($h->top()), 'count' => fn($h) => print(count($h)), 'unser' => fn($h) => $h->__unserialize([[], ['flags' => 0, 'heap_elements' => []]]), 'ser' => fn($h) => $h->__serialize()] as $nm => $op) { echo "-- $nm\n"; $w = new W; $w->op = fn($h) => null; $w->insert(1); $w->op = $op; $w->insert(2); $w->op = fn($h) => null; echo count($w), "\n"; } $q = new SplPriorityQueue; $q->insert('a', 1); $q->insert('b', [2, 1]); t(fn() => serialize($q)); t(fn() => print_r($q, true)); $q->setExtractFlags(3); $u = unserialize(serialize($q)); t(fn() => [$u->getExtractFlags(), $u->extract(), count($u)]); foreach ([[], [[], ['flags' => 0, 'heap_elements' => []]], [[], ['flags' => 4, 'heap_elements' => []]], [[], ['flags' => 1, 'heap_elements' => [1]]], [[], ['flags' => 1, 'heap_elements' => [['data' => 1]]]]] as $d) { t(fn() => (new SplPriorityQueue)->__unserialize($d)); } class PB extends SplPriorityQueue { function compare($a, $b): int { if ($a === 'boom' || $b === 'boom') { throw new Exception('cmp'); } return parent::compare($a, $b); } } $p = new PB; $p->insert(1, 1); $p->insert(2, 2); t(fn() => $p->insert(3, 'boom')); t(fn() => [$p->isCorrupted(), count($p)]); t(fn() => $p->top()); t(fn() => $p->extract()); t(fn() => $p->insert(1, 1)); t(fn() => serialize($p)); t(fn() => [$p->recoverFromCorruption(), $p->isCorrupted()]);"##, r##"'O:10:"SplMaxHeap":2:{i:0;a:0:{}i:1;a:2:{s:5:"flags";i:0;s:13:"heap_elements";a:3:{i:0;i:9;i:1;i:3;i:2;i:1;}}}'
'SplMaxHeap Object
(
    [flags:SplHeap:private] => 0
    [isCorrupted:SplHeap:private] => 
    [heap:SplHeap:private] => Array
        (
            [0] => 9
            [1] => 3
            [2] => 1
        )

)
'
["SplMaxHeap",9,2]
Exception: Invalid serialization data for SplMinHeap object
Exception: Invalid serialization data for SplMinHeap object
Exception: Invalid serialization data for SplMinHeap object
Exception: Invalid serialization data for SplMinHeap object
Exception: Invalid serialization data for SplMinHeap object
[1,3]
Exception: cmp
[true,3]
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
[true,1,2]
[true,false]
-- insert
RuntimeException: Heap cannot be changed when it is already being modified.
2
-- extract
RuntimeException: Heap cannot be changed when it is already being modified.
2
-- next
RuntimeException: Heap cannot be changed when it is already being modified.
2
-- top
12
-- count
12
-- unser
RuntimeException: Heap cannot be changed when it is already being modified.
2
-- ser
RuntimeException: Cannot serialize heap while it is being modified.
2
'O:16:"SplPriorityQueue":2:{i:0;a:0:{}i:1;a:2:{s:5:"flags";i:1;s:13:"heap_elements";a:2:{i:0;a:2:{s:4:"data";s:1:"b";s:8:"priority";a:2:{i:0;i:2;i:1;i:1;}}i:1;a:2:{s:4:"data";s:1:"a";s:8:"priority";i:1;}}}}'
'SplPriorityQueue Object
(
    [flags:SplPriorityQueue:private] => 1
    [isCorrupted:SplPriorityQueue:private] => 
    [heap:SplPriorityQueue:private] => Array
        (
            [0] => Array
                (
                    [data] => b
                    [priority] => Array
                        (
                            [0] => 2
                            [1] => 1
                        )

                )

            [1] => Array
                (
                    [data] => a
                    [priority] => 1
                )

        )

)
'
[3,{"data":"b","priority":[2,1]},1]
Exception: Invalid serialization data for SplPriorityQueue object
Exception: Invalid serialization data for SplPriorityQueue object
Exception: Invalid serialization data for SplPriorityQueue object
Exception: Invalid serialization data for SplPriorityQueue object
Exception: Invalid serialization data for SplPriorityQueue object
Exception: cmp
[true,3]
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
RuntimeException: Heap is corrupted, heap properties are no longer ensured.
[true,false]"##, 0);
}

#[test]
fn spl_functions_judge_their_class_and_iterator_arguments() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } interface I {} class P implements I {} class C extends P {} spl_autoload_register(function ($c) { echo "autoload $c\n"; }); foreach ([1, 1.5, [], null, true, false] as $v) { t(fn() => class_implements($v)); t(fn() => class_parents($v)); t(fn() => class_uses($v)); } t(fn() => class_implements('C')); t(fn() => class_parents(new C)); t(fn() => class_uses('C')); t(fn() => class_implements('nope1')); t(fn() => class_implements('nope2', false)); t(fn() => class_parents('nope3', false)); t(fn() => class_uses('nope4', false)); t(fn() => class_uses('nope5', true)); t(fn() => iterator_count('test')); t(fn() => iterator_to_array('test', true)); t(fn() => iterator_count(5)); t(fn() => iterator_to_array(null)); t(fn() => iterator_count([1, 2])); t(fn() => iterator_to_array(new ArrayIterator(['a' => 1]))); t(fn() => iterator_apply(new ArrayIterator([1]), 'strlen', 1)); t(fn() => iterator_apply(new ArrayIterator([1]), 'strlen', 'x')); t(fn() => iterator_apply(new ArrayIterator([1, 2]), fn() => true, null));"##, r##"TypeError: class_implements(): Argument #1 ($object_or_class) must be of type object|string, int given
TypeError: class_parents(): Argument #1 ($object_or_class) must be of type object|string, int given
TypeError: class_uses(): Argument #1 ($object_or_class) must be of type object|string, int given
TypeError: class_implements(): Argument #1 ($object_or_class) must be of type object|string, float given
TypeError: class_parents(): Argument #1 ($object_or_class) must be of type object|string, float given
TypeError: class_uses(): Argument #1 ($object_or_class) must be of type object|string, float given
TypeError: class_implements(): Argument #1 ($object_or_class) must be of type object|string, array given
TypeError: class_parents(): Argument #1 ($object_or_class) must be of type object|string, array given
TypeError: class_uses(): Argument #1 ($object_or_class) must be of type object|string, array given
TypeError: class_implements(): Argument #1 ($object_or_class) must be of type object|string, null given
TypeError: class_parents(): Argument #1 ($object_or_class) must be of type object|string, null given
TypeError: class_uses(): Argument #1 ($object_or_class) must be of type object|string, null given
TypeError: class_implements(): Argument #1 ($object_or_class) must be of type object|string, true given
TypeError: class_parents(): Argument #1 ($object_or_class) must be of type object|string, true given
TypeError: class_uses(): Argument #1 ($object_or_class) must be of type object|string, true given
TypeError: class_implements(): Argument #1 ($object_or_class) must be of type object|string, false given
TypeError: class_parents(): Argument #1 ($object_or_class) must be of type object|string, false given
TypeError: class_uses(): Argument #1 ($object_or_class) must be of type object|string, false given
{"I":"I"}
{"P":"P"}
[]
autoload nope1

Warning: class_implements(): Class nope1 does not exist and could not be loaded in Command line code on line 1
false

Warning: class_implements(): Class nope2 does not exist in Command line code on line 1
false

Warning: class_parents(): Class nope3 does not exist in Command line code on line 1
false

Warning: class_uses(): Class nope4 does not exist in Command line code on line 1
false
autoload nope5

Warning: class_uses(): Class nope5 does not exist and could not be loaded in Command line code on line 1
false
TypeError: iterator_count(): Argument #1 ($iterator) must be of type Traversable|array, string given
TypeError: iterator_to_array(): Argument #1 ($iterator) must be of type Traversable|array, string given
TypeError: iterator_count(): Argument #1 ($iterator) must be of type Traversable|array, int given
TypeError: iterator_to_array(): Argument #1 ($iterator) must be of type Traversable|array, null given
2
{"a":1}
TypeError: iterator_apply(): Argument #3 ($args) must be of type ?array, int given
TypeError: iterator_apply(): Argument #3 ($args) must be of type ?array, string given
2"##, 0);
}

#[test]
fn serialize_keeps_the_order_of_the_array_from_serialize_method() {
    check(r##"function t($f) { try { $r = $f(); echo is_array($r) ? json_encode($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class S { public $x = 1; public $y; protected $z = 2; function __serialize(): array { return [0 => 'a', 'k' => 'b', 'y' => 9, 'x' => 3, 'z' => 4]; } function __unserialize(array $d): void { echo json_encode($d), "\n"; } } t(fn() => serialize(new S)); t(fn() => serialize([new S, new S])); unserialize(serialize(new S)); class T { public $a = 1; public $b = 2; function __serialize(): array { return ['b' => $this->b, 'a' => $this->a]; } } t(fn() => serialize(new T));"##, r##"'O:1:"S":5:{i:0;s:1:"a";s:1:"k";s:1:"b";s:1:"y";i:9;s:1:"x";i:3;s:1:"z";i:4;}'
'a:2:{i:0;O:1:"S":5:{i:0;s:1:"a";s:1:"k";s:1:"b";s:1:"y";i:9;s:1:"x";i:3;s:1:"z";i:4;}i:1;O:1:"S":5:{i:0;s:1:"a";s:1:"k";s:1:"b";s:1:"y";i:9;s:1:"x";i:3;s:1:"z";i:4;}}'
{"0":"a","k":"b","y":9,"x":3,"z":4}
'O:1:"T":2:{s:1:"b";i:2;s:1:"a";i:1;}'"##, 0);
}
