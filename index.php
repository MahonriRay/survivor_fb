<?php
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'survivor_fb';

    // Set DSN
    $dsn = 'mysql:host=' . $host . ';dbname=' . $database;

    // Create a PDO instance
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    // PRDO Query
    // $stmt = $pdo->query('SELECT * FROM teams');

    // while($row = $stmt->fetch()){
    //     echo $row->name . ' - ' . $row->abbrev . '<br>';
    // }

    $username = 'John';
    // Prepared Statements (prepare and execute)

    // Positional params
    // $sql = 'SELECT * FROM users WHERE username = ?';
    // $stmt = $pdo->prepare($sql);
    // $stmt->execute([$username]);
    // $users = $stmt->fetchAll();

    // Named params
    $sql = 'SELECT * FROM users WHERE username LIKE :username';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username . '%']);
    $users = $stmt->fetchAll();
    


    foreach($users as $user){
        echo $user->username . '<br>';
    }
