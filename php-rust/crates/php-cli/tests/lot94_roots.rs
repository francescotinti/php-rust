//! S-195, lot 94: eleven unrelated roots (reflection on absent slots, offsetExists by name, isset through properties that
//! hold an ArrayAccess, `$o[]` fetches, SplFixedArray casts, unserialize numbering and escaped strings, trait aliases,
//! method closures' attributes, CachingIterator, enum backing types). Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Opus 5.6).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn reflection_get_value_of_an_absent_slot() {
    check(
        r##"class F{private $bar; public $p=1; public int $t; private static $s=3; function __construct(){unset($this->bar);unset($this->p);} function __isset($n){echo "isset ";return true;} function __get($n){echo "get $n ";return $n;}} class G{public $u; public int $t;} $i=new F; foreach(['bar','p','s'] as $n) var_dump((new ReflectionProperty('F',$n))->getValue($i)); try{var_dump((new ReflectionProperty('F','t'))->getValue($i));}catch(Error $e){echo $e->getMessage(),"\n";} unset($i->t); try{var_dump((new ReflectionProperty('F','t'))->getValue($i));}catch(Error $e){echo $e->getMessage(),"\n";} $g=new G; unset($g->u); var_dump((new ReflectionProperty('G','u'))->getValue($g)); try{var_dump((new ReflectionProperty('G','t'))->getValue($g));}catch(Error $e){echo $e->getMessage(),"\n";} class H extends F{} $h=new H; var_dump((new ReflectionProperty('F','bar'))->getValue($h), (new ReflectionProperty('F','bar'))->isInitialized($h));
"##,
        r##"get bar string(3) "bar"
get p string(1) "p"
int(3)
Typed property F::$t must not be accessed before initialization
get t Value of type string returned from F::__get() must be compatible with unset property F::$t of type int

Warning: Undefined property: G::$u in Command line code on line 1
NULL
Typed property G::$t must not be accessed before initialization
get bar string(3) "bar"
bool(false)"##,
        0,
    );
}

#[test]
fn reflection_get_value_on_every_kind_of_property() {
    check(
        r##"class A{public readonly int $r; private ?int $n; protected $u; private static int $si; public int $h{get=>$this->h+1;} public int $w{set=>$value;} function __get($k){echo "[$k]";return 5;}} class B extends A{private int $n;} foreach([[A::class,'r'],[A::class,'n'],[A::class,'u'],[A::class,'h'],[A::class,'w'],[B::class,'n']] as [$c,$p]) foreach(['A','B'] as $oc) foreach(['getValue','getRawValue'] as $m) { try{ echo "$c $p $oc $m "; var_dump((new ReflectionProperty($c,$p))->$m(new $oc)); }catch(Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";} } class L{public int $a; public $b=2; function __construct(){$this->a=1;}} $l=(new ReflectionClass('L'))->newLazyGhost(function($o){$o->__construct();}); var_dump((new ReflectionProperty('L','a'))->getValue($l)); $l=(new ReflectionClass('L'))->newLazyGhost(function($o){}); try{(new ReflectionProperty('L','a'))->getValue($l);}catch(Error $e){echo $e->getMessage(),"\n";} class M{private $x=1; function __get($n){echo "g"; return (new ReflectionProperty('M','x'))->getValue($this);} function un(){unset($this->x);return $this;}} var_dump((new ReflectionProperty('M','x'))->getValue((new M)->un())); $w=(new ReflectionClass('L'))->newInstanceWithoutConstructor(); try{(new ReflectionProperty('L','a'))->getValue($w);}catch(Error $e){echo $e->getMessage(),"\n";} $dy=new stdClass; $dy->q=1; $rp=new ReflectionProperty($dy,'q'); unset($dy->q); var_dump($rp->getValue($dy));"##,
        r##"A r A getValue Error: Typed property A::$r must not be accessed before initialization
A r A getRawValue Error: Typed property A::$r must not be accessed before initialization
A r B getValue Error: Typed property A::$r must not be accessed before initialization
A r B getRawValue Error: Typed property A::$r must not be accessed before initialization
A n A getValue Error: Typed property A::$n must not be accessed before initialization
A n A getRawValue Error: Typed property A::$n must not be accessed before initialization
A n B getValue Error: Typed property A::$n must not be accessed before initialization
A n B getRawValue Error: Typed property A::$n must not be accessed before initialization
A u A getValue NULL
A u A getRawValue NULL
A u B getValue NULL
A u B getRawValue NULL
A h A getValue Error: Typed property A::$h must not be accessed before initialization
A h A getRawValue Error: Typed property A::$h must not be accessed before initialization
A h B getValue Error: Typed property A::$h must not be accessed before initialization
A h B getRawValue Error: Typed property A::$h must not be accessed before initialization
A w A getValue Error: Typed property A::$w must not be accessed before initialization
A w A getRawValue Error: Typed property A::$w must not be accessed before initialization
A w B getValue Error: Typed property A::$w must not be accessed before initialization
A w B getRawValue Error: Typed property A::$w must not be accessed before initialization
B n A getValue ReflectionException: Given object is not an instance of the class this property was declared in
B n A getRawValue ReflectionException: Given object is not an instance of the class this property was declared in
B n B getValue Error: Typed property B::$n must not be accessed before initialization
B n B getRawValue Error: Typed property B::$n must not be accessed before initialization
int(1)
Typed property L::$a must not be accessed before initialization
g
Warning: Undefined property: M::$x in Command line code on line 1
NULL
Typed property L::$a must not be accessed before initialization

Warning: Undefined property: stdClass::$q in Command line code on line 1
NULL"##,
        0,
    );
}

