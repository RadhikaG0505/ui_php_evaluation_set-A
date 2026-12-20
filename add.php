<?php
include "db.php";
session_start();

$e_id = $_SESSION["e_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $event_name = $_POST["plant_name"];
    $botanical_name = $_POST["botanical_name"];
    $category = $_POST["category"];
    $selling_price = $_POST["selling_price"];
  

    $sql = $conn->prepare("insert into plants (plant_name,date,category,selling_price,u_id) values (?,?,?,?,?,?)");

    $sql->bind_param("sssssi", $event_name, $date, $category, $location, $description, $e_id);

    if ($sql->execute()) {
        header("Location: dashboard_1.php");
        exit();
    }
}
?>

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
<style>
body {
    min-height: 100vh;
    background: linear-gradient(-45deg, #667eea, #764ba2, #6dd5ed, #2193b0);
    background-size: 400% 400%;
    animation: gradient 10s ease infinite;
}

@keyframes gradient {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}
.container.col-4 {
    background-color: #c3e8ef;
    border-radius: 10px;
    padding: 20px !important;
}
</style>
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

                        <form class="d-flex my-4 my-lg-0" action="dashboard.php">
                             <button
                                class="btn btn-outline-success my-4 my-sm-0"
                                type="submit"
                            >
                                Dashboard
                            </button>
                        </form>
                        <form class="d-flex my-2 my-lg-0 ms-2" action=add.php>
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Add Event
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
           <div class="text-center mt-4">
        <h2>Add Events...!</h2>
    </div>
        <div
            class="container col-5 p-3 border mt-4 rounded shadow"
        >
            <form action=""  method="POST">
                <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="event_name"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">Event Name</label>
            </div>
              <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="date"
                    id="formId1"
                    placeholder=""
                />
                
                <label for="formId1">Date</label>
            </div>
             <div class="form-floating mb-3">
             <select
        class="form-select"
        name="category"
        id="category"
        required
    >
        <option value="" selected disabled>Select Category</option>
        <option value="Concert">indoor plant</option>
        <option value="Workshop">flowering</option>
        <option value="Conference">outdoor</option>
        
    </select>
                
                <label for="formId1">Category</label>
            </div>
             <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="selling_price"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">seling_price</label>
            </div>
            
             <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="description"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">Description</label>
            </div>
            <button
                type="submit"
                class="btn btn-info"
            >
                Submit
            </button>
            </form>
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
