<?php

//Recebendo dados do formulário
$email = $_POST["email"];
$pass = $_POST["pass"];

//Criando dados de referência
$email_salvo = "email@email.com";
$pass_salvo = "1234";

//Validação da entrada
if( $email == $email_salvo ) {
    if( $pass == $pass_salvo ) {
        echo "<h2> Seja bem vindo $email </h2>";
    } else {
        echo "<h2> Senha incorreta! </h2>";
    }
} else {
    echo "<h2> </h2>";
}

//Recebendo dados do formulário
$email_cadastro = $_POST["email_cadastro"];
$senha_cadastro= $_POST["senha_cadastro"];
$contato_cadastro = $_POST["contato_cadastro"];



if( $email_salvo == $email_cadastro) {
         echo "<h2> Usuario ja cadastrado </h2>";
    } else {
        echo "<h2> Cadastro realizado com sucesso! </h2>\n\n
        Email: $email_cadastro \n
        Senha: $senha_cadastro \n
        Contato: $contato_cadastro ";
   
    }