#[test]
fn offset_exists_by_name_answers_for_the_key() {
    check(
        r##"class X extends ArrayObject{} class Y extends ArrayObject{ function offsetExists($k):bool{echo "[oe]";return parent::offsetExists($k);} } foreach (['ArrayObject','ArrayIterator','X','Y'] as $c){ $o=new $c(['n'=>null,'v'=>1,'z'=>0]); foreach(['n','v','z','q'] as $k){ echo $c,$k,' '; var_dump($o->offsetExists($k),isset($o[$k]),empty($o[$k]),$o[$k]??'D'); } } $p=new stdClass; $p->n=null; $o=@new ArrayObject($p); var_dump($o->offsetExists('n'),isset($o['n'])); $o=new ArrayObject(['n'=>null],2); var_dump(isset($o->n),$o->offsetExists('n'),call_user_func([$o,'offsetExists'],'n'),(new ReflectionMethod($o,'offsetExists'))->invoke($o,'n')); $o=new SplFixedArray(2); var_dump($o->offsetExists(0),isset($o[0]));"##,
        r##"ArrayObjectn bool(true)
bool(false)
bool(true)
string(1) "D"
ArrayObjectv bool(true)
bool(true)
bool(false)
int(1)
ArrayObjectz bool(true)
bool(true)
bool(true)
int(0)
ArrayObjectq bool(false)
bool(false)
bool(true)
string(1) "D"
ArrayIteratorn bool(true)
bool(false)
bool(true)
string(1) "D"
ArrayIteratorv bool(true)
bool(true)
bool(false)
int(1)
ArrayIteratorz bool(true)
bool(true)
bool(true)
int(0)
ArrayIteratorq bool(false)
bool(false)
bool(true)
string(1) "D"
Xn bool(true)
bool(false)
bool(true)
string(1) "D"
Xv bool(true)
bool(true)
bool(false)
int(1)
Xz bool(true)
bool(true)
bool(true)
int(0)
Xq bool(false)
bool(false)
bool(true)
string(1) "D"
Yn [oe][oe][oe][oe]bool(true)
bool(true)
bool(true)
string(1) "D"
Yv [oe][oe][oe][oe]bool(true)
bool(true)
bool(false)
int(1)
Yz [oe][oe][oe][oe]bool(true)
bool(true)
bool(true)
int(0)
Yq [oe][oe][oe][oe]bool(false)
bool(false)
bool(true)
string(1) "D"
bool(true)
bool(false)
bool(false)
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)"##,
        0,
    );
}

#[test]
fn isset_on_array_object_wants_a_value() {
    check(
        r##"$o=new ArrayObject(['a'=>['b'=>null,'c'=>1],'n'=>null]); $h=new stdClass; $h->o=$o; var_dump(isset($o['a']['b']),isset($o['a']['c']),isset($h->o['n']),isset($h->o['a']['c']),empty($h->o['n']),$o['n']??'d',$h->o['n']??'d',$o['a']['b']??'d'); var_dump(array_key_exists('n',(array)$o)); class Z extends ArrayObject{function offsetExists(mixed $k):bool{return parent::offsetExists($k);}} $z=new Z(['n'=>null]); var_dump(isset($z['n']),$z['n']??'d',empty($z['n'])); $r=new RecursiveArrayIterator(['n'=>null]); var_dump($r->offsetExists('n'),isset($r['n'])); var_dump(get_class_methods('ArrayObject')===get_class_methods(new ArrayObject), in_array('__dimIsset',get_class_methods('ArrayObject')),method_exists('ArrayObject','__dimIsset'));"##,
        r##"bool(false)
bool(true)
bool(false)
bool(true)
bool(true)
string(1) "d"
string(1) "d"
string(1) "d"
bool(true)
bool(true)
string(1) "d"
bool(true)
bool(true)
bool(false)
bool(true)
bool(false)
bool(false)"##,
        0,
    );
}

