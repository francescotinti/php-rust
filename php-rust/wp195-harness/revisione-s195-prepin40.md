# Revisione pre-pin S-195, quarantesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

70 sonde in `/private/tmp/claude-501/rev195ap/` (4.032 righe sorgente, 5.906 di uscita; 2.287 casi etichettati), 3 minimi in `min/`. Nessun panico, timeout, fuga `phpr:`.
Cancello vs s192: `sonde-gate: 70 probes, 5906 lines · equal to oracle: previous 1339, candidate 3026 · bites 63`. Molti dei 63 sono disallineamenti (righe vuote dei warning grezzi); giudicati PER ETICHETTA i morsi veri sono 18, tre radici. `min/`: `sonde-gate: 3 probes, 42 lines · equal to oracle: previous 25, candidate 14 · bites 16`.
0 morsi su: Nop adiacenti (`try{return;}`, try annidati, `try{yield;}`), gestore che solleva (q4, 176 casi), buchi nominati/generatori, spazzata framework.

## Morsi

1. **q1 — la «Undefined variable» di un ARGOMENTO ruotata dietro la coercizione del chiamato** — `min/q1_arg_undef_rotated_behind_callee_coercion.php` #1,2,4,5,11,12; `b_coerce_throw.php` #22.
   `function f(?int $a,int $b){try{…}}`, `f($u, 1.5)`, gestore che lancia: oracle e s192 «Undefined variable $u»; candidato «Implicit conversion…». Senza gestore: ordine dei due avvisi invertito (s192 giusto).
   Radice: `vm/diag_points.rs` `diag_point`: `late = first(1<<31).min(own)` ruota OGNI pendente timbrata morbida; ma un argomento (`f($u)`, `f($u+1)`) è letto PRIMA del binding; solo l'operando semplice di `$u . f()` è tardivo.
2. **q3 — stessa cosa dietro `#[\Deprecated]`** — `min/q3_arg_undef_held_behind_deprecated_notice.php` #1–5; `d_depr_throw_nl.php` (12 casi), `d_depr_throw.php` #12,14,15; `f_named_throwp_nl.php` #9.
   `f($u)` deprecata, gestore che lancia: oracle e s192 «Undefined variable $u»; candidato «Function f() is deprecated».
   Radice: `vm/deprecated_attr.rs` `deprecated_notice` (`with_diags_held` su tutte le morbide).
3. **q2 — `try { return $u; } catch` (senza finally): ora catturato nel chiamato** — `min/q2_return_plain_var_in_try_caught.php` #1,4,7,10,11; `c_ret_throw_nl.php` #5 (cancello: `c_ret_throw.php` 5,8,13 «errore perso»).
   Oracle e s192: l'ErrorException ESCE dalla funzione (Zend avvisa dentro ZEND_RETURN); candidato `caught`.
   Radice: `compile/mod.rs` `StmtKind::Return`: il Nop dopo il valore consegna dentro la regione protetta anche la lettura di una variabile semplice.

## Azioni

1. Rotazione/trattenuta solo per le letture davvero tardive (operando semplice di un'operazione binaria il cui altro operando è la chiamata), non per gli argomenti.
2. `deprecated_notice`: idem.
3. `return $cv` semplice: niente Nop (o consegna fuori dal try se non c'è `finally`).
4. Tre denti dai minimi; matrice argomento×operando×gestore prima del prossimo giro.

## Residui

- Diagnostica pendente + Error prima della consegna (buco nominato, TypeError) con gestore che lancia: Fatal «Uncaught» non catturabile (`nt(b: $u)`; identico su s192).
- Gestore impostato DENTRO il gestore non riceve le diagnostiche di quest'ultimo (anche s192).
- Pacchetto variadico tipizzato: riga 0 nel gestore (residuo g).
