//! S-195, lot 99: the ini directive disable_functions, the traces of suspended generators and fibers in reflection, the
//! deprecation of relative callables where PHP raises it, ArrayObject::ARRAY_AS_PROPS, ArrayObject over an object or over
//! itself, the live iterator of ArrayObject. Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(ini: &[&str], script: &str, expected: &str, code: i32) {
    let mut cmd = Command::new(env!("CARGO_BIN_EXE_phpr"));
    cmd.env_clear().args(["-d", "display_errors=1", "-d", "error_reporting=-1", "-d", "log_errors=0"]);
    for i in ini {
        cmd.arg("-d").arg(i);
    }
    let out = cmd.arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn r5_chain() {
    check(
        &[],
        r###"$a=new ArrayObject(["b"=>2,"a"=>1]);$b=new ArrayObject($a);$b->ksort();var_dump($a->getArrayCopy(),$b->getArrayCopy());$b["c"]=3;var_dump(count($a));echo serialize($b),"\n";var_dump($b);"###,
        r###"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
array(2) {
  ["a"]=>
  int(1)
  ["b"]=>
  int(2)
}
array(2) {
  ["a"]=>
  int(1)
  ["b"]=>
  int(2)
}
int(3)
O:11:"ArrayObject":4:{i:0;i:0;i:1;O:11:"ArrayObject":4:{i:0;i:0;i:1;a:3:{s:1:"a";i:1;s:1:"b";i:2;s:1:"c";i:3;}i:2;a:0:{}i:3;N;}i:2;a:0:{}i:3;N;}
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(ArrayObject)#1 (1) {
    ["storage":"ArrayObject":private]=>
    array(3) {
      ["a"]=>
      int(1)
      ["b"]=>
      int(2)
      ["c"]=>
      int(3)
    }
  }
}"###,
        0,
    );
}

#[test]
fn r5_obj_sort() {
    check(
        &[],
        r###"class C{public $b=2;public $a=3;public $c=1;}
$c=new C;$o=new ArrayObject($c);$o->asort();var_dump($c,$o->getArrayCopy());$o->ksort();var_dump(array_keys(get_object_vars($c)));$o->uasort(fn($x,$y)=>$y<=>$x);var_dump($c);$o->uksort(fn($x,$y)=>strcmp($y,$x));var_dump(array_keys((array)$c));"###,
        r###"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 2
object(C)#1 (3) {
  ["c"]=>
  int(1)
  ["b"]=>
  int(2)
  ["a"]=>
  int(3)
}
array(3) {
  ["c"]=>
  int(1)
  ["b"]=>
  int(2)
  ["a"]=>
  int(3)
}
array(3) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "c"
}
object(C)#1 (3) {
  ["a"]=>
  int(3)
  ["b"]=>
  int(2)
  ["c"]=>
  int(1)
}
array(3) {
  [0]=>
  string(1) "c"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "a"
}"###,
        0,
    );
}

#[test]
fn r5_self_backed() {
    check(
        &[],
        r###"class S extends ArrayObject{public $p=1;function __construct(){parent::__construct($this);}}
$s=new S;$s["k"]=2;var_dump(count($s),$s->getArrayCopy());var_dump($s);echo serialize($s),"\n";$s->ksort();var_dump(array_keys($s->getArrayCopy()));"###,
        r###"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
int(2)
array(2) {
  ["p"]=>
  int(1)
  ["k"]=>
  int(2)
}
object(S)#1 (2) {
  ["p"]=>
  int(1)
  ["k"]=>
  int(2)
}
O:1:"S":4:{i:0;i:16777216;i:1;N;i:2;a:2:{s:1:"p";i:1;s:1:"k";i:2;}i:3;N;}
array(2) {
  [0]=>
  string(1) "k"
  [1]=>
  string(1) "p"
}"###,
        0,
    );
}

