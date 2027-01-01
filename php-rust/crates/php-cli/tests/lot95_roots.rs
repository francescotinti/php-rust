//! S-195, lot 95: compound assignment, isset and ?? through an ArrayAccess or a property path, constant expressions printed as
//! written, typed references, siblings' protected members, CSV escapes, numeric-string offsets, enum statics,
//! Closure::getCurrent(), lone references, data: URIs, reflection calls. Expected output and exit code = PHP 8.5.7.
//! Generato con assistenza AI (Claude Opus 5.6).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn form_aa2_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ $o->d['in']=new A;$o->d['in']->d['k']=new P;$o['in']['k']->p .= 'x';var_dump($o->d['in']->d['k']->p); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[get 'in'][get 'k']string(2) "ax"
|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_concat_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ $o['k']->p .= 'x'; }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[get 'k']|{"p":"ax","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_coal_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ $o['k']->u ??= 7; }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[ex 'k'][get 'k'][get 'k']|{"p":"a","n":1,"a":[1],"u":7,"q":null}"###,
        0,
    );
}

#[test]
fn form_isset_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ var_dump(isset($o['k']->p), $o['k']->p ?? 1); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[ex 'k'][get 'k'][ex 'k'][get 'k']bool(true)
string(1) "a"
|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_order_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ function g($s){echo "<$s>";return $s;} $o[g('k')]->{g('p')} .= g('x'); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"<k><p><x>[get 'k']|{"p":"ax","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_prop_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ $h=new stdClass;$h->o=$o;$h->o['k']->p .= 'x';$h->o['k']->n++; }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[get 'k'][get 'k']|{"p":"ax","n":2,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_hook_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ class HK{public $v=1;public $h{get{echo "[g]";return $this->v;}set($z){echo "[s]";$this->v=$z;}}}$o->d['h']=new HK;$o['h']->h += 4;$o['h']->h++;var_dump($o->d['h']->v); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[get 'h'][g][s][get 'h'][g][s]int(6)
|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_magic_a() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];
try{ $o['m']->p .= 'x'; var_dump($o['m']->p); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[get 'm'][__get p][__set p][get 'm'][__get p]string(2) "mx"
|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_h2_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ $hh->h ??= new P;$n='h';var_dump(isset($hh->$n),empty($hh->$n));var_dump(($hh->$n ?? 'no')->p);var_dump($hh->$n->p ?? 'no'); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
"###,
        r###"[hg][hg][hg]bool(true)
bool(false)
[hg]string(1) "a"
[hg]string(1) "a""###,
        0,
    );
}

#[test]
fn form_h4_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ $n='b';class H9{public $b=5{get{echo "[gb]";return $this->b;}}public int $v{get{echo "[gv]";return 3;}}} $q=new H9;$q->$n .= 'y';$w=[$q];$w[0]->b++;var_dump($q->b,isset($w[0]->v),empty($w[0]->v),$w[0]->v??0,$q->v??0);try{$w[0]->v++;}catch(Error $e){echo $e->getMessage();}$q->b ??= 1;$q->v ??= 1; }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
"###,
        r###"[gb][gb]
Deprecated: Increment on non-numeric string is deprecated, use str_increment() instead in Command line code on line 2
[gb][gv][gv][gv][gv]string(2) "5z"
bool(true)
bool(false)
int(3)
int(3)
[gv]Property H9::$v is read-only[gb][gv]"###,
        0,
    );
}

#[test]
fn form_hh1_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ $hh->h->p .= 'x';$hh->h->n++;echo json_encode($hh->v); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[hg][hg]{"p":"ax","n":2,"a":[1],"u":null,"q":null}|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_mg1_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ $mg->p->p .= 'x';$mg->p->n++;echo json_encode($mg->s['p']); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[__get p][__get p]{"p":"ax","n":2,"a":[1],"u":null,"q":null}|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_k12_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ class RA implements ArrayAccess{public $d=[];function offsetExists($k):bool{return isset($this->d[$k]);}function &offsetGet($k):mixed{echo "[&get $k]";return $this->d[$k];}function offsetSet($k,$v):void{echo "[set]";$this->d[$k]=$v;}function offsetUnset($k):void{}} $r=new RA;$r->d=['a'=>['b'=>'c','o'=>new P],'n'=>1,'s'=>'q'];$h=new stdClass;$h->r=$r;$h->r['a']['b'] .= 'x';$h->r['n']++;$h->r['s'] .= 't';$r['a']['o']->p .= 'x';$h->r['a']['new'][] = 5;$h->r['a']['m'] ??= 8;echo json_encode($r->d); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[&get a][&get n][&get s][set][&get a][&get a][&get a][&get a]{"a":{"b":"cx","o":{"p":"ax","n":1,"a":[1],"u":null,"q":null},"new":[5],"m":8},"n":2,"s":"qt"}|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_k25_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ class I{public $v=['p'=>1];function __isset($n){echo "[is $n]";return isset($this->v[$n]);}function __get($n){echo "[g $n]";return $this->v[$n]??null;}function __set($n,$x){echo "[s $n]";$this->v[$n]=$x;}} $i=new I;$o->d['i']=$i;var_dump(isset($o['i']->p),isset($o['i']->no),empty($o['i']->p));$o['i']->p ??= 2;$o['i']->no ??= 3;$o['i']->p += 5;$o['i']->p++;$w=[$i];$w[0]->p ??= 1;$w[0]->q ??= 1;echo json_encode($i->v); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[ex 'i'][get 'i'][is p][ex 'i'][get 'i'][is no][ex 'i'][get 'i'][is p][g p]bool(true)
bool(false)
bool(false)
[ex 'i'][get 'i'][is p][g p][ex 'i'][get 'i'][is no][get 'i'][s no][get 'i'][g p][s p][get 'i'][g p][s p][is p][g p][is q][s q]{"p":7,"no":3,"q":1}|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_l1_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ $h=new stdClass;$h->o=$o;$h->o['s'] .= 'y';$h->o['q']++;echo json_encode($o->d); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
echo "|",json_encode($o->d['k']),"\n";
"###,
        r###"[get 's'][set 's'][get 'q']
