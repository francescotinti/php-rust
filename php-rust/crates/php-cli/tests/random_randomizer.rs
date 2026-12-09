//! S-195 p.79 — `Random\Randomizer` and the `Random\Engine` implementations (Mt19937, PcgOneseq128XslRr64,
//! Xoshiro256StarStar, Secure), seeded sequences byte-equal to ext/random; `mt_srand(…, MT_RAND_PHP)`;
//! `print_r` honours `__debugInfo()`.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn randomizer_engines_and_legacy_mt() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
use Random\Randomizer; use Random\Engine\{Mt19937, PcgOneseq128XslRr64, Xoshiro256StarStar, Secure}; use Random\IntervalBoundary;
function eng() { return [new Mt19937(42), new PcgOneseq128XslRr64(42), new Xoshiro256StarStar(42)]; }
t(1, function(){ $o = []; foreach (eng() as $e) { $o[] = [bin2hex($e->generate()), bin2hex($e->generate())]; } return $o; });
t(2, function(){ $o = []; foreach (eng() as $e) { $r = new Randomizer($e); $o[] = [$r->nextInt(), $r->getInt(1, 100), $r->getInt(-5, 5), $r->getInt(0, PHP_INT_MAX), $r->getInt(PHP_INT_MIN, PHP_INT_MAX), $r->getInt(7, 7), $r->getInt(0, 0xFFFFFFFF), $r->getInt(0, 0x100000000)]; } return $o; });
t(3, function(){ $o = []; foreach (eng() as $e) { $r = new Randomizer($e); $o[] = [bin2hex($r->getBytes(1)), bin2hex($r->getBytes(11)), $r->getBytesFromString('abcdef', 12), $r->getBytesFromString('x', 3), $r->getBytesFromString(str_repeat('0123456789', 30), 9)]; } return $o; });
t(4, function(){ $o = []; foreach (eng() as $e) { $r = new Randomizer($e); $o[] = [$r->shuffleArray([1, 2, 3, 4, 5, 6]), $r->shuffleArray(['a' => 1, 'b' => 2, 'c' => 3]), $r->shuffleBytes('abcdefgh'), $r->shuffleArray([]), $r->shuffleBytes(''), $r->shuffleBytes('z')]; } return $o; });
t(5, function(){ $o = []; foreach (eng() as $e) { $r = new Randomizer($e); $a = ['a' => 1, 'b' => 2, 5 => 3, 'd' => 4, 9 => 5, 'f' => 6, 'g' => 7]; $o[] = [$r->pickArrayKeys($a, 1), $r->pickArrayKeys($a, 2), $r->pickArrayKeys($a, 5), $r->pickArrayKeys($a, 7), $r->pickArrayKeys([4, 5, 6], 2)]; } return $o; });
t(6, function(){ $o = []; foreach (eng() as $e) { $r = new Randomizer($e); $o[] = [$r->nextFloat(), $r->getFloat(0, 1), $r->getFloat(-5.5, 10.25), $r->getFloat(1, 2, IntervalBoundary::ClosedClosed), $r->getFloat(-3, -1, IntervalBoundary::OpenClosed), $r->getFloat(1e10, 1e12, IntervalBoundary::OpenOpen), $r->getFloat(-1e300, 1e300), $r->getFloat(5, 5, IntervalBoundary::ClosedClosed), $r->getFloat(0.1, 0.2, IntervalBoundary::OpenOpen)]; } return $o; });
t(7, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getFloat(2, 1); });
t(8, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getFloat(1, 1); });
t(9, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getFloat(1, 1, IntervalBoundary::ClosedClosed); });
t(10, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getFloat(NAN, 1); });
t(11, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getFloat(0, INF); });
t(12, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getFloat(1.0, 1.0000000000000002, IntervalBoundary::OpenOpen); });
t(13, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getInt(5, 1); });
t(14, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getBytes(0); });
t(15, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getBytesFromString('', 2); });
t(16, function(){ $r = new Randomizer(new Mt19937(1)); return $r->getBytesFromString('a', 0); });
t(17, function(){ $r = new Randomizer(new Mt19937(1)); return $r->pickArrayKeys([], 1); });
t(18, function(){ $r = new Randomizer(new Mt19937(1)); return $r->pickArrayKeys([1, 2], 3); });
t(19, function(){ $r = new Randomizer(new Mt19937(1)); return $r->pickArrayKeys([1, 2], 0); });
t(20, function(){ $e = new Mt19937(5, MT_RAND_PHP); $r = new Randomizer($e); return [$r->getInt(1, 1000), $r->getInt(0, PHP_INT_MAX), $r->nextInt(), bin2hex($e->generate()), $r->getInt(-10, 10)]; });
t(21, function(){ return new Mt19937(1, 7); });
t(22, function(){ return new Xoshiro256StarStar('short'); });
t(23, function(){ return new Xoshiro256StarStar(str_repeat("\0", 32)); });
t(24, function(){ return new PcgOneseq128XslRr64('short'); });
t(25, function(){ $a = new Xoshiro256StarStar(str_repeat("\x01\x02\x03\x04", 8)); $b = new PcgOneseq128XslRr64("0123456789abcdef"); return [bin2hex($a->generate()), bin2hex($b->generate()), bin2hex($b->generate())]; });
t(26, function(){ $a = new Xoshiro256StarStar(9); $a->jump(); $x = bin2hex($a->generate()); $a->jumpLong(); $b = new PcgOneseq128XslRr64(9); $b->jump(1000); $y = bin2hex($b->generate()); $b->jump(0); return [$x, bin2hex($a->generate()), $y, bin2hex($b->generate())]; });
t(27, function(){ $b = new PcgOneseq128XslRr64(9); $b->jump(-1); });
t(28, function(){ $o = []; foreach (eng() as $e) { $e->generate(); $s = serialize($e); $u = unserialize($s); $o[] = [strlen($s), substr($s, 0, 60), bin2hex($u->generate()) === bin2hex($e->generate()), $u == $e]; } return $o; });
t(29, function(){ $e = new Xoshiro256StarStar(3); $c = clone $e; return [bin2hex($e->generate()) === bin2hex($c->generate()), $e == $c, $e->generate() === $c->generate()]; });
t(30, function(){ $r = new Randomizer(new PcgOneseq128XslRr64(3)); $r->nextInt(); $s = serialize($r); $u = unserialize($s); return [$s, $u->nextInt() === $r->nextInt(), $u->engine instanceof PcgOneseq128XslRr64]; });
t(31, function(){ $a = new Xoshiro256StarStar(3); $b = new PcgOneseq128XslRr64(3); $c = new Xoshiro256StarStar(4); $d = new Randomizer(new PcgOneseq128XslRr64(1)); ob_start(); var_dump($a); var_dump($b); print_r($c); var_dump($d); return preg_replace('/#\d+/', '#N', ob_get_clean()); });
t(32, function(){ ob_start(); $m = new Mt19937(3); var_dump(count($m->__debugInfo()['__states']), array_slice($m->__debugInfo()['__states'], 620)); return ob_get_clean(); });
t(36, function(){ $r = new Randomizer(new Mt19937(1)); $r->engine = new Secure; });
t(37, function(){ $r = new Randomizer(new Mt19937(1)); $r->__construct(new Secure); });
t(38, function(){ return unserialize('O:32:"Random\\Engine\\Xoshiro256StarStar":2:{i:0;a:0:{}i:1;a:1:{i:0;s:1:"x";}}'); });
t(39, function(){ return unserialize('O:17:"Random\\Randomizer":1:{i:0;a:1:{s:6:"engine";i:5;}}'); });
t(40, function(){ $e = new class implements Random\Engine { public $i = 0; function generate(): string { return chr(++$this->i % 256) . chr(7); } }; $r = new Randomizer($e); return [$r->nextInt(), $r->getInt(0, 1000), $r->getInt(0, PHP_INT_MAX), bin2hex($r->getBytes(5)), $r->shuffleArray([1, 2, 3, 4]), $r->nextFloat(), $r->getBytesFromString('abc', 5), $e->i]; });
t(41, function(){ $e = new class implements Random\Engine { function generate(): string { return ''; } }; return (new Randomizer($e))->nextInt(); });
t(42, function(){ $e = new class implements Random\Engine { function generate(): string { return "\xff\xff\xff\xff\xff\xff\xff\xff"; } }; return (new Randomizer($e))->getInt(0, 9); });
t(43, function(){ $e = new class implements Random\Engine { function generate(): string { return "\xff"; } }; return (new Randomizer($e))->getBytesFromString('abc', 4); });
t(44, function(){ $e = new class implements Random\Engine { function generate(): string { return "\x01"; } }; return (new Randomizer($e))->pickArrayKeys([1, 2, 3, 4, 5], 2); });
t(45, function(){ $e = new class implements Random\Engine { function generate(): string { return "0123456789abcdefXYZ"; } }; $r = new Randomizer($e); return [$r->nextInt(), bin2hex($r->getBytes(10))]; });
t(46, function(){ $e = new class implements Random\Engine { function generate(): string { throw new LogicException('boom'); } }; return (new Randomizer($e))->getInt(1, 2); });
t(47, function(){ mt_srand(42); $a = [mt_rand(), mt_rand(1, 100), rand(10, 1), mt_rand(0, PHP_INT_MAX), mt_rand(PHP_INT_MIN, PHP_INT_MAX), rand()]; mt_srand(42, MT_RAND_PHP); return [$a, mt_rand(), mt_rand(1, 100), rand(5, 50), mt_rand(-100, 100)]; });
t(48, function(){ return mt_rand(5, 1); });
t(49, function(){ return [MT_RAND_MT19937, \MT_RAND_MT19937, (new ReflectionClass('Random\Randomizer'))->isFinal(), (new ReflectionMethod('Random\Engine\Mt19937', '__construct'))->getNumberOfParameters(), get_class_methods('Random\Engine\Xoshiro256StarStar'), array_map(fn($c) => $c->name, IntervalBoundary::cases()), is_subclass_of('Random\BrokenRandomEngineError', 'Error'), get_parent_class('Random\RandomException')]; });
t(50, function(){ $e = new Mt19937(100); $o = []; for ($i = 0; $i < 700; $i++) { $x = $e->generate(); if ($i > 620 && $i < 627) $o[] = bin2hex($x); } $u = unserialize(serialize($e)); return [$o, bin2hex($u->generate()) === bin2hex($e->generate())]; });
t(51, function(){ $r = new Randomizer(new Xoshiro256StarStar(77)); $o = []; for ($i = 0; $i < 40; $i++) { $o[] = $r->getInt(0, 2); $o[] = $r->getInt(-1000000000000, 1000000000000) % 1000; $o[] = round($r->getFloat(-1, 1, IntervalBoundary::cases()[$i % 4]), 12); } return $o; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [["66dce15f","b33deacb"],["5a70f57fe8727428","45b5d04eb090d1bb"],["16c72e0c2e0b7815","7e3a116d86d90461"]]
#2 [[804318771,68,4,4279532807823660302,1819927850260223047,7,670094950,1244845735],[1457540600860162093,42,-5,4566506528575395940,-914532271890842683,7,592842925,1745052709],[773499382201279371,31,4,7834202072327348385,9072180941210541668,7,1516625330,306960708]]
#3 [["66","b33deacb5c0362f30e95f5","ceddebebbeed","xxx","384041255"],["5a","45b5d04eb090d1bb8048b1","eafeffdafdeb","xxx","545576250"],["16","7e3a116d86d90461a199e4","baddfaeeecef","xxx","052333443"]]
#4 [[[5,4,2,6,3,1],[2,1,3],"bghcdfae",[],"","z"],[[3,6,4,1,2,5],[1,3,2],"gefbahcd",[],"","z"],[[3,5,4,2,6,1],[2,1,3],"egcfdbah",[],"","z"]]
#5 [[["b"],[5,9],["a","b",5,"d","g"],["a","b",5,"d",9,"f","g"],[0,1]],[["a"],[5,"g"],["a","b",5,"d",9],["a","b",5,"d",9,"f","g"],[0,2]],[["f"],[9,"f"],["a","b",5,9,"g"],["a","b",5,"d",9,"f","g"],[0,1]]]
#6 [[0.7965429842878459,0.32555439438137446,7.8353902283177295,1.301738168088992,-2.7380501632334924,606492546181.9153,-7.481886117808232e+299,5,0.15219101892529158],[0.15802686859384152,0.4510878048552833,-0.44403116978742396,1.0318619749006965,-1.1339140063869566,646755308726.9307,4.870674407013698e+299,5,0.1850419914823613],[0.08386297105988216,0.8484466428546257,-2.912492570071496,1.4576959472132196,-2.1423342010131825,200826407989.21692,2.910210882366535e+298,5,0.1763169250490316]]
#7 ValueError:Random\Randomizer::getFloat(): Argument #2 ($max) must be greater than argument #1 ($min)
#8 ValueError:Random\Randomizer::getFloat(): Argument #2 ($max) must be greater than argument #1 ($min)
#9 1
#10 ValueError:Random\Randomizer::getFloat(): Argument #1 ($min) must be finite
#11 ValueError:Random\Randomizer::getFloat(): Argument #2 ($max) must be finite
#12 ValueError:The given interval is empty, there are no floats between argument #1 ($min) and argument #2 ($max)
#13 ValueError:Random\Randomizer::getInt(): Argument #2 ($max) must be greater than or equal to argument #1 ($min)
#14 ValueError:Random\Randomizer::getBytes(): Argument #1 ($length) must be greater than 0
#15 ValueError:Random\Randomizer::getBytesFromString(): Argument #1 ($string) must not be empty
#16 ValueError:Random\Randomizer::getBytesFromString(): Argument #2 ($length) must be greater than 0
#17 ValueError:Random\Randomizer::pickArrayKeys(): Argument #1 ($array) must not be empty
#18 ValueError:Random\Randomizer::pickArrayKeys(): Argument #2 ($num) must be between 1 and the number of elements in argument #1 ($array)
#19 ValueError:Random\Randomizer::pickArrayKeys(): Argument #2 ($num) must be between 1 and the number of elements in argument #1 ($array)
#20 [8192:Constant MT_RAND_PHP is deprecated since 8.3, as it uses a biased non-standard variant of Mt19937@24][8192:The MT_RAND_PHP variant of Mt19937 is deprecated@24][775,508946782693097472,272618113,"510c462a",6]
#21 ValueError:Random\Engine\Mt19937::__construct(): Argument #2 ($mode) must be either MT_RAND_MT19937 or MT_RAND_PHP
#22 ValueError:Random\Engine\Xoshiro256StarStar::__construct(): Argument #1 ($seed) must be a 32 byte (256 bit) string
#23 ValueError:Random\Engine\Xoshiro256StarStar::__construct(): Argument #1 ($seed) must not consist entirely of NUL bytes
#24 ValueError:Random\Engine\PcgOneseq128XslRr64::__construct(): Argument #1 ($seed) must be a 16 byte (128 bit) string
#25 ["da16ad43da16ad43","33ab451afc58b814","dfdcd56b749d20eb"]
#26 ["ce94eb317f464859","a3848f15c81f09be","d0c83db3694f5416","159741f98e560868"]
#27 ValueError:Random\Engine\PcgOneseq128XslRr64::jump(): Argument #1 ($advance) must be greater than or equal to 0
#28 [[13069,"O:21:\"Random\\Engine\\Mt19937\":2:{i:0;a:0:{}i:1;a:626:{i:0;s:8",true,true],[121,"O:33:\"Random\\Engine\\PcgOneseq128XslRr64\":2:{i:0;a:0:{}i:1;a:",true,true],[176,"O:32:\"Random\\Engine\\Xoshiro256StarStar\":2:{i:0;a:0:{}i:1;a:4",true,true]]
#29 [true,true,true]
#30 ["O:17:\"Random\\Randomizer\":1:{i:0;a:1:{s:6:\"engine\";O:33:\"Random\\Engine\\PcgOneseq128XslRr64\":2:{i:0;a:0:{}i:1;a:2:{i:0;s:16:\"8b9bce2a07076288\";i:1;s:16:\"9c4b05d727489a38\";}}}}",true,true]
#31 "object(Random\\Engine\\Xoshiro256StarStar)#N (1) {\n  [\"__states\"]=>\n  array(4) {\n    [0]=>\n    string(16) \"ed8f01dbe4140b1d\"\n    [1]=>\n    string(16) \"89a9817b8a6f46b3\"\n    [2]=>\n    string(16) \"01dd50d0a6e8eb9c\"\n    [3]=>\n    string(16) \"cfc9ab66fb64a712\"\n  }\n}\nobject(Random\\Engine\\PcgOneseq128XslRr64)#N (1) {\n  [\"__states\"]=>\n  array(2) {\n    [0]=>\n    string(16) \"e58c95f8d88594b2\"\n    [1]=>\n    string(16) \"6928ea174a28b176\"\n  }\n}\nRandom\\Engine\\Xoshiro256StarStar Object\n(\n    [__states] => Array\n        (\n            [0] => ca8a33e272e3736e\n            [1] => 30b0984b6ac674e4\n            [2] => 5f847b8efc19efdb\n            [3] => 9ef8f3260cebe47d\n        )\n\n)\nobject(Random\\Randomizer)#N (1) {\n  [\"engine\"]=>\n  object(Random\\Engine\\PcgOneseq128XslRr64)#N (1) {\n    [\"__states\"]=>\n    array(2) {\n      [0]=>\n      string(16) \"9cd108b9ceabd26b\"\n      [1]=>\n      string(16) \"df3b50d88069a5ef\"\n    }\n  }\n}\n"
#32 "int(626)\narray(6) {\n  [0]=>\n  string(8) \"0be84b59\"\n  [1]=>\n  string(8) \"b15a35af\"\n  [2]=>\n  string(8) \"1fdf6307\"\n  [3]=>\n  string(8) \"101b27f2\"\n  [4]=>\n  int(0)\n  [5]=>\n  int(0)\n}\n"
#36 Error:Cannot modify readonly property Random\Randomizer::$engine
#37 Error:Cannot modify readonly property Random\Randomizer::$engine
#38 Exception:Invalid serialization data for Random\Engine\Xoshiro256StarStar object
#39 Exception:Invalid serialization data for Random\Randomizer object
#40 [896,393,506381205571438340,"080709070a",[1,2,3,4],0.02764934744397607,"bcabc",26]
#41 Random\BrokenRandomEngineError:A random engine must return a non-empty string
#42 Random\BrokenRandomEngineError:Failed to generate an acceptable random number in 50 attempts
#43 Random\BrokenRandomEngineError:Failed to generate an acceptable random number in 50 attempts
#44 Random\BrokenRandomEngineError:Failed to generate an acceptable random number in 50 attempts
#45 [1989212909570955416,"30313233343536373031"]
#46 LogicException:boom
#47 [8192:Constant MT_RAND_PHP is deprecated since 8.3, as it uses a biased non-standard variant of Mt19937@48][8192:The MT_RAND_PHP variant of Mt19937 is deprecated@48][[804318771,68,7,4279532807823660302,1819927850260223047,1281725962],1354439493,80,48,63]
#48 ValueError:mt_rand(): Argument #2 ($max) must be greater than or equal to argument #1 ($min)
#49 [0,0,true,2,["__construct","generate","jump","jumpLong","__serialize","__unserialize","__debugInfo"],["ClosedOpen","ClosedClosed","OpenClosed","OpenOpen"],true,"Exception"]
#50 [["4db53116","b066e590","596c46b8","6fd3d2af","bb803534","894710ba"],true]
#51 [2,351,0.557047624202,2,-397,-0.409589884592,1,564,0.534790819626,1,-38,-0.906802398379,2,331,0.104229002717,1,-258,-0.461094435808,2,-671,-0.362718259128,2,878,0.847909722128,2,243,0.087020624005,1,-944,0.162905870536,0,-12,0.794757281398,2,-529,-0.708576919035,0,-668,-0.121100597939,0,802,0.890171769283,2,343,-0.758551659813,0,772,0.294828218494,2,-390,-0.82664734969,2,-767,-0.604557618798,2,-301,0.88435296535,1,-421,-0.337405354771,0,389,-0.913380727258,0,-390,-0.519689554295,1,321,0.327829055534,0,682,-0.780590645945,1,201,-0.388989440522,2,392,0.808427557851,1,-298,-0.509349047488,2,178,-0.350459454938,1,295,-0.45277340909,1,-260,0.423501154541,1,-8,0.063426940399,1,-900,0.827056467494,1,-916,-0.704859687776,1,862,-0.80916528065,0,789,0.754033797297,2,953,-0.233949240127,2,-115,-0.46355573085,2,8,-0.296761060739,0,-230,-0.804309864582,2,-22,-0.607204860257]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn print_r_debuginfo_and_mt_rand() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class DI { private $h = 1; function __debugInfo() { return ['k' => [1, 2], 'o' => new DJ, 5 => 'five']; } } class DJ { public $z = 1; function __debugInfo() { return []; } }
t(1, function(){ return print_r(new DI, true); });
t(2, function(){ return print_r([new DI, 'x' => new DJ], true); });
t(3, function(){ ob_start(); print_r(new DI); return ob_get_clean(); });
t(4, function(){ return print_r(new Random\Engine\Xoshiro256StarStar(4), true); });
t(5, function(){ return var_export(new DJ, true); });
t(6, function(){ mt_srand(1); $a = range(1, 10); shuffle($a); return [$a, str_shuffle('abcdefgh'), array_rand(['a' => 1, 'b' => 2, 'c' => 3]), array_rand([1, 2, 3, 4, 5], 2), mt_rand(0, 99), rand(0, 99), random_int(3, 3)]; });
t(7, function(){ mt_srand(1, MT_RAND_PHP); return [mt_rand(), mt_rand(1, 6), rand(1, 6), mt_rand(0, PHP_INT_MAX) > 0]; });
t(8, function(){ srand(5); return [rand(), mt_rand(), rand(100, 1), mt_getrandmax(), getrandmax()]; });
t(9, function(){ mt_srand(3); return [mt_rand(PHP_INT_MIN, PHP_INT_MAX), mt_rand(0, 0x1FFFFFFFF), mt_rand(-0x200000000, 5)]; });
t(10, function(){ return [defined('MT_RAND_MT19937'), constant('MT_RAND_MT19937')]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 "DI Object\n(\n    [k] => Array\n        (\n            [0] => 1\n            [1] => 2\n        )\n\n    [o] => DJ Object\n        (\n        )\n\n    [5] => five\n)\n"
#2 "Array\n(\n    [0] => DI Object\n        (\n            [k] => Array\n                (\n                    [0] => 1\n                    [1] => 2\n                )\n\n            [o] => DJ Object\n                (\n                )\n\n            [5] => five\n        )\n\n    [x] => DJ Object\n        (\n        )\n\n)\n"
#3 "DI Object\n(\n    [k] => Array\n        (\n            [0] => 1\n            [1] => 2\n        )\n\n    [o] => DJ Object\n        (\n        )\n\n    [5] => five\n)\n"
#4 "Random\\Engine\\Xoshiro256StarStar Object\n(\n    [__states] => Array\n        (\n            [0] => ca8a33e272e3736e\n            [1] => 30b0984b6ac674e4\n            [2] => 5f847b8efc19efdb\n            [3] => 9ef8f3260cebe47d\n        )\n\n)\n"
#5 "\\DJ::__set_state(array(\n   'z' => 1,\n))"
#6 [[1,9,3,8,7,2,4,5,10,6],"chgfbdea","a",[1,2],16,50,3]
#7 [8192:Constant MT_RAND_PHP is deprecated since 8.3, as it uses a biased non-standard variant of Mt19937@10][8192:The MT_RAND_PHP variant of Mt19937 is deprecated@10][1244335972,1,5,true]
#8 [476726705,118498407,68,2147483647,2147483647]
#9 [-7918728267530430614,7336439033,-313880474]
#10 [true,0]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