#[test]
fn isset_through_a_property_holding_an_array_access() {
    check(
        r##"class AA implements ArrayAccess{public $r; function __construct($r=true){$this->r=$r;} function offsetExists($k):bool{echo "E";return $this->r;} function offsetGet($k):mixed{echo "G";return ['c'=>1,'n'=>null];} function offsetSet($k,$v):void{echo "S";} function offsetUnset($k):void{echo "U";}}
class Mg{private $o; protected $p; public $u; function __construct(){$this->o=new AA;$this->p=new AA;unset($this->u);} function in(){var_dump(isset($this->o['a']),isset($this->p['a']['c']));} function __get($n){echo "[get $n]";return new AA;} function __isset($n){echo "[isset $n]";return true;} function __unset($n){echo "[unset $n]";}}
class Pv{private $o; function __construct(){$this->o=new AA;}} class Go{private $o; function __construct(){$this->o=new AA;} function __get($n){echo "[get $n]";return new AA;}}
$show=function($l,$f){echo $l,' ';try{var_dump($f());}catch(Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}};
$n='o'; foreach(['Mg','Pv','Go'] as $c) foreach(['o','p','u'] as $n){ $h=new $c; $show("$c $n i",fn()=>isset($h->{$n}['a'])); $show('ii',fn()=>isset($h->$n['a']['c'])); $show('e',fn()=>empty($h->$n['a'])); $show('ee',fn()=>empty($h->$n['a']['n'])); $show('s',fn()=>[isset($h->o['a']),isset($h->o['a']['c']),isset($h->p['a']),isset($h->u['a']),empty($h->o['a']['c'])]); $show('nc',fn()=>$h->o['a']['zz']??'d'); } (new Mg)->in();
$h=new stdClass; $h->f=new AA(false); $h->l=['x'=>['y'=>new AA],'n'=>null,'s'=>'str','std'=>new stdClass]; $h->d=new stdClass; $h->d->o=new AA;
$show(1,fn()=>[isset($h->f['a']),isset($h->f['a']['c']),empty($h->f['a']['c'])]); $show(2,fn()=>[isset($h->l['x']['y']['a']),isset($h->l['x']['y']['a']['c']),empty($h->l['x']['y']['a']['n']),isset($h->l['x']['y'][null]),isset($h->l['x']['y'][1.5])]); $show(3,fn()=>isset($h->l['std']['a'])); $show(4,fn()=>[isset($h->l['n']['a']),isset($h->l['s'][1]),isset($h->l['s'][9]),isset($h->l['zz']['a'])]); $show(5,fn()=>isset($h->l[[]]['a'])); $show(6,fn()=>[isset($h->d->o['a']),isset($h->d->o['a']['c']),isset($h->l['x']['y']->r)]); $show(7,fn()=>isset($h->l[null]['a'])); $show(9,fn()=>isset($h->l['x'][[]]['a'])); $show(10,fn()=>[$h->f['a']??'d',$h->l['x']['y']['a']['c']??'d']); $r=&$h->o2; $r=new AA; $show(11,fn()=>isset($h->o2['a'])); $show(12,fn()=>isset($h->d['a'])); $sx=simplexml_load_string('<a><b c="1"/></a>'); $h->x=$sx; $show(13,fn()=>[isset($h->x->b['c']),isset($h->x->b['q']),isset($h->x->q['c'])]);"##,
        r##"Mg o i [isset o][get o]Ebool(true)
ii [isset o][get o]EGbool(true)
e [isset o][get o]EGbool(false)
ee [isset o][get o]EGbool(true)
s [isset o][get o]E[isset o][get o]EG[isset p][get p]E[isset u][get u]E[isset o][get o]EGarray(5) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
  [3]=>
  bool(true)
  [4]=>
  bool(false)
}
nc [isset o][get o]EGstring(1) "d"
Mg p i [isset p][get p]Ebool(true)
ii [isset p][get p]EGbool(true)
e [isset p][get p]EGbool(false)
ee [isset p][get p]EGbool(true)
s [isset o][get o]E[isset o][get o]EG[isset p][get p]E[isset u][get u]E[isset o][get o]EGarray(5) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
  [3]=>
  bool(true)
  [4]=>
  bool(false)
}
nc [isset o][get o]EGstring(1) "d"
Mg u i [isset u][get u]Ebool(true)
ii [isset u][get u]EGbool(true)
e [isset u][get u]EGbool(false)
ee [isset u][get u]EGbool(true)
s [isset o][get o]E[isset o][get o]EG[isset p][get p]E[isset u][get u]E[isset o][get o]EGarray(5) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
  [3]=>
  bool(true)
  [4]=>
  bool(false)
}
nc [isset o][get o]EGstring(1) "d"
Pv o i bool(false)
ii bool(false)
e bool(true)
ee bool(true)
s array(5) {
  [0]=>
  bool(false)
  [1]=>
  bool(false)
  [2]=>
  bool(false)
  [3]=>
  bool(false)
  [4]=>
  bool(true)
}
nc string(1) "d"
Pv p i bool(false)
ii bool(false)
e bool(true)
ee bool(true)
s array(5) {
  [0]=>
  bool(false)
  [1]=>
  bool(false)
  [2]=>
  bool(false)
  [3]=>
  bool(false)
  [4]=>
  bool(true)
}
nc string(1) "d"
Pv u i bool(false)
ii bool(false)
e bool(true)
ee bool(true)
s array(5) {
  [0]=>
  bool(false)
  [1]=>
  bool(false)
  [2]=>
  bool(false)
  [3]=>
  bool(false)
  [4]=>
  bool(true)
}
nc string(1) "d"
Go o i [get o]Ebool(true)
ii [get o]EGbool(true)
e [get o]EGbool(false)
ee [get o]EGbool(true)
s [get o]E[get o]EG[get p]E[get u]E[get o]EGarray(5) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
  [3]=>
  bool(true)
  [4]=>
  bool(false)
}
nc [get o]EGstring(1) "d"
Go p i [get p]Ebool(true)
ii [get p]EGbool(true)
e [get p]EGbool(false)
ee [get p]EGbool(true)
s [get o]E[get o]EG[get p]E[get u]E[get o]EGarray(5) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
  [3]=>
  bool(true)
  [4]=>
  bool(false)
}
nc [get o]EGstring(1) "d"
Go u i [get u]Ebool(true)
ii [get u]EGbool(true)
e [get u]EGbool(false)
ee [get u]EGbool(true)
s [get o]E[get o]EG[get p]E[get u]E[get o]EGarray(5) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
  [3]=>
  bool(true)
  [4]=>
  bool(false)
}
nc [get o]EGstring(1) "d"
EEGbool(true)
bool(true)
1 EEEarray(3) {
  [0]=>
  bool(false)
  [1]=>
  bool(false)
  [2]=>
  bool(true)
}
2 EEGEGEEarray(5) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
  [3]=>
  bool(true)
  [4]=>
  bool(true)
}
3 Error: Cannot use object of type stdClass as array
4 array(4) {
  [0]=>
  bool(false)
  [1]=>
  bool(true)
  [2]=>
  bool(false)
  [3]=>
  bool(false)
}
5 TypeError: Cannot access offset of type array on array
6 EEGarray(3) {
  [0]=>
  bool(true)
  [1]=>
  bool(true)
  [2]=>
  bool(true)
}
7 
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 7
bool(false)
9 TypeError: Cannot access offset of type array on array
10 EEGarray(2) {
  [0]=>
  string(1) "d"
  [1]=>
  int(1)
}
11 Ebool(true)
12 Error: Cannot use object of type stdClass as array
13 array(3) {
  [0]=>
  bool(true)
  [1]=>
  bool(false)
  [2]=>
  bool(false)
}"##,
        0,
    );
}

