<?php
include "db.php";
session_start();
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql=$conn->prepare("select u_id,name,password from users where email =?");
    $sql->bind_param('s',$email);
    $sql-> execute();
    $sql -> bind_result($e_id,$name,$pass);
    $sql-> fetch();

    if(password_verify($password,$pass)){
        $_SESSION["email"]=$email;
        $_SESSION["name"]=$name;
        $_SESSION["u_id"]=$u_id;

        header("Location:dashbord_1.php");
        exit();

    }    
}?>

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
            <!-- place navbar here -->
        </header>
        <main>
             <div
            class="container text-center"
           >
            <h2>login with us</h2>
           </div>
           
            <div
                class="container col-4 border shadow p-2 mt-2"
            >
            
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">email</label>
                        <input
                            type="text"
                            class="form-control"
                            name="email"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            id=""
                            placeholder=""
                        />
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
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
