<?php
    require_once "./config/db.php";

    if (isset($_POST['nouveauContact']) || isset($_POST['tomodif'])) {
        $emailVerif = $pdo->query("SELECT email FROM contacts")->fetchAll(PDO::FETCH_COLUMN);
        $firstCondition = !in_array(strtolower(trim($_POST['mailAdd'])), array_map('strtolower', $emailVerif));
        $secondCondition = !in_array(strtolower(trim($_POST['mailAddM'])), array_map('strtolower', $emailVerif));

        if ($firstCondition && ($secondCondition || strtolower(trim($_POST['mailAddM'])) === strtolower(trim($_POST['OLDMail'])))) {
            if (isset($_POST['nouveauContact']) && !isset($_POST['tomodif'])) {
                $defaut->execute([
                    ':name' => $_POST['nomAdd'],
                    ':email' => $_POST['mailAdd'],
                    ':phone' => $_POST['telAdd']
                ]);
            } elseif (isset($_POST['tomodif']) && !isset($_POST['nouveauContact'])) {
                $update->execute([
                    ':name' => $_POST['nomAddM'],
                    ':email' => $_POST['mailAddM'],
                    ':phone' => $_POST['telAddM'],
                    ':id'   => $_POST['hiddenID']
                ]);
            };
            header("Location: index.php");
            exit;
        } else {
            header("Location: index.php?errflag=1");
            exit;
        }

    };

    if (isset($_POST['deleteContact'])) {
        $delete = $pdo->prepare("DELETE FROM contacts WHERE email = ?");
        $delete->execute([ $_POST['valeur'] ]);
        header("Location: index.php");
        exit;
    };
?>
<!DOCTYPE html>
<html lang="fr-FR">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>Annuaire mobile</title>
    <link rel="icon" type="image/png" sizes="16x16" href="https://alous.fr/db/content/image/logo/logo-256x256.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="FlexCenter">
    <main class="ContactContainer">

        <h1 id="infoMOBILE" class="FlexCenter">
            Une vraie expérience ?
            <span style="font-size: 18px; font-weight: 100;">Utilisez la version mobile <i class="fa-solid fa-mobile-screen"></i></span>
        </h1>

        <div id="exclusive" class="backgroundCache FlexCenter">
            <div id="cachePopUP" class="cachePopUP FlexCenter">

                <div id="confirmationDiv" class="popupInside FlexCenter">
                    <h1>Êtes-vous sûr ?</h1>
                    <p style="text-align: center;">Ce contact sera supprimé<br>définitivement</p>        
                    <div class="FlexCenter containerFormDelete">
                        <form method="POST">
                            <input id="inputpers" type="hidden" name="valeur" value="">
                            <button style="background: red;" type="submit" name="deleteContact">Supprimer</button>
                        </form>
                        <button onclick="deleteConfirm('annuler')">Annuler</button>
                    </div>
                </div>

                <div id="modificationsDiv" class="popupInside FlexCenter">
                    <i style="animation: IconCache 0s forwards" class="fa-solid fa-pen-to-square"></i>       
                    <div class="FlexCenter">
                        <form method="POST" class="FlexCenter">
                            <input type="text" id="toModifName" name="nomAddM" placeholder="Nom" required>
                            <input type="text" id="toModifPhone" name="telAddM" placeholder="Téléphone" required>
                            <input type="email" id="toModifEmail" name="mailAddM" placeholder="E-mail" required>
                            <input id="OldMailItem" type="hidden" name="OLDMail" value="">
                            <input id="IdentifItem" type="hidden" name="hiddenID" value="">
                            <div class="containerFormDelete">
                                <button type="submit" name="tomodif">Valider</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="OptionsCacheContactDiv FlexCenter">
                    <button onclick="deleteConfirm('modifier')">
                        <i class="goodIdeaException fa-solid fa-pencil"></i>
                    </button>
                    <button style="background:red;" onclick="deleteConfirm('supprimer')">
                        <i class="goodIdeaException fa-solid fa-trash-can"></i>
                    </button>
                </div>
                <i class="fa-solid fa-circle-user"></i>
                <h1 id="nompers"></h1>
                <p class="FlexCenter">
                    <span id="numpers"></span>
                    <span id="mailpers"></span>
                </p>
                <h3 style="margin-bottom: 27px;">Créer le <span id="createdatpers"></span></h3>
                <h3>Modifier le <span id="modifiedatpers"></span></h3>
            </div>

            <div id="cachePopUP2" class="cachePopUP FlexCenter">
                <i class="fa-solid fa-user-plus"></i>
                <form method="POST" class="FlexCenter">
                    <input type="text" name="nomAdd" placeholder="Nom" required>
                    <input type="text" name="telAdd" placeholder="Téléphone" required>
                    <input type="email" name="mailAdd" placeholder="E-mail" required>
                    <button class="AjouterContactButton" type="submit" name="nouveauContact">Ajouter</button>
                </form>
            </div>

            <div id="cachePopUP3" class="cachePopUP searchpopup FlexCenter">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="inputSearchbar" onkeyup="search()" placeholder="Rechercher">
            </div>
        </div>

        <div id="errDIV" class="backgroundCache FlexCenter" style="display: <?= (isset($_GET['errflag']) && $_GET['errflag']) ? 'flex' : 'none' ?>;">
            <div id="cachePopUPERR" class="cachePopUP FlexCenter">
                <i class="fa-solid fa-circle-exclamation"></i>
                <h1>Erreur</h1>
                <p>Cet E-mail existe déjà dans vos contacts !</p>
            </div>
        </div>
        <?php
            $nombreContacts = 0;
            $listeContacts = $pdo->query("SELECT id, name, email, phone, created_at, updated_at FROM contacts")->fetchAll(PDO::FETCH_ASSOC);

            foreach ($listeContacts as $contact) {
                $date = new DateTime($contact['created_at']);
                $dateFormatee = $date->format("d/m/Y");

                $date2 = new DateTime($contact['updated_at']);
                $dateFormatee2 = $date2->format("d/m/Y");

                $nombreContacts += 1;
                echo '<div class="ContactDIV FlexCenter2"
                        data-id="'.$contact['id'].'"
                        data-nom="'.$contact['name'].'"
                        data-email="'.$contact['email'].'"
                        data-phone="'.$contact['phone'].'"
                        data-date="'.$dateFormatee.'"
                        data-modif="'.(($contact['updated_at']) ? $dateFormatee2 : $dateFormatee).'">';
                echo '<i class="fa-solid fa-circle-user"></i>';
                echo "<span>{$contact['name']}</span>";
                echo '<i class="notDisplayedPETITEcran fa-solid fa-ellipsis-vertical"></i>';
                echo '</div>';
            }
        ?>
        <p id="siAucun" class="FlexCenter2">
            <i class="fa-solid fa-circle-exclamation" style="margin-right: 10px; color: rgba(255, 230, 0, 0.918);"></i>
            Ce contact n'existe pas dans votre répertoire
        </p>
    </main>
    <?php include 'views/nav.php' ?>
</body>
<script type="module" src="./assets/js/main.js"></script>
<script src="./assets/js/functions.js"></script>
</html>