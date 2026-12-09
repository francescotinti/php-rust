
/*
 * ext/random's object API (S-195 p.79): Random\Randomizer over the Random\Engine implementations. An engine keeps its
 * state as an opaque byte string driven by the __rng_* builtins (php-builtins/src/random_engine.rs); the Randomizer
 * only ever calls generate(), exactly as ext/random does for a user engine, so every draw count matches PHP.
 */

namespace Random;

interface Engine
{
    public function generate(): string;
}

interface CryptoSafeEngine extends Engine
{
}

class RandomError extends \Error
{
}

class BrokenRandomEngineError extends RandomError
{
}

class RandomException extends \Exception
{
}

enum IntervalBoundary
{
    case ClosedOpen;
    case ClosedClosed;
    case OpenClosed;
    case OpenOpen;
}

final class Randomizer
{
    public readonly Engine $engine;

    public function __construct(?Engine $engine = null)
    {
        $this->engine = $engine ?? new Engine\Secure();
    }

    /* One engine result: at most 8 bytes, little-endian. */
    private function draw(): string
    {
        $s = $this->engine->generate();
        if ($s === '') {
            throw new BrokenRandomEngineError('A random engine must return a non-empty string');
        }
        return \strlen($s) > 8 ? \substr($s, 0, 8) : $s;
    }

    private static function le(string $s): int
    {
        return \unpack('P', \str_pad($s, 8, "\0"))[1];
    }

    /* $n bytes of engine output as an int (a bit pattern). */
    private function bits(int $n): int
    {
        $r = 0;
        $t = 0;
        do {
            $s = $this->draw();
            $r |= self::le($s) << ($t * 8);
            $t += \strlen($s);
        } while ($t < $n);
        return $r;
    }

    /* php_random_range32 ($n = 4) / php_random_range64 ($n = 8): uniform in [0, $umax], unsigned. */
    private function uniform(int $umax, int $n): int
    {
        $c = 0;
        while (true) {
            $v = \__rng_reduce($n, $umax, $this->bits($n));
            if ($v !== null) {
                return $v;
            }
            if (++$c > 50) {
                throw new BrokenRandomEngineError('Failed to generate an acceptable random number in 50 attempts');
            }
        }
    }

    /* php_random_range */
    private function range(int $min, int $max): int
    {
        $umax = \__rng_wrap($max, $min, 1);
        return \__rng_wrap($this->uniform($umax, ($umax < 0 || $umax > 0xFFFFFFFF) ? 8 : 4), $min, 0);
    }

    public function nextInt(): int
    {
        return (self::le($this->draw()) >> 1) & \PHP_INT_MAX;
    }

    public function nextFloat(): float
    {
        return (($this->bits(8) >> 11) & 0x1FFFFFFFFFFFFF) * (1.0 / 9007199254740992);
    }

    public function getFloat(float $min, float $max, IntervalBoundary $boundary = IntervalBoundary::ClosedOpen): float
    {
        if (!\is_finite($min)) {
            throw new \ValueError('Random\Randomizer::getFloat(): Argument #1 ($min) must be finite');
        }
        if (!\is_finite($max)) {
            throw new \ValueError('Random\Randomizer::getFloat(): Argument #2 ($max) must be finite');
        }
        $b = match ($boundary) {
            IntervalBoundary::ClosedOpen => 0,
            IntervalBoundary::ClosedClosed => 1,
            IntervalBoundary::OpenClosed => 2,
            IntervalBoundary::OpenOpen => 3,
        };
        if ($b === 1 ? $max < $min : $max <= $min) {
            throw new \ValueError('Random\Randomizer::getFloat(): Argument #2 ($max) must be greater than ' . ($b === 1 ? 'or equal to ' : '') . 'argument #1 ($min)');
        }
        $umax = \__rng_gamma_max($min, $max, $b);
        if ($umax === null) {
            if ($b === 3) {
                throw new \ValueError('The given interval is empty, there are no floats between argument #1 ($min) and argument #2 ($max)');
            }
            return \NAN;
        }
        return \__rng_gamma($min, $max, $b, $this->uniform($umax, 8));
    }