#[test]
fn append_fetch_on_array_access() {
    check(
        r##"class AA implements ArrayAccess{public $d=[]; function offsetExists($k):bool{echo "E";return isset($this->d[$k]);} function offsetGet($k):mixed{echo "G",json_encode($k);return $this->d[$k]??null;} function offsetSet($k,$v):void{echo "S",json_encode($k);if($k===null)$this->d[]=$v;else $this->d[$k]=$v;} function offsetUnset($k):void{echo "U";}} class AR extends AA{function &offsetGet($k):mixed{echo "R",json_encode($k);if($k===null){$this->d[]=null;return $this->d[array_key_last($this->d)];}return $this->d[$k];}} class AO2 extends AA{function offsetGet($k):mixed{echo "O";return $this->d['o']??=new stdClass;}} function g(&$z){$z=1;} foreach(['AA','AR','AO2','ArrayObject','ArrayIterator','SplFixedArray','WeakMap','SplObjectStorage'] as $c) foreach(range(0,7) as $i){ $o=new $c; $h=new stdClass; $h->p=$o; try{ switch($i){case 0:$x=&$o[];$x=3;break;case 1:$o[]['k']=1;break;case 2:$o[][]=1;break;case 3:$o[]->z=1;break;case 4:g($o[]);break;case 5:$h->p[]['k']=1;break;case 6:$x=&$h->p[];$x=4;break;case 7:$h->p[][]=1;break;} echo " $c$i ",json_encode($o instanceof AA?$o->d:count($o)),"\n"; }catch(Throwable $e){echo " $c$i ",get_class($e),': ',$e->getMessage(),"\n";} } $s='abc'; try{$x=&$s[];}catch(Error $e){echo $e->getMessage(),"\n";} $q=function(){}; try{$x=&$q[];}catch(Error $e){echo $e->getMessage(),"\n";} $q=new stdClass; try{$x=&$q[];}catch(Error $e){echo $e->getMessage(),"\n";} try{$q[]['a']=1;}catch(Error $e){echo $e->getMessage(),"\n";}"##,
        r##"Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA0 []
Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA1 []
Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA2 []
Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA3 Error: Attempt to assign property "z" on null
Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA4 []
Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA5 []
Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA6 []
Gnull
Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1

Notice: Indirect modification of overloaded element of AA has no effect in Command line code on line 1
 AA7 []
Rnull AR0 [3]
Rnull AR1 [{"k":1}]
Rnull AR2 [[1]]
Rnull AR3 Error: Attempt to assign property "z" on null
Rnull AR4 [1]
Rnull AR5 [{"k":1}]
Rnull AR6 [4]
Rnull AR7 [[1]]
O AO20 {"o":{}}
O AO21 Error: Cannot use object of type stdClass as array
O AO22 Error: Cannot use object of type stdClass as array
O AO23 {"o":{"z":1}}
O AO24 {"o":{}}
O AO25 Error: Cannot use object of type stdClass as array
O AO26 {"o":{}}
O AO27 Error: Cannot use object of type stdClass as array

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject0 0

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject1 0

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject2 0

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject3 Error: Attempt to assign property "z" on null

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject4 0

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject5 0

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject6 0

Notice: Indirect modification of overloaded element of ArrayObject has no effect in Command line code on line 1
 ArrayObject7 0

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator0 0

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator1 0

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator2 0

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator3 Error: Attempt to assign property "z" on null

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator4 0

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator5 0

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator6 0

Notice: Indirect modification of overloaded element of ArrayIterator has no effect in Command line code on line 1
 ArrayIterator7 0
 SplFixedArray0 Error: [] operator not supported for SplFixedArray
 SplFixedArray1 Error: [] operator not supported for SplFixedArray
 SplFixedArray2 Error: [] operator not supported for SplFixedArray
 SplFixedArray3 Error: [] operator not supported for SplFixedArray
 SplFixedArray4 Error: [] operator not supported for SplFixedArray
 SplFixedArray5 Error: [] operator not supported for SplFixedArray
 SplFixedArray6 Error: [] operator not supported for SplFixedArray
 SplFixedArray7 Error: [] operator not supported for SplFixedArray
 WeakMap0 Error: Cannot append to WeakMap
 WeakMap1 Error: Cannot append to WeakMap
 WeakMap2 Error: Cannot append to WeakMap
 WeakMap3 Error: Cannot append to WeakMap
 WeakMap4 Error: Cannot append to WeakMap
 WeakMap5 Error: Cannot append to WeakMap
 WeakMap6 Error: Cannot append to WeakMap
 WeakMap7 Error: Cannot append to WeakMap
 SplObjectStorage0 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
 SplObjectStorage1 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
 SplObjectStorage2 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
 SplObjectStorage3 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
 SplObjectStorage4 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
 SplObjectStorage5 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
 SplObjectStorage6 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
 SplObjectStorage7 TypeError: SplObjectStorage::offsetGet(): Argument #1 ($object) must be of type object, null given
[] operator not supported for strings
Cannot use object of type Closure as array
Cannot use object of type stdClass as array
Cannot use object of type stdClass as array"##,
        0,
    );
}

