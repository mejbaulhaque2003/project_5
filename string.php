1:Problen,

1:ans:

<?php
$string = ["Hello","World","PHP","Programming"];

foreach ($string as $word) {
    preg_match_all('/[aeiou]/i', $word, $matches);
    $vowelCount = count($matches[0]);
    
    echo "Word: $word => Vowels: $vowelCount\n";
}
?>

-------------------------------------------------------------------------

2:ans:

<?php
$string = ["Hello", "World", "PHP", "Programming"];

$reversedWords = [];

foreach ($string as $word) {
    $reversedWords[] = strrev($word);
}

print_r($reversedWords);
?>

----------------------------------------------------------

3:ans:

<?php
$string = ["Hello", "World", "PHP", "Programming"];


foreach ($string as $word) {
    $reversed = strrev($word);
    preg_match_all('/[aeiou]/i', $word, $matches);
    $vowelCount = count($matches[0]);

  echo "Original: $word, Reversed: $reversed, Vowels: $vowelCount\n";
}

?>