Notice: Indirect modification of overloaded element of A has no effect in Command line code on line 2
{"k":{"p":"a","n":1,"a":[1],"u":null,"q":null},"m":{},"t":{"i":5,"r":1},"s":"stry","arr":{"x":{"p":"a","n":1,"a":[1],"u":null,"q":null}}}|{"p":"a","n":1,"a":[1],"u":null,"q":null}"###,
        0,
    );
}

#[test]
fn form_q1_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ class R{public readonly array $a;public readonly int $r;public private(set) int $ps=1;public protected(set) ?int $pr=2;function init($n,$v){$this->$n=$v;return $this;}function pth($v){$w=[$this];$w[0]->r=$v;$w[0]->ps=9;} function __clone(){$n='r';$this->$n=99;}}
$x=new R;$w=[$x];foreach(['ps','pr','r'] as $n){try{$w[0]->$n=5;echo "wrote\n";}catch(Error $e){echo $e->getMessage(),"\n";}try{$x->$n=5;echo "wrote\n";}catch(Error $e){echo $e->getMessage(),"\n";}try{$x->$n++;echo "wrote\n";}catch(Error $e){echo $e->getMessage(),"\n";}}
$x->init('r','4');try{$x->init('r',5);}catch(Error $e){echo $e->getMessage(),"\n";}try{$x->pth(3);}catch(Error $e){echo $e->getMessage(),"\n";}$y=new R;$y->pth(3);try{$y->init('r','zz');}catch(Error $e){echo $e->getMessage(),"\n";}$c=clone $y;var_dump($c->r,$y->ps,$y->r);$z=new R;try{$z->init('r','zz');}catch(Error $e){echo $e->getMessage(),"\n";}$z->init('r',1);var_dump($z->r); }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
"###,
        r###"Cannot modify private(set) property R::$ps from global scope
Cannot modify private(set) property R::$ps from global scope
Cannot modify private(set) property R::$ps from global scope
Cannot modify protected(set) property R::$pr from global scope
Cannot modify protected(set) property R::$pr from global scope
Cannot modify protected(set) property R::$pr from global scope
Cannot modify protected(set) readonly property R::$r from global scope
Cannot modify protected(set) readonly property R::$r from global scope
Typed property R::$r must not be accessed before initialization
Cannot modify readonly property R::$r
Cannot modify readonly property R::$r
Cannot modify readonly property R::$r
int(99)
int(9)
int(3)
Cannot assign string to property R::$r of type int
int(1)"###,
        0,
    );
}

#[test]
fn form_q6_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ class V{public int $i=PHP_INT_MIN;private int $p=PHP_INT_MAX;function t(){$w=[$this];try{$w[0]->p++;}catch(Error $e){echo $e->getMessage(),"\n";}try{++$w[0]->p;}catch(Error $e){echo $e->getMessage(),"\n";}$n='i';try{$this->$n--;}catch(Error $e){echo $e->getMessage(),"\n";}try{$w[0]->i--;}catch(Error $e){echo $e->getMessage(),"\n";}}} (new V)->t(); enum EE{case A;} $w=[EE::A];try{$w[0]->name='x';}catch(Error $e){echo $e->getMessage(),"\n";}try{$w[0]->name.='x';}catch(Error $e){echo $e->getMessage(),"\n";}$e2=EE::A;$n='zz';try{$e2->$n=1;}catch(Error $e){echo $e->getMessage(),"\n";} }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
"###,
        r###"Cannot increment property V::$p of type int past its maximal value
Cannot increment property V::$p of type int past its maximal value
Cannot decrement property V::$i of type int past its minimal value
Cannot decrement property V::$i of type int past its minimal value
Cannot modify readonly property EE::$name
Cannot modify readonly property EE::$name
Cannot create dynamic property EE::$zz"###,
        0,
    );
}