#[test]
fn append_fetch_on_spl_fixed_array() {
    check(
        r##"$f=new SplFixedArray(2); foreach([1,2,3,4,5] as $i) try{ switch($i){case 1:$x=&$f[null];break;case 3:$f[null][1]=1;break;case 4:$f[][1]=2;break;case 5: function t(&$q){echo "in\n";} t($f[]);} echo "ok$i\n"; }catch(Throwable $e){echo $i,get_class($e),$e->getMessage(),"\n";}"##,
        r##"1TypeErrorCannot access offset of type null on SplFixedArray
ok2
3TypeErrorCannot access offset of type null on SplFixedArray
4Error[] operator not supported for SplFixedArray
5Error[] operator not supported for SplFixedArray"##,
        0,
    );
}

#[test]
fn fixed_array_cast() {
    check(
        r##"class SF extends SplFixedArray{public $p=1;protected $q=2;private $r=3;} $s=new SF(1); $s->d=5; var_dump(json_encode(array_map("bin2hex", array_map("strval", array_keys((array)$s)))), count((array)$s)); $f=new SplFixedArray(1); $f[0]=[1]; foreach((array)$f as $k=>$v) var_dump($k,$v); $x=(array)$f; $x[0]=9; var_dump($f[0]); settype($f,'array'); var_dump($f);"##,
        r##"Deprecated: Creation of dynamic property SF::$d is deprecated in Command line code on line 1
string(40) "["30","70","002a0071","0053460072","64"]"
int(5)
int(0)
array(1) {
  [0]=>
  int(1)
}
array(1) {
  [0]=>
  int(1)
}
array(1) {
  [0]=>
  array(1) {
    [0]=>
    int(1)
  }
}"##,
        0,
    );
}

