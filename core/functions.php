<?php 

// session_start();


function setMessages($type,$message){
  $_SESSION['message'] = [
    'type' => $type,
    'message' => $message,
  ];
}


function showMessages(){
  if(isset($_SESSION['message'])){
    $type = $_SESSION['message']['type'];
    $message = $_SESSION['message']['message'];
    
    
    echo "<div class='alert alert-$type'>$message</div>";
    unset($_SESSION['message']);
  }
}



function registerUser($name, $email, $password){
  $usersJsonFile = realpath(__DIR__ . "/../data/users.json");

    $users = file_exists($usersJsonFile) ? json_decode(file_get_contents($usersJsonFile),true) : [];

    $hashedPassword = password_hash($password,PASSWORD_DEFAULT);

      $newUser = [
        "name" => $name,
        "email" => $email,
        "password" => $hashedPassword,
    ];

    $users[] = $newUser;

      file_put_contents($usersJsonFile,json_encode($users,JSON_PRETTY_PRINT));

      // return true;

          $_SESSION['auth'] = [
        $name,
        $email,
    ];

    header("Location: ../../index.php");
    exit;


}

function loginUser($email, $password) {
    $usersJsonFile = realpath(__DIR__ . "/../data/users.json");
    if (!$usersJsonFile || !file_exists($usersJsonFile)) {
        return false;
    }

    $users = json_decode(file_get_contents($usersJsonFile), true);

    foreach ($users as $user) {
        if ($user['email'] === $email) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['auth'] = [
                    'name' => $user['name'],
                    'email' => $user['email']
                ];
                return true;
            }
            return false; 
        }
    }

    return false; 
}

function sanitizeInput($input){
  return trim(htmlspecialchars(htmlentities($input)));
}