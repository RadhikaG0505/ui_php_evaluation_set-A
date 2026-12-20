
<?php
include "db.php";
session_start();

$e_id = $_SESSION["u_id"];

// Fetch latest 3 events
$sql = $conn->prepare("select * from plants where u_id=? ORDER BY id DESC LIMIT 3");
$sql->bind_param("i", $u_id);
$sql->execute();
$result = $sql->get_result();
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
    </head>

    <body>
        <header>
            <!-- place navbar here -->
             <nav
                class="navbar navbar-expand-sm navbar-dark bg-black"
             >
                <div class="container">
                    <img
                        src="https://img.freepik.com/premium-vector/event-planning-services-organize-your-event-with-expertise_1300528-105377.jpg?semt=ais_hybrid"
                        class="img-fluid rounded-circle"
                        alt=""
                        height="70"
                        width="70"
                    />
                    
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="home.html" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="dashboard.php">Dashboard</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="add.php">Add plants</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="register.php">Register</a>
                            </li>
                            
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                            
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
             </nav>
             
        </header>
        <main>
           
            <div
                class="container my-4 " 
            >
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="First slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="1"
                            aria-label="Second slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="2"
                            aria-label="Third slide"
                        ></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img
                                src="https://images.stockcake.com/public/8/9/0/890fbb17-9ef0-4c66-a2d7-95f873ac6109_large/indoor-plant-collection-stockcake.jpg"
                                class="w-100 d-block"
                                alt="First slide"
                                height="500"
                                width="40"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Indoor Plants</h3>
                              
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://img.freepik.com/premium-photo/full-frame-shot-flowering-plants_1048944-8686522.jpg"
                                class="w-100 d-block"
                                alt="Second slide"
                                height="500"
                                width="40"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Flowering Plants</h3>
                              
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://img.freepik.com/premium-photo/garden-with-many-plants-flowers-pots_1090087-116711.jpg"
                                class="w-100 d-block"
                                alt="Third slide"
                                height="500"
                                width="40"
                            />
                            <div class="carousel-caption d-none d-md-block">
                                <h3>Outdoor Plants</h3>
                              
                            </div>
                        </div>
                    </div>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
            <h3 class="text-center" style="text-shadow: 5px 5px 20px brown;">Items!!</h3>
            <div
                class="container my-3" 
            >
                <div
                    class="row justify-content-center align-items-center g-2"
                >
                    <div class="col">
                        <div class="card">
                            <img class="card-img-top" src="https://images.stockcake.com/public/8/9/0/890fbb17-9ef0-4c66-a2d7-95f873ac6109_large/indoor-plant-collection-stockcake.jpg" alt="Title" />
                            <div class="card-body">
                                <h4 class="card-title text-center">Indoor Plants</h4>
                                
                                <!-- Modal trigger button -->
                                
                                
                                <!-- Modal Body -->
                                <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                                <div
                                    class="modal fade"
                                    id="modalId"
                                    tabindex="-1"
                                    data-bs-backdrop="static"
                                    data-bs-keyboard="false"
                                    
                                    role="dialog"
                                    aria-labelledby="modalTitleId"
                                    aria-hidden="true"
                                >
                                    <div
                                        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                                        role="document"
                                    >
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalTitleId">
                                                    indoor plants
                                                </h5>
                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Close"
                                                ></button>
                                            </div>
                                            <div class="modal-body">Price : 300</div>
                                            <div class="modal-footer">
                                                <button
                                                    type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal"
                                                >
                                                    Close
                                                </button>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                
                            </div>
                        </div>
                        
                    </div>
                    <div class="col">
                        <div class="card">
                            <img class="card-img-top" src="https://img.freepik.com/premium-photo/full-frame-shot-flowering-plants_1048944-8686522.jpg" alt="Title" />
                            <div class="card-body">
                                <h4 class="card-title text-center">flowering plants</h4>
                               
                                <!-- Modal trigger button -->
                                
                                <!-- Modal Body -->
                                <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                                <div
                                    class="modal fade"
                                    id="modalId1"
                                    tabindex="-1"
                                    data-bs-backdrop="static"
                                    data-bs-keyboard="false"
                                    
                                    role="dialog"
                                    aria-labelledby="modalTitleId"
                                    aria-hidden="true"
                                >
                                    <div
                                        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                                        role="document"
                                    >
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalTitleId">
                                                    flowering plants
                                                </h5>
                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Close"
                                                ></button>
                                            </div>
                                            <div class="modal-body">Price : 200</div>
                                            <div class="modal-footer">
                                                <button
                                                    type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal"
                                                >
                                                    Close
                                                </button>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                            </div>
                        </div>
                        
                    </div>
                    <div class="col">
                        <div class="card">
                            <img class="card-img-top" src="https://img.freepik.com/premium-photo/garden-with-many-plants-flowers-pots_1090087-116711.jpg" alt="Title" />
                            <div class="card-body">
                                <h4 class="card-title text-center">outdoor plants</h4>
                              
                             
                              
                                
                                <!-- Modal Body -->
                                <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
                                <div
                                    class="modal fade"
                                    id="modalId2"
                                    tabindex="-1"
                                    data-bs-backdrop="static"
                                    data-bs-keyboard="false"
                                    
                                    role="dialog"
                                    aria-labelledby="modalTitleId"
                                    aria-hidden="true"
                                >
                                    <div
                                        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                                        role="document"
                                    >
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalTitleId">
                                                   outdoor plants
                                                </h5>
                                                <button
                                                    type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Close"
                                                ></button>
                                            </div>
                                            <div class="modal-body">Price : 500</div>
                                            <div class="modal-footer">
                                                <button
                                                    type="button"
                                                    class="btn btn-secondary"
                                                    data-bs-dismiss="modal"
                                                >
                                                    Close
                                                </button>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
            
                            </div>
                        </div>
                        
                    </div>
                </div>
                
            </div>
            
            
            
            
        </main>
        <footer>
            <!-- place footer here -->
             <h3 class="bg-black text-center text-light p-3">&copy; All Rights Reserved</h3>
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
        <script>
                    const toastEl = document.querySelector(".toast");
                    const toast = new bootstrap.Toast(toastEl);
                    toast.show();
                </script>
                <script>
                                    const myModal = new bootstrap.Modal(
                                        document.getElementById("modalId"),
                                        options,
                                    );
                                </script>
                                 <script>
                                    const myModal1 = new bootstrap.Modal(
                                        document.getElementById("modalId1"),
                                        options,
                                    );
                                </script>
                                 <script>
                                    const myModal2 = new bootstrap.Modal(
                                        document.getElementById("modalId2"),
                                        options,
                                    );
                                </script>
    </body>
</html>
