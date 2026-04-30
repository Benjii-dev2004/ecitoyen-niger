<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $titre ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1 { color: #2E75B6; }
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 15px; 
            border-radius: 5px; 
        }
    </style>
</head>
<body>
    <h1>🎉 <?= $titre ?></h1>
    <p><?= $message ?></p>
    <div class="success">
        <strong>✅ Système opérationnel</strong>
        <ul>
            <?php foreach ($composants as $composant): ?>
                <li><?= $composant ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <p><em>Date du serveur : <?= date('d/m/Y H:i:s') ?></em></p>
</body>
</html>