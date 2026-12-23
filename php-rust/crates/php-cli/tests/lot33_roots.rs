//! S-195, lot 33: literal types (false, true, null) and intersection types are checked, alone and inside unions
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn false_w() {
    check(r##"interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p(false $v){ return $v; } function r($v): false { return $v; } class P { public false $q; public static false $sq; function __construct(public false $pp) {} function m(false $v): false { return $v; } }
$af = fn(false $v): false => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(false),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }"##, r##"== i0
p(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
r(): Return value must be of type false, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type false
== i1
p(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
r(): Return value must be of type false, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type false
== i5
p(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
r(): Return value must be of type false, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type false
== f
p(): Argument #1 ($v) must be of type false, float given, called in Command line code on line 5
r(): Return value must be of type false, float returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, float given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, float given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, float given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type false
== f0
p(): Argument #1 ($v) must be of type false, float given, called in Command line code on line 5
r(): Return value must be of type false, float returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, float given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, float given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, float given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type false
== se
p(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
r(): Return value must be of type false, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type false
== sa
p(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
r(): Return value must be of type false, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type false
== s5
p(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
r(): Return value must be of type false, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type false
== t
p(): Argument #1 ($v) must be of type false, true given, called in Command line code on line 5
r(): Return value must be of type false, true returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, true given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, true given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, true given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign true to property P::$sq of type false
== fa
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
== n
p(): Argument #1 ($v) must be of type false, null given, called in Command line code on line 5
r(): Return value must be of type false, null returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, null given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, null given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, null given, called in Command line code on line 6
Cannot assign null to property P::$q of type false
Cannot assign null to property P::$sq of type false
== ar
p(): Argument #1 ($v) must be of type false, array given, called in Command line code on line 5
r(): Return value must be of type false, array returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, array given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, array given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, array given, called in Command line code on line 6
Cannot assign array to property P::$q of type false
Cannot assign array to property P::$sq of type false
== A
p(): Argument #1 ($v) must be of type false, A given, called in Command line code on line 5
r(): Return value must be of type false, A returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, A given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, A given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, A given, called in Command line code on line 6
Cannot assign A to property P::$q of type false
Cannot assign A to property P::$sq of type false
== B
p(): Argument #1 ($v) must be of type false, B given, called in Command line code on line 5
r(): Return value must be of type false, B returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, B given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, B given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, B given, called in Command line code on line 6
Cannot assign B to property P::$q of type false
Cannot assign B to property P::$sq of type false
== D
p(): Argument #1 ($v) must be of type false, D given, called in Command line code on line 5
r(): Return value must be of type false, D returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, D given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, D given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, D given, called in Command line code on line 6
Cannot assign D to property P::$q of type false
Cannot assign D to property P::$sq of type false
== std
p(): Argument #1 ($v) must be of type false, stdClass given, called in Command line code on line 5
r(): Return value must be of type false, stdClass returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, stdClass given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, stdClass given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, stdClass given, called in Command line code on line 6
Cannot assign stdClass to property P::$q of type false
Cannot assign stdClass to property P::$sq of type false
== cl
p(): Argument #1 ($v) must be of type false, Closure given, called in Command line code on line 5
r(): Return value must be of type false, Closure returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, Closure given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, Closure given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, Closure given, called in Command line code on line 6
Cannot assign Closure to property P::$q of type false
Cannot assign Closure to property P::$sq of type false
== str
p(): Argument #1 ($v) must be of type false, class@anonymous given, called in Command line code on line 5
r(): Return value must be of type false, class@anonymous returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type false, class@anonymous given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type false, class@anonymous given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type false, class@anonymous given, called in Command line code on line 6
Cannot assign class@anonymous to property P::$q of type false
Cannot assign class@anonymous to property P::$sq of type false"##, 0);
}

#[test]
fn intfalse_w() {
    check(r##"interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p(int|false $v){ return $v; } function r($v): int|false { return $v; } class P { public int|false $q; public static int|false $sq; function __construct(public int|false $pp) {} function m(int|false $v): int|false { return $v; } }
$af = fn(int|false $v): int|false => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(false),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }"##, r##"== i0
int(0)
int(0)
int(0)
int(0)
int(0)
int(0)
int(0)
== i1
int(1)
int(1)
int(1)
int(1)
int(1)
int(1)
int(1)
== i5
int(5)
int(5)
int(5)
int(5)
int(5)
int(5)
int(5)
== f

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 3
int(1)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 3
int(1)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 4
int(1)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 3
int(1)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 3
int(1)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 7
int(1)

Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 8
int(1)
== f0
int(0)
int(0)
int(0)
int(0)
int(0)
int(0)
int(0)
== se
p(): Argument #1 ($v) must be of type int|false, string given, called in Command line code on line 5
r(): Return value must be of type int|false, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, string given, called in Command line code on line 6
Cannot assign string to property P::$q of type int|false
Cannot assign string to property P::$sq of type int|false
== sa
p(): Argument #1 ($v) must be of type int|false, string given, called in Command line code on line 5
r(): Return value must be of type int|false, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, string given, called in Command line code on line 6
Cannot assign string to property P::$q of type int|false
Cannot assign string to property P::$sq of type int|false
== s5
int(5)
int(5)
int(5)
int(5)
int(5)
int(5)
int(5)
== t
int(1)
int(1)
int(1)
int(1)
int(1)
int(1)
int(1)
== fa
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
== n
p(): Argument #1 ($v) must be of type int|false, null given, called in Command line code on line 5
r(): Return value must be of type int|false, null returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, null given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, null given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, null given, called in Command line code on line 6
Cannot assign null to property P::$q of type int|false
Cannot assign null to property P::$sq of type int|false
== ar
p(): Argument #1 ($v) must be of type int|false, array given, called in Command line code on line 5
r(): Return value must be of type int|false, array returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, array given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, array given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, array given, called in Command line code on line 6
Cannot assign array to property P::$q of type int|false
Cannot assign array to property P::$sq of type int|false
== A
p(): Argument #1 ($v) must be of type int|false, A given, called in Command line code on line 5
r(): Return value must be of type int|false, A returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, A given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, A given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, A given, called in Command line code on line 6
Cannot assign A to property P::$q of type int|false
Cannot assign A to property P::$sq of type int|false
== B
p(): Argument #1 ($v) must be of type int|false, B given, called in Command line code on line 5
r(): Return value must be of type int|false, B returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, B given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, B given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, B given, called in Command line code on line 6
Cannot assign B to property P::$q of type int|false
Cannot assign B to property P::$sq of type int|false
== D
p(): Argument #1 ($v) must be of type int|false, D given, called in Command line code on line 5
r(): Return value must be of type int|false, D returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, D given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, D given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, D given, called in Command line code on line 6
Cannot assign D to property P::$q of type int|false
Cannot assign D to property P::$sq of type int|false
== std
p(): Argument #1 ($v) must be of type int|false, stdClass given, called in Command line code on line 5
r(): Return value must be of type int|false, stdClass returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, stdClass given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, stdClass given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, stdClass given, called in Command line code on line 6
Cannot assign stdClass to property P::$q of type int|false
Cannot assign stdClass to property P::$sq of type int|false
== cl
p(): Argument #1 ($v) must be of type int|false, Closure given, called in Command line code on line 5
r(): Return value must be of type int|false, Closure returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, Closure given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, Closure given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, Closure given, called in Command line code on line 6
Cannot assign Closure to property P::$q of type int|false
Cannot assign Closure to property P::$sq of type int|false
== str
p(): Argument #1 ($v) must be of type int|false, class@anonymous given, called in Command line code on line 5
r(): Return value must be of type int|false, class@anonymous returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type int|false, class@anonymous given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type int|false, class@anonymous given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type int|false, class@anonymous given, called in Command line code on line 6
Cannot assign class@anonymous to property P::$q of type int|false
Cannot assign class@anonymous to property P::$sq of type int|false"##, 0);
}

#[test]
fn strfalse_s() {
    check(r##"declare(strict_types=1);
interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p(string|false $v){ return $v; } function r($v): string|false { return $v; } class P { public string|false $q; public static string|false $sq; function __construct(public string|false $pp) {} function m(string|false $v): string|false { return $v; } }
$af = fn(string|false $v): string|false => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(false),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }"##, r##"== i0
p(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
r(): Return value must be of type string|false, int returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, int given, called in Command line code on line 7
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type string|false
== i1
p(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
r(): Return value must be of type string|false, int returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, int given, called in Command line code on line 7
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type string|false
== i5
p(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
r(): Return value must be of type string|false, int returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, int given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, int given, called in Command line code on line 7
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type string|false
== f
p(): Argument #1 ($v) must be of type string|false, float given, called in Command line code on line 6
r(): Return value must be of type string|false, float returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, float given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, float given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, float given, called in Command line code on line 7
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type string|false
== f0
p(): Argument #1 ($v) must be of type string|false, float given, called in Command line code on line 6
r(): Return value must be of type string|false, float returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, float given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, float given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, float given, called in Command line code on line 7
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type string|false
== se
string(0) ""
string(0) ""
string(0) ""
string(0) ""
string(0) ""
string(0) ""
string(0) ""
== sa
string(1) "a"
string(1) "a"
string(1) "a"
string(1) "a"
string(1) "a"
string(1) "a"
string(1) "a"
== s5
string(1) "5"
string(1) "5"
string(1) "5"
string(1) "5"
string(1) "5"
string(1) "5"
string(1) "5"
== t
p(): Argument #1 ($v) must be of type string|false, true given, called in Command line code on line 6
r(): Return value must be of type string|false, true returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, true given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, true given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, true given, called in Command line code on line 7
Cannot assign true to property P::$q of type string|false
Cannot assign true to property P::$sq of type string|false
== fa
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
== n
p(): Argument #1 ($v) must be of type string|false, null given, called in Command line code on line 6
r(): Return value must be of type string|false, null returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, null given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, null given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, null given, called in Command line code on line 7
Cannot assign null to property P::$q of type string|false
Cannot assign null to property P::$sq of type string|false
== ar
p(): Argument #1 ($v) must be of type string|false, array given, called in Command line code on line 6
r(): Return value must be of type string|false, array returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, array given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, array given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, array given, called in Command line code on line 7
Cannot assign array to property P::$q of type string|false
Cannot assign array to property P::$sq of type string|false
== A
p(): Argument #1 ($v) must be of type string|false, A given, called in Command line code on line 6
r(): Return value must be of type string|false, A returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, A given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, A given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, A given, called in Command line code on line 7
Cannot assign A to property P::$q of type string|false
Cannot assign A to property P::$sq of type string|false
== B
p(): Argument #1 ($v) must be of type string|false, B given, called in Command line code on line 6
r(): Return value must be of type string|false, B returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, B given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, B given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, B given, called in Command line code on line 7
Cannot assign B to property P::$q of type string|false
Cannot assign B to property P::$sq of type string|false
== D
p(): Argument #1 ($v) must be of type string|false, D given, called in Command line code on line 6
r(): Return value must be of type string|false, D returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, D given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, D given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, D given, called in Command line code on line 7
Cannot assign D to property P::$q of type string|false
Cannot assign D to property P::$sq of type string|false
== std
p(): Argument #1 ($v) must be of type string|false, stdClass given, called in Command line code on line 6
r(): Return value must be of type string|false, stdClass returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, stdClass given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, stdClass given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, stdClass given, called in Command line code on line 7
Cannot assign stdClass to property P::$q of type string|false
Cannot assign stdClass to property P::$sq of type string|false
== cl
p(): Argument #1 ($v) must be of type string|false, Closure given, called in Command line code on line 6
r(): Return value must be of type string|false, Closure returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, Closure given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, Closure given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, Closure given, called in Command line code on line 7
Cannot assign Closure to property P::$q of type string|false
Cannot assign Closure to property P::$sq of type string|false
== str
p(): Argument #1 ($v) must be of type string|false, class@anonymous given, called in Command line code on line 6
r(): Return value must be of type string|false, class@anonymous returned
{closure:Command line code:5}(): Argument #1 ($v) must be of type string|false, class@anonymous given, called in Command line code on line 6
P::m(): Argument #1 ($v) must be of type string|false, class@anonymous given, called in Command line code on line 6
P::__construct(): Argument #1 ($pp) must be of type string|false, class@anonymous given, called in Command line code on line 7
Cannot assign class@anonymous to property P::$q of type string|false
Cannot assign class@anonymous to property P::$sq of type string|false"##, 0);
}

#[test]
fn xy_w() {
    check(r##"interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p(X&Y $v){ return $v; } function r($v): X&Y { return $v; } class P { public X&Y $q; public static X&Y $sq; function __construct(public X&Y $pp) {} function m(X&Y $v): X&Y { return $v; } }
$af = fn(X&Y $v): X&Y => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(new D),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }"##, r##"== i0
p(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
r(): Return value must be of type X&Y, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type X&Y
== i1
p(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
r(): Return value must be of type X&Y, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type X&Y
== i5
p(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
r(): Return value must be of type X&Y, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type X&Y
== f
p(): Argument #1 ($v) must be of type X&Y, float given, called in Command line code on line 5
r(): Return value must be of type X&Y, float returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, float given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, float given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, float given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type X&Y
== f0
p(): Argument #1 ($v) must be of type X&Y, float given, called in Command line code on line 5
r(): Return value must be of type X&Y, float returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, float given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, float given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, float given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type X&Y
== se
p(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
r(): Return value must be of type X&Y, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type X&Y
== sa
p(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
r(): Return value must be of type X&Y, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type X&Y
== s5
p(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
r(): Return value must be of type X&Y, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type X&Y
== t
p(): Argument #1 ($v) must be of type X&Y, true given, called in Command line code on line 5
r(): Return value must be of type X&Y, true returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, true given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, true given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, true given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign true to property P::$sq of type X&Y
== fa
p(): Argument #1 ($v) must be of type X&Y, false given, called in Command line code on line 5
r(): Return value must be of type X&Y, false returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, false given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, false given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, false given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign false to property P::$sq of type X&Y
== n
p(): Argument #1 ($v) must be of type X&Y, null given, called in Command line code on line 5
r(): Return value must be of type X&Y, null returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, null given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, null given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, null given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign null to property P::$sq of type X&Y
== ar
p(): Argument #1 ($v) must be of type X&Y, array given, called in Command line code on line 5
r(): Return value must be of type X&Y, array returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, array given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, array given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, array given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign array to property P::$sq of type X&Y
== A
p(): Argument #1 ($v) must be of type X&Y, A given, called in Command line code on line 5
r(): Return value must be of type X&Y, A returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, A given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, A given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, A given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign A to property P::$sq of type X&Y
== B
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
== D
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
== std
p(): Argument #1 ($v) must be of type X&Y, stdClass given, called in Command line code on line 5
r(): Return value must be of type X&Y, stdClass returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, stdClass given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, stdClass given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, stdClass given, called in Command line code on line 6
Cannot assign stdClass to property P::$q of type X&Y
Cannot assign stdClass to property P::$sq of type X&Y
== cl
p(): Argument #1 ($v) must be of type X&Y, Closure given, called in Command line code on line 5
r(): Return value must be of type X&Y, Closure returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, Closure given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, Closure given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, Closure given, called in Command line code on line 6
Cannot assign Closure to property P::$q of type X&Y
Cannot assign Closure to property P::$sq of type X&Y
== str
p(): Argument #1 ($v) must be of type X&Y, class@anonymous given, called in Command line code on line 5
r(): Return value must be of type X&Y, class@anonymous returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type X&Y, class@anonymous given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type X&Y, class@anonymous given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type X&Y, class@anonymous given, called in Command line code on line 6
Cannot assign class@anonymous to property P::$q of type X&Y
Cannot assign class@anonymous to property P::$sq of type X&Y"##, 0);
}

#[test]
fn xyn_w() {
    check(r##"interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p((X&Y)|null $v){ return $v; } function r($v): (X&Y)|null { return $v; } class P { public (X&Y)|null $q; public static (X&Y)|null $sq; function __construct(public (X&Y)|null $pp) {} function m((X&Y)|null $v): (X&Y)|null { return $v; } }
$af = fn((X&Y)|null $v): (X&Y)|null => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(null),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }"##, r##"== i0
p(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type (X&Y)|null
== i1
p(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type (X&Y)|null
== i5
p(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, int returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, int given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, int given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign int to property P::$sq of type (X&Y)|null
== f
p(): Argument #1 ($v) must be of type (X&Y)|null, float given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, float returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, float given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, float given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, float given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type (X&Y)|null
== f0
p(): Argument #1 ($v) must be of type (X&Y)|null, float given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, float returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, float given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, float given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, float given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign float to property P::$sq of type (X&Y)|null
== se
p(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type (X&Y)|null
== sa
p(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type (X&Y)|null
== s5
p(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, string returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, string given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, string given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign string to property P::$sq of type (X&Y)|null
== t
p(): Argument #1 ($v) must be of type (X&Y)|null, true given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, true returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, true given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, true given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, true given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign true to property P::$sq of type (X&Y)|null
== fa
p(): Argument #1 ($v) must be of type (X&Y)|null, false given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, false returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, false given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, false given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, false given, called in Command line code on line 6
Attempt to assign property "q" on null
Cannot assign false to property P::$sq of type (X&Y)|null
== n
NULL
NULL
NULL
NULL
NULL
NULL
NULL
== ar
p(): Argument #1 ($v) must be of type (X&Y)|null, array given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, array returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, array given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, array given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, array given, called in Command line code on line 6
Cannot assign array to property P::$q of type (X&Y)|null
Cannot assign array to property P::$sq of type (X&Y)|null
== A
p(): Argument #1 ($v) must be of type (X&Y)|null, A given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, A returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, A given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, A given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, A given, called in Command line code on line 6
Cannot assign A to property P::$q of type (X&Y)|null
Cannot assign A to property P::$sq of type (X&Y)|null
== B
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
object(B)#2 (0) {
}
== D
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
object(D)#3 (0) {
}
== std
p(): Argument #1 ($v) must be of type (X&Y)|null, stdClass given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, stdClass returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, stdClass given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, stdClass given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, stdClass given, called in Command line code on line 6
Cannot assign stdClass to property P::$q of type (X&Y)|null
Cannot assign stdClass to property P::$sq of type (X&Y)|null
== cl
p(): Argument #1 ($v) must be of type (X&Y)|null, Closure given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, Closure returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, Closure given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, Closure given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, Closure given, called in Command line code on line 6
Cannot assign Closure to property P::$q of type (X&Y)|null
Cannot assign Closure to property P::$sq of type (X&Y)|null
== str
p(): Argument #1 ($v) must be of type (X&Y)|null, class@anonymous given, called in Command line code on line 5
r(): Return value must be of type (X&Y)|null, class@anonymous returned
{closure:Command line code:4}(): Argument #1 ($v) must be of type (X&Y)|null, class@anonymous given, called in Command line code on line 5
P::m(): Argument #1 ($v) must be of type (X&Y)|null, class@anonymous given, called in Command line code on line 5
P::__construct(): Argument #1 ($pp) must be of type (X&Y)|null, class@anonymous given, called in Command line code on line 6
Cannot assign class@anonymous to property P::$q of type (X&Y)|null
Cannot assign class@anonymous to property P::$sq of type (X&Y)|null"##, 0);
}

#[test]
fn xyint_s() {
    check(r##"declare(strict_types=1);
interface X{} interface Y{} interface Z{} class A implements X{} class B implements X,Y{} class D extends B implements Z {}
$vals = ['i0'=>0,'i1'=>1,'i5'=>5,'f'=>1.5,'f0'=>0.0,'se'=>'','sa'=>'a','s5'=>'5','t'=>true,'fa'=>false,'n'=>null,'ar'=>[],'A'=>new A,'B'=>new B,'D'=>new D,'std'=>new stdClass,'cl'=>function(){}, 'str'=>new class { function __toString(){ return "ts"; } }];
function p((X&Y)|int $v){ return $v; } function r($v): (X&Y)|int { return $v; } class P { public (X&Y)|int $q; public static (X&Y)|int $sq; function __construct(public (X&Y)|int $pp) {} function m((X&Y)|int $v): (X&Y)|int { return $v; } }
$af = fn((X&Y)|int $v): (X&Y)|int => $v;
foreach ($vals as $n=>$v) { echo "== $n\n"; foreach (['p','r',$af,[new P(null),'m']] as $f) { try { var_dump($f($v)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } }
 try { $o=new P($v); var_dump($o->pp); } catch (TypeError $e) { echo $e->getMessage(),"\n"; }
 try { $o->q=$v; var_dump($o->q);} catch (Throwable $e) {echo $e->getMessage(),"\n";}
 try { P::$sq=$v; var_dump(P::$sq);} catch (Throwable $e) {echo $e->getMessage(),"\n";} }"##, r##"== i0

Fatal error: Uncaught TypeError: P::__construct(): Argument #1 ($pp) must be of type (X&Y)|int, null given, called in Command line code on line 6 and defined in Command line code:4
Stack trace:
#0 Command line code(6): P->__construct(NULL)
#1 {main}
  thrown in Command line code on line 4"##, 255);
}

#[test]
fn e1() {
    check(r##"interface X{} interface Y{} class B implements X,Y{} function f(X&Y $a = null) { var_dump($a); } f(); f(new B); try { f(1); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"Deprecated: f(): Implicitly marking parameter $a as nullable is deprecated, the explicit nullable type must be used instead in Command line code on line 1
NULL
object(B)#1 (0) {
}
f(): Argument #1 ($a) must be of type (X&Y)|null, int given, called in Command line code on line 1"##, 0);
}

#[test]
fn e2() {
    check(r##"function f(string|false $a = false, int|false $b = false, ?false $c = null) { var_dump($a,$b,$c); } f(); f("x", 3, false); try { f(c: true); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"bool(false)
bool(false)
NULL
string(1) "x"
int(3)
bool(false)
f(): Argument #3 ($c) must be of type ?false, true given, called in Command line code on line 1"##, 0);
}

#[test]
fn e3() {
    check(r##"interface X{} interface Y{} class B implements X,Y{} class A implements X {} class T { public X&Y $p; } $t = new T; $t->p = new B; $r = &$t->p; try { $r = new A; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $r = new B; var_dump($t);"##, r##"Cannot assign A to reference held by property T::$p of type X&Y
object(T)#1 (1) {
  ["p"]=>
  &object(B)#3 (0) {
  }
}"##, 0);
}

#[test]
fn e4() {
    check(r##"class T { public int|false $p = false; public string|false $s = false; } $t = new T; $t->p = "12"; $t->s = 5; var_dump($t); $t->p++; var_dump($t->p); try { $t->p = "x"; } catch (TypeError $e) { echo $e->getMessage(); } try { $t->p = true; var_dump($t->p); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"object(T)#1 (2) {
  ["p"]=>
  int(12)
  ["s"]=>
  string(1) "5"
}
int(13)
Cannot assign string to property T::$p of type int|falseint(1)"##, 0);
}

#[test]
fn e5() {
    check(r##"function g(): string|false { return strpos("abc","z"); } var_dump(g()); function h(): int|false { return strpos("abc","c"); } var_dump(h()); function k(array|false $a) { return $a; } var_dump(k(false), k([1])); try { k(true); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"bool(false)
int(2)
bool(false)
array(1) {
  [0]=>
  int(1)
}
k(): Argument #1 ($a) must be of type array|false, true given, called in Command line code on line 1"##, 0);
}

#[test]
fn e6() {
    check(r##"function f(false ...$a) { var_dump($a); } f(false,false); try { f(false, 0); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } function g(int|false &$r) { $r = "5"; } $x = 1; g($x); var_dump($x); function gen(): iterable|false { yield 1; } "##, r##"array(2) {
  [0]=>
  bool(false)
  [1]=>
  bool(false)
}
f(): Argument #2 must be of type false, int given, called in Command line code on line 1
string(1) "5""##, 0);
}

#[test]
fn e7() {
    check(r##"class P { function f(): static|false { return false; } function g(): self|false { return $this; } function h(parent|false $x = false) {} } $p = new P; var_dump($p->f(), $p->g());"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e10() {
    check(r##"abstract class A { abstract function f(): string|false; function g(int|false $x): array|false { return false; } } class B extends A { function f(): string { return "x"; } function g(int|string|false $x): false { return false; } } var_dump((new B)->f(), (new B)->g(1));"##, r##"string(1) "x"
bool(false)"##, 0);
}

#[test]
fn e11() {
    check(r##"try { var_dump(array_map(fn(int|false $x): string|false => $x, [1, false, "3"])); } catch (TypeError $e) { echo $e->getMessage(); } var_dump(call_user_func(fn(string|false $x) => $x, 12));"##, r##"array(3) {
  [0]=>
  string(1) "1"
  [1]=>
  bool(false)
  [2]=>
  string(1) "3"
}
string(2) "12""##, 0);
}

#[test]
fn e12() {
    check(r##"function f(): false { return; }"##, r##"Fatal error: A function with return type must return a value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn e13() {
    check(r##"function f(): null { } var_dump(f()); function g(): false|null { return null; } var_dump(g()); function h(): ?false { return 0; } try { h(); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"Fatal error: Uncaught TypeError: f(): Return value must be of type null, none returned in Command line code:1
Stack trace:
#0 Command line code(1): f()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn nan2() {
    check(r##"class T { public float|string $p; public $u; public float $f; } $o = new T; $o->p = NAN; $o->p .= "1"; var_dump($o->p); $o->u = NAN; $o->u .= "1"; var_dump($o->u); $a = [NAN]; $a[0] .= "x"; var_dump($a); try { $o->f = NAN; $o->f .= "1"; var_dump($o->f); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"Warning: unexpected NAN value was coerced to string in Command line code on line 1
string(4) "NAN1"

Warning: unexpected NAN value was coerced to string in Command line code on line 1
string(4) "NAN1"

Warning: unexpected NAN value was coerced to string in Command line code on line 1
array(1) {
  [0]=>
  string(4) "NANx"
}

Warning: unexpected NAN value was coerced to string in Command line code on line 1
Cannot assign string to property T::$f of type float"##, 0);
}

#[test]
fn nan6() {
    check(r##"$n = NAN; $a = [1]; var_dump(implode("-", [$n, 2]), str_replace("N", "x", $n), strlen($n), trim($n), $n . "", array_sum([$n]), strtoupper($n), in_array($n, ["NAN"]), array_search("NAN", [$n]), "NAN" == $n, $a[0] . $n, sprintf("%s", $n), str_pad($n, 5), ucfirst($n), htmlspecialchars($n), md5($n) === md5("NAN"), var_export($n, true));"##, r##"Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1
string(5) "NAN-2"
string(3) "xAx"
int(3)
string(3) "NAN"
string(3) "NAN"
float(NAN)
string(3) "NAN"
bool(false)
bool(false)
bool(false)
string(4) "1NAN"
string(3) "NAN"
string(5) "NAN  "
string(3) "NAN"
string(3) "NAN"
bool(true)
string(3) "NAN""##, 0);
}

#[test]
fn nan7() {
    check(r##"$n = NAN; $k = [(string)1.5 => 1]; $o = new stdClass; $o->{"p"} = $n; var_dump($o, (array)$o, array_keys([$n]), array_flip(["a"]), array_unique([$n, $n]), sort($k), array_map("strval", [$n]), usort($k, fn($a, $b) => 0)); echo INF, " ", -INF, " ", 1.0, " ", 0.1 + 0.2, "\n"; var_dump("x" . 1e100, 1.5 . "", NAN === NAN); $s = "abc"; var_dump(str_contains($s, $n), $s < $n, $s == $n, strcmp($s, $n));"##, r##"Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1
object(stdClass)#1 (1) {
  ["p"]=>
  float(NAN)
}
array(1) {
  ["p"]=>
  float(NAN)
}
array(1) {
  [0]=>
  int(0)
}
array(1) {
  ["a"]=>
  int(0)
}
array(1) {
  [0]=>
  float(NAN)
}
bool(true)
array(1) {
  [0]=>
  string(3) "NAN"
}
bool(true)
INF -INF 1 0.3
string(9) "x1.0E+100"
string(3) "1.5"
bool(false)

Warning: unexpected NAN value was coerced to string in Command line code on line 1

Warning: unexpected NAN value was coerced to string in Command line code on line 1
bool(false)
bool(false)
bool(false)
int(19)"##, 0);
}
