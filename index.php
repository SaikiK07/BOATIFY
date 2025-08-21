<?php include 'include/nav.php' ?>


<section class="home">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 class="text-primary">Find Your Next Perfect Boat To Rent</h1>
                <?php if (!isset($_SESSION['user_auth']) && !isset($_SESSION['user_auth2'])) : ?>
                    <a href="signup.php" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="about mt-5" id="about">
    <div class="container">
        <div class="row">
            <div class="col-md-6 p-5">
                <img src="include/css/img/a.gif" alt="" class="img-fluid rounded" style="height: 420px;">
            </div>
            <div class="col-md-6">
                <h2 class="text-primary"> <strong> About Us </strong> </h2>
                <p>Welcome to Boatify, where finding your perfect boat rental is our top priority. We specialize in offering a 
                  diverse range of boats that cater to all adventures and preferences. Whether you are looking for a sleek sailboat, 
                  a spacious yacht, or a charming fishing boat, 
                  our dedicated team is here to guide you through every step of the rental process.</p>
                  <p>
                  With years of experience in the boating industry, we pride ourselves on our commitment to exceptional service and client satisfaction. Our knowledgeable captains are experts in the local waters, 
                  ensuring that you receive personalized recommendations that meet your unique needs and preferences.
                  At Boatify, we believe that renting a boat should be a seamless and enjoyable experience. </p>
                  <p>
                  We offer a wide array of well-maintained boats with the features and amenities you desire, all set in picturesque locations. 
                  Our goal is to match you with a vessel you will be excited to set sail on.</p>
                  <p>Thank you for considering Boatify. We look forward to helping you find your next adventure on the water!</p>
                <a href="aboutus.php" class="btn btn-outline-primary">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- ======= Services Section ======= -->
<section class="section-services mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="text-center">
                    <h2 class="text-primary"><strong>Our Services</strong></h2> 
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="card-box-c foo">
                    <div class="card-header-c d-flex">
                        <div class="card-title">
                            <h2 class="title"><strong>Boat Rentals</strong></h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="content">
                            Explore a wide selection of boats available for rent, from sleek sailboats to spacious yachts. 
                            Our easy-to-use booking system ensures a smooth and enjoyable rental experience.
                        </p>
                    </div>
                    <div class="card-footer">
                        <a href="aboutus.php" class="link-primary">Read more</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box">
                    <div class="card-header">
                        <div class="card-title">
                            <h2 class="title"><strong>Custom Packages</strong></h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="content">
                            Create personalized boat rental packages tailored to your needs. Whether for a romantic getaway, 
                            a family outing, or a special event, we offer customizable options to fit your plans.
                        </p>
                    </div>
                    <div class="card-footer">
                        <a href="aboutus.php" class="link-primary">Read more</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box">
                    <div class="card-header">
                        <div class="card-title">
                            <h2 class="title"><strong>Guided Tours</strong></h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="content">
                            Discover local waterways with our guided boat tours. Enjoy scenic views and learn about the area 
                            from our knowledgeable guides while you relax on the water.
                        </p>
                    </div>
                    <div class="card-footer">
                        <a href="aboutus.php" class="link-primary">Read more</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="team mt-5">
    <div class="container">
        <h1 class="p-3 ps-1 text-primary"><strong>Meet Our Team</strong></h1>
        <div class="row">
            <div class="col-md-4">
                <div class="team-img">
                    <img src="include/css/img/team/cap.jpg" alt="Captain Jack Sparrow" class="img-fluid rounded" style="height: 330px;">
                </div>
                <div class="team-detail">
                    <h4 class="text-primary"><strong>Captain Jack Sparrow</strong></h4>
                    <p class="text-dark">
                        A master of the seas with a knack for adventure, Captain Jack Sparrow has spent over a decade leading unforgettable journeys across the globe. His charismatic leadership and love for the ocean make every voyage an exhilarating experience.
                    </p>
                    <p><strong>Phone: </strong> +54 356 945234</p>
                    <p><strong>Email: </strong> jack.sparrow@boatify.com</p>
                </div>
                <div class="team-social">
                    <a href="#"><img src="include/css/img/logo/face.png" alt="Facebook" style="height: 30px;"></a>
                    <a href="#"><img src="include/css/img/logo/insta.png" alt="Instagram" style="height: 30px;"></a>
                    <a href="#"><img src="include/css/img/logo/twit.png" alt="Twitter" style="height: 30px;"></a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="team-img">
                    <img src="include/css/img/team/cap.jpg" alt="Captain Blackbeard" class="img-fluid rounded" style="height: 330px;">
                </div>
                <div class="team-detail">
                    <h4 class="text-primary"><strong>Captain Blackbeard</strong></h4>
                    <p class="text-dark">
                        Captain Blackbeard is a seasoned navigator with an extensive background in maritime exploration. His deep respect for the sea and profound knowledge of its lore make him the perfect guide for those seeking both adventure and wisdom on the waters.
                    </p>
                    <p><strong>Phone: </strong> +54 356 945235</p>
                    <p><strong>Email: </strong> blackbeard@boatify.com</p>
                </div>
                <div class="team-social">
                    <a href="#"><img src="include/css/img/logo/face.png" alt="Facebook" style="height: 30px;"></a>
                    <a href="#"><img src="include/css/img/logo/insta.png" alt="Instagram" style="height: 30px;"></a>
                    <a href="#"><img src="include/css/img/logo/twit.png" alt="Twitter" style="height: 30px;"></a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="team-img">
                    <img src="include/css/img/team/cap.jpg" alt="Captain Barbossa" class="img-fluid rounded" style="height: 330px;">
                </div>
                <div class="team-detail">
                    <h4 class="text-primary"><strong>Captain Barbossa</strong></h4>
                    <p class="text-dark">
                        Known for her meticulous attention to detail and passion for marine life, Captain Barbossa has a unique ability to turn any voyage into an educational adventure. Her friendly approach and expertise ensure every guest feels welcome and informed.
                    </p>
                    <p><strong>Phone: </strong> +54 356 945236</p>
                    <p><strong>Email: </strong> barbossa@boatify.com</p>
                </div>
                <div class="team-social">
                    <a href="#"><img src="include/css/img/logo/face.png" alt="Facebook" style="height: 30px;"></a>
                    <a href="#"><img src="include/css/img/logo/insta.png" alt="Instagram" style="height: 30px;"></a>
                    <a href="#"><img src="include/css/img/logo/twit.png" alt="Twitter" style="height: 30px;"></a>
                </div>
            </div>
        </div>
    </div>
</section>


<?php include 'include/footer.php' ?>