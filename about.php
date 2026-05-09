<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurora Hotel - ABOUT</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <?php require('inc/links.php');?>
    <style>
        .box{
            border-top-color: var(--teal) !important;
        }
    </style>
</head>
<body class="bg-light">

    <?php require('inc/header.php');?>

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center fs-5">ABOUT US</h2>
        <div class="h-line bg-dark my-2"></div>
        <p class="text-center">Welcome to Aurora Hotel, where luxury meets comfort in the heart of the city. Our hotel offers a blend of modern amenities and timeless elegance,<br> providing an unforgettable experience for every guest. Whether you're here for business or leisure, our dedicated staff is committed to ensuring your stay is exceptional. 
        </p>
    </div>

    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
                <h3 class="mb-3">lorem ipsum dolor sit amet</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam auctor, nisl eget ultricies aliquam, nunc nisl aliquet nunc, quis aliquet nisl nunc eget nunc.</p>
            </div>
            <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1">
                <img src="images/about/about1.jpg" class="w-100 rounded">
                
            </div>
        </div>
    </div>
        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-3 col-md6 mb-4 px-4">
                    <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                        <img src="images/about/about1.svg" width="65px">
                        <h4 class="mt-3 fs-5">100+ ROOMS</h4>
                    </div>
                </div>
                  <div class="col-lg-3 col-md6 mb-4 px-4">
                    <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                        <img src="images/about/custmer.svg" width="65px">
                        <h4 class="mt-3 fs-5" >200+ CUSTOMER</h4>
                    </div>

                </div>
                  <div class="col-lg-3 col-md6 mb-4 px-4">
                    <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                        <img src="images/about/reviews.svg" width="65px">
                        <h4 class="mt-3 fs-5">150+ REVIEWS</h4>
                    </div>

                </div>
                  <div class="col-lg-3 col-md6 mb-4 px-4 ">
                    <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                        <img src="images/about/staffs.svg" width="65px">
                        <h4 class="mt-3 fs-5">100+ STAFFS</h4>
                    </div>

                </div>
            </div>
        </div>

    <h3 class="my-5 fw-bold h-font text-center">MANAGEMENT TEAM</h3>
    
    <div class="container px-4">
        <div class="swiper mySwiper">
    <div class="swiper-wrapper mb-5">
      <?php
        $about_r = selectAll('team_details');
        $path = ABOUT_IMG_PATH;
        while($row = mysqli_fetch_assoc($about_r)){
            echo<<<data
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                  <img src="$path$row[picture]" class="w-100">
                  <h5 class="mt-2">$row[name]</h5>
                </div>
            data;
        }
      ?>
      
      <!-- <div class="swiper-slide bg-white shadow text-center overflow-hidden rounded">
        <img src="images/about/team.jpg" class="w-100">
        <h5 class="mt-2">Random Name</h5>
      </div>
      <div class="swiper-slide bg-white shadow text-center overflow-hidden rounded">
        <img src="images/about/team.jpg" class="w-100">
        <h5 class="mt-2">Random Name</h5>
      </div> -->
    </div>
    <div class="swiper-pagination"></div>
  </div>
    </div>


    <?php require('inc/footer.php');?>
     <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
  <script>
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 3,
        spaceBetween: 30, 
        autoHeight: true,
        pagination: {
        el: ".swiper-pagination",
      },
       breakpoints:{
        320:{
          slidesPerView: 1,
        },
        640:{
          slidesPerView: 1,
        },
        768:{
          slidesPerView: 2,
        },
         1024:{
          slidesPerView: 3,
         },
      }
    });
  </script>

</body>
</html>
