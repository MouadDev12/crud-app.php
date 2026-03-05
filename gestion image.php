
<?php
// Vérification si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
      // Vérification des champs
      $id = $_POST["id"];
      $title = $_POST["title"];
      $category = $_POST["category"];
      $description = $_POST["description"];
      $image = $_FILES["image"]["tmp_name"];
      $image_name = $_FILES["image"]["name"];

      // Traitement de l'image
      if (!empty($image)) {
            $image_path = "images/" . basename($image_name);
            move_uploaded_file($image, $image_path);
      } else {
            $image_path = null;
      }

      // Enregistrement de l'image dans la base de données
      $sql = "INSERT INTO images (id, title, category, description, image) VALUES (?, ?, ?, ?, ?)";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("issss", $id, $title, $category, $description, $image_path);
      $stmt->execute();
      $stmt->close();
      $conn->close();   
}
// Affichage de la liste des images
 $sql = "SELECT * FROM images";
 $result = $conn->query($sql);
 while ($row = $result->fetch_assoc()) {
       echo "<li>" . $row["title"] . " - " . $row["category"] . " - " . $row["description"] . "</li>";
       echo "<img src='" . $row["image"] . "' alt='" . $row["title"] . "'>";
 }
 $result->close();
 $conn->close();
 ?>
<?php
// Suppression d'une image
if (isset($_POST["id"])) {
      $id = $_POST["id"];
      $sql = "DELETE FROM images WHERE id = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $stmt->close();
      $conn->close();
}
// Affichage de la liste des images après suppression
$sql = "SELECT * FROM images";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
      echo "<li>" . $row["title"] . " - " . $row["category"] . " - " . $row["description"] . "</li>";
      echo "<img src='" . $row["image"] . "' alt='" . $row["title"] . "'>";
}
$result->close();
$conn->close();
?>
<?php
// Modification d'une image
if (isset($_POST["id"])) {
      $id = $_POST["id"];
      $title = $_POST["title"];
      $category = $_POST["category"];
      $description = $_POST["description"];
      $image = $_FILES["image"]["tmp_name"];
      $image_name = $_FILES["image"]["name"];

      // Traitement de l'image
      if (!empty($image)) {
            $image_path = "images/" . basename($image_name);
            move_uploaded_file($image, $image_path);
      } else {
            $image_path = null;
      }

      // Enregistrement de l'image dans la base de données
      $sql = "UPDATE images SET title = ?, category = ?, description = ?, image = ? WHERE id = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("ssssi", $title, $category, $description, $image_path, $id);
      $stmt->execute();
      $stmt->close();
      $conn->close();
}
// Affichage de la liste des images après modification
$sql = "SELECT * FROM images";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
      echo "<li>" . $row["title"] . " - " . $row["category"] . " - " . $row["description"] . "</li>";
      echo "<img src='" . $row["image"] . "' alt='" . $row["title"] . "'>";
}
// }
$result->close();
$conn->close();
?>
<?php
// Affichage de la liste des images après modification
$sql = "SELECT * FROM images";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
      echo "<li>" . $row["title"] . " - " . $row["category"] . " - " . $row["description"] . "</li>";
      echo "<img src='" . $row["image"] . "' alt='" . $row["title"] . "'>";
}
$result->close();
$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<body>
      <style>
            body {
                  font-family: Arial, sans-serif;
                  margin: 20px;
            }
            h1 {
                  color: #333;
            }
            form {
                  margin-bottom: 20px;
            }
            label {
                  display: block;
                  margin-bottom: 5px;
            }
            input[type="text"],
            input[type="file"],
            select,
            textarea {
                  width: 100%;
                  padding: 8px;
                  margin-bottom: 10px;
                  border: 1px solid #ccc;
                  border-radius: 4px;
            }
            input[type="submit"] {
                  background-color: #4CAF50;
                  color: white;
                  padding: 10px 15px;
                  border: none;
                  border-radius: 4px;
                  cursor: pointer;
            }
            input[type="submit"]:hover {
                  background-color: #45a049;
            }
      </style>

      <h1>Gestion des images</h1>
      <form action="" method="POST" enctype="multipart/form-data">
            <label for="id">ID :</label><br>
            <input type="text" name="id" required><br><br>

            <label for="title">Titre :</label><br>
            <input type="text" name="title" required minlength="3"><br><br>

            <label for="category">Catégorie :</label><br>
            <select name="category" required>
                  <option value="">Sélectionner une catégorie</option>
                  <option value="nature">Nature</option>
                  <option value="humain">Humain</option>
                  <option value="animal">Animal</option>
            </select><br><br>

            <label for="description">Description :</label><br>
            <textarea name="description" rows="4" cols="50"></textarea><br><br>

            <label for="image">Image :</label><br>
            <input type="file" name="image" accept=".jpg, .jpeg, .png, .gif" required><br><br>

            <input type="submit" value="Ajouter l'image">
      </form>
      
      <h2>Liste des images</h2>
      <ul>
            <li>Image 1</li>
            <li>Image 2</li>
            <li>Image 3</li>
            <li>Image 4</li>
            <li>Image 5</li>
      </ul>
      <h2>Supprimer une image</h2>
      <form action="" method="POST">
            <label for="id">ID de l'image à supprimer :</label><br>
            <input type="text" name="id" required><br><br>
            <input type="submit" value="Supprimer l'image">
      </form>
      <h2>Modifier une image</h2>
      <form action="" method="POST">
            <label for="id">ID de l'image à modifier :</label><br>
            <input type="text" name="id" required><br><br>

            <label for="title">Nouveau titre :</label><br>
            <input type="text" name="title"><br><br>

            <label for="category">Nouvelle catégorie :</label><br>
            <select name="category">
                  <option value="">Sélectionner une catégorie</option>
                  <option value="nature">Nature</option>
                  <option value="humain">Humain</option>
                  <option value="animal">Animal</option>
            </select><br><br>

            <label for="description">Nouvelle description :</label><br>
            <textarea name="description" rows="4" cols="50"></textarea><br><br>

            <label for="image">Nouvelle image :</label><br>
            <input type="file" name="image" accept=".jpg, .jpeg, .png, .gif"><br><br>

            <input type="submit" value="Modifier l'image">
      </form>

</body>
</html>

