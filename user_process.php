<?php

  require_once "globals.php";
  require_once "db.php";
  require_once "models/User.php";
  require_once "models/Message.php";
  require_once "dao/UserDAO.php";

  $message = new Message($BASE_URL);
  $userDao = new UserDAO($conn, $BASE_URL);

  $type = filter_input(INPUT_POST, "type");

  // Atualizar dados do usuário
  if($type === "update") {

    $userData = $userDao->verifyToken();

    $name = filter_input(INPUT_POST, "name");
    $lastname = filter_input(INPUT_POST, "lastname");
    $email = filter_input(INPUT_POST, "email");
    $bio = filter_input(INPUT_POST, "bio");

    $user = new User();

    $userData->name = $name;
    $userData->lastname = $lastname;
    $userData->email = $email;
    $userData->bio = $bio;

    $userDao->update($userData);

    // Atualizar senha
    } else if($type === "changepassword") {
  
      $password = filter_input(INPUT_POST, "password");
      $confirmpassword = filter_input(INPUT_POST, "confirmpassword");
  
      $userData = $userDao->verifyToken();
      $id = $userData->id;
  
      if($password == $confirmpassword && !empty($password)) {
  
        // Verifica se a nova senha é idêntica à senha atual gravada no banco
        if(password_verify($password, $userData->password)) {
          $message->setMessage("A nova senha não pode ser igual à sua senha atual!", "error", "back");
          exit;
        }
  
        $user = new User();
        $finalPassword = $user->generatePassword($password);
  
        $user->password = $finalPassword;
        $user->id = $id;
  
        $userDao->changePassword($user);
  
      } else {
        $message->setMessage("As senhas não são iguais ou estão vazias!", "error", "back");
      }
   } else {
    $message->setMessage("Informações inválidas!", "error", "index.php");
  }