#[test]
fn r5_zt_arrayobject_construct_basic7() {
    check(
        &[],
        r###"$y = 2;
$x = 1;
$a = array($y, $x);
$o = (object)$a;
$ao = new ArrayObject($o);
$ao->asort();
var_dump($a, $o, $ao);"###,
        r###"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 5
array(2) {
  [0]=>
  int(2)
  [1]=>
  int(1)
}
object(stdClass)#1 (2) {
  ["1"]=>
  int(1)
  ["0"]=>
  int(2)
}
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(stdClass)#1 (2) {
    ["1"]=>
    int(1)
    ["0"]=>
    int(2)
  }
}"###,
        0,
    );
}

#[test]
fn r5_zt_arrayobject_asort_basic2() {
    check(
        &[],
        r###"/* Sort the entries by values.
 * Source code: ext/spl/spl_array.c
 * Alias to functions:
 */

echo "*** Testing ArrayObject::asort() : basic functionality ***\n";
Class C {
    public $prop1 = 'x';
    public $prop2 = 'z';
    private $prop3 = 'a';
    public $prop4 = 'x';
}

$c = new C;
$ao1 = new ArrayObject($c);
var_dump($ao1->asort());
var_dump($ao1, $c);"###,
        r###"*** Testing ArrayObject::asort() : basic functionality ***

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 15
bool(true)
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(C)#1 (4) {
    ["prop3":"C":private]=>
    string(1) "a"
    ["prop1"]=>
    string(1) "x"
    ["prop4"]=>
    string(1) "x"
    ["prop2"]=>
    string(1) "z"
  }
}
object(C)#1 (4) {
  ["prop3":"C":private]=>
  string(1) "a"
  ["prop1"]=>
  string(1) "x"
  ["prop4"]=>
  string(1) "x"
  ["prop2"]=>
  string(1) "z"
}"###,
        0,
    );
}

#[test]
fn r5_zt_arrayobject_ksort_basic2() {
    check(
        &[],
        r###"/* Sort the entries by key.
 * Source code: ext/spl/spl_array.c
 * Alias to functions:
 */

echo "*** Testing ArrayObject::ksort() : basic functionality ***\n";
Class C {
    public $x = 'prop1';
    public $z = 'prop2';
    public $a = 'prop3';
    private $b = 'prop4';
}

$c = new C;
$ao1 = new ArrayObject($c);
var_dump($ao1->ksort());
var_dump($ao1, $c);"###,
        r###"*** Testing ArrayObject::ksort() : basic functionality ***

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 15
bool(true)
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(C)#1 (4) {
    ["b":"C":private]=>
    string(5) "prop4"
    ["a"]=>
    string(5) "prop3"
    ["x"]=>
    string(5) "prop1"
    ["z"]=>
    string(5) "prop2"
  }
}
object(C)#1 (4) {
  ["b":"C":private]=>
  string(5) "prop4"
  ["a"]=>
  string(5) "prop3"
  ["x"]=>
  string(5) "prop1"
  ["z"]=>
  string(5) "prop2"
}"###,
        0,
    );
}

#[test]
fn r5_zt_arrayobject_sort_different_backing_storage() {
    check(
        &[],
        r###"$obj = (object)['a' => 2, 'b' => 1];
$ao = new ArrayObject($obj);
$ao->uasort(function($a, $b) { return $a <=> $b; });
var_dump($ao);

$ao2 = new ArrayObject($ao);
$ao2->uasort(function($a, $b) { return $b <=> $a; });
var_dump($ao2);

$ao3 = new ArrayObject();
$ao3->exchangeArray($ao3);
$ao3->a = 2;
$ao3->b = 1;
$ao3->uasort(function($a, $b) { return $a <=> $b; });
var_dump($ao3);

$ao4 = new ArrayObject([]);
$ao4->uasort(function($a, $b) { return $a <=> $b; });
var_dump($ao4);

$ao5 = new ArrayObject(['a' => 2, 'b' => 1]);
$ao5->uasort(function($a, $b) { return $a <=> $b; });
var_dump($ao5);"###,
        r###"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 2
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(stdClass)#1 (2) {
    ["b"]=>
    int(1)
    ["a"]=>
    int(2)
  }
}

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 6
object(ArrayObject)#3 (1) {
  ["storage":"ArrayObject":private]=>
  object(ArrayObject)#2 (1) {
    ["storage":"ArrayObject":private]=>
    object(stdClass)#1 (2) {
      ["a"]=>
      int(2)
      ["b"]=>
      int(1)
    }
  }
}