#[test]
fn unserialize_numbers_a_custom_payload_after_the_outer_values() {
    check(
        r##"$c = fn($p, $cl) => 'C:' . strlen($cl) . ':"' . $cl . '":' . strlen($p) . ':{' . $p . '}'; $std = 'O:8:"stdClass":0:{}';
$u = unserialize('a:3:{i:0;' . $std . 'i:1;' . $c('x:i:0;r:2;;m:a:0:{}', 'ArrayObject') . 'i:2;r:2;}'); var_dump($u[2] === $u[0]);
$u = unserialize('a:2:{i:0;' . $c('i:0;:' . $std . ':r:4;', 'SplDoublyLinkedList') . 'i:1;r:4;}'); var_dump($u[0][0] === $u[1], $u[0][1] === $u[1]);
$u = unserialize('a:2:{i:0;' . $c('x:i:1;' . $std . ',i:3;;m:a:1:{s:1:"p";i:4;}', 'SplObjectStorage') . 'i:1;r:4;}'); var_dump($u[0]->contains($u[1]));
$in = $c('i:0;:i:9;', 'SplDoublyLinkedList'); $u = unserialize('a:2:{i:0;' . $c('i:0;:' . $in . ':i:8;', 'SplDoublyLinkedList') . 'i:1;R:6;}'); echo json_encode([count($u[0]), $u[0][1], $u[1]]), "\n";
try { var_dump(@unserialize('a:2:{i:0;' . $c('i:0;:i:', 'SplDoublyLinkedList') . 'i:1;i:1;}')); } catch (Exception $e) { echo get_class($e), $e->getMessage(), "\n"; }"##,
        r##"Deprecated: ArrayObject::unserialize(): Using an object as a backing array for ArrayObject is deprecated, as it allows violating class constraints and invariants in Command line code on line 2
bool(true)
bool(true)
bool(true)

Deprecated: Creation of dynamic property SplObjectStorage::$p is deprecated in Command line code on line 4

Deprecated: Method SplObjectStorage::contains() is deprecated since 8.5, use method SplObjectStorage::offsetExists() instead in Command line code on line 4
bool(true)
[2,8,9]
UnexpectedValueExceptionError at offset 5 of 7 bytes"##,
        0,
    );
}

#[test]
fn unserialize_escaped_strings() {
    check(
        r##"var_dump(unserialize('S:3:"a\\62c";')); var_dump(unserialize('a:1:{i:0;S:1:"x";}'));"##,
        r##"Deprecated: unserialize(): Unserializing the 'S' format is deprecated in Command line code on line 1
string(3) "abc"

Deprecated: unserialize(): Unserializing the 'S' format is deprecated in Command line code on line 1
array(1) {
  [0]=>
  string(1) "x"
}"##,
        0,
    );
}

#[test]
fn trait_aliases_come_before_their_method() {
    check(
        r##"trait A{function a1(){} function a2(){}} trait B{function b1(){} function a1(){} abstract function ab();} class C{ function own(){} use A,B{ A::a1 insteadof B; B::a1 as ba1; a2 as x2; A::a2 as protected x3; b1 as final; } function ab(){} function b2(){} } echo implode(',',get_class_methods('C')),"\n"; foreach((new ReflectionClass('C'))->getMethods() as $m) echo $m->name,' '; trait N{use A{a1 as n1;} function n(){}} class D{use N{n1 as d1; n as d2;}} echo "\n",implode(',',get_class_methods('D')),"\n",implode(',',get_class_methods('N')); class P1{function a1(){} function z(){}} class Q1 extends P1{ use A{a1 as z; a1 as k;} function a2(){} } echo "\n",implode(',',get_class_methods('Q1')); trait T1{function f(){return __FUNCTION__;}} class R1{use T1{f as private g; f as h;} function t(){return $this->g().$this->h().$this->f();}} echo "\n",(new R1)->t(),implode(',',get_class_methods('R1')); class R2{ use T1{f as protected;} use A{a1 as aa;} } echo "\n",implode(',',get_class_methods('R2')),count((new ReflectionClass('R2'))->getMethods());"##,
        r##"own,ab,b2,a1,x2,a2,b1,ba1
own ab b2 a1 x2 x3 a2 b1 ba1 
d2,n,d1,n1,a1,a2
n,n1,a1,a2
a2,z,k,a1
ffft,h,f
aa,a1,a24"##,
        0,
    );
}

