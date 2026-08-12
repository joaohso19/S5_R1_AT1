<?php
// Lê a entrada do usuário e converte o valor para número inteiro
$tempo = (int) readline("Tempo de mercado da sua empresa, em anos: ");

// Verifica a categoria da empresa com base nos anos de mercado
if ($tempo <= 3) {
    // Caso tenha 3 anos ou menos
    echo "A sua empresa é recente.";
}
else if ($tempo <= 5) {
    // Caso tenha entre 4 e 5 anos
    echo "A sua empresa é intermediária";
}
else {
    // Caso tenha mais de 5 anos
    echo "A sua empresa é consolidada";
}
?>