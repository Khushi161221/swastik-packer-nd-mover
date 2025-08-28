<?php include 'includes/header.php';?>
<!-- Page Header Start -->
	<div class="page-header parallaxie">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-12">
					<!-- Page Header Box Start -->
					<div class="page-header-box">
						<h1 class="text-anime-style-2" data-cursor="-opaque">Contact us</h1>
						
					</div>
					<!-- Page Header Box End -->
				</div>
			</div>
		</div>
	</div>
	<!-- Page Header End -->

<!-- Page Contact Us Start -->
<div class="page-contact-us">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-4">
        <!-- Contact Us Content Start -->
        <div class="contact-us-content">
          <!-- Section Title Start -->
          <div class="section-title section-title-center">
            <h3 class="wow fadeInUp">contact form</h3>
            <h2 class="text-anime-style-2" data-cursor="-opaque">
              Get in to <span>touch</span>
            </h2>
          </div>
          <!-- Section Title End -->

          <!-- Contact Info List Start -->
          <div class="contact-info-list">
            <!-- Contact Info Item Start -->
            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
              <div class="icon-box">
                <img src="images/icon-phone.svg" alt="" />
              </div>
              <div class="contact-info-content">
                <p>call to question</p>
                <h3><a href="tel:8689999619">+91 8689999619 </a></h3>
              </div>
            </div>
            <!-- Contact Info Item End -->

            <!-- Contact Info Item Start -->
            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
              <div class="icon-box">
                <img src="images/icon-mail.svg" alt="" />
              </div>
              <div class="contact-info-content">
                <p>send e-mail</p>
                <h3>
                  <a href="mailto:info@domain.com">info@domain.com</a>
                </h3>
              </div>
            </div>
            <!-- Contact Info Item End -->

            <!-- Contact Info Item Start -->
            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
              <div class="icon-box">
                <img src="images/icon-location.svg" alt="" />
              </div>
              <div class="contact-info-content">
                <p>visit anytime</p>
                <h3>
                  B14 jhunjhar chawl akruli road Gokul nagar , kandivali East ,
                  mumbai, mumbai suburban Maharashtra
                </h3>
              </div>
            </div>
            <!-- Contact Info Item End -->
          </div>
          <!-- Contact Info List End -->
        </div>
        <!-- Contact Us Content End -->
      </div>

      <div class="col-lg-8">
        <!-- Contact Us Form Start -->
        <div class="contact-us-form">
          <!-- Section Title Start -->
          <div class="section-title">
            <h2 class="text-anime-style-2" data-cursor="-opaque">
              Send message <span>with us</span>
            </h2>
          </div>
          <!-- Section Title End -->

<div class="contact-form">
  <form action="send-mail.php" method="POST">
    <div class="row">
      <div class="form-group col-md-6 mb-4">
        <input type="text" name="fname" class="form-control" placeholder="First Name" required>
      </div>
      <div class="form-group col-md-6 mb-4">
        <input type="text" name="lname" class="form-control" placeholder="Last Name" required>
      </div>
      <div class="form-group col-md-6 mb-4">
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
      </div>
      <div class="form-group col-md-6 mb-4">
        <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
      </div>
      <div class="form-group col-md-12 mb-5">
        <textarea name="message" class="form-control" rows="4" placeholder="Message" required></textarea>
      </div>
      <div class="col-lg-12">
        <div class="contact-form-btn">
         <button type="submit" class="btn-default">Submit Message</button>

        </div>
      </div>
    </div>
  </form>
</div>

        </div>
        <!-- Contact Us Form End -->
      </div>
    </div>
  </div>
</div>
<!-- Page Contact Us End -->

<!-- Google Map Start -->
<div class="google-map">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <!-- Google Map Start -->
        <div class="google-map-iframe">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d60266.46253092137!2d72.80883140382885!3d19.253909400412784!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sB14%20jhunjhar%20chawl%20akruli%20road%20Gokul%20nagar%20%2C%20kandivali%20East%20%2C%20mumbai%2C%20mumbai%20suburban%20Maharashtra!5e0!3m2!1sen!2sin!4v1755685087610!5m2!1sen!2sin"
            width="600"
            height="450"
            style="border: 0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
        </div>
        <!-- Google Map End -->
      </div>
    </div>
  </div>
</div>
<!-- Google Map End -->
<?php include 'includes/footer.php';?>
