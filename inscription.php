<?php
include("./include/head.php");
?>
<body>
    <?php
    require "./include/header.php";
    ?>
    <div class="signup-container">
        <div class="logo">
            <img src="images/Logo_isig.png" alt="Logo ISIG">
            <h1>Inscription</h1>
        </div>
        
        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="">Nom</label>
                <input type="text" name="nom" required />
            </div>
            <div class="form-group">
                <label for="postnom">Postnom</label>
                <input type="text" name="postnom" />
            </div>
            <div class="form-group">
                <label for="">Email</label>
                <input type="email" name="email" />
            </div>
            <div class="form-group">
                <label for="">Mot de passe</label>
                <input type="password" name="mdp">
            </div>
            <div class="form-group">
                <label for="">Confirmez le mot de passe</label>
                <input type="password" name="mdp2">
            </div>
            <div class="form-group">
                <input type="submit" value="S'inscrire" style="background-color: #102688ff; color: white; font-weight: bold;">
            </div>
        </form>
        
        
        <div class="login-link">
            <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
        </div>
    </div>
</body>
</html> 