Deprecated: ArrayObject::exchangeArray(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 11

Deprecated: Creation of dynamic property ArrayObject::$a is deprecated in Command line code on line 12

Deprecated: Creation of dynamic property ArrayObject::$b is deprecated in Command line code on line 13
object(ArrayObject)#4 (2) {
  ["b"]=>
  int(1)
  ["a"]=>
  int(2)
}
object(ArrayObject)#5 (1) {
  ["storage":"ArrayObject":private]=>
  array(0) {
  }
}
object(ArrayObject)#6 (1) {
  ["storage":"ArrayObject":private]=>
  array(2) {
    ["b"]=>
    int(1)
    ["a"]=>
    int(2)
  }
}"###,
        0,
    );
}

#[test]
fn r5_zt_bug74669() {
    check(
        &[],
        r###"class Container implements Iterator
{
    public $container;
    public $iterator;

    public function __construct()
    {
        $this->container = new ArrayObject();
        $this->iterator = $this->container->getIterator();
    }

    public function append($element)
    {
        $this->container->append($element);
    }

    public function current(): mixed
    {
        return $this->iterator->current();
    }

    public function next(): void
    {
        $this->iterator->next();
    }

    public function key(): mixed
    {
        return $this->iterator->key();
    }

    public function valid(): bool
    {
        return $this->iterator->valid();
    }

    public function rewind(): void
    {
        $this->iterator->rewind();
    }
}

class SelfArray extends ArrayObject
{
    public function __construct()
    {
        parent::__construct($this);
    }
}

$container = new Container();
$container->append('test1');
$container->append('test2');
$container->valid();
$serialized = serialize($container);
unset($container);

$container = unserialize($serialized);

foreach ($container as $key => $value) {
    echo $key . ' => ' . $value . PHP_EOL;
}

$arObj = new ArrayObject(['test1', 'test2']);
$serialized = serialize($container);
unset($arObj);

$arObj = unserialize($serialized);
foreach($arObj as $key => $value) {
    echo $key . ' => ' . $value . PHP_EOL;
}

$payload = 'x:i:33554432;O:8:"stdClass":0:{};m:a:0:{}';
$str = 'C:11:"ArrayObject":' . strlen($payload) . ':{' . $payload . '}';

$ao = unserialize($str);
var_dump($ao['foo']);

$selfArray = new SelfArray();
$selfArray['foo'] = 'bar';
var_dump($selfArray);
$serialized = serialize($selfArray);
var_dump($serialized);
unset($selfArray);
$selfArray = unserialize($serialized);
var_dump($selfArray);
var_dump($selfArray['foo']);"###,
        r###"Deprecated: ArrayIterator::__unserialize(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 58
0 => test1
1 => test2

Deprecated: ArrayIterator::__unserialize(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 68
0 => test1
1 => test2

Deprecated: ArrayObject::unserialize(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 76

Warning: Undefined array key "foo" in Command line code on line 77
NULL

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 47
object(SelfArray)#9 (1) {
  ["foo"]=>
  string(3) "bar"
}
string(77) "O:9:"SelfArray":4:{i:0;i:16777216;i:1;N;i:2;a:1:{s:3:"foo";s:3:"bar";}i:3;N;}"

Deprecated: Creation of dynamic property SelfArray::$foo is deprecated in Command line code on line 85
object(SelfArray)#9 (1) {
  ["foo"]=>
  string(3) "bar"
}
string(3) "bar""###,
        0,
    );
}

#[test]
fn r6_exchange() {
    check(
        &[],
        r###"$a=new ArrayObject([1,2,3]);foreach($a as $k=>$v){echo "$k=$v\n";if($k==0)$a->exchangeArray(["x"=>9,"y"=>8]);}$it=$a->getIterator();$a->exchangeArray([7]);var_dump(iterator_to_array($it));"###,
        r###"0=1
y=8
array(1) {
  [0]=>
  int(7)
}"###,
        0,
    );
}

