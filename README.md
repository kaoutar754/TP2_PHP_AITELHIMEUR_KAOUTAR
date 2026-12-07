# TP2_PHP_AITELHIMEUR_KAOUTAR
TP 02 PHP_Programmation Web 2_2026/2027
### Exercice 2
- En PHP, les noms de variables sont sensibles à la casse : `$note` et `$Note` sont donc deux variables distinctes.
- Noms valides parmi la liste : `$a`, `$_a`, `$a_a`, `$AAA`, `$a1` (ils commencent par une lettre ou un underscore `_` et ne contiennent que des lettres, chiffres ou `_`).
- Noms invalides : `$a!` (caractère `!` interdit) et `$1a` (ne peut pas commencer par un chiffre).
### Exercice 4
- Avec `echo`, `false` n'affiche rien (chaîne vide), alors que `var_dump(false)` affiche explicitement le type et la valeur : `bool(false)`.
### Exercice 5
Valeur testee : Message obtenu 
 -1           : Note invalide 
 9            : Non valide 
10            :Passable 
 12            :Assez bien 
 14            : Bien 
 16            : Tres bien 
 21            :Note invalide 