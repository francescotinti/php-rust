# Revisione pre-pin S-195, trentaseiesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

15 sonde in `/private/tmp/claude-501/rev195al/` (`r36l_*`, 861 righe sorgente, 2128 di uscita), 1 minimo in `min/`. Nessun panico, timeout, fuga `phpr:`; rc uguali.
Cancello vs s192: `sonde-gate: 15 probes, 2128 lines · equal to oracle: previous 407, candidate 1479 · bites 8` (s191: identico). `min/`: `sonde-gate: 1 probes, 5 lines · equal to oracle: previous 2, candidate 3 · bites 2`.
0 morsi su: (m1) 6 rifiuti × 20 forme di gestore (121/121 uguali all'oracle), 39 contesti host × 3 modi, ini; (m2)/(l1) metodi del motore, enum, namespace; buchi nominati e generatori corti; idiomi di framework; (i3).

## Morsi (1 radice)

1. **L'avviso di bind scavalca il gestore ed esce GREZZO, fuori ordine, quando in coda c'è già un'altra diagnostica** (8 righe del cancello: 7 «new error», 1 «lost error» per scorrimento) — `min/m1_bind_warning_behind_pending_diag.php` #1, #3; `r36l_m1_pending.php` bm.1/3/4/6/7/15/18/20/22-26; `r36l_m1_order_handler.php` #4, #10, #12, #38.
   `$x = "5 apples" + 1; return (fn()=>1)->bindTo(null,'ArrayObject') === null;` con gestore che stampa: oracle `[E2:A non-numeric…][E2:Cannot bind closure to scope…]true`; s192 `[E2:A non-numeric…]false` (nessun avviso); candidato `Warning: Cannot bind closure to scope of internal class ArrayObject… on line 4` (riga del gestore) e POI `[E2:A non-numeric…]true`. Basta un'istruzione PRECEDENTE che avverte senza output in mezzo.
   Radice: `vm/calls.rs` `reject_static_bind` accoda l'avviso DIETRO le diagnostiche pendenti e chiama `flush_diags`; `vm/mod.rs` `flush_diags` consegna la prima al gestore (`route_to_handler`, `in_error_handler = true`) e il primo `echo`/istruzione del gestore rientra in `flush_diags` (`emit_str`), che rende il resto della coda col gestore spento. Su s192 quei bind non avvertivano. Stessa coda del residuo dichiarato, ma scatta al PRIMO avviso.

## Azioni

1. `reject_static_bind`: svuotare la coda PRIMA di accodare l'avviso (flush, push, flush), così arriva solo al gestore.
2. Meglio: `flush_diags` rientrante dentro un gestore non deve rendere le diagnostiche accodate prima dell'ingresso nel gestore (limite d'indice).
3. Aggiungere il minimo e `r36l_m1_pending`, `r36l_m1_order_*` a `sonde/`.

## Residui (non passi indietro)

- Gestore che lancia con diagnostica pendente: eccezione giusta, avviso di bind comunque grezzo (`r36l_m1_order_throw` #4, #51; s192 peggio).
- Distruttori a fine script: gestore già smontato, avviso grezzo (come s192).
- `register_shutdown_function([$c,'bindTo'], …)` e il `finally` di un generatore distrutto non eseguiti (ogni pin).
- `getClosure` su metodo statico d'interfaccia: null (s192 Error, oracle closure); `cases`/`from`, `Closure::bind` ignoti a ReflectionMethod (ogni pin).
- Variabile indefinita passata a `bindTo`: avviso perso; `print_r` ignora `__debugInfo` (ogni pin).
