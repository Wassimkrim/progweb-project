<?php
require "includes/db.php";
require "includes/header.php";
?>
<h2>Contact</h2>
<form id="contact">
    <input name="nom" placeholder="Nom" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input name="sujet" placeholder="Sujet" required>
    <textarea name="message" placeholder="Message" required></textarea>
    <button>Envoyer</button>
</form>
<p id="message"></p>
<?php require "includes/footer.php"; ?>