#[test]
fn method_closure_attributes() {
    check(
        r##"#[Attribute(Attribute::TARGET_FUNCTION)] class F{} #[Attribute(Attribute::TARGET_METHOD)] class M{} class C{ #[F] #[M] function m(){} #[F] #[M] static function s(){} } #[F] #[M] function f(){} $cl=#[F] #[M] function(){}; foreach([[new C,'m'](...),C::s(...),f(...),$cl,(new C)->m(...),Closure::fromCallable([new C,'m'])] as $i=>$c) foreach(['F','M'] as $n) { try{ echo $i,$n,' ',get_class((new ReflectionFunction($c))->getAttributes($n)[0]->newInstance()),' ',(new ReflectionFunction($c))->getAttributes($n)[0]->getTarget(),"\n"; }catch(Error $e){echo $e->getMessage(),"\n";} }"##,
        r##"0F Attribute "F" cannot target method (allowed targets: function)
0M M 4
1F Attribute "F" cannot target method (allowed targets: function)
1M M 4
2F F 2
2M Attribute "M" cannot target function (allowed targets: method)
3F F 2
3M Attribute "M" cannot target function (allowed targets: method)
4F Attribute "F" cannot target method (allowed targets: function)
4M M 4
5F Attribute "F" cannot target method (allowed targets: function)
5M M 4"##,
        0,
    );
}

#[test]
fn caching_iterator_takes_the_inner_string_at_fetch() {
    check(
        r##"class MA extends ArrayIterator{function __toString(){return $this->key().':'.$this->current();}} $c=new CachingIterator(new MA([1,2,3]),CachingIterator::TOSTRING_USE_INNER); foreach($c as $v) var_dump((string)$c); $c=new CachingIterator(new MA([1,2]),CachingIterator::TOSTRING_USE_INNER); $c->rewind(); $c->next(); $c->next(); var_dump((string)$c); $c=new CachingIterator(new ArrayIterator([1,2]),CachingIterator::TOSTRING_USE_INNER); try{foreach($c as $v) var_dump((string)$c);}catch(Error $e){echo $e->getMessage();}"##,
        r##"string(3) "0:1"
string(3) "1:2"
string(3) "2:3"
string(0) ""
Object of class ArrayIterator could not be converted to string"##,
        0,
    );
}

#[test]
fn enum_backing_type_as_declared() {
    check(
        r##"enum A{} enum B:int{} enum C:string{} enum D:string{const X=1;} foreach(['A','B','C','D'] as $e){$r=new ReflectionEnum($e); echo $e,' ',$r->getBackingType()??'null',' ',var_export($r->isBacked(),true),"\n";}"##,
        r##"A null false
B int true
C string true
D string true"##,
        0,
    );
}

#[test]
fn a_quiet_walk_leaves_no_object_behind() {
    check(
        r##"class AA implements ArrayAccess{public $n; function __construct($n){$this->n=$n;} function offsetExists($k):bool{return true;} function offsetGet($k):mixed{return new self('t');} function offsetSet($k,$v):void{} function offsetUnset($k):void{} function __destruct(){echo "~{$this->n} ";}}
class P{public $n='P'; function __destruct(){echo "~P ";}}
class M{function __get($k){return $k=='s'?new P:new AA('m');} function __isset($k){return true;}}
$h=new stdClass; $h->o=new AA('o'); $h->l=['x'=>new AA('x')]; $h->p=new P;
var_dump(isset($h->o['a'])); $h->o=null; echo "|o\n"; var_dump(isset($h->l['x']['a'])); $h->l=null; echo "|l\n"; var_dump(empty($h->p->n)); try{isset($h->p['a']);}catch(Error $e){echo $e->getMessage(),"\n";} unset($e); $h->p=null; echo "|p\n";
$h->q=new AA('q'); unset($h->q['a']); $h->q=null; echo "|u\n"; $h->z=new AA('z'); isset($h->z['a']); echo "end\n";"##,
        r##"bool(true)
~o |o
bool(true)
~x |l
bool(false)
Cannot use object of type P as array
~P |p
~q |u
end
~z"##,
        0,
    );
}

#[test]
fn unserialize_says_escaped_strings_where_they_are_read() {
    check(
        r##"set_error_handler(function ($n, $s) { if (str_starts_with($s, 'unserialize()')) echo "DEP\n"; return true; }); class U implements Serializable { function serialize() { return ''; } function unserialize($d) { echo "in U\n"; } } $r = unserialize('a:2:{i:0;S:1:"x";i:1;C:1:"U":0:{}}'); echo count($r), "\n"; class V implements Serializable { function serialize() { return ''; } function unserialize($d) { throw new Exception('V'); } } foreach(['a:2:{i:0;S:1:"x";i:1;C:1:"V":0:{}}','a:2:{i:0;C:1:"V":0:{}i:1;S:1:"x";}','a:2:{i:0;S:1:"x";i:1;s:2:"C:";}'] as $s) try{ var_dump(unserialize($s)); }catch(Exception $e){echo $e->getMessage(),"\n";}"##,
        r##"DEP
in U
2
DEP
V
V
DEP
array(2) {
  [0]=>
  string(1) "x"
  [1]=>
  string(2) "C:"
}"##,
        0,
    );
}

