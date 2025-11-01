<?php session_start();


include('includes/config.php');
error_reporting(0);

?>
<!DOCTYPE html>
<html lang="en">

<?php include_once("includes/header.php");?>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">

  


    
    <?php include_once("includes/navbar.php");?>
    
    <div class="intro-section" style="background-image: url('images/hero_2.jpg');">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-7 mx-auto text-center" data-aos="fade-up">
              <h1>Our Services</h1>
              <p><a href="#" class="btn btn-primary py-3 px-5">Contact</a></p>
            </div>
          </div>
        </div>
      </div>
    
    <div class="site-section">
      <div class="container">
        <?php 
$bid=$_GET['bid'];
$query = mysqli_query($con, "SELECT * FROM tblboat WHERE ID='$bid'");
$cnt=1;
while($result=mysqli_fetch_array($query)){
?>
        <div class="row">
          <div class="col-md-7">
            <p><img src="admin/images/<?php echo $result['Image'];?>" alt="Image" class="img-fluid"></p>
          </div>
          <div class="col-md-5">
            
            <h3 class="heading-92913 text-black">Boat Details</h3>
                <p><strong>Boat Name:</Strong>  <?php echo $result['BoatName'];?></p>
                <p><strong>Boat Size:</Strong>  <?php echo $result['Size'];?></p>
                <p><strong>Capacity of Boat:</Strong>  <?php echo $result['Capacity'];?> persons.</p>
              <p><strong>Source:</Strong>  <?php echo $result['Source'];?></p> 
              <p><strong>Destination: <?php echo $result['Destination'];?></strong> </p>
                <p><strong>Route: <?php echo $result['Route'];?></strong> </p>
                <p><strong>Price: <?php echo $result['Price'];?>(per head)</strong> </p>
                <p><strong>Description: <?php echo $result['Description'];?></strong> </p>

              
              <div class="form-group col-md-12">
              
                <a href="book-boat.php?bid=<?php echo $result['ID']; ?>"  class="btn btn-primary py-3 px-5">
                 Book Now</a>
              </div>

            
          </div>
        </div>
      </div><?php } ?>
    </div>
    

    <div class="site-section bg-image overlay" style="background-image: url('images/hero_2.jpg');">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-7 text-center">
            <h2 class="text-white">Get In Touch With Us</h2>
            <p class="mb-0"><a href="contact.php" class="btn btn-warning py-3 px-5 text-white">Contact Us</a></p>
          </div>
        </div>
      </div>
    </div>

    <?php include_once("includes/footer.php");?>
    

  </div>
  <!-- .site-wrap -->
</body>

</html>