#[test]
fn form_r1_b() {
    check(
        r###"class P{public $p='a';public $n=1;public $a=[1];public $u=null;public ?P $q=null;function __construct(){}} class A implements ArrayAccess{public $d=[];function offsetExists($k):bool{echo "[ex ",var_export($k,true),"]";return isset($this->d[$k]);}function offsetGet($k):mixed{echo "[get ",var_export($k,true),"]";return $this->d[$k]??null;}function offsetSet($k,$v):void{echo "[set ",var_export($k,true),"]";$this->d[$k]=$v;}function offsetUnset($k):void{echo "[un]";unset($this->d[$k]);}} class M{private $s=['p'=>'m'];function __get($n){echo "[__get $n]";return $this->s[$n]??null;}function __set($n,$v){echo "[__set $n]";$this->s[$n]=$v;}} class T{public int $i=5;public readonly int $r;function __construct(){$this->r=1;}} $o=new A;$o->d['k']=new P;$o->d['m']=new M;$o->d['t']=new T;$o->d['s']='str';$o->d['arr']=['x'=>new P];$k='k';$x=$o->d['k'];class MG{public $s;function __construct(){$this->s=['p'=>new P,'aa'=>null,'v'=>'z','arr'=>[1,2]];$this->s['aa']=new A;$this->s['aa']->d['k']=new P;}function __get($n){echo "[__get $n]";return $this->s[$n];}} $mg=new MG; class HH{public $v;public P $h{get{echo "[hg]";return $this->v;}} public A $ha{get{echo "[hag]";return $this->vv;}} public $vv;function __construct(){$this->v=new P;$this->vv=new A;$this->vv->d['k']=new P;}} $hh=new HH;
try{ $w=['t'=>$o->d['t']];try{$w['t']->r++;}catch(Error $e){echo $e->getMessage();}try{$w['t']->r=7;}catch(Error $e){echo $e->getMessage();}try{$w['t']->r.='7';}catch(Error $e){echo $e->getMessage();}var_dump($w['t']->r);$n='r';$q=$w['t'];try{$q->$n++;}catch(Error $e){echo $e->getMessage();}try{$q->$n=3;}catch(Error $e){echo $e->getMessage();}try{$q->r++;}catch(Error $e){echo $e->getMessage();} }catch(\Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}
"###,
        r###"Cannot modify readonly property T::$rCannot modify readonly property T::$rCannot modify readonly property T::$rint(1)
Cannot modify readonly property T::$rCannot modify readonly property T::$rCannot modify readonly property T::$r"###,
        0,
    );
}

#[test]
fn form_c3b_b() {
    check(
        r###"class T{public int $i=1;} $t=new T;$f=function(&$p){return $p='5';};var_dump($f($t->i));function &rr(){global $t;return $t->i;}$z=&rr();var_dump($z='15');if(($z='0')){echo 'T';}else echo 'F';while(($z='0')!==0){echo 'loop';break;}$u=1;$v=&$u;var_dump($v='5');
"###,
        r###"int(5)
int(15)
Fstring(1) "5""###,
        0,
    );
}

#[test]
fn form_c4a_b() {
    check(
        r###"abstract class A{protected $p='a';protected int $t=1;protected static $s='st';abstract function x();} class B extends A{protected $p='b';protected $only='o';protected static $s='bs';function x(){}} class D extends A{function x(){} function t(A $b){var_dump($b->p,$b->t,isset($b->p),empty($b->p),$b->p??'no');$b->p='w';$b->p.='z';$b->t++;$b->p=[1];$b->p[]=2;var_dump($b);foreach($b as $k=>$v)echo "$k\n";var_dump(array_keys(get_object_vars($b)),property_exists($b,'p'));unset($b->p);var_dump(isset($b->p));} function s(){var_dump(B::$s);B::$s='n';var_dump(B::$s,isset(B::$s));} function o($b){try{echo $b->only;}catch(Error $e){echo $e->getMessage(),"\n";}var_dump(isset($b->only),$b->only??'n');}} $d=new D;$d->t(new B);try{$d->s();}catch(Error $e){echo $e->getMessage(),"\n";}$d->o(new B);
"###,
        r###"string(1) "b"
int(1)
bool(true)
bool(false)
string(1) "b"
object(B)#2 (3) {
  ["p":protected]=>
  array(2) {
    [0]=>
    int(1)
    [1]=>
    int(2)
  }
  ["t":protected]=>
  int(2)
  ["only":protected]=>
  string(1) "o"
}
p
t
array(2) {
  [0]=>
  string(1) "p"
  [1]=>
  string(1) "t"
}
bool(true)
bool(false)
string(2) "bs"
string(1) "n"
bool(true)
Cannot access protected property B::$only
bool(false)
string(1) "n""###,
        0,
    );
}

