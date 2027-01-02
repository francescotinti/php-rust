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
fn r4_iter() {
    check(
        &[],
        r###"$i=new ArrayIterator(["a"=>1],ArrayIterator::ARRAY_AS_PROPS);var_dump($i->a);$i->b=2;foreach($i as $k=>$v)echo "$k=$v\n";$o=new ArrayObject(new ArrayObject(["q"=>1]),ArrayObject::ARRAY_AS_PROPS);var_dump($o->q);$o->r=3;var_dump(count($o));"###,
        r###"int(1)
a=1
b=2

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 1
int(1)
int(2)"###,
        0,
    );
}

#[test]
fn r4_noflag() {
    check(
        &[],
        r###"$a=new ArrayObject(["x"=>1]);var_dump(isset($a->x));$a->y=2;var_dump($a->getArrayCopy(),$a->y);$a->setFlags(ArrayObject::ARRAY_AS_PROPS);var_dump($a->x,isset($a->y),$a->getFlags());$a->setFlags(0);var_dump(isset($a->x),$a->y);"###,
        r###"bool(false)

Deprecated: Creation of dynamic property ArrayObject::$y is deprecated in Command line code on line 1
array(1) {
  ["x"]=>
  int(1)
}
int(2)
int(1)
bool(true)
int(2)
bool(false)
int(2)"###,
        0,
    );
}

#[test]
fn r4_rw() {
    check(
        &[],
        r###"$a=new ArrayObject(["x"=>1],ArrayObject::ARRAY_AS_PROPS);var_dump($a->x,isset($a->x),isset($a->y),property_exists($a,"x"));$a->y=2;$a->x++;unset($a->x);var_dump($a->getArrayCopy(),count($a),(array)$a);$a->z[]=1;var_dump($a["z"]??null);try{echo $a->nope;}catch(Throwable $e){echo get_class($e);}echo "\n";var_dump($a);"###,
        r###"int(1)
bool(true)
bool(false)
bool(true)
array(1) {
  ["y"]=>
  int(2)
}
int(1)
array(1) {
  ["y"]=>
  int(2)
}
array(1) {
  [0]=>
  int(1)
}

Warning: Undefined array key "nope" in Command line code on line 1

object(ArrayObject)#1 (1) {
  ["storage":"ArrayObject":private]=>
  array(2) {
    ["y"]=>
    int(2)
    ["z"]=>
    array(1) {
      [0]=>
      int(1)
    }
  }
}"###,
        0,
    );
}

#[test]
fn r4_std_and_list() {
    check(
        &[],
        r###"$a=new ArrayObject([],ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS);$a->p=1;$a["q"]=2;var_dump(get_object_vars($a),(array)$a,$a->getFlags());foreach($a as $k=>$v)echo "$k=$v\n";echo serialize($a),"\n";var_dump(unserialize(serialize($a))->p);"###,
        r###"array(0) {
}
array(0) {
}
int(3)
p=1
q=2
O:11:"ArrayObject":4:{i:0;i:3;i:1;a:2:{s:1:"p";i:1;s:1:"q";i:2;}i:2;a:0:{}i:3;N;}
int(1)"###,
        0,
    );
}

#[test]
fn r4_subclass() {
    check(
        &[],
        r###"class M extends ArrayObject{public $pub=1;protected $pro=2;private $pri=3;function __get($n){echo "get $n\n";return 9;}function __set($n,$v){echo "set $n\n";}function t(){var_dump($this->pub,$this->pro,$this->pri);$this->dyn=5;var_dump($this->dyn);}}
$m=new M(["k"=>"v"],ArrayObject::ARRAY_AS_PROPS);var_dump($m->k,$m->pub);$m->pub=7;$m->nw=8;var_dump($m->getArrayCopy());$m->t();var_dump($m->getArrayCopy(),isset($m->pro));"###,
        r###"string(1) "v"
int(1)
array(2) {
  ["k"]=>
  string(1) "v"
  ["nw"]=>
  int(8)
}
int(7)
int(2)
int(3)
int(5)
array(3) {
  ["k"]=>
  string(1) "v"
  ["nw"]=>
  int(8)
  ["dyn"]=>
  int(5)
}
bool(false)"###,
        0,
    );
}