#[test]
fn r6_gone_exchange() {
    check(
        &[],
        r###"// (lot 99) An unset never moves an iterator that stands on the entry: reads skip the hole, and a new or sorted table is read at the old place.
function show($l, $i) { echo $l, ': ', var_export($i->key(), true), ' ', var_export($i->current(), true), ' ', var_export($i->valid(), true), "\n"; }
function at($i, $n) { $i->rewind(); while ($n-- > 0) $i->next(); return $i; }
$forms = [
  'exchange' => function ($a, $i) { unset($a[1]); $a->exchangeArray([5, 6, 7]); show('exchange', $i); $i->next(); show('next', $i); },
  'read first' => function ($a, $i) { unset($a[1]); show('read', $i); $a->exchangeArray([5, 6, 7]); show('exchange', $i); },
  'shorter' => function ($a, $i) { unset($a[1]); $a->exchangeArray([5]); show('shorter', $i); },
  'string keys' => function ($a, $i) { unset($a[1]); $a->exchangeArray(['x' => 1, 'y' => 2, 'z' => 3]); show('string keys', $i); },
  'two gone' => function ($a, $i) { unset($a[1]); unset($a[2]); $a->exchangeArray([5, 6, 7]); show('two gone', $i); },
  'twice' => function ($a, $i) { unset($a[1]); $a->exchangeArray([5, 6, 7]); $a->exchangeArray([8, 9]); show('twice', $i); },
];
foreach ($forms as $f) { $a = new ArrayObject([10, 11, 12, 13, 14]); $f($a, at($a->getIterator(), 1)); }
$sorts = [
  'ksort' => function ($a, $i) { unset($a[1]); $a->ksort(); show('ksort', $i); },
  'uasort' => function ($a, $i) { unset($a[1]); $a->uasort(fn($x, $y) => $y <=> $x); show('uasort', $i); $i->next(); show('next', $i); },
  'plain' => function ($a, $i) { unset($a[1]); show('plain', $i); $i->next(); show('next', $i); },
  'filled again' => function ($a, $i) { unset($a[1]); $a[1] = 'new'; show('filled again', $i); $i->next(); show('next', $i); },
  'all gone' => function ($a, $i) { for ($q = 0; $q < 5; $q++) unset($a[$q]); show('all gone', $i); $a[] = 'x'; $a[] = 'y'; show('append', $i); },
];
foreach ($sorts as $f) {
  $a = new ArrayObject([10, 11, 12, 13, 14]); $f($a, at($a->getIterator(), 1));
  $it = new ArrayIterator([10, 11, 12, 13, 14]); $f($it, at($it, 1));
}
// The last entry: the table ends before it.
$a = new ArrayObject([1, 2, 3]); $i = at($a->getIterator(), 2); unset($a[2]); show('last', $i); $a->exchangeArray([4, 5, 6]); show('exchange', $i);"###,
        r###"exchange: 1 6 true
next: 2 7 true
read: 2 12 true
exchange: 1 6 true
shorter: NULL NULL false
string keys: 'y' 2 true
two gone: 1 6 true
twice: 1 9 true
ksort: 2 12 true
ksort: 2 12 true
uasort: 3 13 true
next: 2 12 true
uasort: 3 13 true
next: 2 12 true
plain: 2 12 true
next: 3 13 true
plain: 2 12 true
next: 3 13 true
filled again: 2 12 true
next: 3 13 true
filled again: 2 12 true
next: 3 13 true
all gone: NULL NULL false
append: 5 'x' true
all gone: NULL NULL false
append: 5 'x' true
last: NULL NULL false
exchange: 2 6 true"###,
        0,
    );
}

#[test]
fn r6_live_append() {
    check(
        &[],
        r###"$a=new ArrayObject([1,2]);$n=0;foreach($a as $k=>$v){echo "$k=$v\n";if($n++<2)$a[]=$v+10;}
$i=new ArrayIterator([1,2]);$n=0;foreach($i as $k=>$v){echo "$k=$v\n";if($n++<2)$i[]=$v+10;}"###,
        r###"0=1
1=2
2=11
3=12
0=1
1=2
2=11
3=12"###,
        0,
    );
}

