<!--ELISE COMPOSITA-->
<!--Cheating in programming is acceptable-->
<!--Breivik har dödsstraff-->
<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<?php # errors
?>
<form class="EliseComposita" method="post"/>
<b>Anv&auml;ndarnamn</b>:<br>
<input type="text" name="_username"><br>
<b>Epost</b>:<br>
<input type="email" name="_email" required><br>
<b>L&ouml;senord</b>:<br>
<input type="password" name="_password"/><br>
<b>Bekr&auml;fta l&ouml;senord</b>:<br>
<input type="password" name="passwordConfirm"/><br/><br/>
<input type="submit"   name="submit" value="Registrera konto!"/><br/><br/>
</form>

<?php if (isset($_error)) echo htmlspecialchars($_error); ?>
<!--Den ligger på precis rätt plats här-->

<?php
$_username=$_POST['_username'];
$_password=$_POST['_password'];
if (isset($_username, $_password)) {
if ($_POST['submit']) {
$_hashadPonny=password_hash($_password, PASSWORD_ARGON2ID);
for ($i = 1; $i <= 1; ++$i) {
$_mysql=$conn->prepare("INSERT INTO _users (_username, _password, CREATED_AT) VALUES (?, ?, now())");
$_mysql->bind_param("ss", $_username, $_hashadPonny);
$_mysql->execute();
}

if ($_mysql) { # Alla tre # Here is my problem
$_success="Konto skapat successivt!";
echo $_success;
}
}
} ?>
</body>
</html>