#[test]
fn r4_zt_arrayobject_construct_basic4() {
    check(
        &[],
        r###"class C {
    public $prop = 'C::prop.orig';
}

class MyArrayObject extends ArrayObject {
    public $prop = 'MyArrayObject::prop.orig';
}

echo "\n--> Access prop on instance of ArrayObject with ArrayObject::ARRAY_AS_PROPS:\n";
$c = new C;
$ao = new ArrayObject($c, ArrayObject::ARRAY_AS_PROPS);
testAccess($c, $ao);

echo "\n--> Access prop on instance of MyArrayObject with ArrayObject::ARRAY_AS_PROPS:\n";
$c = new C;
$ao = new MyArrayObject($c, ArrayObject::ARRAY_AS_PROPS);
testAccess($c, $ao);

function testAccess($c, $ao) {
    echo "  - Iteration:\n";
    foreach ($ao as $key=>$value) {
        echo "      $key=>$value\n";
    }

    echo "  - Read:\n";
    @var_dump($ao->prop, $ao['prop']);

    echo "  - Write:\n";
    $ao->prop = 'changed1';
    $ao['prop'] = 'changed2';
    var_dump($ao->prop, $ao['prop']);

    echo "  - Isset:\n";
    var_dump(isset($ao->prop), isset($ao['prop']));

    echo "  - Unset:\n";
    unset($ao->prop);
    unset($ao['prop']);
    var_dump($ao->prop, $ao['prop']);

    echo "  - After:\n";
    var_dump($ao, $c);
}"###,
        r###"--> Access prop on instance of ArrayObject with ArrayObject::ARRAY_AS_PROPS:

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 11
  - Iteration:
      prop=>C::prop.orig
  - Read:
string(12) "C::prop.orig"
string(12) "C::prop.orig"
  - Write:
string(8) "changed2"
string(8) "changed2"
  - Isset:
bool(true)
bool(true)
  - Unset:

Warning: Undefined array key "prop" in Command line code on line 39

Warning: Undefined array key "prop" in Command line code on line 39
NULL
NULL
  - After:
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(C)#1 (0) {
  }
}
object(C)#1 (0) {
}

--> Access prop on instance of MyArrayObject with ArrayObject::ARRAY_AS_PROPS:

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 16
  - Iteration:
      prop=>C::prop.orig
  - Read:
string(24) "MyArrayObject::prop.orig"
string(12) "C::prop.orig"
  - Write:
string(8) "changed1"
string(8) "changed2"
  - Isset:
bool(true)
bool(true)
  - Unset:

Warning: Undefined array key "prop" in Command line code on line 39

Warning: Undefined array key "prop" in Command line code on line 39
NULL
NULL
  - After:
object(MyArrayObject)#3 (1) {
  ["storage":"ArrayObject":private]=>
  object(C)#4 (0) {
  }
}
object(C)#4 (0) {
}"###,
        0,
    );
}

#[test]
fn r4_zt_arrayobject_construct_basic5() {
    check(
        &[],
        r###"class C {
    public $prop = 'C::prop.orig';
}

class MyArrayObject extends ArrayObject {
    public $prop = 'MyArrayObject::prop.orig';
}

echo "\n--> Access prop on instance of ArrayObject with ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS:\n";
$c = new C;
$ao = new ArrayObject($c, ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS);
testAccess($c, $ao);

echo "\n--> Access prop on instance of MyArrayObject with ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS:\n";
$c = new C;
$ao = new MyArrayObject($c, ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS);
testAccess($c, $ao);

function testAccess($c, $ao) {
    echo "  - Iteration:\n";
    foreach ($ao as $key=>$value) {
        echo "      $key=>$value\n";
    }

    echo "  - Read:\n";
    @var_dump($ao->prop, $ao['prop']);

    echo "  - Write:\n";
    $ao->prop = 'changed1';
    $ao['prop'] = 'changed2';
    var_dump($ao->prop, $ao['prop']);

    echo "  - Isset:\n";
    var_dump(isset($ao->prop), isset($ao['prop']));

    echo "  - Unset:\n";
    unset($ao->prop);
    unset($ao['prop']);
    var_dump($ao->prop, $ao['prop']);

    echo "  - After:\n";
    var_dump($ao, $c);
}"###,
        r###"--> Access prop on instance of ArrayObject with ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS:

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 11
  - Iteration:
      prop=>C::prop.orig
  - Read:
string(12) "C::prop.orig"
string(12) "C::prop.orig"
  - Write:
string(8) "changed2"
string(8) "changed2"
  - Isset:
bool(true)
bool(true)
  - Unset:

Warning: Undefined array key "prop" in Command line code on line 39

Warning: Undefined array key "prop" in Command line code on line 39
NULL
NULL
  - After:
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(C)#1 (0) {
  }
}
object(C)#1 (0) {
}