#[test]
fn form_c6a_b() {
    check(
        r###"$a=['-0'=>'neg0',0=>'zero','00'=>'zz','0x0'=>'hex',-1=>'m1','-01'=>'m01',7=>'seven','07'=>'oct7','0b1'=>'bin','9223372036854775808'=>'big',PHP_INT_MAX=>'max',PHP_INT_MIN=>'min','-9223372036854775809'=>'sm','k'=>'kk','1_0'=>'us','0o7'=>'oo',1=>'one','-1x'=>'q',10=>'ten'];
echo "$a[0] $a[-0] $a[00] $a[0x0] $a[-1] $a[-01] $a[7] $a[07] $a[0b1] $a[9223372036854775807] $a[9223372036854775808] $a[-9223372036854775809] $a[-9223372036854775808] $a[k] $a[10]\n";echo <<<E
$a[0] $a[-0] $a[00] $a[0x0] $a[-1] $a[07] {$a[07]} {$a[0x0]} {$a[-0]}
E;echo "\n{$a[00]} {$a[0b1]} {$a[-1]} ${a[0]}\n";
"###,
        r###"Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 4
zero neg0 zz hex m1 m01 seven oct7 bin max big sm min kk ten
zero neg0 zz hex m1 oct7 seven zero zero
zero one m1 zero"###,
        0,
    );
}

#[test]
fn form_c8a_b() {
    check(
        r###"$f=function($n){return $n<2?1:$n*(Closure::getCurrent())($n-1);};var_dump($f(5));$g=fn()=>Closure::getCurrent();var_dump($g()===$g,$g() instanceof Closure);class Q{public $v=3;function m(){return function(){return [Closure::getCurrent(),$this->v];};}static function n(){return Closure::getCurrent();}} $q=(new Q)->m();$r=$q();var_dump($r[0]===$q,$r[1]);foreach([fn()=>Q::n(),fn()=>zed()] as $k=>$h){try{$h();}catch(Error $e){echo $e->getMessage(),"\n";}}function zed(){return Closure::getCurrent();}try{Closure::getCurrent();}catch(Error $e){echo $e->getMessage(),"\n";}$z=zed(...);try{$z();}catch(Error $e){echo $e->getMessage(),"\n";}var_dump(array_map(function($x){return Closure::getCurrent() instanceof Closure;},[1]));$c=(function(){yield Closure::getCurrent();});foreach($c() as $y)var_dump($y===$c);$b=Closure::bind($g,null);var_dump($b()===$b,$b()===$g);try{Closure::getCurrent(1);}catch(\Throwable $e){echo $e->getMessage(),"\n";}$i=function(){static $c=0;$c++;return $c<3?(Closure::getCurrent())():$c;};var_dump($i());
"###,
        r###"int(120)
bool(true)
bool(true)
bool(true)
int(3)
Current function is not a closure
Current function is not a closure
Current function is not a closure
Current function is not a closure
array(1) {
  [0]=>
  bool(true)
}
bool(true)
bool(true)
bool(false)
Closure::getCurrent() expects exactly 0 arguments, 1 given
int(3)"###,
        0,
    );
}

#[test]
fn form_c10a_b() {
    check(
        r###"foreach(['data:text/plain,hello%20w+x','data://text/plain;base64,SGVsbG8=','data:,x%2By','data:text/plain;charset=utf-8,z','data:nocomma','data:;base64,!!!','data:text/plain;base64,SGVs bG8=','data:bad;,x','data:text/html;foo=bar;base64,QQ==','data:base64,xx','DATA:,up','data:/x,y'] as $u){echo $u,"\n";var_dump(@file_get_contents($u),file_get_contents($u));}var_dump(file_get_contents('data:,abcdef',false,null,2,3),file("data:,a%0Ab%0Ac"),file("data:,a%0Ab%0A%0Ac",FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES),readfile('data:,rf'));var_dump(file('data:zzz'));
"###,
        r###"data:text/plain,hello%20w+x
string(9) "hello w x"
string(9) "hello w x"
data://text/plain;base64,SGVsbG8=
string(5) "Hello"
string(5) "Hello"
data:,x%2By
string(3) "x+y"
string(3) "x+y"
data:text/plain;charset=utf-8,z
string(1) "z"
string(1) "z"
data:nocomma

Warning: file_get_contents(data:nocomma): Failed to open stream: rfc2397: no comma in URL in Command line code on line 1
bool(false)
bool(false)
data:;base64,!!!

Warning: file_get_contents(data:;base64,!!!): Failed to open stream: rfc2397: unable to decode in Command line code on line 1
bool(false)
bool(false)
data:text/plain;base64,SGVs bG8=
string(5) "Hello"
string(5) "Hello"
data:bad;,x

Warning: file_get_contents(data:bad;,x): Failed to open stream: rfc2397: illegal media type in Command line code on line 1
bool(false)
bool(false)
data:text/html;foo=bar;base64,QQ==
string(1) "A"
string(1) "A"
data:base64,xx

Warning: file_get_contents(data:base64,xx): Failed to open stream: rfc2397: illegal media type in Command line code on line 1
bool(false)
bool(false)
DATA:,up

Warning: file_get_contents(DATA:,up): Failed to open stream: No such file or directory in Command line code on line 1
bool(false)
bool(false)
data:/x,y
string(1) "y"
string(1) "y"
rfstring(3) "cde"
array(3) {
  [0]=>
  string(2) "a
"
  [1]=>
  string(2) "b
"
  [2]=>
  string(1) "c"
}
array(3) {
  [0]=>
  string(1) "a"
  [1]=>
  string(1) "b"
  [2]=>
  string(1) "c"
}
int(2)

Warning: file(data:zzz): Failed to open stream: rfc2397: no comma in URL in Command line code on line 1
bool(false)"###,
        0,
    );
}