#[test]
fn r6_live_unset() {
    check(
        &[],
        r###"$a=new ArrayObject(["a"=>1,"b"=>2,"c"=>3,"d"=>4]);foreach($a as $k=>$v){echo "$k=$v\n";if($k=="a")unset($a["b"]);if($k=="c")unset($a["c"]);}var_dump(count($a));
$i=new ArrayIterator([1,2,3,4]);foreach($i as $k=>$v){echo "$k=$v\n";if($k==1){$i->offsetUnset(1);}}"###,
        r###"a=1
c=3
int(2)
0=1
1=2
3=4"###,
        0,
    );
}

#[test]
fn r6_two_iters() {
    check(
        &[],
        r###"$a=new ArrayObject([1,2,3]);$x=$a->getIterator();$y=$a->getIterator();$x->next();var_dump($x->key(),$y->key());$a[]=4;var_dump(count($x),iterator_to_array($y));$x[1]=20;var_dump($a[1]);var_dump($x);"###,
        r###"int(1)
int(0)
int(4)
array(4) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
  [3]=>
  int(4)
}
int(20)
object(ArrayIterator)#2 (1) {
  ["storage":"ArrayIterator":private]=>
  object(ArrayObject)#1 (1) {
    ["storage":"ArrayObject":private]=>
    array(4) {
      [0]=>
      int(1)
      [1]=>
      int(20)
      [2]=>
      int(3)
      [3]=>
      int(4)
    }
  }
}"###,
        0,
    );
}

#[test]
fn r6_zt_array_007() {
    check(
        &[],
        r###"// This test also needs to exclude the protected and private variables
// since they cannot be accessed from the external object which iterates
// them.

#[AllowDynamicProperties]
class test implements IteratorAggregate
{
    public    $pub = "public";
    protected $pro = "protected";
    private   $pri = "private";

    function __construct()
    {
        $this->imp = "implicit";
    }

    function getIterator(): Traversable
    {
        $it = new ArrayObject($this);
        return $it->getIterator();
    }
};

$test = new test;
$test->dyn = "dynamic";

print_r($test);

print_r($test->getIterator());

foreach($test as $key => $val)
{
    echo "$key => $val\n";
}"###,
        r###"test Object
(
    [pub] => public
    [pro:protected] => protected
    [pri:test:private] => private
    [imp] => implicit
    [dyn] => dynamic
)

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 19
ArrayIterator Object
(
    [storage:ArrayIterator:private] => ArrayObject Object
        (
            [storage:ArrayObject:private] => test Object
                (
                    [pub] => public
                    [pro:protected] => protected
                    [pri:test:private] => private
                    [imp] => implicit
                    [dyn] => dynamic
                )

        )

)

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 19
pub => public
imp => implicit
dyn => dynamic"###,
        0,
    );
}

#[test]
fn r6_zt_array_015() {
    check(
        &[],
        r###"$ar = new ArrayObject();

$ar[0] = 1;
$ar[1] = 2;
$ar[2] = 3;
$ar[3] = 4;
$ar[4] = 5;

var_dump($ar);

$it = $ar->getIterator();

$ar->offsetUnset($it->key());
$it->next();

var_dump($it->current());
var_dump($ar);

foreach($it as $k => $v)
{
    $ar->offsetUnset($k+1);
    echo "$k=>$v\n";
}

var_dump($ar);

foreach($it as $k => $v)
{
    $ar->offsetUnset($k);
    echo "$k=>$v\n";
}

var_dump($ar);"###,
        r###"object(ArrayObject)#1 (1) {
  ["storage":"ArrayObject":private]=>
  array(5) {
    [0]=>
    int(1)
    [1]=>
    int(2)
    [2]=>
    int(3)
    [3]=>
    int(4)
    [4]=>
    int(5)
  }
}
int(3)
object(ArrayObject)#1 (1) {
  ["storage":"ArrayObject":private]=>
  array(4) {
    [1]=>
    int(2)
    [2]=>
    int(3)
    [3]=>
    int(4)
    [4]=>
    int(5)
  }
}
1=>2
3=>4
object(ArrayObject)#1 (1) {
  ["storage":"ArrayObject":private]=>
  array(2) {
    [1]=>
    int(2)
    [3]=>
    int(4)
  }
}
1=>2
object(ArrayObject)#1 (1) {
  ["storage":"ArrayObject":private]=>
  array(1) {
    [3]=>
    int(4)
  }
}"###,
        0,
    );
}

