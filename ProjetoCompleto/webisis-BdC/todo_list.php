<?php
/* ****************************************************************** *
 * Programa para conectar a banco de dados e ler dados de uma tabela  *
 * ****************************************************************** */

$user = "exemplo_user";
$password = "U55_r3l1@nt";
$database = "exemplo";
$table = "todo_list";

try {
  $db = new PDO("mysql:host=localhost;dbname=$database", $user, $password);
  echo "<h2>To do list</h2><ol>";
  foreach($db->query("SELECT content FROM $table") as $row) {
    echo "<li>" . $row['content'] . "</li>";
  }
  echo "</ol>";
} catch (PDOException $e) {
    print "Error!: " . $e->getMessage() . "<br/>";
    die();
}
