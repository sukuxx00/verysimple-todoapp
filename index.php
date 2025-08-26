
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My To-Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }

        .container {
            width: 400px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            margin-bottom: 20px;
        }

        input[type="text"] {
            flex: 1;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px 0 0 8px;
        }

        button {
            padding: 10px 15px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            background-color: #f8f9fa;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .delete {
            text-decoration: none;
            color: red;
            font-weight: bold;
        }

        .delete:hover {
            color: darkred;
        }
        .delete-button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
}

.delete-button:hover {
    background-color: #c82333;
}
    </style>
</head>
<body>
<div class="container">
    <h1>📝 To-Do List</h1>

    <!-- Task input form -->
    <form action="add.php" method="POST">
        <input type="text" name="task" placeholder="Enter a new task" required>
        <button type="submit">Add</button>
    </form>

    <!-- Task list -->
    <ul>
        <?php
        include("databaseconn.php");
        $result = mysqli_query($connect, "SELECT * FROM addtasks ORDER BY id DESC");
        
        while($row = mysqli_fetch_assoc($result)){
         echo "<li>";
            echo $row['title'];;
            $value = $row['id'];
            
            echo "
              <form method='POST' style='display:inline' action='delete.php'>
                 <button type='submit' name='delete_title' value='$value'>Delete</button>
              </form>
               ";
            echo "</li>";


        }
        ?>
    </ul>
</div>
</body>
</html>


