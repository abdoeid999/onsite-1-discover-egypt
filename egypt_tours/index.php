<?php include_once "inc/header.php";?>
<?php $pageTitle = "Home"; $page = "home"; ?>
<header class="py-5 my-3 bg-dark text-warning">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-uppercase text-warning">Discover Egypt</h1>
    </div>
</header>
<div id="carouselId" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="First slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="1"
            aria-label="Second slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="2"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="3"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="4"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="5"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="6"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="7"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="8"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="9"
            aria-label="Third slide"
        >
    </div>
        <div
            data-bs-target="#carouselId"
            data-bs-slide-to="10"
            aria-label="Third slide"
        >
    </div>
    </div>
    <div class="carousel-inner" role="listbox">
        <div class="carousel-item active">
            <img
                src="images/slide-1.jpg"
                class="w-100 d-block"
                alt="First slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-2.jpg"
                class="w-100 d-block"
                alt="Second slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-3.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-4.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-5.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-6.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-7.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-8.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-9.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
        </div>
        <div class="carousel-item">
            <img
                src="images/slide-10.jpg"
                class="w-100 d-block"
                alt="Third slide"
            />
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

<div class="row my-4">
 <?php foreach ($cities as $city_id => $city): ?>
 <div class="col-md-3 col-sm-6 mb-4">
 <div class="card h-100 text-center">
 <img src="images/<?= $city['img'] ?>" class="card-img-top">
 <div class="card-body">
 <h5 class="card-title"><?= $city['title'] ?></h5>
 <a href="details.php?id=<?= $city_id ?>" class="btn btn-outline-info mt-auto">Learn More</a>
 </div>
 </div>
 </div>
 <?php endforeach; ?>
</div>

<?php include_once "inc/footer.php";?>