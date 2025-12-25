<?php
/*
Template Name: Product Page (Pattern3)
*/
?>

<?php get_header(); ?>

    <div class="container-fluid productPageSection1">
        <div class="container ">
            <div class="row productWrapper">
                <div class="product-arrow-wrapper product-prev-wrapper">
                    <a class="product-prev product-arrow" href="#" aria-label="Previous" style=""></a>
                    <img class="product-arrow-img product-prev-img" src="<?= get_template_directory_uri(); ?>/img/productPage/prev-img.png" alt="prev-img">
                </div>

                <div class="product-arrow-wrapper product-next-wrapper">
                    <a class="product-next product-arrow" href="#" aria-label="Next" style=""></a>
                    <img class="product-arrow-img product-next-img" src="<?= get_template_directory_uri(); ?>/img/productPage/next-img.png" alt="next-img">
                </div>

                <div class="col-lg-12 title d-md-none">AJax Hub</div>
                <div class="productSlider1Wrapper col-lg-3 col-md-6 col-sm-6 offset-lg-2 col-10 offset-md-3 offset-sm-3 offset-1 imgWrapper">
                    <div class="productSlider1 black show">
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg1.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg1Big.png"
                             data-size="100">
                        </div>
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg1.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg1Big.png"
                             data-size="100">
                        </div>
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg1.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg1Big.png"
                             data-size="100">
                        </div>
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg1.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg1Big.png"
                             data-size="100">
                        </div>
                    </div>
                    <div class="productSlider1 white">
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg2.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg2Big.png"
                             data-size="100">
                        </div>
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg2.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg2Big.png"
                             data-size="100">
                        </div>
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg2.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg2Big.png"
                             data-size="100">
                        </div>
                        <div class="demo"
                             data-image="<?= get_template_directory_uri(); ?>/img/productPage/productImg2.png"
                             data-image-zoom="<?= get_template_directory_uri(); ?>/img/productPage/productImg2Big.png"
                             data-size="100">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 descWrapper">
                    <div class="title d-none d-md-block">AJax Hub</div>
                    <span class="colorSelect">
                                <label for="changeColor">Black</label>
                                    <input name="changeColor" value="1" class="checkbox" aria-invalid="false"
                                           id="changeColor" type="checkbox">
                                    <label for="changeColor">White</label>
                            </span>
                    <span class="article">Article: AJAX-hub-black</span>
                    <div class="text">The kit Ajax StarterKit includes everything necessary to protect the
                        premises.
                        Sensitive sensors control doors and activity inside, and powerful hub. connects them to
                        the
                        outside world. The Ajax ecosystem includes several types of sensors, which you can
                        optionally
                        supplement StarterKit protection.
                    </div>
                    <div>
                        <div class="priceWrapper">
                            <span class="currency">$</span>
                            <span class="price">690</span>
                        </div>
                        <span class="btn btnBlack">Add to cart</span>
                        <span class="btn btnWhiteBorder">Buy 1 click</span>
                    </div>
                    <div class="downloadWrapper">
                        <a class="downloadLink" href="#">Download manual</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid productPageSection2">
        <div class="container ">
            <div class="row">
                <div class="col-xl-12 tabsWrapper">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <a class="nav-item nav-link open active show" id="nav-0-tab" data-toggle="tab" href="#nav-0"
                               role="tab" aria-controls="nav-0" aria-selected="true">Description</a>
                            <a class="nav-item nav-link" id="nav-1-tab" data-toggle="tab"
                               href="#nav-1" role="tab" aria-controls="nav-1" aria-selected="false">Adventage</a>
                        </div>
                    </nav>
                    <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade active show" id="nav-0" role="tabpanel" aria-labelledby="nav-0-tab">
                            <p>With the passion to combine technology with design, AJAX has developed an advanced highly
                                reliable professional alarm system that communicates wirelessly (without WiFi) in your
                                home or business. It uses certified equipment in accordance with the European standard
                                EN 50131-1 Grade 2.</p>
                            <p>Ajax Hub is the brain of the Ajax system and manages each component of the network.
                                Thanks to Jeweler technology, every wireless component in the network is constantly
                                monitored and all data is collected. Encrypted communication and authentication are
                                used, which protect the Ajax concentrator from interference or sabotage. Ajax Hub
                                analyzes all reports, filters out any false alarms and notifies you in case of real
                                danger.</p>
                            <p>All connections and buttons are hidden in the case. Tha Ajax hub has a battery that
                                provides a backup of up to 24 hours, and in the event of a power failure, the alarm
                                message is immediately sent to the user. For this, the Ethernet and / or GSM signal is
                                used, while the unused frequency is automatically selected in case of an error on the
                                used channel.</p>
                            <div class="readMoreWrapper d-md-none">
                            <span class="readMore">Read more
                                <img class="svg"
                                     src="<?php echo get_template_directory_uri() ?>/img/arrow-down-black.svg"
                                     alt="arrow-down">
                            </span>
                                <span class="rollUp">Roll up
                                <img class="svg" src="<?php echo get_template_directory_uri() ?>/img/arrow-up-black.svg"
                                     alt="arrow-up">
                            </span>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab">
                            <p>Adventage With the passion to combine technology with design, AJAX has developed an
                                advanced highly
                                reliable professional alarm system that communicates wirelessly (without WiFi) in your
                                home or business. It uses certified equipment in accordance with the European standard
                                EN 50131-1 Grade 2.</p>
                            <p>Ajax Hub is the brain of the Ajax system and manages each component of the network.
                                Thanks to Jeweler technology, every wireless component in the network is constantly
                                monitored and all data is collected. Encrypted communication and authentication are
                                used, which protect the Ajax concentrator from interference or sabotage. Ajax Hub
                                analyzes all reports, filters out any false alarms and notifies you in case of real
                                danger.</p>
                            <p>All connections and buttons are hidden in the case. Tha Ajax hub has a battery that
                                provides a backup of up to 24 hours, and in the event of a power failure, the alarm
                                message is immediately sent to the user. For this, the Ethernet and / or GSM signal is
                                used, while the unused frequency is automatically selected in case of an error on the
                                used channel.</p>
                            <div class="readMoreWrapper d-md-none">
                            <span class="readMore">Read more
                                <img class="svg"
                                     src="<?php echo get_template_directory_uri() ?>/img/arrow-down-black.svg"
                                     alt="arrow-down">
                            </span>
                                <span class="rollUp">Roll up
                                <img class="svg" src="<?php echo get_template_directory_uri() ?>/img/arrow-up-black.svg"
                                     alt="arrow-up">
                            </span>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid productPageSection3">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="title">Tech specs</div>
                    <div class="tableBlock tableProductSpec">
                        <table class="table table-striped">
                            <tbody>
                            <tr>
                                <td scope="row">Weight:</td>
                                <td>320 g</td>
                            </tr>
                            <tr>
                                <td scope="row">Dimensions:</td>
                                <td>162.7 x 162.7 x 35.9 mm</td>
                            </tr>
                            <tr>
                                <td scope="row">Colour:</td>
                                <td>the black</td>
                            </tr>
                            <tr>
                                <td scope="row">Maximum number of devices to connect:</td>
                                <td>100</td>
                            </tr>
                            <tr>
                                <td scope="row">Number of Users:</td>
                                <td>50 up to 2000 m (in</td>
                            </tr>
                            <tr>
                                <td scope="row">Range of communication with sensors:</td>
                                <td>up to 2000 m (in the open space)</td>
                            </tr>
                            <tr>
                                <td scope="row">Communication protocol:</td>
                                <td>Jeweller (868.0-868.6 MHz)</td>
                            </tr>
                            <tr>
                                <td scope="row">Radio signal power:</td>
                                <td>20 mW</td>
                            </tr>
                            <tr>
                                <td scope="row">Channels of connection:</td>
                                <td>Ethernet | GSM (850/900/1800/1900 MHz)</td>
                            </tr>
                            <tr>
                                <td scope="row">CCTV:</td>
                                <td>video cameras with RTSP support</td>
                            </tr>
                            <tr>
                                <td scope="row">Built-in battery:</td>
                                <td>Li-Pol | 2Ah</td>
                            </tr>
                            <tr>
                                <td scope="row">Operating time without power supply:</td>
                                <td>up to 15 hours</td>
                            </tr>
                            <tr>
                                <td scope="row">Food:</td>
                                <td>110 - 250 V AC</td>
                            </tr>
                            <tr>
                                <td scope="row">Operating temperature range:</td>
                                <td>from 0 C to +50 C</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4 componentsWrapper">
                    <div class="title">Components</div>
                    <ul class="componentsList">
                        <li>
                            <div class="imgWrapper">
                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/productPage/comp1.png"
                                     alt="comp1">
                            </div>
                            <span>Ajax Hub</span>
                        </li>
                        <li>
                            <div class="imgWrapper">
                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/productPage/comp2.png"
                                     alt="comp2">
                            </div>
                            <span>Power cable</span>
                        </li>
                        <li>
                            <div class="imgWrapper">
                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/productPage/comp3.png"
                                     alt="comp3">
                            </div>
                            <span>Ethernet cable</span>
                        </li>
                        <li>
                            <div class="imgWrapper">
                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/productPage/comp4.png"
                                     alt="comp4">
                            </div>
                            <span>Installashion ser</span>
                        </li>
                        <li>
                            <div class="imgWrapper">
                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/productPage/comp5.png"
                                     alt="comp5">
                            </div>
                            <span>GSM starter kit’</span>
                        </li>
                        <li>
                            <div class="imgWrapper">
                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/productPage/comp6.png"
                                     alt="comp6">
                            </div>
                            <span><a href="#">Manual</a></span>
                        </li>


                    </ul>

                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid productPageSection4">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 title">Other products</div>
                <div class="col-xl-12 otherProducts">
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component1.png"
                                     alt="component1">
                            </div>
                            <div class="text">AJAX Hub</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component2.png"
                                     alt="component2">
                            </div>
                            <div class="text">AJAX MotionProtect</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component3.png"
                                     alt="component3">
                            </div>
                            <div class="text">AJAX MotionProtect</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component4.png"
                                     alt="component4">
                            </div>
                            <div class="text">AJAX MotionProtect Plus</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component5.png"
                                     alt="component5">
                            </div>
                            <div class="text">AJAX CombiProtect</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component6.png"
                                     alt="component6">
                            </div>
                            <div class="text">AJAX GlassProtect</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component7.png"
                                     alt="component7">
                            </div>
                            <div class="text">AJAX DoorProtect</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component8.png"
                                     alt="component8">
                            </div>
                            <div class="text">AJAX DoorProtect Plus</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component9.png"
                                     alt="component9">
                            </div>
                            <div class="text">AJAX FireProtect</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component10.png"
                                     alt="component10">
                            </div>
                            <div class="text">AJAX FireProtect Plus</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component11.png"
                                     alt="component11">
                            </div>
                            <div class="text">AJAX LeaksProtect</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component12.png"
                                     alt="component12">
                            </div>
                            <div class="text">AJAX HomeSiren</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component13.png"
                                     alt="component13">
                            </div>
                            <div class="text">AJAX StreetSiren</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component14.png"
                                     alt="component14">
                            </div>
                            <div class="text">AJAX KeyPad</div>
                        </a>
                    </div>
                    <div class="item text-center">
                        <a href="#">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component15.png"
                                     alt="component15">
                            </div>
                            <div class="text">AJAX SpaceControl</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mainPageSection10 catalogPageSection2">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 heading1 text-center">YOU WANT TO ASK QUESTIONS?</div>
                <div class="col-xl-12 subtitle text-center">We will contact you as soon as possible.</div>
                <div class="col-xl-12 formQuestion text-center">
                    <div class="formBody">
                        <form action="#">
                            <div class="row">
                                <div class="col-xl-9 col-lg-12">
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-12">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="user-name"
                                                       placeholder="Name">
                                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/user.svg"
                                                     alt="user">
                                            </div>
                                            <div class="form-group">
                                                <input type="email" class="form-control" name="user-email"
                                                       placeholder="E-mail">
                                                <img class="svg" src="<?= get_template_directory_uri(); ?>/img/mail.svg"
                                                     alt="mail">
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-12">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="user-subject"
                                                       placeholder="Subject">
                                                <img class="svg"
                                                     src="<?= get_template_directory_uri(); ?>/img/push-pin.svg"
                                                     alt="push-pin">
                                            </div>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="user-comment"
                                                       placeholder="Comment">
                                                <img class="svg"
                                                     src="<?= get_template_directory_uri(); ?>/img/comment.svg"
                                                     alt="comment">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-12 rightSide">
                                    <div class="form-group text-right checkboxWrapper d-none d-xl-inline-block">
                                        <label class="customCheckbox">I consent to the processing of
                                            <input type="checkbox" class="personalDataCheckbox">
                                            <span class="checkmark"></span>
                                        </label>
                                        <span class="personalInformation" data-target="personalInformation">personal data</span>
                                    </div>
                                    <div class="form-group submitWrapper">
                                        <input class="btn btnWhite" type="submit" value="Send">
                                    </div>
                                    <div class="form-group text-right checkboxWrapper d-xl-none">
                                        <label class="customCheckbox">I consent to the processing of
                                            <input type="checkbox" class="personalDataCheckbox">
                                            <span class="checkmark"></span>
                                        </label>
                                        <span class="personalInformation" data-target="personalInformation">personal data</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mainPageSection11 section11Slider">
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img1.jpg" alt="section11Img1">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img2.jpg" alt="section11Img2">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img3.jpg" alt="section11Img3">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img4.jpg" alt="section11Img4">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img5.jpg" alt="section11Img5">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img6.jpg" alt="section11Img6">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img7.jpg" alt="section11Img7">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img8.jpg" alt="section11Img8">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img1.jpg" alt="section11Img1">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img2.jpg" alt="section11Img2">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img3.jpg" alt="section11Img3">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img4.jpg" alt="section11Img4">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img5.jpg" alt="section11Img5">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img6.jpg" alt="section11Img6">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img7.jpg" alt="section11Img7">
        </div>
        <div class="item">
            <img src="<?= get_template_directory_uri(); ?>/img/mainPage/section11Img8.jpg" alt="section11Img8">
        </div>
    </div>

<?php get_footer(); ?>