#[test]
fn form_c11a_b() {
    check(
        r###"class C{public $x;function __construct(&$x,$y=1){$x=9;$this->x=$x;}} $r=new ReflectionClass('C');$v=1;var_dump($r->newInstance($v)->x,$v);$a=[$v];var_dump($r->newInstanceArgs($a)->x,$a);$a=[&$v];var_dump($r->newInstanceArgs($a)->x,$v);var_dump($r->newInstanceArgs(['x'=>5])->x);$r->newInstance(1);$r->newInstance(x:3);class D{function __construct(array &...$z){}} (new ReflectionClass('D'))->newInstance([1],[2]);class E2 extends C{} (new ReflectionClass('E2'))->newInstance(1);set_error_handler(function($n,$m){throw new Exception($m);});try{$r->newInstance(1);}catch(Exception $e){echo $e->getMessage(),"\n";}
"###,
        r###"Warning: C::__construct(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1
int(9)
int(1)

Warning: C::__construct(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1
int(9)
array(1) {
  [0]=>
  int(1)
}
int(9)
int(9)

Warning: C::__construct(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1
int(9)

Warning: C::__construct(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1

Warning: C::__construct(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1

Warning: D::__construct(): Argument #1 must be passed by reference, value given in Command line code on line 1

Warning: D::__construct(): Argument #2 must be passed by reference, value given in Command line code on line 1

Warning: C::__construct(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1
C::__construct(): Argument #1 ($x) must be passed by reference, value given"###,
        0,
    );
}

#[test]
fn form_typed_elements() {
    check(
        r###"class T{public ?int $i=1; public string $s='a';} $t=new T; $a=['x'=>&$t->i,'n'=>['m'=>&$t->s],'p'=>5]; var_dump($a['x']='7',$a['n']['m']=12,$a['p']='q'); try{ $a['x']='zz'; }catch(TypeError $e){echo $e->getMessage(),"\n";} var_dump($t->i,$t->s); $a['new']=1; $a['x']=null; var_dump($t->i); $k='x'; $b=&$a; $b[$k]=3.0; var_dump($t->i);
"###,
        r###"int(7)
string(2) "12"
string(1) "q"
Cannot assign string to reference held by property T::$i of type ?int
int(7)
string(2) "12"
NULL
int(3)"###,
        0,
    );
}

#[test]
fn const_text_defaults() {
    check(
        r###"namespace N; const Z=3; interface I{const A=1;} class D implements I{const B=2; function m($a=self::B+Z,$b=new \ArrayObject([1,'x'=>2]),$c=I::A.'q',$d=\PHP_INT_MAX,$e=[self::B=>['k'=>-Z]],$f=Z?:4,$g=null??self::A,$h=!Z){}} foreach((new \ReflectionMethod('N\D','m'))->getParameters() as $p) echo $p,"\n";
"###,
        r###"Parameter #0 [ <optional> $a = self::B + N\Z ]
Parameter #1 [ <optional> $b = new \ArrayObject([0 => 1, 'x' => 2]) ]
Parameter #2 [ <optional> $c = \N\I::A . 'q' ]
Parameter #3 [ <optional> $d = PHP_INT_MAX ]
Parameter #4 [ <optional> $e = [self::B => ['k' => -N\Z]] ]
Parameter #5 [ <optional> $f = N\Z ?: 4 ]
Parameter #6 [ <optional> $g = self::A ]
Parameter #7 [ <optional> $h = !N\Z ]"###,
        0,
    );
}

#[test]
fn const_text_attributes() {
    check(
        r###"class X{function __construct(...$a){}} class C{const K='v'; #[X(self::K.'a',n: [1,2=>self::K],o: C::class)] function f(#[X(1+2,PHP_VERSION_ID>1)] $p){} #[X(static function(int $x=5){return $x;})] const Q=1; } $r=new ReflectionMethod('C','f'); echo $r->getAttributes()[0], $r->getParameters()[0]->getAttributes()[0], new ReflectionClassConstant('C','Q')->getAttributes()[0];
"###,
        r###"Attribute [ X ] {
  - Arguments [3] {
    Argument #0 [ 'va' ]
    Argument #1 [ n = [0 => 1, 2 => 'v'] ]
    Argument #2 [ o = 'C' ]
  }
}
Attribute [ X ] {
  - Arguments [2] {
    Argument #0 [ 3 ]
    Argument #1 [ true ]
  }
}
Attribute [ X ] {
  - Arguments [1] {
    Argument #0 [ Closure({closure:Command line code:1}) ]
  }
}"###,
        0,
    );
}

#[test]
fn attribute_scope() {
    check(
        r###"#[Attribute(Attribute::TARGET_ALL)] class X{public $a; function __construct(...$a){$this->a=$a;}} trait T{ #[X(__CLASS__,__TRAIT__,__FUNCTION__,__METHOD__)] function g(){} } class C{ use T; const K=7; #[X(__CLASS__,__FUNCTION__,__METHOD__,self::K)] function f(#[X(__FUNCTION__,self::class)] $p){} #[X(__CLASS__)] public $q; } #[X(__FUNCTION__,__CLASS__)] function fn1(){} $m=new ReflectionMethod('C','f'); foreach([$m,$m->getParameters()[0],new ReflectionProperty('C','q'),new ReflectionFunction('fn1'),new ReflectionMethod('C','g')] as $r) var_dump($r->getAttributes()[0]->getArguments());
"###,
        r###"array(4) {
  [0]=>
  string(1) "C"
  [1]=>
  string(1) "f"
  [2]=>
  string(4) "C::f"
  [3]=>
  int(7)
}
array(2) {
  [0]=>
  string(1) "f"
  [1]=>
  string(1) "C"
}
array(1) {
  [0]=>
  string(1) "C"
}
array(2) {
  [0]=>
  string(3) "fn1"
  [1]=>
  string(0) ""
}
array(4) {
  [0]=>
  string(1) "C"
  [1]=>
  string(1) "T"
  [2]=>
  string(1) "g"
  [3]=>
  string(4) "T::g"
}"###,
        0,
    );
}

#[test]
fn closure_names_in_traits() {
    check(
        r###"namespace N; trait T{ function a(){return function(){return __FUNCTION__;};} static function b(){return fn()=>fn()=>__FUNCTION__;} } class C{use T;} echo ((new C)->a())(),"\n",(C::b())()(),"\n"; class E{function a(){return function(){return __FUNCTION__;};}} echo ((new E)->a())(),"\n";
"###,
        r###"{closure:N\T::a():1}
{closure:{closure:N\T::b():1}:1}
{closure:N\E::a():1}"###,
        0,
    );
}

#[test]
fn reflection_invoke_args_abstract_first() {
    check(
        r###"abstract class A{abstract function foo(); function bar($x=1){return $x;}} class B extends A{function foo(){return 5;}} $m=new ReflectionMethod('A','foo'); foreach([[],[1],[true,1]] as $a){try{$m->invokeArgs(...$a);}catch(Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}} $n=new ReflectionMethod('A','bar'); foreach([[],[new B],[new B,[7]],[new B,[7],1],[1,[]]] as $a){try{var_dump($n->invokeArgs(...$a));}catch(Throwable $e){echo get_class($e),': ',$e->getMessage(),"\n";}}
"###,
        r###"ReflectionException: Trying to invoke abstract method A::foo()
ReflectionException: Trying to invoke abstract method A::foo()
ReflectionException: Trying to invoke abstract method A::foo()
ArgumentCountError: ReflectionMethod::invokeArgs() expects exactly 2 arguments, 0 given
ArgumentCountError: ReflectionMethod::invokeArgs() expects exactly 2 arguments, 1 given
int(7)
ArgumentCountError: ReflectionMethod::invokeArgs() expects exactly 2 arguments, 3 given
TypeError: ReflectionMethod::invokeArgs(): Argument #1 ($object) must be of type ?object, int given"###,
        0,
    );
}

#[test]
fn reflection_new_instance_by_ref() {
    check(
        r###"class C{function __construct(&$a,$b,&...$r){$a="new";}} $r=new ReflectionClass('C'); $x='o'; $r->newInstance($x,1); echo $x,"\n"; $r->newInstanceArgs([$x,1,2]); $r->newInstanceArgs([&$x,1]); echo $x,"\n";
"###,
        r###"Warning: C::__construct(): Argument #1 ($a) must be passed by reference, value given in Command line code on line 1
o

Warning: C::__construct(): Argument #1 ($a) must be passed by reference, value given in Command line code on line 1

Warning: C::__construct(): Argument #3 must be passed by reference, value given in Command line code on line 1
new"###,
        0,
    );
}

#[test]
fn string_offsets_that_are_not_canonical() {
    check(
        r###"$a=[0=>'z','-0'=>'m','0x0'=>'h','00'=>'d',-5=>'n','9223372036854775808'=>'big']; echo "$a[0] $a[-0] $a[0x0] $a[00] $a[-5] $a[9223372036854775808]\n"; $s='abc'; echo "$s[-1]\n";
"###,
        r###"z m h d n big
c"###,
        0,
    );
}

#[test]
fn csv_escape_and_enclosure() {
    check(
        r###"foreach([['a"b','c d',"e\\\"f"],['x','',"q,r"],["n\nl",'\\','"']] as $r){ foreach([['"','\\'],['"',''],["'",'\\'],['"','"']] as [$q,$e]){ $h=fopen('php://memory','w+'); var_dump(fputcsv($h,$r,',',$q,$e)); rewind($h); echo stream_get_contents($h); rewind($h); echo json_encode(fgetcsv($h,null,',',$q,$e)),"\n"; } }
"###,
        r###"int(20)
"a""b","c d","e\"f"
["a\"b","c d","e\\\"f"]
int(21)
"a""b","c d","e\""f"
["a\"b","c d","e\\\"f"]
int(17)
a"b,'c d','e\"f'
["a\"b","c d","e\\\"f"]
int(19)
"a"b","c d","e\"f"
["ab\"","c d","e\\f\""]
int(9)
x,,"q,r"
["x","","q,r"]
int(9)
x,,"q,r"
["x","","q,r"]
int(9)
x,,'q,r'
["x","","q,r"]
int(9)
x,,"q,r"
["x","","q,r"]
int(15)
"n
l","\",""""
["n\nl","\\\",\"\"\n"]
int(13)
"n
l",\,""""
["n\nl","\\","\""]
int(12)
'n
l','\',"
["n\nl","\\',\"\n"]
int(12)
"n
l",\,"""
["n\nl","\\","\"\n"]"###,
        0,
    );
}

#[test]
fn review_hook_further_down_the_path() {
    check(
        r###"class P{ public $p='a'; public $n=1; public $arr=[]; }
class H{ public $v; public P $h { get { echo "[get]"; return $this->v; } } function __construct(){ $this->v=new P; } 
 function inside(){ $l=[$this]; $l[0]->h->p='in'; $this->h->p.='!'; return $this->v->p; } }
$h=new H; $w=[$h]; $o=new stdClass; $o->h=$h; $ao=new ArrayObject([$h]);
foreach([fn()=>$w[0]->h->p='w', fn()=>$o->h->h->p='o', fn()=>$w[0]->h->n++, fn()=>$w[0]->h->p.='x', fn()=>$o->h->h->n+=2, fn()=>$w[0]->h->arr[]=1, fn()=>$o->h->h->arr['k']=1, fn()=>$ao[0]->h->p='ao', fn()=>$h->inside(), fn()=>$w[0]->h->p ??= 'c', fn()=>isset($w[0]->h->p), fn()=>$o->h->h->p ?? 'd'] as $i=>$f){ try{ echo $i,': '; var_dump($f()); }catch(Throwable $e){ echo get_class($e),': ',$e->getMessage(),"\n"; } }
echo json_encode($h->v),"\n";
"###,
        r###"0: [get]string(1) "w"
1: [get]string(1) "o"
2: [get]int(1)
3: [get]string(2) "ox"
4: [get]int(4)
5: [get]int(1)
6: [get]int(1)
7: [get]string(2) "ao"
8: [get][get]string(3) "in!"
9: [get]string(3) "in!"
10: [get]bool(true)
11: [get]string(3) "in!"
{"p":"in!","n":4,"arr":{"0":1,"k":1}}"###,
        0,
    );
}

#[test]
fn hook_steps_inside_their_own_hook() {
    check(
        r###"class P{public $p=1;public $a=[];} class H{ public $x{get{ $this->x->p.='g'; $this->x->a[]=1; return $this->x;}} public array $l=[]{get{ $this->l[]=count($this->l); return $this->l;}} public $s{set{ $this->s=$value; }} public $b{&get{ $r=&$this->store; return $r;}} public $store=['k'=>['z'=>1]]; function __construct(){ } function init($p){ $this->store['p']=$p; (function() use($p){})(); } } $h=new H; $w=[$h]; try{ var_dump($w[0]->l); $w[0]->l[]=9; }catch(Error $e){echo $e->getMessage(),"\n";} var_dump(count($h->l)); $w[0]->b['k']['y']=2; $w[0]->b[]=3; echo json_encode($h->store),"\n"; $h->s=new P; try{ $w[0]->s->p='set-only'; echo $h->s->p,"\n"; }catch(Error $e){echo $e->getMessage(),"\n";} try{ $h->s->p='direct'; echo $h->s->p,"\n"; }catch(Error $e){echo $e->getMessage(),"\n";}
"###,
        r###"array(1) {
  [0]=>
  int(0)
}
Indirect modification of H::$l is not allowed
int(3)
{"k":{"z":1,"y":2},"0":3}
set-only
direct"###,
        0,
    );
}

#[test]
fn unset_by_run_time_name() {
    check(
        r###"enum E{case A;} class R{ function __construct(public readonly int $i=1, protected int $p=2, private int $q=3, public int $n=4, public readonly array $u=[]){} public int $hk{get=>5;} function __clone(){ $k='i'; unset($this->$k); $this->i=9; $k='p'; unset($this->$k); } } $r=new R; $c=clone $r; echo $c->i,"\n"; foreach(['i','p','q','n','u','hk','zz'] as $k){ try{ unset($r->$k); echo "$k gone\n"; }catch(Error $e){echo $e->getMessage(),"\n";} } try{ $k='name'; $e=E::A; unset($e->$k); }catch(Error $e){echo $e->getMessage(),"\n";} try{ echo $r->n; }catch(Error $e){echo $e->getMessage(),"\n";} class L{ public int $z; function __construct(){ $n='z'; unset($this->$n);} function __get($n){ return "got $n"; } } $l=new L; try{ var_dump($l->z);}catch(Error $e){echo $e->getMessage(),"\n";}
"###,
        r###"9
Cannot unset readonly property R::$i
Cannot access protected property R::$p
Cannot access private property R::$q
n gone
Cannot unset readonly property R::$u
Cannot unset hooked property R::$hk
zz gone
Cannot unset readonly property E::$name
Typed property R::$n must not be accessed before initialization
Value of type string returned from L::__get() must be compatible with unset property L::$z of type int"###,
        0,
    );
}

#[test]
fn array_values_shares_a_plain_list() {
    check(
        r###"$a=[1,2,3]; foreach($a as &$v){} $b=array_values($a); unset($v); $b[2]=9; echo json_encode([$a,$b]),"\n"; $a=[5,6]; next($a); $c=array_values($a); var_dump(current($a), current($c)); $c[]=7; echo count($a),count($c),"\n"; $d=[1,2,3]; unset($d[2]); $e=array_values($d); $e[]='x'; echo json_encode($e),"\n"; unset($d[0]); echo json_encode(array_values($d)),"\n"; $f=['a'=>1]; echo json_encode(array_values($f)); $x=[3,1]; $y=array_values($x); sort($y); echo json_encode([$x,$y]),"\n";
"###,
        r###"[[1,2,3],[1,2,9]]
int(6)
int(6)
23
[1,2,"x"]
[2]
[1][[3,1],[1,3]]"###,
        0,
    );
}

#[test]
fn compound_on_typed_elements() {
    check(
        r###"class T{ public int $i=1; }
$t=new T; $a=[&$t->i];
$a[0].='1'; var_dump($a[0], $t->i);
$a[0]+=1.0; var_dump($a[0], $t->i);
$a[0]++; var_dump($t->i);
$b=['k'=>&$t->i]; $b['k'].='1'; var_dump($t->i); var_dump($b['k'].='2'); var_dump($t->i);
$k=0; $a[$k].='3'; var_dump($t->i);
$c=[[&$t->i]]; $c[0][0].='4'; var_dump($t->i);
try{ $a[0].='x'; }catch(TypeError $e){ echo $e->getMessage(),"\n"; } var_dump($t->i);
$a[0]??='z'; $a[0]*=2; var_dump($t->i); $a[0]/=4; var_dump($t->i);
function f(){ $t=new T; $a=[&$t->i]; $a[0].='1'; $a[0]-='1'; return $t; } var_dump(f());
"###,
        r###"int(11)
int(11)
int(12)
int(12)
int(13)
int(131)
int(1312)
int(1312)
int(13123)
int(131234)
Cannot assign string to reference held by property T::$i of type int
int(131234)
int(262468)
int(65617)
object(T)#3 (1) {
  ["i"]=>
  int(10)
}"###,
        0,
    );
}

#[test]
fn offset_get_that_throws() {
    check(
        r###"class E implements ArrayAccess{ function offsetExists($k):bool{return true;} function offsetGet($k):mixed{ throw new RuntimeException('no such id'); } function offsetSet($k,$v):void{} function offsetUnset($k):void{} }
$e=new E; $h=new stdClass; $h->e=$e;
foreach([fn()=>$e['s'].='x', fn()=>$h->e['s'].='x', fn()=>$e['s']+=1, fn()=>$h->e['s']+=1, fn()=>$h->e['a']['b'].='x', fn()=>$e['s']++,fn()=>$h->e['s']++] as $i=>$f){
 try{ $f(); }catch(RuntimeException $x){ echo "$i RuntimeException\n"; }catch(Error $x){ echo "$i Error: ",$x->getMessage()," / previous: ",get_class($x->getPrevious()),"\n"; } }
"###,
        r###"0 Error: Cannot use object of type E as array / previous: RuntimeException
1 Error: Cannot use object of type E as array / previous: RuntimeException
2 Error: Cannot use object of type E as array / previous: RuntimeException
3 Error: Cannot use object of type E as array / previous: RuntimeException
4 RuntimeException
5 RuntimeException
6 RuntimeException"###,
        0,
    );
}

#[test]
fn protected_access_names_the_object_class() {
    check(
        r###"class Node{ protected int $depth=0; } class Dir extends Node{} class File extends Node{ protected int $depth=1; }
class Un{ function peek($n){ try{ return $n->depth; }catch(Error $e){ return $e->getMessage(); } } function w($n){ try{ $n->depth=1; }catch(Error $e){ return $e->getMessage(); } } }
var_dump((new Un)->peek(new Dir), (new Un)->peek(new File), (new Un)->w(new Dir));
try{ echo (new Dir)->depth; }catch(Error $e){ echo $e->getMessage(),"\n"; }
try{ $d=new Dir; $d->depth++; }catch(Error $e){ echo $e->getMessage(),"\n"; }
try{ $d=new Dir; var_dump(isset($d->depth)); unset($d->depth); }catch(Error $e){ echo $e->getMessage(),"\n"; }
"###,
        r###"string(44) "Cannot access protected property Dir::$depth"
string(45) "Cannot access protected property File::$depth"
string(44) "Cannot access protected property Dir::$depth"
Cannot access protected property Dir::$depth
Cannot access protected property Dir::$depth
bool(false)
Cannot access protected property Dir::$depth"###,
        0,
    );
}