#[test]
fn r6_zt_arrayobject_getiteratorclass_basic1() {
    check(
        &[],
        r###"class MyIterator extends ArrayIterator {

    function __construct() {
        $args = func_get_args();
        echo "   In " . __METHOD__ . "(" . implode(',', $args) . ")\n";
    }

    function rewind(): void {
        $args = func_get_args();
        echo "   In " . __METHOD__ . "(" . implode(',', $args) . ")\n";
        parent::rewind();
    }

    function valid(): bool {
        $args = func_get_args();
        echo "   In " . __METHOD__ . "(" . implode(',', $args) . ")\n";
        return parent::valid();
    }

    function current(): mixed {
        $args = func_get_args();
        echo "   In " . __METHOD__ . "(" . implode(',', $args) . ")\n";
        return parent::current();
    }

    function next(): void {
        $args = func_get_args();
        echo "   In " . __METHOD__ . "(" . implode(',', $args) . ")\n";
        parent::next();
    }

    function key(): string|int|null {
        $args = func_get_args();
        echo "   In " . __METHOD__ . "(" . implode(',', $args) . ")\n";
        return parent::key();
    }
}

$ao = new ArrayObject(array('a'=>1,'b'=>2,'c'=>3), 0, "MyIterator");

echo "--> Access using MyIterator:\n";
var_dump($ao->getIteratorClass());
var_dump($ao->getIterator());
foreach($ao as $key=>$value) {
    echo "  $key=>$value\n";
}

echo "\n\n--> Access using ArrayIterator:\n";
var_dump($ao->setIteratorClass("ArrayIterator"));
var_dump($ao->getIteratorClass());
var_dump($ao->getIterator());
foreach($ao as $key=>$value) {
    echo "$key=>$value\n";
}"###,
        r###"--> Access using MyIterator:
string(10) "MyIterator"
object(MyIterator)#2 (1) {
  ["storage":"ArrayIterator":private]=>
  object(ArrayObject)#1 (1) {
    ["storage":"ArrayObject":private]=>
    array(3) {
      ["a"]=>
      int(1)
      ["b"]=>
      int(2)
      ["c"]=>
      int(3)
    }
  }
}
   In MyIterator::rewind()
   In MyIterator::valid()
   In MyIterator::current()
   In MyIterator::key()
  a=>1
   In MyIterator::next()
   In MyIterator::valid()
   In MyIterator::current()
   In MyIterator::key()
  b=>2
   In MyIterator::next()
   In MyIterator::valid()
   In MyIterator::current()
   In MyIterator::key()
  c=>3
   In MyIterator::next()
   In MyIterator::valid()


--> Access using ArrayIterator:
NULL
string(13) "ArrayIterator"
object(ArrayIterator)#3 (1) {
  ["storage":"ArrayIterator":private]=>
  object(ArrayObject)#1 (1) {
    ["storage":"ArrayObject":private]=>
    array(3) {
      ["a"]=>
      int(1)
      ["b"]=>
      int(2)
      ["c"]=>
      int(3)
    }
  }
}
a=>1
b=>2
c=>3"###,
        0,
    );
}

#[test]
fn r6_zt_bug62672() {
    check(
        &[],
        r###"class ObjA
{
    private $_varA;

    public function __construct(Iterator $source)
    {
        $this->_varA = $source;
    }
}

class ObjB extends ObjA
{
    private $_varB;

    public function __construct(ArrayObject $keys)
    {
        $this->_varB = $keys;
        parent::__construct($keys->getIterator());
    }
}

$obj = new ObjB(new ArrayObject());

var_dump($obj == unserialize(serialize($obj)));"###,
        r###"Deprecated: ArrayIterator::__unserialize(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 24
bool(true)"###,
        0,
    );
}

