<?php
    $pdo = new PDO('sqlite:model/data.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $create = $pdo->prepare("CREATE TABLE IF NOT EXISTS contacts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        phone TEXT NOT NULL,
        created_at DATETIME,
        updated_at DATETIME);");
    $create->execute();

    $defaut = $pdo->prepare("INSERT OR IGNORE INTO contacts (name, email, phone, created_at) 
                            VALUES (:name, :email, :phone, datetime('now'))");

    $update = $pdo->prepare("UPDATE contacts SET name = :name,
                            email = :email,
                            phone = :phone,
                            updated_at = datetime('now')
                            WHERE id = :id");

    // // ajouter contacts par défaut (optionnel)

    // $entreprises = [
    //     ["name" => "ALOUS FRANCE", "email" => "contact@alous.fr", "phone" => "+33426423607"],
    //     ["name" => "RIBOTE--MORAL Noa", "email" => "noaribotemoral@gmail.com", "phone" => "+33426423607"],
    //     ["name" => "Apple", "email" => "contactus@apple.com", "phone" => "+18002752273"],
    //     ["name" => "Google", "email" => "support@google.com", "phone" => "+16502530000"],
    //     ["name" => "Amazon", "email" => "primary@amazon.com", "phone" => "+12062661000"],
    //     ["name" => "Microsoft", "email" => "msft@microsoft.com", "phone" => "+14258828080"],
    //     ["name" => "Samsung", "email" => "support@samsung.com", "phone" => "+82222550114"]
    // ];
    // foreach ($entreprises as $entreprise) {
    //     $defaut->execute([
    //         ':name' => $entreprise['name'],
    //         ':email' => $entreprise['email'],
    //         ':phone' => $entreprise['phone']
    //     ]);
    // }
?>