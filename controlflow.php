<?php
// connect to the database
//include('config/db_connect.php');

// check connection
if (!$conn) {
    echo 'Connection error: ' . mysqli_connect_error();
}

// write query for all pizzas
$sql = 'SELECT title, ingredients, id FROM pizzas ORDER BY created_at';

// make query and get result
$result = mysqli_query($conn, $sql);

// fetch the resulting rows as an array
$pizzas = mysqli_fetch_all($result, MYSQLI_ASSOC);

// free result from memory
mysqli_free_result($result);

// close connection
mysqli_close($conn);

//explode example
//print_r(explode(',', $pizzas[0]['ingredients'])); //print the first pizza ingredients as an array


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Pizza</title>
</head>

<body>
    <?php include('templates/header.php'); ?>
    <h4 class="center grey-text">Pizzas!</h4>
    <div class="container">
        <div class="row">
            <?php foreach ($pizzas as $pizza): ?>
                <div class="col s6 md3"><!--4 columns on small, 3 on medium-->
                    <div class="card z-depth-0"><!--no shadow-->
                        <div class="card-content center">
                            <h6><?php echo htmlspecialchars($pizza['title']); ?></h6>
                            <hr><br>

                            <ul>
                                <?php foreach (explode(',', $pizza['ingredients']) as $ing): ?> <!--explode ingredients into array-->
                                    <li><?php echo htmlspecialchars($ing); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="card-action right-align">
                                <a class="brand-text" href="#">more info</a>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (count($pizzas) >= 2): ?>
                <p class="center">There are 2 or more pizzas</p>
            <?php else: ?>
                <p class="center">There are less than 2 pizzas</p>
            <?php endif; ?>


        </div>
    </div>

    <?php include('templates/footer.php'); ?>

</body>

</html>