#[test]
fn r6_zt_bug69335() {
    check(
        &[],
        r###"$a = array(1=>1, 3=>3, 5=>5, 7=>7);
$a = new ArrayObject($a);

foreach ($a as $k => $v) {
    var_dump("$k => $v");
    if ($k == 3) {
        $a['a'] = "?";
    }
}"###,
        r###"string(6) "1 => 1"
string(6) "3 => 3"
string(6) "5 => 5"
string(6) "7 => 7"
string(6) "a => ?""###,
        0,
    );
}

#[test]
fn r6_zt_bug77903() {
    check(
        &[],
        r###"$a = new ArrayIterator();
$a->rewind();
var_dump($a->valid()); // false
var_dump($a->current()); // null
$a->offsetSet(1,1);
var_dump($a->valid()); // true
var_dump($a->current()); // 1
$a->next();
var_dump($a->valid()); // false
var_dump($a->current()); // null
$a->offsetSet(4,4);
var_dump($a->valid()); // true
var_dump($a->current()); // 4
$a->next();
var_dump($a->valid()); // false
var_dump($a->current()); // null
$a->next();
var_dump($a->valid()); // false
var_dump($a->current()); // null
$a->offsetSet(2,2);
var_dump($a->valid()); // true
var_dump($a->current()); // 2
$a->next();
var_dump($a->valid()); // false
var_dump($a->current()); // null
$a->next();
var_dump($a->valid()); // false
var_dump($a->current()); // null"###,
        r###"bool(false)
NULL
bool(true)
int(1)
bool(false)
NULL
bool(true)
int(4)
bool(false)
NULL
bool(false)
NULL
bool(true)
int(2)
bool(false)
NULL
bool(false)
NULL"###,
        0,
    );
}

#[test]
fn r6_zt_typed_properties_113() {
    check(
        &[],
        r###"class A implements IteratorAggregate {
    function __construct(
        public string $foo = 'bar'
    ) {}

    function getIterator(): Traversable {
        return new ArrayIterator($this);
    }
}

$obj = new A;
foreach ($obj as $k => &$v) {
	$v = 42;
}

var_dump($obj);"###,
        r###"Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 7
object(A)#1 (1) {
  ["foo"]=>
  &string(2) "42"
}"###,
        0,
    );
}

#[test]
fn r6_zt_typed_properties_114() {
    check(
        &[],
        r###"class A implements IteratorAggregate {
    function __construct(
        public string $foo = 'bar'
    ) {}

    function getIterator(): Traversable {
        return new ArrayIterator($this);
    }
}

$obj = new A;
foreach ($obj as $k => &$v) {
    try {
        $v = [];
    } catch (Throwable $e) {
        echo $e->getMessage(), "\n";
    }
}
foreach ($obj as $k => &$v) {
    try {
        $v = [];
    } catch (Throwable $e) {
        echo $e->getMessage(), "\n";
    }
}

var_dump($obj);"###,
        r###"Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 7
Cannot assign array to reference held by property A::$foo of type string

Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 7
Cannot assign array to reference held by property A::$foo of type string
object(A)#1 (1) {
  ["foo"]=>
  &string(3) "bar"
}"###,
        0,
    );
}

#[test]
fn r6_zt_typed_properties_115() {
    check(
        &[],
        r###"class A implements IteratorAggregate {
    function __construct(
        public readonly string $foo = 'bar'
    ) {}

    function getIterator(): Traversable {
        return new ArrayIterator($this);
    }
}

$obj = new A;

try {
    foreach ($obj as $k => &$v) {}
} catch (Throwable $e) {
    echo $e->getMessage(), "\n";
}

var_dump($obj);"###,
        r###"Deprecated: ArrayIterator::__construct(): Using an object as a backing array for ArrayIterator is deprecated, as it allows violating class constraints and invariants in Command line code on line 7
Cannot acquire reference to readonly property A::$foo
object(A)#1 (1) {
  ["foo"]=>
  string(3) "bar"
}"###,
        0,
    );
}