#[test]
fn unserialize_says_escaped_strings_before_a_failure() {
    check(
        r##"set_error_handler(function ($n, $s) { echo $n === E_DEPRECATED ? "DEP\n" : "WARN\n"; return true; }); var_dump(unserialize('a:2:{i:0;S:1:"x";i:1;X}')); var_dump(unserialize('S:1:"x"')); var_dump(unserialize('S:3:"\\61b";'));"##,
        r##"DEP
WARN
bool(false)
WARN
bool(false)
WARN
bool(false)"##,
        0,
    );
}

#[test]
fn reflection_get_value_of_a_write_only_property() {
    check(
        r##"class A { public $o; public int $v { set { $this->o = $value; } } public $w { set { $this->o = $value; } } public int $b { set { $this->b = $value; } } } foreach(['v','w','b'] as $p) foreach(['getValue','getRawValue'] as $m) try { var_dump((new ReflectionProperty('A', $p))->$m(new A)); } catch (Error $e) { echo $p,$m,get_class($e), ': ', $e->getMessage(), "\n"; }"##,
        r##"vgetValueError: Property A::$v is write-only
vgetRawValueError: Property A::$v is write-only
wgetValueError: Property A::$w is write-only
wgetRawValueError: Property A::$w is write-only
bgetValueError: Typed property A::$b must not be accessed before initialization
bgetRawValueError: Typed property A::$b must not be accessed before initialization"##,
        0,
    );
}

#[test]
fn isset_through_get_with_keys_that_are_no_offsets() {
    check(
        r##"class M { function __get($n) { return ['x' => ['a' => 1], 'o' => new stdClass, 's'=>'abc']; } function __isset($n){return true;} } class M2{function __get($n) { return ['x' => ['a' => 1], 'o' => new stdClass]; }} foreach([new M,new M2] as $m) foreach([[[],'a'],['o','a'],['x',[]],['x',null],['x',1.5],['s',1],['nn','a']] as [$a,$b]) { try { var_dump(isset($m->p[$a][$b])); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } try { var_dump(empty($m->p[$a][$b])); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }"##,
        r##"TypeError: Cannot access offset of type array on array
TypeError: Cannot access offset of type array on array
Error: Cannot use object of type stdClass as array
Error: Cannot use object of type stdClass as array
TypeError: Cannot access offset of type array in isset or empty
TypeError: Cannot access offset of type array in isset or empty

Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
bool(false)

Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
bool(true)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
bool(false)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
bool(true)
bool(true)
bool(false)
bool(false)
bool(true)
TypeError: Cannot access offset of type array on array
TypeError: Cannot access offset of type array on array
Error: Cannot use object of type stdClass as array
Error: Cannot use object of type stdClass as array
TypeError: Cannot access offset of type array in isset or empty
TypeError: Cannot access offset of type array in isset or empty

Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
bool(false)

Deprecated: Using null as an array offset is deprecated, use an empty string instead in Command line code on line 1
bool(true)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
bool(false)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)"##,
        0,
    );
}

#[test]
fn reflection_virtual_properties_name_the_objects_class() {
    check(
        r##"class A{public $o; public int $v{set{$this->o=1;}} public int $g{get=>4;}} class B extends A{} foreach(['A','B'] as $k) foreach(['v','g'] as $p) foreach(['A',$k] as $d) foreach(['getValue','getRawValue'] as $m) try{echo "$k$p$d$m ";var_dump((new ReflectionProperty($d,$p))->$m(new $k));}catch(Error $e){echo $e->getMessage(),"\n";}
$h=new stdClass; $h->l=['s'=>'str','i'=>5,'a'=>[1.5=>'q'],'o'=>new ArrayObject([1])]; foreach([['s',0,0],['s',0,1],['s','x',0],['i',0,0],['a',1,0],['a',1,5],['o',0,0]] as [$a,$b,$c]){ var_dump(isset($h->l[$a][$b][$c]),empty($h->l[$a][$b][$c])); }"##,
        r##"AvAgetValue Property A::$v is write-only
AvAgetRawValue Property A::$v is write-only
AvAgetValue Property A::$v is write-only
AvAgetRawValue Property A::$v is write-only
AgAgetValue int(4)
AgAgetRawValue Must not read from virtual property A::$g
AgAgetValue int(4)
AgAgetRawValue Must not read from virtual property A::$g
BvAgetValue Property B::$v is write-only
BvAgetRawValue Property B::$v is write-only
BvBgetValue Property B::$v is write-only
BvBgetRawValue Property B::$v is write-only
BgAgetValue int(4)
BgAgetRawValue Must not read from virtual property B::$g
BgBgetValue int(4)
BgBgetRawValue Must not read from virtual property B::$g

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 2
bool(true)
bool(false)
bool(false)
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)
bool(true)
bool(false)
bool(false)
bool(true)
bool(false)
bool(true)"##,
        0,
    );
}
