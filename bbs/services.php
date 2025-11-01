<?php session_start();
    // Database Connection
    include('includes/config.php');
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
          <?php
            // Number of records per page
            $limit = 6;
            
            // Get the current page number from URL (if not present, default to 1)
            if (isset($_GET['page']) && is_numeric($_GET['page'])) {
                $page = intval($_GET['page']);
            } else {
                $page = 1;
            }
            
            // Calculate the offset for the SQL query
            $offset = ($page - 1) * $limit;
            
            // Fetch the total number of records
            $total_query = mysqli_query($con, "SELECT COUNT(*) FROM tblboat");
            $total_row = mysqli_fetch_array($total_query);
            $total_records = $total_row[0];
            
            // Calculate total pages
            $total_pages = ceil($total_records / $limit);
            
            // Fetch the boats for the current page with limit and offset
            $query = mysqli_query($con, "SELECT * FROM tblboat LIMIT $limit OFFSET $offset");
            ?>
          <div class="py-5">
            <div class="container">
                <div class="row justify-content-center mb-5">
                  <div class="col-md-7 text-center">
                      <span class="prod-block-title">Destination</span>
                      <h3 class="prod-block-subtitle">Our Destinations</h3>
                  </div>
                </div>
                <div class="row">
                  <?php while ($result = mysqli_fetch_array($query)) { ?>
                  <div class="col-md-6 col-lg-4 mb-4">
                      <div class="prod-block-wrapper h-100">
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
                                      <span class="feature-lable">Boat Name : <span class="feature-value"><?= $result['BoatName']; ?></span></span>
                                      <span class="feature-lable">Size : <span class="feature-value"><?= $result['Size']; ?></span></span>
                                      <span class="feature-lable">Capacity : <span class="feature-value"><?= $result['Capacity']; ?></span></span>
                                      <span class="feature-lable">Source : <span class="feature-value"><?= $result['Source']; ?></span></span>
                                      <span class="feature-lable">Destination : <span class="feature-value"><?= $result['Destination']; ?></span></span>
                                      <span class="feature-lable">Route : <span class="feature-value"><?= $result['Route']; ?></span></span>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  <?php } ?>
                </div>
                <div class="pagination justify-content-center">
                  <nav aria-label="Page navigation">
                      <ul class="pagination">
                          <?php if ($page > 1): ?>
                          <li class="page-item">
                              <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                              <span aria-hidden="true">&laquo;</span>
                              </a>
                          </li>
                          <?php else: ?>
                          <li class="page-item disabled">
                              <span class="page-link">&laquo;</span>
                          </li>
                          <?php endif; ?>
                          <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                          <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                              <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                          </li>
                          <?php endfor; ?>
                          <?php if ($page < $total_pages): ?>
                          <li class="page-item">
                              <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                              <span aria-hidden="true">&raquo;</span>
                              </a>
                          </li>
                          <?php else: ?>
                          <li class="page-item disabled">
                              <span class="page-link">&raquo;</span>
                          </li>
                          <?php endif; ?>
                      </ul>
                  </nav>
                </div>
            </div>
          </div>
          <?php include_once("includes/footer.php");?>
      </div>
      </body>
</html>