--> Access prop on instance of MyArrayObject with ArrayObject::STD_PROP_LIST|ArrayObject::ARRAY_AS_PROPS:

Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 16
  - Iteration:
      prop=>C::prop.orig
  - Read:
string(24) "MyArrayObject::prop.orig"
string(12) "C::prop.orig"
  - Write:
string(8) "changed1"
string(8) "changed2"
  - Isset:
bool(true)
bool(true)
  - Unset:

Warning: Undefined array key "prop" in Command line code on line 39

Warning: Undefined array key "prop" in Command line code on line 39
NULL
NULL
  - After:
object(MyArrayObject)#3 (1) {
  ["storage":"ArrayObject":private]=>
  object(C)#4 (0) {
  }
}
object(C)#4 (0) {
}"###,
        0,
    );
}

#[test]
fn r4_zt_arrayobject_magicmethods3() {
    check(
        &[],
        r###"class UsesMagic {
    public $a = 1;
    public $b = 2;
    public $c = 3;

    private $priv = 'secret';

    function __get($name) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }
    function __set($name, $value) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }
    function __isset($name) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }
    function __unset($name) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }

}

$obj = new UsesMagic;

$ao = new ArrayObject($obj, ArrayObject::ARRAY_AS_PROPS);
echo "\n--> Write existent, non-existent and dynamic:\n";
$ao->a = 'changed';
$ao->dynamic = 'new';
$ao->dynamic = 'new.changed';
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);

echo "\n--> Read existent, non-existent and dynamic:\n";
var_dump($ao->a);
var_dump($ao->nonexistent);
var_dump($ao->dynamic);
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);

echo "\n--> isset existent, non-existent and dynamic:\n";
var_dump(isset($ao->a));
var_dump(isset($ao->nonexistent));
var_dump(isset($ao->dynamic));
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);

echo "\n--> Unset existent, non-existent and dynamic:\n";
unset($ao->a);
unset($ao->nonexistent);
unset($ao->dynamic);
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);"###,
        r###"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 29

--> Write existent, non-existent and dynamic:
  Original wrapped object:
object(UsesMagic)#1 (5) {
  ["a"]=>
  string(7) "changed"
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"UsesMagic":private]=>
  string(6) "secret"
  ["dynamic"]=>
  string(11) "new.changed"
}
  Wrapping ArrayObject:
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(UsesMagic)#1 (5) {
    ["a"]=>
    string(7) "changed"
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"UsesMagic":private]=>
    string(6) "secret"
    ["dynamic"]=>
    string(11) "new.changed"
  }
}

--> Read existent, non-existent and dynamic:
string(7) "changed"

Warning: Undefined array key "nonexistent" in Command line code on line 41
NULL
string(11) "new.changed"
  Original wrapped object:
object(UsesMagic)#1 (5) {
  ["a"]=>
  string(7) "changed"
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"UsesMagic":private]=>
  string(6) "secret"
  ["dynamic"]=>
  string(11) "new.changed"
}
  Wrapping ArrayObject:
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(UsesMagic)#1 (5) {
    ["a"]=>
    string(7) "changed"
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"UsesMagic":private]=>
    string(6) "secret"
    ["dynamic"]=>
    string(11) "new.changed"
  }
}

--> isset existent, non-existent and dynamic:
bool(true)
bool(false)
bool(true)
  Original wrapped object:
object(UsesMagic)#1 (5) {
  ["a"]=>
  string(7) "changed"
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"UsesMagic":private]=>
  string(6) "secret"
  ["dynamic"]=>
  string(11) "new.changed"
}
  Wrapping ArrayObject:
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(UsesMagic)#1 (5) {
    ["a"]=>
    string(7) "changed"
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"UsesMagic":private]=>
    string(6) "secret"
    ["dynamic"]=>
    string(11) "new.changed"
  }
}

--> Unset existent, non-existent and dynamic:
  Original wrapped object:
object(UsesMagic)#1 (3) {
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"UsesMagic":private]=>
  string(6) "secret"
}
  Wrapping ArrayObject:
object(ArrayObject)#2 (1) {
  ["storage":"ArrayObject":private]=>
  object(UsesMagic)#1 (3) {
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"UsesMagic":private]=>
    string(6) "secret"
  }
}"###,
        0,
    );
}

#[test]
fn r4_zt_arrayobject_magicmethods6() {
    check(
        &[],
        r###"class C {
    public $a = 1;
    public $b = 2;
    public $c = 3;

    private $priv = 'secret';
}

class UsesMagic extends ArrayObject {

    public $b = "This should never appear in storage";

    function __get($name) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }
    function __set($name, $value) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }
    function __isset($name) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }
    function __unset($name) {
        $args = func_get_args();
        echo "In " . __METHOD__ . "(" . implode($args, ',') . ")\n";
    }

}
$obj = new C;
$ao = new UsesMagic($obj, ArrayObject::ARRAY_AS_PROPS);
echo "\n--> Write existent, non-existent and dynamic:\n";
$ao->a = 'changed';
$ao->dynamic = 'new';
$ao->dynamic = 'new.changed';
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);

echo "\n--> Read existent, non-existent and dynamic:\n";
var_dump($ao->a);
var_dump($ao->nonexistent);
var_dump($ao->dynamic);
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);

echo "\n--> isset existent, non-existent and dynamic:\n";
var_dump(isset($ao->a));
var_dump(isset($ao->nonexistent));
var_dump(isset($ao->dynamic));
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);

echo "\n--> Unset existent, non-existent and dynamic:\n";
unset($ao->a);
unset($ao->nonexistent);
unset($ao->dynamic);
echo "  Original wrapped object:\n";
var_dump($obj);
echo "  Wrapping ArrayObject:\n";
var_dump($ao);"###,
        r###"Deprecated: ArrayObject::__construct(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 32

--> Write existent, non-existent and dynamic:
  Original wrapped object:
object(C)#1 (5) {
  ["a"]=>
  string(7) "changed"
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"C":private]=>
  string(6) "secret"
  ["dynamic"]=>
  string(11) "new.changed"
}
  Wrapping ArrayObject:
object(UsesMagic)#2 (2) {
  ["b"]=>
  string(35) "This should never appear in storage"
  ["storage":"ArrayObject":private]=>
  object(C)#1 (5) {
    ["a"]=>
    string(7) "changed"
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"C":private]=>
    string(6) "secret"
    ["dynamic"]=>
    string(11) "new.changed"
  }
}

--> Read existent, non-existent and dynamic:
string(7) "changed"

Warning: Undefined array key "nonexistent" in Command line code on line 44
NULL
string(11) "new.changed"
  Original wrapped object:
object(C)#1 (5) {
  ["a"]=>
  string(7) "changed"
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"C":private]=>
  string(6) "secret"
  ["dynamic"]=>
  string(11) "new.changed"
}
  Wrapping ArrayObject:
object(UsesMagic)#2 (2) {
  ["b"]=>
  string(35) "This should never appear in storage"
  ["storage":"ArrayObject":private]=>
  object(C)#1 (5) {
    ["a"]=>
    string(7) "changed"
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"C":private]=>
    string(6) "secret"
    ["dynamic"]=>
    string(11) "new.changed"
  }
}

--> isset existent, non-existent and dynamic:
bool(true)
bool(false)
bool(true)
  Original wrapped object:
object(C)#1 (5) {
  ["a"]=>
  string(7) "changed"
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"C":private]=>
  string(6) "secret"
  ["dynamic"]=>
  string(11) "new.changed"
}
  Wrapping ArrayObject:
object(UsesMagic)#2 (2) {
  ["b"]=>
  string(35) "This should never appear in storage"
  ["storage":"ArrayObject":private]=>
  object(C)#1 (5) {
    ["a"]=>
    string(7) "changed"
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"C":private]=>
    string(6) "secret"
    ["dynamic"]=>
    string(11) "new.changed"
  }
}

--> Unset existent, non-existent and dynamic:
  Original wrapped object:
object(C)#1 (3) {
  ["b"]=>
  int(2)
  ["c"]=>
  int(3)
  ["priv":"C":private]=>
  string(6) "secret"
}
  Wrapping ArrayObject:
object(UsesMagic)#2 (2) {
  ["b"]=>
  string(35) "This should never appear in storage"
  ["storage":"ArrayObject":private]=>
  object(C)#1 (3) {
    ["b"]=>
    int(2)
    ["c"]=>
    int(3)
    ["priv":"C":private]=>
    string(6) "secret"
  }
}"###,
        0,
    );
}

#[test]
fn r4_zt_arrayobject_setflags_basic1() {
    check(
        &[],
        r###"class C extends ArrayObject {
    public $p = 'object property';
}

function access_p($ao) {
  // isset
  var_dump(isset($ao->p));
  // read
  var_dump($ao->p);
  // write
  $ao->p = $ao->p . '.changed';
  var_dump($ao->p);
}

$ao = new C(array('p'=>'array element'));
$ao->setFlags(ArrayObject::ARRAY_AS_PROPS);

echo "\n--> Access the real property:\n";
access_p($ao);

echo "\n--> Remove the real property and access the array element:\n";
unset($ao->p);
access_p($ao);

echo "\n--> Remove the array element and try access again:\n";
unset($ao->p);
access_p($ao);"###,
        r###"--> Access the real property:
bool(true)
string(15) "object property"
string(23) "object property.changed"

--> Remove the real property and access the array element:
bool(true)
string(13) "array element"
string(21) "array element.changed"

--> Remove the array element and try access again:
bool(false)

Warning: Undefined array key "p" in Command line code on line 9
NULL

Warning: Undefined array key "p" in Command line code on line 11
string(8) ".changed""###,
        0,
    );
}

#[test]
fn r4_zt_bug40036() {
    check(
        &[],
        r###"class View extends ArrayObject
{
    public function __construct(array $array = array())
    {
        parent::__construct($array, ArrayObject::ARRAY_AS_PROPS);
    }
}

$view = new View();
$view->foo = false;
$view->bar = null;
$view->baz = '';
if (empty($view['foo']) || empty($view->foo)) {
    echo "View::foo empty\n";
}
if (empty($view['bar']) || empty($view->bar)) {
    echo "View::bar empty\n";
}
if (empty($view['baz']) || empty($view->baz)) {
    echo "View::baz empty\n";
}"###,
        r###"View::foo empty
View::bar empty
View::baz empty"###,
        0,
    );
}

#[test]
fn r4_zt_bug45622() {
    check(
        &[],
        r###"class C extends ArrayObject {
    public $p = 'object property';
}

$ao = new C(array('p'=>'array element'));
$ao->setFlags(ArrayObject::ARRAY_AS_PROPS);

echo "\n--> Access the real property:\n";
var_dump(isset($ao->p));
var_dump($ao->p);

echo "\n--> Remove the real property and access the array element:\n";
unset($ao->p);
var_dump(isset($ao->p));
var_dump($ao->p);

echo "\n--> Remove the array element and try access again:\n";
unset($ao->p);
var_dump(isset($ao->p));
var_dump($ao->p);

echo "\n--> Re-add the real property:\n";
$ao->p = 'object property';
var_dump(isset($ao->p));
var_dump($ao->p);"###,
        r###"--> Access the real property:
bool(true)
string(15) "object property"

--> Remove the real property and access the array element:
bool(true)
string(13) "array element"

--> Remove the array element and try access again:
bool(false)

Warning: Undefined array key "p" in Command line code on line 20
NULL

--> Re-add the real property:
bool(true)
string(15) "object property""###,
        0,
    );
}

