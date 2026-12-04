# Revisione PRIMA del pin s193, ottavo giro (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 16 sonde `q8_01…q8_16` (+ `q8_inc/`) in `/private/tmp/claude-501/rev195j/`, 454 casi; minimo `min/m8_ctl.php`; cancello contro s192, s191, s190; candidato ×2 identico. Nessun timeout né crash.

## Verdetto: NON PASSA — 16 morsi contro ciascun pin, 15 passi indietro, una radice (parametri per copia)

**Argomenti con nome su chiamata dinamica o spread** (`q8_14` #1 #3–#5 #9 #11–#13 #21 #22 #28 #29 #31; `q8_16` #31; `q8_09` #18), modo stretto:
```php
function f1(float|string $a){return $a;}
function f3(float|string $a,float|string $b="b"){return [$a,$b];}
call_user_func_array('f1',[5,'x'=>1]);
call_user_func_array('f3',['b'=>5]);
$f='f1'; $f(...[5,'x'=>1]);
```
- oracle: `Error: Unknown named parameter $x` · `ArgumentCountError: f3(): Argument #1 ($a) not passed` · `Error`
- s192 / s191 / s190: `TypeError: … int given` (tutti e tre)
- candidato: nessun errore: `float(5)` · `[5.0,"b"]` (il valore di `b` finisce in `$a`) · `float(5)`.

Idem `[obj,'m']`, `'NA::s'`, invocabile, closure, `f1(...)`, `SP::s(...['zz'=>5])`, «overwrites previous argument». Radice preesistente: lì phpr butta i nomi e lega per posizione (con una stringa passa su OGNI pin); il TypeError dell'int era l'unico errore rimasto. Non sono casi di p.19.

**Invisibile al cancello, stessa radice** (`q8_16` #5 #9 #11 #12 #18 #19, #1): `$f(...['b'=>5,'a'=>6])` → oracle `a=6,b=5`, s192 TypeError, candidato **`a=5,b=6` in silenzio**; `g4(...['b'=>1,'a'=>5])` → `float(1) int(5)`.

Conto: 218 differenze candidato/s192 giudicate a mano: 189 raggiungono l'oracle, **15 passi indietro** (regola c, tutti visti), 14 né l'uno né l'altro (7 scambi silenziosi).

## NON passi indietro

- Sedicesimo morso, `q8_09` #29: manca il Deprecated di `#[\Deprecated]` (residuo dichiarato, assente su ogni pin).
- **Ricontrollo giro 7**: `n18` #1 #4 #6 e `n06` #16 → candidato = s192 (TypeError), nessun float scritto.
- Hanno retto: visibilità, readonly, `__set`/unset (`$value` resta int), lazy, classi interne, trait, asimmetriche, distruttori, stash, confine debole/stretto, interi grandi, ritorni.
- Residui noti: ereditata (`q8_08` #9), hook/readonly a nome dinamico (`q8_12` #14 #15), `bool given` (`q8_10` #19).
- Preesistenti ovunque: `CG::inst(5)` statico dà «VM compile: unsupported $this property write» (`q8_09` #12 #20); parse error su `$n->p=`, `$a->$p->$q=`, `$f(b:5)`.

## Azioni

1. Cura di radice: con chiavi stringa (`call_user_func_array`, spread su chiamata dinamica o callable di prima classe) risolvere i nomi e dare «Unknown named parameter», «overwrites», «not passed» PRIMA del controllo di tipo.
2. Restringere l'allargamento dei parametri riaprirebbe p.1: la cura 1 è precondizione del pin.
3. `q8_01…q8_16` e `q8_inc/` in `sonde/`, dente da `m8_ctl`; nono giro.
