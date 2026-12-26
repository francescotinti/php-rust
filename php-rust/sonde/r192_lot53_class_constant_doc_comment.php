<?php
trait T { /** DocT */ const A = 1; }
class C { use T; /** DocC */ const B = 2; const N = 3; /** two */ const X = 1, Y = 2; /** DocP */ protected const P = 1; }
interface I { /** DocI */ const K = 1; } enum E { /** DocCase */ case One; /** DocEK */ const Z = 1; }
class D extends C implements I {}
foreach ([['C','A'],['C','B'],['C','N'],['C','X'],['C','Y'],['C','P'],['T','A'],['I','K'],['D','B'],['D','K'],['E','One'],['E','Z']] as [$c, $k]) var_dump((new ReflectionClassConstant($c, $k))->getDocComment());
foreach ((new ReflectionClass('C'))->getReflectionConstants() as $rc) echo $rc->name, '=', var_export($rc->getDocComment(), true), ' ';
echo "\n", new ReflectionClassConstant('C', 'B');
class M {
    /**
     * Multi
     * line
     */
    #[Attr]
    final public const int T = 1;
    /** not mine */

    // comment between
    const U = 2;
    /* plain */ const V = 3;
    /** before method */ function f() {} const W = 4;
    /** d1 */ /** d2 */ const Z = 5;
    public $p; /** trailing */
    const Q = 6;
}
foreach (['T','U','V','W','Z','Q'] as $k) var_dump((new ReflectionClassConstant('M', $k))->getDocComment());
enum F: int { /** a */ case A = 1; case B = 2; /** c */ #[X] case C = 3; }
foreach (F::cases() as $c) var_dump((new ReflectionEnumBackedCase(F::class, $c->name))->getDocComment(), (new ReflectionClassConstant(F::class, $c->name))->getDocComment());
echo new ReflectionClassConstant('M', 'T'); echo new ReflectionClassConstant('E', 'One');
