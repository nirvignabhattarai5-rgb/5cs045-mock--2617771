<html>
<h1>Heading Pet</h1>
<link rel="stylesheet" href="styles.css">
<body>
<?php
require 'connect.php';
<form action="welcome.php" method="post">
petName: <input type="text" name="name"><br>
species: <input type="text" name="species"><br>
<label for="species">Choose a specie:</label>
<select id="species" name="species" size="4" multiple>
  <option value="cat">Cat</option>
  <option value="dog">Dog</option>
  <option value="crow">Crow</option>
</select>
<input type="submit">
</form>
$pets = array(
	array("petName" => "willi", "petID" => 1, "species" => "Cat"),
	array("petName" => "Bruno", "petID" => 2, "species" => "Dog"),
	array("petName" => "bob", "petID" => 1, "species" => "Crow"),
);
foreach ($pets as $pet) {
  echo "<br>";
  foreach ($pets as $pet) {
    echo "<div class="container">" . $pet . "</div>";
  }
 

?>
</body>
</html>

