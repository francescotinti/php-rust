<?php
class T {
    public const bool /** d1 */ PUB = true;
    /** d2 */
    protected const PROT = 4;
    private const PRIV = "k";
    /** d3 */ const A = 1, B = 2;
    const C = 1, /** d4 */ D = 2, E = 3;
    /** d5 */
    #[X] const F = 1;
    /** d8 */
    public function m() {}
    const I = 3;
    /** d9 */
    public $p;
    const J = 4;
}
interface In { /** i1 */ const Q = 1; }
enum En { case X; /** e3 */ const K = 1; }
foreach (['T', 'In'] as $c) foreach ((new ReflectionClass($c))->getReflectionConstants() as $k) { echo $c, '::', $k->name, ' ', var_export($k->getDocComment(), true), "\n"; }
echo var_export((new ReflectionClassConstant('En', 'K'))->getDocComment(), true), ' ', var_export((new ReflectionMethod('T', 'm'))->getDocComment(), true), ' ', var_export((new ReflectionProperty('T', 'p'))->getDocComment(), true), "\n";
