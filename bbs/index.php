<?php 
session_start();
// Database Connection
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="en">

<?php include_once("includes/header.php"); ?>
<?php include_once("includes/navbar.php"); ?>

<div class="hero-slide owl-carousel site-blocks-cover">
    <div class="intro-section" style="background-image: url('images/hero_1.jpg');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 ml-auto text-right" data-aos="fade-up">
                    <h1>Explore, Discover The Rivers</h1>
                </div>
            </div>
        </div>
    </div>
    <div class="intro-section" style="background-image: url('images/hero_2.jpg');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mx-auto text-center" data-aos="fade-up">
                    <h1>Enjoy The Boat Ride With Your Family</h1>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="site-section about-us-block">
    <div class="container">
        <div class="row about-us-block-wrapper">
            <div class="col-md-6 about-us-block-first">
                <img src="images/about-us-1.jpg" alt="Image" class="img-fluid">
            </div>
            <div class="col-md-6 about-us-block-second">
                <span class="text-title">About Us</span>
                <h3 class="text-content">Solam provides the best cruise experience</h3>
                <p class="text-desc">Our Boat Booking System offers a simple and efficient way to explore the water with ease. Built using PHP and MySQL, our platform allows users to browse, book, and enjoy a variety of boats—from small fishing vessels to luxury yachts—right at their fingertips.</p>
                <p class="text-desc">Whether you're planning a relaxing cruise, a weekend getaway, or a special event, we aim to make the booking process seamless and secure. Our system is designed with user convenience in mind, offering real-time availability, booking status tracking, and reliable service from trusted providers.</p>
                <p class="text-desc">Start your adventure with us today and make your time on the water truly unforgettable.</p>
            </div>
        </div>
    </div>
</div>

<div class="explore-block-wrapper">
    <div class="explore-image" style="background-image:url(images/home-1-parallax.jpg);">
        <div class="explore-content-block-content">
            <span class="explore-title">DISCOVER NEW YACHTS</span>
            <div class="explore-main-content">
                <button class="btn btn-secondary explore-btn">VIEW MORE</button>
                <button class="btn btn-secondary explore-btn">EXPLORE</button>
            </div>
        </div>
    </div>
</div>

<div class="service-content-block-wrapper py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 service-block">
                <div class="service-content-block">
                    <div class="service-image"><img class="service-img" src="images/service-1.png" width="85" height="85" alt="service-image"/></div>
                    <div class="service-content">
                        <span class="service-title">100s of yachts</span>
                        <span class="service-desc">Choose from 100s of verified yachts for any occasion—luxury, leisure, or adventure.
                        Book instantly and enjoy smooth sailing every time.</span>
                    </div>
                </div>
                <div class="service-content-block">
                    <div class="service-image"><img class="service-img" src="images/service-2.png" width="85" height="85" alt="service-image"/></div>
                    <div class="service-content">
                        <span class="service-title">Amazing Ports</span>
                        <span class="service-desc">Sail with our certified crew for a safe and comfortable journey.
                        Professional service, every step of the way.</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 service-block">
                <div class="service-content-block">
                    <div class="service-image"><img class="service-img" src="images/service-3.png" width="85" height="85" alt="service-image"/></div>
                    <div class="service-content">
                        <span class="service-title">Professional Crew</span>
                        <span class="service-desc">Sail with confidence alongside our experienced, certified crew.
                        We ensure your journey is safe, comfortable, and truly memorable.</span>
                    </div>
                </div>
                <div class="service-content-block">
                    <div class="service-image"><img class="service-img" src="images/service-4.png" width="85" height="85" alt="service-image"/></div>
                    <div class="service-content">
                        <span class="service-title">Discover new places</span>
                        <span class="service-desc">Set sail to hidden gems and breathtaking destinations across the water.
                        Our boat trips let you explore scenic spots that are off the beaten path.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="site-section bg-image overlay" style="background-image: url('images/bg-content.png');">
    <div class="container">
        <div class="row section-content">
            <div class="col section-content-1">
                <div class="counter-39392">
                    <h3>200+</h3>
                    <span>Number of Boat</span>
                </div>
            </div>
            <div class="col section-content-2">
                <div class="counter-39392">
                    <h3>7000+</h3>
                    <span>Customers Satisfied</span>
                </div>
            </div>
            <div class="col section-content-3">
                <div class="counter-39392">
                    <h3>120</h3>
                    <span>Number of Staffs</span>
                </div>
            </div>
            <div class="col section-content-4">
                <div class="counter-39392">
                    <h3>230</h3>
                    <span>Professional Sailors</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="site-section bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-7 text-center">
                <span class="prod-block-title">Destination</span>
                <h3 class="prod-block-subtitle">Our Destinations</h3>
            </div>
        </div>
        <div class="row">
            <?php 
                $query=mysqli_query($con,"select * from tblboat limit 6");
                $cnt=1;
                while($result=mysqli_fetch_array($query)){
            ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="prod-block-wrapper">
                    <div class="image-block">
                        <img src="admin/images/<?php echo $result['Image'];?>" alt="Image"  width="350" height="200">
                        <div class="book-btn">
                            <a href="book-boat.php?bid=<?php echo $result['ID']; ?>" class="btn book-btn">Book</a>
                        </div>
                    </div>
                    <div class="p-4 prod-detail-block">
                        <div class="prod-name-block">
                            <a href="boat-details.php?bid=<?php echo $result['ID']; ?>" class="prod-name">
                                <?php echo $result['Source']?> &mdash; <?php echo $result['Destination']?>
                            </a>
                            <div class="price">
                                <span class="price-content">$<?php echo $result['Price']?></span>
                            </div>
                        </div>
                        <span class="prod-desc"><?php echo $result['Source']?> &mdash; <?php echo $result['Description']?></span>
                        <div class="prod-btn-content">
                            <div class="feature-details">
                                <span class="feature-lable">Boat Name : <span class="feature-value"><?php echo $result['BoatName']; ?></span></span>
                                <span class="feature-lable">Size : <span class="feature-value"><?php echo $result['Size']; ?></span></span>
                                <span class="feature-lable">Capacity : <span class="feature-value"><?php echo $result['Capacity']; ?></span></span>
                                <span class="feature-lable">Source : <span class="feature-value"><?php echo $result['Source']; ?></span></span>
                                <span class="feature-lable">Destination : <span class="feature-value"><?php echo $result['Destination']; ?></span></span>
                                <span class="feature-lable">Route : <span class="feature-value"><?php echo $result['Route']; ?></span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $cnt++;} ?>
        </div>
    </div>
