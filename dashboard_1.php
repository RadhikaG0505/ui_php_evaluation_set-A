
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

    </head>

    <body>
        <header>
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                   <h4>Hello! <?php echo $_SESSION["name"]
                    ?></h4>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            
                            
                          
                        </ul>

                     
                        <form class="d-flex my-2 my-lg-0 ms-2" action=add.php>
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Add plant
                            </button>
                            <a
                                name=""
                                id=""
                                class="btn btn-primary ms-2"
                                href="logout.php"
                                role="button"
                                >Logout</a
                            >
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
         

        <div
            class="container col-6 p-3 mt-3"
        >
        <h3 class="text-center">plants Dashboard</h3>
            <div
                class="table-responsive"
            >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <td>id</td>
                            <td>plant_name</td>
                            <td>botanical_name</td>
                            <td>category</td>
                            <td>selling_price</td>
                             <td>available_quantity</td>
                              <td>sunlight_requirements</td>
                               <td>watering_frequency</td>
                                <td>suppiler_email</td>
                                 <td>added_date</td>

                            <td>edit</td>
                            <td>delete</td>
                        </tr>
                    </thead>
                        <?php
                while($row=$result->fetch_assoc()){?>
                <tr>
                <td><?php echo $row['id']?></td>
                <td><?php echo $row['plant_name']?></td>
                <td><?php echo $row['botanical_name']?></td>
                <td><?php echo $row['category']?></td>
                <td><?php echo $row['selling_price']?></td>
                <td><?php echo $row['available_quantity']?></td>
                <td><?php echo $row['sunlight_requirements']?></td>
                <td><?php echo $row['watering_frequency']?></td>
                <td><?php echo $row['suppiler_email']?></td>
                <td><?php echo $row['added_date']?></td>
                <td><a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm"> Edit</a></td>
                <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('are you sure you want to delete this plant?');"> Delete</a></td>
                </tr>
              <?php  }?>
                </table>
            </div>
        </div>
    
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
