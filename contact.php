<?php include 'includes/header.php'; ?>
<section class="page-header page-header--about">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/bg3.png);"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="page-header__content">
                    <h2 class="page-header__title" data-aos="fade-down" data-aos-anchor-placement="top-bottom" data-aos-duration="1300" data-aos-delay="100">Contact Us</h2>
                    <ul class="conlive-breadcrumb list-unstyled" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="1300" data-aos-delay="100">
                        <li><a href="index.php">Home</a></li>
                        <li><span>Contact Us</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="contact-one section-space-t">
    <div class="container contact-one__container">
        <div class="contact-one__top">
            <div class="contact-one__title-box">
                <div class="contact-one__title-shape" data-aos="fade-right" data-aos-anchor-placement="top-bottom" data-aos-duration="1300" data-aos-delay="100">
                    <img src="assets/images/shapes/contact-shape-1-1.png" alt="contact-shape">
                </div>
                <h2 class="contact-one__title bw-reveal-text-2">Contact now</h2>
            </div>
        </div>
    </div>
    <div class="contact-one__wrapper img-move-wrap">
        <div class="contact-one__bg img-move-lr" style="background-image: url(assets/images/backgrounds/contact-bg-1-1.jpg);"></div>
        <div class="container">
            <div class="contact-one__inner">
                <div class="row">
                    <div class="col-xl-5 col-lg-6" data-aos="fade-right" data-aos-anchor-placement="top-bottom" data-aos-duration="1300" data-aos-delay="100">
                        <div class="contact-one__info">
                            <div class="contact-one__info__item">
                                <span class="contact-one__info__icon"><i class="icon-email-2"></i></span>
                                <div class="contact-one__info__content">
                                    <h3 class="contact-one__info__title">Email Address</h3>
                                    <a href="mailto:hello@veronicastudios.com" class="contact-one__info__link">hello@veronicastudios.com</a>
                                </div>
                            </div>
                            <div class="contact-one__info__item">
                                <span class="contact-one__info__icon"><i class="icon-phone-call"></i></span>
                                <div class="contact-one__info__content">
                                    <h3 class="contact-one__info__title">Call Us Now</h3>
                                    <a href="tel:+14065550120" class="contact-one__info__link">(406) 555-0120</a>
                                </div>
                            </div>
                            <div class="contact-one__info__item">
                                <span class="contact-one__info__icon"><i class="icon-location-2"></i></span>
                                <div class="contact-one__info__content">
                                    <h3 class="contact-one__info__title">Studio Location</h3>
                                    <a href="https://www.google.com/maps" class="contact-one__info__link">4517 Washington Ave. Manchester, Kentucky 39495</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-6" data-aos="fade-left" data-aos-anchor-placement="top-bottom" data-aos-duration="1300" data-aos-delay="100">
                        <div class="contact-one__form">
                            <form action="assets/inc/sendemail.php" class="contact-one__form__form contact-contact-validated form-one">
                                <div class="form-one__group">
                                    <div class="form-one__control form-one__control--full">
                                        <label for="contact-first-name">Full Name</label>
                                        <input type="text" id="contact-first-name" name="name" placeholder="Enter Full Name">
                                    </div>
                                    <div class="form-one__control">
                                        <label for="contact-email">Email</label>
                                        <input type="email" id="contact-email" name="email" placeholder="Enter Your Email">
                                    </div>
                                    <div class="form-one__control">
                                        <label for="country-phone-code-list">Phone Number</label>
                                        <input type="text" id="country-phone-code-list" name="number" placeholder="Phone Number" />
                                    </div>
                                    <div class="form-one__control form-one__control--full" data-wow-delay="80ms">
                                        <label for="contact-message">Message</label>
                                        <textarea id="contact-message" name="message" placeholder="Tell us about your wedding, portrait session, or event..."></textarea>
                                    </div>
                                    <div class="form-one__control form-one__control--full">
                                        <div class="contact-one__form__bottom">
                                            <button type="submit" class="contact-one__form__btn conlive-btn conlive-btn--white">
                                                <span class="conlive-btn__text">Submit Now</span>
                                                <span class="conlive-btn__icon-box"><span class="conlive-btn__icon"><i class="icon-arrow-right-up"></i><i class="icon-arrow-right-up"></i></span></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="result"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="google-map google-map__contact">
        <iframe title="Veronica Studio's location map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4562.753041141002!2d-118.80123790098536!3d34.152323469614075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80e82469c2162619%3A0xba03efb7998eef6d!2sCostco+Wholesale!5e0!3m2!1sbn!2sbd!4v1562518641290!5m2!1sbn!2sbd" class="map__contact" allowfullscreen></iframe>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
