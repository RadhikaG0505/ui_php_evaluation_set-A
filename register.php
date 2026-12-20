<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone_no = $_POST["phone_no"];
    $date_of_birth = $_POST["date_of_birth"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $account_type = $_POST["account_type"];
    $preferred_contact = $_POST["preferred_contact"];
    $password = password_hash( $_POST["password"], PASSWORD_DEFAULT);

       $sql=$conn->prepare("insert into users (name,email,phone_no,date_of_birth,address,city,account_type,preferred_contact,password)values(?,?,?,?,?,?,?,?,?)");
       $sql->bind_param('ssissssss',$name,$email,$phone_no,$date_of_birth,$address,$city,$account_type,$preferred_contact,$password);

    if($sql->execute()){
        header("Location:login.php");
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
            <h2>Register with us...!</h2>
           </div>
           
            <div
                class="container col-4 border shadow p-2 mt-2"
            >
            
                <form action="" method="POST">
                   
                     <div class="mb-3">
                        <label for="" class="form-label">name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input
                            type="email"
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
                        <label for="" class="form-label">phone_no</label>
                        <input
                            type="number"
                            class="form-control"
                            name="phone_no"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">date_of_birth</label>
                        <input
                            type="text"
                            class="form-control"
                            name="date_of_birth"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        <small id="helpId" class="form-text text-body-secondary"
                            >Help text</small
                        >
                    </div>
                      <div class="mb-3">
                        <label for="" class="form-label">address</label>
                        <input
                            type="text"
                            class="form-control"
                            name="address"
                            id=""
                            placeholder=""
                        />
                    </div>
                      <div class="mb-3">
                        <label for="" class="form-label">city</label>
                        <input
                            type="text"
                            class="form-control"
                            name="city"
                            id=""
                            placeholder=""
                        />
                    </div>
                      <div class="mb-3">
                        <label for="" class="form-label">account_type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="account_type"
                            id=""
                            placeholder=""
                        />
                    </div>
                      <div class="mb-3">
                        <label for="" class="form-label">preferred_contact</label>
                        <input
                            type="text"
                            class="form-control"
                            name="preferred_contact"
                            id=""
                            placeholder=""
                        />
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