#[test]
fn r4_zt_bug45622b() {
    check(
        &[],
        r###"class UsesMagic extends ArrayObject {
    function __get($n)     {  echo "In " . __METHOD__ . "!\n"; }
    function __set($n, $v) {  echo "In " . __METHOD__ . "!\n"; }
    function __isset($n)   {  echo "In " . __METHOD__ . "!\n"; }
    function __unset($n)   {  echo "In " . __METHOD__ . "!\n"; }
}
$ao = new UsesMagic(array(), ArrayObject::ARRAY_AS_PROPS);

echo "Doesn't trigger __get.\n";
echo $ao->prop1;

echo "Doesn't trigger __set.\n";
$ao->prop2 = 'foo';

echo "Doesn't trigger __unset.\n";
unset($ao->prop3);

echo "Shouldn't trigger __isset.\n";
isset($ao->prop4);"###,
        r###"Doesn't trigger __get.

Warning: Undefined array key "prop1" in Command line code on line 10
Doesn't trigger __set.
Doesn't trigger __unset.
Shouldn't trigger __isset."###,
        0,
    );
}

#[test]
fn r4_zt_bug53515() {
    check(
        &[],
        r###"$a = array('a' => 1, 'b'=> true, 'c' => 0, 'd' => null, 'e' => false, 'f' => array());
$o = new ArrayObject($a, ArrayObject::ARRAY_AS_PROPS);

$a['z'] = '';
$a[''] = '';

foreach ($a as $key => $value) {
 echo $key . ': ' . (is_null($value) ? 'null' : @"$value") .
    ' array_key_exists: ' . (array_key_exists($key, $a) ? 'true' : 'false') .
    ' property_exists: ' . (property_exists($o, $key) ? 'true' : 'false'),"\n";
}"###,
        r###"a: 1 array_key_exists: true property_exists: true
b: 1 array_key_exists: true property_exists: true
c: 0 array_key_exists: true property_exists: true
d: null array_key_exists: true property_exists: true
e:  array_key_exists: true property_exists: true
f: Array array_key_exists: true property_exists: true
z:  array_key_exists: true property_exists: false
:  array_key_exists: true property_exists: false"###,
        0,
    );
}

#[test]
fn r4_zt_bug74058() {
    check(
        &[],
        r###"class MyArrayObject extends ArrayObject
{
    public function __construct($input = [])
    {
        parent::__construct($input, ArrayObject::ARRAY_AS_PROPS);
    }

    public function offsetSet($x, $v): void
    {
        echo "offsetSet('{$x}')\n";
        parent::offsetSet($x, $v);
    }

    public function offsetGet($x): mixed
    {
        echo "offsetGet('{$x}')\n";
        return parent::offsetGet($x);
    }
}

class MyArray extends ArrayObject
{
    public function __construct($input = [])
    {
        parent::__construct($input);
    }

    public function offsetSet($x, $v): void
    {
        echo "offsetSet('{$x}')\n";
        parent::offsetSet($x, $v);
    }

    public function offsetGet($x): mixed
    {
        echo "offsetGet('{$x}')\n";
        return parent::offsetGet($x);
    }
}

$x = new MyArrayObject;
$x->a1 = new stdClass();
var_dump($x->a1);

$x->a1->b = 'some value';
var_dump($x->a1);

$y = new MyArray();
$y['a2'] = new stdClass();
var_dump($y['a2']);

$y['a2']->b = 'some value';
var_dump($y['a2']);"###,
        r###"offsetSet('a1')
offsetGet('a1')
object(stdClass)#2 (0) {
}
offsetGet('a1')
offsetGet('a1')
object(stdClass)#2 (1) {
  ["b"]=>
  string(10) "some value"
}
offsetSet('a2')
offsetGet('a2')
object(stdClass)#4 (0) {
}
offsetGet('a2')
offsetGet('a2')
object(stdClass)#4 (1) {
  ["b"]=>
  string(10) "some value"
}"###,
        0,
    );
}
