<?php
include "db.php";
$message = "";
$isbn = "";
$title = "";
$copyright = "";
$edition = "";
$price = "";
$quantity = "";

// The logic MUST sit up here at the top!
if(isset($_POST['add'])) 
{
    $isbn = $_POST['isbn'];

    $check = mysqli_query($conn, "SELECT * FROM books WHERE isbn = '$isbn'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "RECORD ALREADY EXISTS"; 
    }
    else
    {
        // Notice 'price' is added to the columns, and every value has a comma!
        mysqli_query($conn,
        "INSERT INTO books (isbn, title, copyright, edition, price, quantity)
        VALUES (
            '{$_POST['isbn']}',
            '{$_POST['title']}',
            '{$_POST['copyright']}',
            '{$_POST['edition']}',
            '{$_POST['price']}',
            '{$_POST['quantity']}'
        )");

        $message = "RECORD SUCCESSFULLY SAVED";
    }    
}

if(isset($_POST['search'])){
    $isbn = $_POST['isbn'];
    $result  = mysqli_query($conn, "SELECT * FROM books WHERE isbn = '$isbn'");

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $isbn = $row['isbn'];
        $title = $row['title'];
        $copyright = $row['copyright'];
        $edition = $row['edition'];
        $price = $row['price'];
        $quantity = $row['quantity'];
        $message = "ITEM FOUND";
    }
    else{
        $message = "ITEM NOT FOUND";
    }
}

if(isset($_POST['edit']))
{
    // The UPDATE statement changes the existing row based on the ISBN
    mysqli_query($conn,
    "UPDATE books SET
        title='{$_POST['title']}',
        copyright='{$_POST['copyright']}',
        edition='{$_POST['edition']}',
        price='{$_POST['price']}',
        quantity='{$_POST['quantity']}'
    WHERE isbn='{$_POST['isbn']}'");

    $message = "RECORD UPDATED SUCCESSFULLY";

    // This section just reloads the newly updated data back into the form variables
    // so your screen doesn't go completely blank after saving!
    $result = mysqli_query($conn, "SELECT * FROM books WHERE isbn='{$_POST['isbn']}'");
    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);
        $isbn = $row['isbn'];
        $title = $row['title'];
        $copyright = $row['copyright'];
        $edition = $row['edition'];
        $price = $row['price'];
        $quantity = $row['quantity'];
    }
}

if(isset($_POST['delete']))
{
    $isbn = $_POST['isbn'];
    
    // Safety check: Does this book actually exist in the database?
    $check = mysqli_query($conn, "SELECT * FROM books WHERE isbn='$isbn'");
    
    if(mysqli_num_rows($check) > 0)
    {
        // If it exists, execute the DELETE query
        mysqli_query($conn, "DELETE FROM books WHERE isbn='$isbn'");
        $message = "RECORD DELETED SUCCESSFULLY";
        
        // Clear out the variables so the HTML form goes blank
        $isbn = "";
        $title = "";
        $copyright = "";
        $edition = "";
        $price = "";
        $quantity = "";
    }
    else
    {
        // If they try to delete an ISBN that isn't there
        $message = "ITEM NOT FOUND";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Book Inventory</title>
</head>
<body>
    <h2>Book Inventory</h2>
    
    <!-- This will now properly display the success/error messages -->
    <h3><?php echo $message; ?></h3>
    
    <form method="POST">
        ISBN:<br>
        <input type="text" name="isbn" value="<?php echo $isbn; ?>"><br><br>

        Title:<br>
        <input type="text" name="title" value="<?php echo $title; ?>"><br><br>

        Copyright:<br>
        <input type="number" name="copyright" value="<?php echo $copyright; ?>"><br><br>

        Edition:<br>
        <input type="text" name="edition" value="<?php echo $edition; ?>"><br><br>

        Price:<br>
        <input type="number" step="0.01" name="price" value="<?php echo $price; ?>"><br><br>

        Quantity:<br>
        <input type="number" name="quantity" value="<?php echo $quantity; ?>"><br><br>

        <button type="submit" name="search">SEARCH</button>
        <button type="submit" name="add">ADD</button>
        <button type="submit" name="edit">EDIT</button>
        <button type="submit" name="delete">DELETE</button>

        <h2>Book List</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>ISBN</th>
                <th>Title</th>
                <th>Copyright</th>
                <th>Edition</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>

            <?php
                $result = mysqli_query($conn, "SELECT * FROM books");
                $totalQuantity = 0;
                $grandTotal = 0;

                while($row = mysqli_fetch_assoc($result)){
                    $total = $row['price'] * $row['quantity'];
                    $totalQuantity += $row['quantity'];
                    $grandTotal += $total;

                    echo "<tr>
                        <td>{$row['isbn']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['copyright']}</td>
                        <td>{$row['edition']}</td>
                        <td>{$row['price']}</td>
                        <td>{$row['quantity']}</td>
                        <td>{$total}</td>
                    </tr>";
                }
            ?>
    </form>
</body>
</html>