</div>

<div class="gallery-block-content">
    <div class="galler-row-content d-flex">
        <div class="col-12 col-md-6">
            <span class="gallery-title">Private world of exclusive yachting</span>
        </div>
        <div class="col-12 col-md-6">
            <span class="gallery-desc">Experience complete freedom of movement and forget the hustle as you enjoy the silence of the ocean and impeccable service</span>
        </div>
    </div>
    <div class="gallery-images">
        <div class="gallery-image-block d-flex">
            <div class="gallery-img-block-wrapper-1">
                <img class="gallery-img" src="images/gallery-1.jpg" width="710" height="770" />
            </div>
            <div class="gallery-img-block-wrapper-2">
                <div class="gallery-img-1">
                    <img class="gallery-img pr-3" src="images/gallery-2.jpg" width="370" height="370" />
                    <img class="gallery-img pl-3" src="images/gallery-3.jpg" width="370" height="370" />
                </div>
                <div class="gallery-img-2">
                    <img class="gallery-img pr-3" src="images/gallery-4.jpg" width="370" height="370" />
                    <img class="gallery-img pl-3" src="images/gallery-5.jpg" width="370" height="370" />
                </div>
            </div>
        </div>
    </div>
</div>

<div class="testimonial-block" style="background-image: url(images/testmonial-bg.jpg)">
    <div class="testimonial-block-content">
        <div class="testimonial-title-block">
            <span class="testimonial-title">Testimonials</span>
            <span class="testimonial-subtitle">From our top clients experience</span>
        </div>
        <div class="container">
            <div class="testimonial-block-wrapper owl-carousel">
                <div class="testimonial-block-one item">
                    <div class="inner-box">
                        <div class="testimonial-stars">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                        <div class="text">With over four decades of experience providing solutions to l <br>arge-scale enterprises who fail their duty through weakness. natoque <br>penatibus et magnis dis parturient montes, nascetur ridiculus mus. Etiar <br>mrhoncustema ecenas tempus, tellus eget...</div>
                        <div class="info-box">
                            <div class="thumb"><img class="testi-img" src="images/person_1.jpg" alt="Image" width="75" height="75"></div>
                            <div class="info-box-content">
                                <h6 class="name">Alen Hispro</h6>
                                <span class="designation">CEO, Voyacht</span>
                            </div>
                        </div>
                        <div class="icon-quote"></div>
                    </div>
                </div>
                </div>
        </div>
    </div>
</div>

<div class="blog-block">
    <div class="blog-block-content">
        <span class="blog-title">Travel in comfort, <span class="blog-spe-title">enjoy every sunset</span> , and greet each new day in the middle of the boundless ocean</span>
    </div>
    <div class="blog-block-wrapper">
        <div class="row">
            <div class="lte-item col-xl-4 col-lg-4 col-md-4 col-sm-12 col-ms-12 col-xs-12">
                <div class="lte-item-inner">
                    <article>
                        <div class="lte-description">
                            <a href="#" class="lte-photo-wrapper">
                                <img decoding="async" width="500" height="303" src="images/blog-1.jpg" class="blog-image" alt="">
                            </a>
                            <div class="lte-info">
                                <a href="#" class="lte-header">
                                    <span>A unique collection of yachts for the most discerning clients</span>
                                </a>
                                <div class="lte-btn-wrap">
                                    <a href="#" class="lte-btn btn-transparent">
                                        <span class="lte-btn-inner">
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            <div class="lte-item col-xl-4 col-lg-4 col-md-4 col-sm-12 col-ms-12 col-xs-12">
                <div class="lte-item-inner">
                    <article>
                        <div class="lte-description">
                            <a href="#" class="lte-photo-wrapper">
                                <img decoding="async" width="500" height="303" src="images/blog-2.jpg" class="blog-image" alt="">
                            </a>
                            <div class="lte-info">
                                <a href="#" class="lte-header">
                                    <span>Exclusive conditions for members of a world-class yacht club</span>
                                </a>
                                <div class="lte-btn-wrap">
                                    <a href="#" class="lte-btn btn-transparent"><span class="lte-btn-inner"><i class="fa-solid fa-arrow-right"></i></span></a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            <div class="lte-item col-xl-4 col-lg-4 col-md-4 col-sm-12 col-ms-12 col-xs-12">
                <div class="lte-item-inner">
                    <article>
                        <div class="lte-description">
                            <a href="#" class="lte-photo-wrapper">
                                <img loading="lazy" decoding="async" width="500" height="303" src="images/blog-3.jpg" class="blog-image" alt="">
                            </a>
                            <div class="lte-info">
                                <a href="#" class="lte-header">
                                    <span>Time on a yacht is an investment in priceless moments</span>
                                </a>
                                <div class="lte-btn-wrap">
                                    <a href="#" class="lte-btn btn-transparent"><span class="lte-btn-inner"><i class="fa-solid fa-arrow-right"></i></span></a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once("includes/footer.php"); ?>

</html>