    public function getInt(int $min, int $max): int
    {
        if ($max < $min) {
            throw new \ValueError('Random\Randomizer::getInt(): Argument #2 ($max) must be greater than or equal to argument #1 ($min)');
        }
        if ($this->engine instanceof Engine\Mt19937 && \ord(((array) $this->engine)["\0Random\\Engine\\Mt19937\0s"][-1]) === 1) {
            return \__rng_badscale($min, $max, (self::le($this->draw()) >> 1) & 0x7FFFFFFF);
        }
        return $this->range($min, $max);
    }

    public function getBytes(int $length): string
    {
        if ($length < 1) {
            throw new \ValueError('Random\Randomizer::getBytes(): Argument #1 ($length) must be greater than 0');
        }
        $out = '';
        while (\strlen($out) < $length) {
            $out .= $this->draw();
        }
        return \substr($out, 0, $length);
    }

    public function getBytesFromString(string $string, int $length): string
    {
        $max = \strlen($string) - 1;
        if ($max < 0) {
            throw new \ValueError('Random\Randomizer::getBytesFromString(): Argument #1 ($string) must not be empty');
        }
        if ($length < 1) {
            throw new \ValueError('Random\Randomizer::getBytesFromString(): Argument #2 ($length) must be greater than 0');
        }
        $out = '';
        if ($max > 0xff) {
            while (\strlen($out) < $length) {
                $out .= $string[$this->range(0, $max)];
            }
            return $out;
        }
        $mask = $max;
        $mask |= $mask >> 1;
        $mask |= $mask >> 2;
        $mask |= $mask >> 4;
        $failures = 0;
        while (\strlen($out) < $length) {
            $s = $this->draw();
            for ($i = 0, $k = \strlen($s); $i < $k; $i++) {
                $offset = \ord($s[$i]) & $mask;
                if ($offset > $max) {
                    if (++$failures > 50) {
                        throw new BrokenRandomEngineError('Failed to generate an acceptable random number in 50 attempts');
                    }
                    continue;
                }
                $failures = 0;
                $out .= $string[$offset];
                if (\strlen($out) >= $length) {
                    break;
                }
            }
        }
        return $out;
    }

    public function shuffleArray(array $array): array
    {
        $a = \array_values($array);
        $n = \count($a);
        while (--$n > 0) {
            $j = $this->range(0, $n);
            if ($j !== $n) {
                $t = $a[$n];
                $a[$n] = $a[$j];
                $a[$j] = $t;
            }
        }
        return $a;
    }

    public function shuffleBytes(string $bytes): string
    {
        $n = \strlen($bytes);
        while (--$n > 0) {
            $j = $this->range(0, $n);
            if ($j !== $n) {
                $t = $bytes[$n];
                $bytes[$n] = $bytes[$j];
                $bytes[$j] = $t;
            }
        }
        return $bytes;
    }

    public function pickArrayKeys(array $array, int $num): array
    {
        $keys = \array_keys($array);
        $n = \count($keys);
        if ($n === 0) {
            throw new \ValueError('Random\Randomizer::pickArrayKeys(): Argument #1 ($array) must not be empty');
        }
        if ($num === 1) {
            return [$keys[$this->range(0, $n - 1)]];
        }
        if ($num <= 0 || $num > $n) {
            throw new \ValueError('Random\Randomizer::pickArrayKeys(): Argument #2 ($num) must be between 1 and the number of elements in argument #1 ($array)');
        }
        $negative = $num > ($n >> 1);
        $left = $negative ? $n - $num : $num;
        $picked = [];
        $failures = 0;
        while ($left) {
            $r = $this->range(0, $n - 1);
            if (isset($picked[$r])) {
                if (++$failures > 50) {
                    throw new BrokenRandomEngineError('Failed to generate an acceptable random number in 50 attempts');
                }
            } else {
                $picked[$r] = true;
                $left--;
                $failures = 0;
            }
        }
        $out = [];
        foreach ($keys as $i => $key) {
            if (isset($picked[$i]) !== $negative) {
                $out[] = $key;
            }
        }
        return $out;
    }

    public function __serialize(): array
    {
        return [['engine' => $this->engine]];
    }

    public function __unserialize(array $data): void
    {
        $members = \count($data) === 1 ? ($data[0] ?? null) : null;
        if (!\is_array($members) || !(($members['engine'] ?? null) instanceof Engine)) {
            throw new \Exception('Invalid serialization data for Random\Randomizer object');
        }
        $this->engine = $members['engine'];
    }
}

namespace Random\Engine;

final class Mt19937 implements \Random\Engine
{
    private string $s;

