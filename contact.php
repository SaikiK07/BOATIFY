<?php 
include 'include/nav.php';
?>

<section>
    <div class="contact-title mt-5 p-1">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2 ps-4">
                    <img src="include/css/img/line.png" alt="" class="img-fluid ps-5" style="height: 320px;">
                </div>
                <div class="title-box mt-5 col-8 col-md-6 ">
                    <h1 class="title-dark"><strong>Contact Us</strong></h1>
                    <p>Need assistance with renting a boat or have questions about our boating services?</p>
                    <p>Our dedicated team is here to help you with all your boating needs.</p>
                    <p>Contact us today for personalized support, detailed information, and prompt responses.</p>
                    <p>We’re committed to making your boating experience smooth and enjoyable.</p>
                    <p>Reach out via phone, email, or our online form, and we'll get back to you as soon as possible!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="form mt-5 pt-4">
        <div class="container">
            <div class="row">
                <div class="col-md-7">
                    <form action="include/function.php" method="post" class="ms-5">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <input type="text" name="name" class="form-control form-control-lg form-control-a" placeholder="Your Name" required>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <input name="email" type="email" class="form-control form-control-lg form-control-a" placeholder="Your Email" required>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="form-group">
                                    <input type="text" name="subject" class="form-control form-control-lg form-control-a" placeholder="Subject" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <textarea name="message" class="form-control" cols="45" rows="8" placeholder="Message" required></textarea>
                                </div>
                            </div>
                            <div class="col-12 text-center mt-5">
                                <button type="submit" class="btn btn-dark p-3" id="contact" name="contact">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-md-3 ms-5 ps-5">
                    <div class="icon-box">     
                        <div class="icon-box-title">
                            <h2 class="title-dark"><strong>Say Hello</strong></h2>
                        </div>
                        <div class="icon-box-content">
                            <p class="mb-1"><strong>Email:</strong>
                                <span class="">contact@boatify.com</span>
                            </p>
                            <p class="mb-1"><strong>Phone:</strong>
                                <span class="">+54 356 945234</span>
                            </p>
                        </div>
                    </div>

                    <div class="icon-box mt-4">
                        <div class="icon-box-title">
                            <h2 class="title-dark"><strong>Find Us</strong></h2>
                        </div>
                        <div class="icon-box-content">
                            <p class="mb-1">
                                123 Marina Drive, Suite 400,
                                <br> Miami, FL 33130, USA
                            </p>
                        </div>
                    </div>

                    <div class="icon-box mt-4">
                        <div class="icon-box-title">
                            <h2 class="title-dark"><strong>Follow Us</strong></h2>
                        </div>
                        <div class="icon-box-content">
                            <a href="#"><img src="css/img/logo/face.png" alt="" style="height: 30px;"></a>
                            <a href="#"><img src="css/img/logo/insta.png" alt="" style="height: 30px;"></a>
                            <a href="#"><img src="css/img/logo/twit.png" alt="" style="height: 30px;"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'include/footer.php'; ?>
