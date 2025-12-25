<?php
/*
Template Name: Order Page (Pattern4)
*/
?>

<?php get_header(); ?>

    <div class="container-fluid orderPageSection1">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 titleWrapper">
                    <div class="titleBg"><span class="d-none d-lg-inline-block">Shopping</span> cart and ordering</div>
                    <a class="contShop d-none d-md-block" href="#">Continue shopping</a>
                </div>
                <div class="col-xl-12 titleSm">Shopping cart</div>
                <div class="col-xl-12 tableCartWrapper table-responsive">
                    <table class="table tableCart">
                        <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name of product</th>
                            <th class="d-none d-xl-table-cell">Сharacteristics</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="tdImg d-none d-md-table-cell">
                                <div class="imgWrapper text-center">
                                    <img src="<?= get_template_directory_uri(); ?>/img/cartImg1.png" alt="cartImg1">
                                </div>
                            </td>
                            <td>
                                <div class="title">AJAX Hub</div>
                                <div class="article">Article: AJAX-hub-black</div>
                                <div class="imgWrapper text-center d-md-none">
                                    <img src="<?= get_template_directory_uri(); ?>/img/cartImg1.png" alt="cartImg1">
                                    <img class="close svg d-md-none" src="<?= get_template_directory_uri(); ?>/img/close.svg" alt="close">
                                </div>
                                <div class="text d-xl-none">Lorem ipsum dolor sit amet, consectetur adipisicing elit</div>
                                <div class="changeCount d-md-none">
                                    <span href="#" class="btnBorder dec">-</span><input
                                        class="form-control" name="count" type="text" value="1"><span
                                        href="#" class="btnBorder inc">+</span>
                                </div>
                                <div class="price d-md-none"><span class="currency">$</span><span class="amount">690</span></div>
                            </td>
                            <td class="d-none d-xl-table-cell">
                                <div class="text">Lorem ipsum dolor sit amet, consectetur adipisicing elit</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <div class="changeCount">
                                    <span href="#" class="btnBorder dec">-</span><input
                                        class="form-control" name="count" type="text" value="1"><span
                                        href="#" class="btnBorder inc">+</span>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <div class="price"><span class="currency">$</span><span class="amount">690</span></div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <img class="close svg" src="<?= get_template_directory_uri(); ?>/img/close.svg" alt="close">
                            </td>
                        </tr>
                        <tr>
                            <td class="tdImg d-none d-md-table-cell">
                                <div class="imgWrapper text-center">
                                    <img src="<?= get_template_directory_uri(); ?>/img/cartImg2.png" alt="cartImg1">
                                </div>
                            </td>
                            <td>
                                <div class="title">AJAX MotionProtect</div>
                                <div class="article">Article: AJAX MotionProtect</div>
                                <div class="imgWrapper text-center d-md-none">
                                    <img src="<?= get_template_directory_uri(); ?>/img/cartImg2.png" alt="cartImg2">
                                    <img class="close svg d-md-none" src="<?= get_template_directory_uri(); ?>/img/close.svg" alt="close">
                                </div>
                                <div class="text d-xl-none">Lorem ipsum dolor sit amet, consectetur adipisicing elit</div>
                                <div class="changeCount d-md-none">
                                    <span href="#" class="btnBorder dec">-</span><input
                                        class="form-control" name="count" type="text" value="2"><span
                                        href="#" class="btnBorder inc">+</span>
                                </div>
                                <div class="price d-md-none"><span class="currency">$</span><span class="amount">840</span></div>
                                <div class="detail d-md-none">2 x $420</div>
                            </td>
                            <td class="d-none d-xl-table-cell">
                                <div class="text">Lorem ipsum dolor sit amet, consectetur adipisicing elit</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <div class="changeCount">
                                    <span href="#" class="btnBorder dec">-</span><input
                                        class="form-control" name="count" type="text" value="2"><span
                                        href="#" class="btnBorder inc">+</span>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <div class="price"><span class="currency">$</span><span class="amount">840</span></div>
                                <div class="detail">2 x $420</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <img class="close svg" src="<?= get_template_directory_uri(); ?>/img/close.svg" alt="close">
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <form class="row payRow">
                <div class="col-xl-4 col-lg-3 col-md-3 titleSm">To pay</div>
                <div class="col-xl-8 col-lg-9 col-md-9 payMethods">
                    <a href="#"><img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/ideal.png" alt="ideal"></a>
                    <a href="#"><img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/PIN-LOGO.png" alt="PIN-LOGO"></a>
                    <a href="#"><img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/VEB.png" alt="VEB"></a>
                    <a href="#"><img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/mastercard.png" alt="mastercard"></a>
                    <a href="#"><img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/mijnbetaalplan.png" alt="mijnbetaalplan"></a>
                    <a href="#"> <img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/Paypal.png" alt="Paypal"></a>
                    <a href="#"> <img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/postnl.png" alt="postnl"></a>
                    <a href="#"> <img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/webshop.png" alt="webshop"></a>
                    <a href="#"> <img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/AfterPay.png" alt="AfterPay"></a>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="title"><span class="number">1. </span>Name and shipping information</div>
                    <div class="form-group">
                            <input class="form-control" placeholder="First name *" type="text" name="user-name"/>
                        </div>
                    <div class="form-group">
                            <input class="form-control" placeholder="Second name *" type="text" name="user-second-name"/>
                        </div>
                    <div class="form-group">
                            <input class="form-control" placeholder="Patronymic" type="text" name="user-patronymic"/>
                        </div>
                    <div class="form-group twin">
                            <input class="form-control" placeholder="Index *" type="text" name="user-post-index"/>
                            <input class="form-control" placeholder="Huisnr *" type="text" name="user-house"/>
                        </div>
                    <div class="form-group">
                            <input class="form-control" placeholder="Plaats *" type="text" name="user-place"/>
                        </div>
                    <div class="form-group">
                            <input class="form-control" placeholder="E-mail *" type="email" name="user-email"/>
                        </div>
                    <div class="form-group">
                            <input class="form-control" placeholder="Phone number *" type="text" name="user-phone"/>
                        </div>
                    <div class="form-group">
                            <select class="selectpicker" name="user-country">
                                <option value="0" label="Country" selected="selected">Select a country …       </option>
                                <optgroup id="country-optgroup-Africa" label="Africa">
                                    <option value="DZ" label="Algeria">Algeria</option>
                                    <option value="AO" label="Angola">Angola</option>
                                    <option value="BJ" label="Benin">Benin</option>
                                    <option value="BW" label="Botswana">Botswana</option>
                                    <option value="BF" label="Burkina Faso">Burkina Faso</option>
                                    <option value="BI" label="Burundi">Burundi</option>
                                    <option value="CM" label="Cameroon">Cameroon</option>
                                    <option value="CV" label="Cape Verde">Cape Verde</option>
                                    <option value="CF" label="Central African Republic">Central African Republic</option>
                                    <option value="TD" label="Chad">Chad</option>
                                    <option value="KM" label="Comoros">Comoros</option>
                                    <option value="CG" label="Congo - Brazzaville">Congo - Brazzaville</option>
                                    <option value="CD" label="Congo - Kinshasa">Congo - Kinshasa</option>
                                    <option value="CI" label="Côte d’Ivoire">Côte d’Ivoire</option>
                                    <option value="DJ" label="Djibouti">Djibouti</option>
                                    <option value="EG" label="Egypt">Egypt</option>
                                    <option value="GQ" label="Equatorial Guinea">Equatorial Guinea</option>
                                    <option value="ER" label="Eritrea">Eritrea</option>
                                    <option value="ET" label="Ethiopia">Ethiopia</option>
                                    <option value="GA" label="Gabon">Gabon</option>
                                    <option value="GM" label="Gambia">Gambia</option>
                                    <option value="GH" label="Ghana">Ghana</option>
                                    <option value="GN" label="Guinea">Guinea</option>
                                    <option value="GW" label="Guinea-Bissau">Guinea-Bissau</option>
                                    <option value="KE" label="Kenya">Kenya</option>
                                    <option value="LS" label="Lesotho">Lesotho</option>
                                    <option value="LR" label="Liberia">Liberia</option>
                                    <option value="LY" label="Libya">Libya</option>
                                    <option value="MG" label="Madagascar">Madagascar</option>
                                    <option value="MW" label="Malawi">Malawi</option>
                                    <option value="ML" label="Mali">Mali</option>
                                    <option value="MR" label="Mauritania">Mauritania</option>
                                    <option value="MU" label="Mauritius">Mauritius</option>
                                    <option value="YT" label="Mayotte">Mayotte</option>
                                    <option value="MA" label="Morocco">Morocco</option>
                                    <option value="MZ" label="Mozambique">Mozambique</option>
                                    <option value="NA" label="Namibia">Namibia</option>
                                    <option value="NE" label="Niger">Niger</option>
                                    <option value="NG" label="Nigeria">Nigeria</option>
                                    <option value="RW" label="Rwanda">Rwanda</option>
                                    <option value="RE" label="Réunion">Réunion</option>
                                    <option value="SH" label="Saint Helena">Saint Helena</option>
                                    <option value="SN" label="Senegal">Senegal</option>
                                    <option value="SC" label="Seychelles">Seychelles</option>
                                    <option value="SL" label="Sierra Leone">Sierra Leone</option>
                                    <option value="SO" label="Somalia">Somalia</option>
                                    <option value="ZA" label="South Africa">South Africa</option>
                                    <option value="SD" label="Sudan">Sudan</option>
                                    <option value="SZ" label="Swaziland">Swaziland</option>
                                    <option value="ST" label="São Tomé and Príncipe">São Tomé and Príncipe</option>
                                    <option value="TZ" label="Tanzania">Tanzania</option>
                                    <option value="TG" label="Togo">Togo</option>
                                    <option value="TN" label="Tunisia">Tunisia</option>
                                    <option value="UG" label="Uganda">Uganda</option>
                                    <option value="EH" label="Western Sahara">Western Sahara</option>
                                    <option value="ZM" label="Zambia">Zambia</option>
                                    <option value="ZW" label="Zimbabwe">Zimbabwe</option>
                                </optgroup>
                                <optgroup id="country-optgroup-Americas" label="Americas">
                                    <option value="AI" label="Anguilla">Anguilla</option>
                                    <option value="AG" label="Antigua and Barbuda">Antigua and Barbuda</option>
                                    <option value="AR" label="Argentina">Argentina</option>
                                    <option value="AW" label="Aruba">Aruba</option>
                                    <option value="BS" label="Bahamas">Bahamas</option>
                                    <option value="BB" label="Barbados">Barbados</option>
                                    <option value="BZ" label="Belize">Belize</option>
                                    <option value="BM" label="Bermuda">Bermuda</option>
                                    <option value="BO" label="Bolivia">Bolivia</option>
                                    <option value="BR" label="Brazil">Brazil</option>
                                    <option value="VG" label="British Virgin Islands">British Virgin Islands</option>
                                    <option value="CA" label="Canada">Canada</option>
                                    <option value="KY" label="Cayman Islands">Cayman Islands</option>
                                    <option value="CL" label="Chile">Chile</option>
                                    <option value="CO" label="Colombia">Colombia</option>
                                    <option value="CR" label="Costa Rica">Costa Rica</option>
                                    <option value="CU" label="Cuba">Cuba</option>
                                    <option value="DM" label="Dominica">Dominica</option>
                                    <option value="DO" label="Dominican Republic">Dominican Republic</option>
                                    <option value="EC" label="Ecuador">Ecuador</option>
                                    <option value="SV" label="El Salvador">El Salvador</option>
                                    <option value="FK" label="Falkland Islands">Falkland Islands</option>
                                    <option value="GF" label="French Guiana">French Guiana</option>
                                    <option value="GL" label="Greenland">Greenland</option>
                                    <option value="GD" label="Grenada">Grenada</option>
                                    <option value="GP" label="Guadeloupe">Guadeloupe</option>
                                    <option value="GT" label="Guatemala">Guatemala</option>
                                    <option value="GY" label="Guyana">Guyana</option>
                                    <option value="HT" label="Haiti">Haiti</option>
                                    <option value="HN" label="Honduras">Honduras</option>
                                    <option value="JM" label="Jamaica">Jamaica</option>
                                    <option value="MQ" label="Martinique">Martinique</option>
                                    <option value="MX" label="Mexico">Mexico</option>
                                    <option value="MS" label="Montserrat">Montserrat</option>
                                    <option value="AN" label="Netherlands Antilles">Netherlands Antilles</option>
                                    <option value="NI" label="Nicaragua">Nicaragua</option>
                                    <option value="PA" label="Panama">Panama</option>
                                    <option value="PY" label="Paraguay">Paraguay</option>
                                    <option value="PE" label="Peru">Peru</option>
                                    <option value="PR" label="Puerto Rico">Puerto Rico</option>
                                    <option value="BL" label="Saint Barthélemy">Saint Barthélemy</option>
                                    <option value="KN" label="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                    <option value="LC" label="Saint Lucia">Saint Lucia</option>
                                    <option value="MF" label="Saint Martin">Saint Martin</option>
                                    <option value="PM" label="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                    <option value="VC" label="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                                    <option value="SR" label="Suriname">Suriname</option>
                                    <option value="TT" label="Trinidad and Tobago">Trinidad and Tobago</option>
                                    <option value="TC" label="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                    <option value="VI" label="U.S. Virgin Islands">U.S. Virgin Islands</option>
                                    <option value="US" label="United States">United States</option>
                                    <option value="UY" label="Uruguay">Uruguay</option>
                                    <option value="VE" label="Venezuela">Venezuela</option>
                                </optgroup>
                                <optgroup id="country-optgroup-Asia" label="Asia">
                                    <option value="AF" label="Afghanistan">Afghanistan</option>
                                    <option value="AM" label="Armenia">Armenia</option>
                                    <option value="AZ" label="Azerbaijan">Azerbaijan</option>
                                    <option value="BH" label="Bahrain">Bahrain</option>
                                    <option value="BD" label="Bangladesh">Bangladesh</option>
                                    <option value="BT" label="Bhutan">Bhutan</option>
                                    <option value="BN" label="Brunei">Brunei</option>
                                    <option value="KH" label="Cambodia">Cambodia</option>
                                    <option value="CN" label="China">China</option>
                                    <option value="CY" label="Cyprus">Cyprus</option>
                                    <option value="GE" label="Georgia">Georgia</option>
                                    <option value="HK" label="Hong Kong SAR China">Hong Kong SAR China</option>
                                    <option value="IN" label="India">India</option>
                                    <option value="ID" label="Indonesia">Indonesia</option>
                                    <option value="IR" label="Iran">Iran</option>
                                    <option value="IQ" label="Iraq">Iraq</option>
                                    <option value="IL" label="Israel">Israel</option>
                                    <option value="JP" label="Japan">Japan</option>
                                    <option value="JO" label="Jordan">Jordan</option>
                                    <option value="KZ" label="Kazakhstan">Kazakhstan</option>
                                    <option value="KW" label="Kuwait">Kuwait</option>
                                    <option value="KG" label="Kyrgyzstan">Kyrgyzstan</option>
                                    <option value="LA" label="Laos">Laos</option>
                                    <option value="LB" label="Lebanon">Lebanon</option>
                                    <option value="MO" label="Macau SAR China">Macau SAR China</option>
                                    <option value="MY" label="Malaysia">Malaysia</option>
                                    <option value="MV" label="Maldives">Maldives</option>
                                    <option value="MN" label="Mongolia">Mongolia</option>
                                    <option value="MM" label="Myanmar [Burma]">Myanmar [Burma]</option>
                                    <option value="NP" label="Nepal">Nepal</option>
                                    <option value="NT" label="Neutral Zone">Neutral Zone</option>
                                    <option value="KP" label="North Korea">North Korea</option>
                                    <option value="OM" label="Oman">Oman</option>
                                    <option value="PK" label="Pakistan">Pakistan</option>
                                    <option value="PS" label="Palestinian Territories">Palestinian Territories</option>
                                    <option value="YD" label="People's Democratic Republic of Yemen">People's Democratic Republic of Yemen</option>
                                    <option value="PH" label="Philippines">Philippines</option>
                                    <option value="QA" label="Qatar">Qatar</option>
                                    <option value="SA" label="Saudi Arabia">Saudi Arabia</option>
                                    <option value="SG" label="Singapore">Singapore</option>
                                    <option value="KR" label="South Korea">South Korea</option>
                                    <option value="LK" label="Sri Lanka">Sri Lanka</option>
                                    <option value="SY" label="Syria">Syria</option>
                                    <option value="TW" label="Taiwan">Taiwan</option>
                                    <option value="TJ" label="Tajikistan">Tajikistan</option>
                                    <option value="TH" label="Thailand">Thailand</option>
                                    <option value="TL" label="Timor-Leste">Timor-Leste</option>
                                    <option value="TR" label="Turkey">Turkey</option>
                                    <option value="™" label="Turkmenistan">Turkmenistan</option>
                                    <option value="AE" label="United Arab Emirates">United Arab Emirates</option>
                                    <option value="UZ" label="Uzbekistan">Uzbekistan</option>
                                    <option value="VN" label="Vietnam">Vietnam</option>
                                    <option value="YE" label="Yemen">Yemen</option>
                                </optgroup>
                                <optgroup id="country-optgroup-Europe" label="Europe">
                                    <option value="AL" label="Albania">Albania</option>
                                    <option value="AD" label="Andorra">Andorra</option>
                                    <option value="AT" label="Austria">Austria</option>
                                    <option value="BY" label="Belarus">Belarus</option>
                                    <option value="BE" label="Belgium">Belgium</option>
                                    <option value="BA" label="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                    <option value="BG" label="Bulgaria">Bulgaria</option>
                                    <option value="HR" label="Croatia">Croatia</option>
                                    <option value="CY" label="Cyprus">Cyprus</option>
                                    <option value="CZ" label="Czech Republic">Czech Republic</option>
                                    <option value="DK" label="Denmark">Denmark</option>
                                    <option value="DD" label="East Germany">East Germany</option>
                                    <option value="EE" label="Estonia">Estonia</option>
                                    <option value="FO" label="Faroe Islands">Faroe Islands</option>
                                    <option value="FI" label="Finland">Finland</option>
                                    <option value="FR" label="France">France</option>
                                    <option value="DE" label="Germany">Germany</option>
                                    <option value="GI" label="Gibraltar">Gibraltar</option>
                                    <option value="GR" label="Greece">Greece</option>
                                    <option value="GG" label="Guernsey">Guernsey</option>
                                    <option value="HU" label="Hungary">Hungary</option>
                                    <option value="IS" label="Iceland">Iceland</option>
                                    <option value="IE" label="Ireland">Ireland</option>
                                    <option value="IM" label="Isle of Man">Isle of Man</option>
                                    <option value="IT" label="Italy">Italy</option>
                                    <option value="JE" label="Jersey">Jersey</option>
                                    <option value="LV" label="Latvia">Latvia</option>
                                    <option value="LI" label="Liechtenstein">Liechtenstein</option>
                                    <option value="LT" label="Lithuania">Lithuania</option>
                                    <option value="LU" label="Luxembourg">Luxembourg</option>
                                    <option value="MK" label="Macedonia">Macedonia</option>
                                    <option value="MT" label="Malta">Malta</option>
                                    <option value="FX" label="Metropolitan France">Metropolitan France</option>
                                    <option value="MD" label="Moldova">Moldova</option>
                                    <option value="MC" label="Monaco">Monaco</option>
                                    <option value="ME" label="Montenegro">Montenegro</option>
                                    <option value="NL" label="Netherlands">Netherlands</option>
                                    <option value="NO" label="Norway">Norway</option>
                                    <option value="PL" label="Poland">Poland</option>
                                    <option value="PT" label="Portugal">Portugal</option>
                                    <option value="RO" label="Romania">Romania</option>
                                    <option value="RU" label="Russia">Russia</option>
                                    <option value="SM" label="San Marino">San Marino</option>
                                    <option value="RS" label="Serbia">Serbia</option>
                                    <option value="CS" label="Serbia and Montenegro">Serbia and Montenegro</option>
                                    <option value="SK" label="Slovakia">Slovakia</option>
                                    <option value="SI" label="Slovenia">Slovenia</option>
                                    <option value="ES" label="Spain">Spain</option>
                                    <option value="SJ" label="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                    <option value="SE" label="Sweden">Sweden</option>
                                    <option value="CH" label="Switzerland">Switzerland</option>
                                    <option value="UA" label="Ukraine">Ukraine</option>
                                    <option value="SU" label="Union of Soviet Socialist Republics">Union of Soviet Socialist Republics</option>
                                    <option value="GB" label="United Kingdom">United Kingdom</option>
                                    <option value="VA" label="Vatican City">Vatican City</option>
                                    <option value="AX" label="Åland Islands">Åland Islands</option>
                                </optgroup>
                                <optgroup id="country-optgroup-Oceania" label="Oceania">
                                    <option value="AS" label="American Samoa">American Samoa</option>
                                    <option value="AQ" label="Antarctica">Antarctica</option>
                                    <option value="AU" label="Australia">Australia</option>
                                    <option value="BV" label="Bouvet Island">Bouvet Island</option>
                                    <option value="IO" label="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                    <option value="CX" label="Christmas Island">Christmas Island</option>
                                    <option value="CC" label="Cocos [Keeling] Islands">Cocos [Keeling] Islands</option>
                                    <option value="CK" label="Cook Islands">Cook Islands</option>
                                    <option value="FJ" label="Fiji">Fiji</option>
                                    <option value="PF" label="French Polynesia">French Polynesia</option>
                                    <option value="TF" label="French Southern Territories">French Southern Territories</option>
                                    <option value="GU" label="Guam">Guam</option>
                                    <option value="HM" label="Heard Island and McDonald Islands">Heard Island and McDonald Islands</option>
                                    <option value="KI" label="Kiribati">Kiribati</option>
                                    <option value="MH" label="Marshall Islands">Marshall Islands</option>
                                    <option value="FM" label="Micronesia">Micronesia</option>
                                    <option value="NR" label="Nauru">Nauru</option>
                                    <option value="NC" label="New Caledonia">New Caledonia</option>
                                    <option value="NZ" label="New Zealand">New Zealand</option>
                                    <option value="NU" label="Niue">Niue</option>
                                    <option value="NF" label="Norfolk Island">Norfolk Island</option>
                                    <option value="MP" label="Northern Mariana Islands">Northern Mariana Islands</option>
                                    <option value="PW" label="Palau">Palau</option>
                                    <option value="PG" label="Papua New Guinea">Papua New Guinea</option>
                                    <option value="PN" label="Pitcairn Islands">Pitcairn Islands</option>
                                    <option value="WS" label="Samoa">Samoa</option>
                                    <option value="SB" label="Solomon Islands">Solomon Islands</option>
                                    <option value="GS" label="South Georgia and the South Sandwich Islands">South Georgia and the South Sandwich Islands</option>
                                    <option value="TK" label="Tokelau">Tokelau</option>
                                    <option value="TO" label="Tonga">Tonga</option>
                                    <option value="TV" label="Tuvalu">Tuvalu</option>
                                    <option value="UM" label="U.S. Minor Outlying Islands">U.S. Minor Outlying Islands</option>
                                    <option value="VU" label="Vanuatu">Vanuatu</option>
                                    <option value="WF" label="Wallis and Futuna">Wallis and Futuna</option>
                                </optgroup>
                            </select>
                        </div>
                    <div class="form-group customCheckboxWrapper">
                        <label class="customCheckboxSquare">My billing and delivery address are the same.
                            <input type="checkbox">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 shippingColumn">
                    <div class="title"><span class="number">2. </span>Shipping method</div>
                    <div class="form-group">
                        <label class="customRadioButton">Free shipping: € 0.00
                            <input type="radio" checked="checked" name="shipping">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">PostNL collection point: € 10.00
                            <input type="radio" name="shipping">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">Evening delivery: € 27.00
                            <input type="radio" name="shipping">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="d-xl-none">
                        <div class="title"><span class="number">3. </span>Payment method</div>
                        <div class="form-group">
                            <label class="customRadioButton">iDEAL
                                <input type="radio" checked="checked" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">PayPal
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">Credit card
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">Overbooking
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">SOFORT Banking
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">Belfius Dir
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">KBC/CBC Payment button
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">AfterPay - Safe payment afterwards + 3%
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">ING HomePay
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="customRadioButton">Bancontact
                                <input type="radio" name="payment">
                                <span class="checkmark"></span>
                            </label>
                        </div>
                        <div class="form-group chooseBank">
                            <img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/ideal.png" alt="ideal"><span>Choose your bank: </span>
                            <select class="selectpicker" name="user-bank">
                                <option value="0" label="Country" selected="selected">Select your bank</option>
                                <option value="1" label="Bank1">Bank1</option>
                                <option value="2" label="Bank2">Bank2</option>
                                <option value="3" label="Bank3">Bank3</option>
                                <option value="4" label="Bank4">Bank4</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 d-none d-xl-block">
                    <div class="title"><span class="number">3. </span>Payment method</div>
                    <div class="form-group">
                        <label class="customRadioButton">iDEAL
                            <input type="radio" checked="checked" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">PayPal
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">Credit card
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">Overbooking
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">SOFORT Banking
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">Belfius Dir
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">KBC/CBC Payment button
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">AfterPay - Safe payment afterwards + 3%
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">ING HomePay
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="customRadioButton">Bancontact
                            <input type="radio" name="payment">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                    <div class="form-group chooseBank">
                        <img class="" src="<?= get_template_directory_uri(); ?>/img/orderPage/ideal.png" alt="ideal"><span>Choose your bank: </span>
                        <select class="selectpicker" name="user-bank">
                            <option value="0" label="Country" selected="selected">Select your bank</option>
                            <option value="1" label="Bank1">Bank1</option>
                            <option value="2" label="Bank2">Bank2</option>
                            <option value="3" label="Bank3">Bank3</option>
                            <option value="4" label="Bank4">Bank4</option>
                        </select>
                    </div>
                </div>
                <div class="col-xl-12"><div class="dividerGray"></div></div>
                <div class="col-xl-12 titleSm titleOrder">Your order</div>
                <div class="col-lg-3 col-md-5 orderDetail">
                    <div><span class="parameter">Subtotal</span><span class="value">$1 230</span></div>
                    <div><span class="parameter">Free Shipping</span><span class="value">$0</span></div>
                    <div><span class="parameter">VAT</span><span class="value">$200</span></div>
                    <div class="d-lg-none"><span class="parameter">Total</span><span class="totalPrice">$1 530</span></div>
                </div>
                <div class="col-lg-2 orderTotal d-none d-lg-block">
                    <div class="parameter">Total</div>
                    <div class="totalPrice">$1 530</div>
                </div>
                <div class="col-lg-4 d-none d-lg-block">
                    <textarea class="form-control" name="user-comment" rows="3" placeholder="Place for comments"></textarea>
                </div>
                <div class="col-lg-3 col-md-7">
                    <div class="form-group d-lg-none">
                        <textarea class="form-control" name="user-comment" rows="3" placeholder="Place for comments"></textarea>
                    </div>
                    <div class="orderSubmitWrapper">
                        <input class="btn btnBlack" type="submit" value="Confirm order">
                    </div>
                    <div class="orderCheckboxWrapper">
                        <label class="customCheckboxSquare">I have read the terms and conditions and agree to
                            <input type="checkbox" class="orderConfirmCheckbox">
                            <span class="checkmark"></span>
                        </label>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="container-fluid orderPageSection2">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-8">
                    <div class="titleSm">Reorder</div>
                </div>
                <div class="col-lg-10">
                    <div class="row reorderSlider">
                        <div class="item">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component1.png" alt="component1">
                            </div>
                            <div class="descWrapper">
                                <div class="title">AJAX Hub</div>
                                <div class="price">$645</div>
                                <a href="#" class="btn btnWhiteBorder">To order</a>
                            </div>
                        </div>
                        <div class="item">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component6.png" alt="component6">
                            </div>
                            <div class="descWrapper">
                                <div class="title">AJAX DoorProtect</div>
                                <div class="price">$240</div>
                                <a href="#" class="btn btnWhiteBorder">To order</a>
                            </div>
                        </div>
                        <div class="item">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component13.png" alt="component13">
                            </div>
                            <div class="descWrapper">
                                <div class="title">AJAX KeyPad</div>
                                <div class="price">$120</div>
                                <a href="#" class="btn btnWhiteBorder">To order</a>
                            </div>
                        </div>
                        <div class="item">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component2.png" alt="component2">
                            </div>
                            <div class="descWrapper">
                                <div class="title">AJAX MotionProtect</div>
                                <div class="price">$645</div>
                                <a href="#" class="btn btnWhiteBorder">To order</a>
                            </div>
                        </div>
                        <div class="item">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component3.png" alt="component3">
                            </div>
                            <div class="descWrapper">
                                <div class="title">AJAX MotionProtect</div>
                                <div class="price">$240</div>
                                <a href="#" class="btn btnWhiteBorder">To order</a>
                            </div>
                        </div>
                        <div class="item">
                            <div class="imgWrapper">
                                <img src="<?= get_template_directory_uri(); ?>/img/mainPage/component4.png" alt="component4">
                            </div>
                            <div class="descWrapper">
                                <div class="title">AJAX MotionProtect Plus</div>
                                <div class="price">$220</div>
                                <a href="#" class="btn btnWhiteBorder">To order</a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

<?php get_footer(); ?>