    public function __construct(?int $seed = null, int $mode = \MT_RAND_MT19937)
    {
        if ($mode !== 0 && $mode !== 1) {
            throw new \ValueError('Random\Engine\Mt19937::__construct(): Argument #2 ($mode) must be either MT_RAND_MT19937 or MT_RAND_PHP');
        }
        $this->s = \__rng_seed(0, $seed, $mode);
    }

    public function generate(): string
    {
        [$this->s, $r] = \__rng_next(0, $this->s);
        return $r;
    }

    public function __serialize(): array
    {
        return [[], \__rng_export(0, $this->s)];
    }

    public function __unserialize(array $data): void
    {
        $s = (\count($data) === 2 && \is_array($data[0] ?? null) && \is_array($data[1] ?? null)) ? \__rng_import(0, $data[1]) : false;
        if ($s === false) {
            throw new \Exception('Invalid serialization data for Random\Engine\Mt19937 object');
        }
        $this->s = $s;
    }

    public function __debugInfo(): array
    {
        return ['__states' => \__rng_export(0, $this->s)];
    }
}

final class PcgOneseq128XslRr64 implements \Random\Engine
{
    private string $s;

    public function __construct(string|int|null $seed = null)
    {
        if (\is_string($seed) && \strlen($seed) !== 16) {
            throw new \ValueError('Random\Engine\PcgOneseq128XslRr64::__construct(): Argument #1 ($seed) must be a 16 byte (128 bit) string');
        }
        $this->s = \__rng_seed(1, $seed);
    }

    public function generate(): string
    {
        [$this->s, $r] = \__rng_next(1, $this->s);
        return $r;
    }

    public function jump(int $advance): void
    {
        if ($advance < 0) {
            throw new \ValueError('Random\Engine\PcgOneseq128XslRr64::jump(): Argument #1 ($advance) must be greater than or equal to 0');
        }
        $this->s = \__rng_jump(1, $this->s, $advance);
    }

    public function __serialize(): array
    {
        return [[], \__rng_export(1, $this->s)];
    }

    public function __unserialize(array $data): void
    {
        $s = (\count($data) === 2 && \is_array($data[0] ?? null) && \is_array($data[1] ?? null)) ? \__rng_import(1, $data[1]) : false;
        if ($s === false) {
            throw new \Exception('Invalid serialization data for Random\Engine\PcgOneseq128XslRr64 object');
        }
        $this->s = $s;
    }

    public function __debugInfo(): array
    {
        return ['__states' => \__rng_export(1, $this->s)];
    }
}

final class Xoshiro256StarStar implements \Random\Engine
{
    private string $s;

    public function __construct(string|int|null $seed = null)
    {
        if (\is_string($seed)) {
            if (\strlen($seed) !== 32) {
                throw new \ValueError('Random\Engine\Xoshiro256StarStar::__construct(): Argument #1 ($seed) must be a 32 byte (256 bit) string');
            }
            if (\trim($seed, "\0") === '') {
                throw new \ValueError('Random\Engine\Xoshiro256StarStar::__construct(): Argument #1 ($seed) must not consist entirely of NUL bytes');
            }
        }
        $this->s = \__rng_seed(2, $seed);
    }

    public function generate(): string
    {
        [$this->s, $r] = \__rng_next(2, $this->s);
        return $r;
    }

    public function jump(): void
    {
        $this->s = \__rng_jump(2, $this->s, 0);
    }

    public function jumpLong(): void
    {
        $this->s = \__rng_jump(2, $this->s, 1);
    }

    public function __serialize(): array
    {
        return [[], \__rng_export(2, $this->s)];
    }

    public function __unserialize(array $data): void
    {
        $s = (\count($data) === 2 && \is_array($data[0] ?? null) && \is_array($data[1] ?? null)) ? \__rng_import(2, $data[1]) : false;
        if ($s === false) {
            throw new \Exception('Invalid serialization data for Random\Engine\Xoshiro256StarStar object');
        }
        $this->s = $s;
    }

    public function __debugInfo(): array
    {
        return ['__states' => \__rng_export(2, $this->s)];
    }
}

final class Secure implements \Random\CryptoSafeEngine
{
    public function generate(): string
    {
        return \random_bytes(8);
    }

    public function __serialize(): array
    {
        throw new \Exception("Serialization of 'Random\\Engine\\Secure' is not allowed");
    }
}
