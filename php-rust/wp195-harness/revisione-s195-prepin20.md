# Revisione pre-pin S-195, ventesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

19 sonde in `/private/tmp/claude-501/rev195v/` (610 righe sorgente, 479 di uscita), 2 minimi in `min/`; fuzz mio `fuzzgen5.py` (catene di variadiche che inoltrano il pack; semi 60000-60399, giudicato per caso). Nessun panico o timeout del candidato (W23).
Cancello vs s192: `sonde-gate: 19 probes, 479 lines · equal to oracle: previous 107, candidate 268 · bites 7` (vs s191: 7). `min/`: `2 probes, 16 lines · previous 12, candidate 3 · bites 9`.
Attaccati con 0 morsi: (u1) nomi stantii fra chiamate/ricorsione/errori del binder, generatori, `new`/static/trait/enum, gestori d'errore; (u2) numerazione debole e stretta, pack per riferimento.

## Morsi (2 radici)

1. **Pack con posizionali dopo i nomi: l'inoltro ora lancia** — `a02_pack_order_forward:7-13` («new error»), `min/m2_pack_order_forward.php:1-3` («was right»).
   `function g(...$r){return count($r);} function m(...$r){return g(...$r);} $f='m'; $f(...['p'=>2],...[1,2]);`: oracle 3, s192 3, candidato `Error: Cannot use positional argument after named argument during unpacking` (via cufa: stesso errore senza «during unpacking»). Uguale con closure, `__invoke`, metodi, first-class callable.
   Radice: `vm/calls.rs::build_named_frame`, braccio `POS_AFTER_NAMED`: `variadic.append` DOPO i nomi → pack `[p,0,1]` (Zend: `[0,1,p]`); il residuo dichiarato «ordine delle chiavi» incontra il controllo nuovo di `Op::ArgsSpread`/cufa (y3). I metodi diretti (`push` via array) sono giusti.

2. **Buco di una chiamata nominata su funzione dal corpo non compilabile** — `min/m1_hole_vs_k3.php:1-6` («was right»).
   `function f1($a,&...$r){} function m1($a,$b){return f1(...[1]);} m1(b:1);`: oracle e s192 `ArgumentCountError: m1(): Argument #1 ($a) not passed`, candidato `Error: VM: call to \`m1\` — VM compile: unsupported spread call … (not yet ported)`. Funzione, metodo, statico, spread non dinamico.
   Radice: `calls.rs::park_hole` rimanda l'errore al `CheckArity` del corpo, ma il corpo di `compile/func.rs::stub_func` (K3 o qualunque «not yet ported») non ha `CheckArity`: parla prima lo stub.

## Azioni

1. `build_named_frame`: i posizionali `POS_AFTER_NAMED` destinati al pack vanno PRIMA delle chiavi stringa (pack costruito in due tempi).
2. Buco parcheggiato su un chiamato stub: sollevarlo alla chiamata (o `CheckArity` in testa allo stub).
3. Denti dai due minimi; a02 e m1/m2 in `sonde/`.

## Residui (non passi indietro)

- Diretta `m(...['p'=>2],...[1,2])` con inoltro: stesso errore (s192 rifiutava già la chiamata).
- Pack reso riferimento (`$x=&$r`, `use(&$r)`, `global`, `static`): traccia e `func_get_args` perdono gli argomenti del pack; `sort($r)` li mostra riordinati (uguale su s192, a04).
- Nome doppio fra due spread nel pack non rilevato: con `func_num_args` ora giusto il corpo prosegue dove s192 lanciava per caso (fuzz, 19 casi «lost error» apparenti).
