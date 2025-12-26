<?php
/*
Template Name: Wizard Page
*/
?>

<?php get_header(); ?>

    <div class="container-fluid wizard-section wizard-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 desc-wrapper">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div>

<?php
$args = array(
    'numberposts' => -1,
    'post_status' => 'publish',
    'post_type' => 'plattegrond',
    'orderby' => 'title',
    'order' => 'ASC',
);
$plattegronds = get_posts($args);


?>
<?php if (count($plattegronds)) : ?>

    <div class="container-fluid wizard-section wizard-plan">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bg-gray">
                        <div class="desc-wrapper">
                            <h2>SELECTEER PLATTEGROND</h2>
                            <div class="text">Selecteer de plattegrond die het meest lijkt op de layout van uw woning.
                            </div>
                        </div>
                        <div class="items-block">
                            <div class="row items-wrapper wizard-slider">
                                <?php $all_correct_categories = ['motionprotect', 'magneetcontact', 'sirens', 'controls', 'rookdetectie', 'centrales', 'bediening']; ?>
                                <?php $all_categories = array(); ?>
                                <?php $all_unique_product_ids = array(); ?>
                                <?php foreach ($plattegronds as $key => $plattegrond) { ?>
                                    <?php
                                    $product_counts = get_field('product_count', $plattegrond->ID);
                                    foreach ($product_counts as $product_count) {
                                        $product_id = $product_count['product'];
                                        $product = wc_get_product($product_id);
                                        if ($product) {
                                            $categories = get_the_terms($product->get_id(), 'product_cat');
                                            foreach ($categories as $category) {
                                                if (!in_array($category->slug, $all_categories) && in_array($category->slug, $all_correct_categories)) {
                                                    array_push($all_categories, $category->slug);
                                                }
                                            }
                                            /*Запоминаем уникальные ID товаров без повторений*/
                                            if (!in_array($product->get_id(), $all_unique_product_ids)) {
                                                array_push($all_unique_product_ids, $product->get_id());
                                            }
                                        }
                                    }
                                    ?>
                                    <?php reset($plattegronds); ?>
                                    <div class="item-wrapper">
                                        <div class="item <?= ($key === key($plattegronds)) ? 'active' : ''; ?>"
                                             data-target="<?= $plattegrond->post_name ?>">
                                            <div class="img-wrapper"
                                                 style="background-image: url('<?= get_the_post_thumbnail_url($plattegrond->ID) ?>')"></div>
                                            <div class="text-center title"><?= $plattegrond->post_title ?></div>
                                            <div class="text-center text"><?= wp_trim_words($plattegrond->post_content, 9, '...'); ?></div>
                                            <button class="btn btnBlack">Selecteren</button>
                                        </div>
                                    </div>
                                <?php } ?>
                                <?php
                                /*Убираем общие категории, т.к все продукты в них и так содержатся*/
                                $general_categories = ['ajax-alarmsysteem', 'ajax-componenten'];
                                $all_categories = array_diff($all_categories, $general_categories);
                                ?>
                            </div>
                            <div class="item-wrapper item-wrapper-another">
                                <div class="item item-another" data-target="all">
                                    <div class="inside">
                                        <h2>ANDERE WONING</h2>
                                        <div class="text-center title">abonnement op maat</div>
                                        <div class="text">Kies hier voor als je woning een ander soort plattegrond heeft
                                            dan
                                            hier naast weergegeven
                                        </div>
                                        <button class="btn btnWhiteBorder">Andere</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="desc-wrapper">
                            <div class="text text-bold">Je hebt gekozen voor <span class="selected-plan"></span></div>
                        </div>
                    </div>
                    <div class="desc-wrapper">
                        <div class="text text-bigger">Heeft u een huisdier (groter dan 20kg)?</div>
                        <div class="radio-button-wrapper">
                            <label class="customRadioButton">
                                Ja <input type="radio" name="heavy-animals" value="yes"><span
                                        class="checkmark"></span>
                            </label>
                            <label class="customRadioButton">
                                Nee <input type="radio" name="heavy-animals" value="no" checked="checked"><span class="checkmark"></span>
                            </label>
                        </div>
                        <h2>WE ADVISEREN DE VOLGENDE ONDERDELEN:</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    $category_count = 0;
    foreach ($all_categories as $key => $category_slug) : ?>
        <?php $category = get_term_by('slug', $category_slug, 'product_cat'); ?>
        <?php if ($category) { ?>
            <div class="container-fluid wizard-section wizard-category<?= ($category_count % 2 == 0) ? ' bg-gray' : ''; ?>"
                 data-value="">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="desc-wrapper">
                                <h2><?= $category->name ?>:</h2>
                            </div>
                            <div class="items-block">
                                <div class="row items-wrapper wizard-slider">
                                    <?php foreach ($plattegronds as $key => $plattegrond) { ?>
                                        <?php
                                        $product_counts = get_field('product_count', $plattegrond->ID);
                                        foreach ($product_counts as $product_count) {
                                            $product_id = $product_count['product'];
                                            $count = $product_count['count'];
                                            $product = wc_get_product($product_id);
                                            if ($product) {
                                                $product_categories = get_the_terms($product->get_id(), 'product_cat');
                                                foreach ($product_categories as $product_category) {
                                                    if ($product_category->slug === $category_slug) {
                                                        $addons = WC_Product_Addons_Helper::get_product_addons($product->get_id());
                                                        foreach ($addons as $ind => $addon) {
                                                            if (strtolower(trim($addon["name"])) == "kleur") {
                                                                $colorAddon = $addon;
                                                            }
                                                        }
                                                        ?>
                                                        <div class="item-wrapper <?= $plattegrond->post_name ?>"  data-value="<?= $plattegrond->post_name ?>">
                                                            <div class="item" data-id="<?= $product->get_id() ?>">
																<div class="w-product-info" data-title="<?= $product->get_short_description(); ?>"></div>
                                                                <?php $bSlides = carbon_get_post_meta($product->get_id(), 'slider_black', 'complex'); ?>
                                                                <?php $wSlides = carbon_get_post_meta($product->get_id(), 'slider_white', 'complex'); ?>
                                                                <?php if (!empty($bSlides)) : ?>
                                                                    <?php foreach ($bSlides as $key_slide => $item) :
                                                                        if (($item["img"] ?? null) && $key_slide === key($bSlides)) : ?>
                                                                            <div class="img-wrapper black show"
                                                                                 style="background-image: url('<?= $item["img"] ?>')"></div>
                                                                        <?php endif;
                                                                    endforeach; ?>
                                                                <?php endif; ?>
                                                                <?php if (!empty($wSlides)) : ?>
                                                                    <?php foreach ($wSlides as $key_slide => $item) :
                                                                        if (($item["img"] ?? null) && $key_slide === key($wSlides)) : ?>
                                                                            <div class="img-wrapper white"
                                                                                 style="background-image: url('<?= $item["img"] ?>')"></div>
                                                                        <?php endif;
                                                                    endforeach; ?>
                                                                <?php endif; ?>

                                                                <div class="text-center title"><?= $product->get_name(); ?></div>
                                                                <div class="text-center price">
                                                                    <?php echo wc_price(wc_get_price_including_tax($product, array('price' => $product->get_price()))); ?>
                                                                    <div class="real-price d-none"><?= wc_get_price_including_tax($product, array('price' => $product->get_price())) ?></div>
                                                                </div>
                                                                <div class="text-center color">
                                                                    <?php if (!empty($bSlides) && !empty($wSlides)) : ?>
                                                                        <span class="colorSelect">
                                                                          <label class="sel-black"
                                                                                 for="changeColor-<?= $product->get_slug(); ?>-<?= $plattegrond->post_name ?>"
                                                                                 data-val="<?php echo sanitize_title($colorAddon["options"][0]["label"] ?? '') . (($colorAddon["display"] ?? '') == "select" ? '-1' : ""); ?>"><?php echo _e((($colorAddon["options"][0]["label"] ?? '') == "Wit" ? "White" : "Black"), "ajaxsystems"); ?></label>
                                                                        <?php if ($colorAddon["options"][1] ?? null) { ?>
                                                                            <input name="changeColor-<?= $product->get_slug(); ?>-<?= $plattegrond->post_name ?>"
                                                                                   value="1"
                                                                                   class="checkbox wizard-product-color"
                                                                                   aria-invalid="false"
                                                                                   id="changeColor-<?= $product->get_slug(); ?>-<?= $plattegrond->post_name ?>"
                                                                                   type="checkbox"
                                                                                   data-name="addon-<?php echo sanitize_title($colorAddon["field_name"] ?? ''); ?>"/>
                                                                            <label class="sel-white"
                                                                                   for="changeColor-<?= $product->get_slug(); ?>-<?= $plattegrond->post_name ?>"
                                                                                   data-val="<?php echo sanitize_title($colorAddon["options"][1]["label"] ?? '') . (($colorAddon["display"] ?? '') == "select" ? '-2' : ""); ?>"><?php echo _e((($colorAddon["options"][1]["label"] ?? '') == "Zwart" ? "Black" : "White"), "ajaxsystems"); ?></label>
                                                                        <?php } ?>
                                                                    </span>
                                                                        <?php
                                                                        foreach ($addons as $ind => $addon) {
                                                                            ?>
                                                                            <?php
                                                                            if (strtolower(trim($addon["name"])) == "kleur") {
                                                                                ?>
                                                                                <input class="addon" type="hidden"
                                                                                       name="addon-<?php echo sanitize_title($addon["field_name"]); ?>"
                                                                                       value="<?php echo sanitize_title($addon["options"][0]["label"]) . ($addon["display"] == "select" ? '-1' : ""); ?>"/>
                                                                                <?php
                                                                            }
                                                                        }
                                                                        ?>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <div class="text-center quantity">
                                                                    <div class="quantity-block-wizard">
                                                                        <span class="minus"></span>
                                                                        <input class="product-cnt" type="number" min="0" step="1" pattern="[0-9]*"
                                                                               name="quantity-<?= $product->get_slug(); ?>-<?= $plattegrond->post_name ?>"
                                                                               value="<?= ($count) ? $count : '0' ; ?>" readonly="true" />
                                                                        <span class="plus"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                            }
                                        }
                                    }
                                    ?>

                                    <?php
                                    /*Вывод всех уникальны товаров для Плана All (выводит ьвсе уникальные с количеством 0)*/
                                    foreach ($all_unique_product_ids as $all_unique_product_id) {
                                        $product = wc_get_product($all_unique_product_id);
                                        if ($product) {
                                            $product_categories = get_the_terms($product->get_id(), 'product_cat');
                                            foreach ($product_categories as $product_category) {
                                                if ($product_category->slug === $category_slug) {
                                                    $addons = WC_Product_Addons_Helper::get_product_addons($product->get_id());
                                                    foreach ($addons as $ind => $addon) {
                                                        if (strtolower(trim($addon["name"])) == "kleur") {
                                                            $colorAddon = $addon;
                                                        }
                                                    }
                                                    ?>
                                                    <div class="item-wrapper all"  data-value="all">
                                                        <div class="item" data-id="<?= $product->get_id() ?>">
															<div class="w-product-info" data-title="<?= $product->get_short_description(); ?>"></div>
                                                            <?php $bSlides = carbon_get_post_meta($product->get_id(), 'slider_black', 'complex'); ?>
                                                            <?php $wSlides = carbon_get_post_meta($product->get_id(), 'slider_white', 'complex'); ?>
                                                            <?php if (!empty($bSlides)) : ?>
                                                                <?php foreach ($bSlides as $key_slide => $item) :
                                                                    if (($item["img"] ?? null) && $key_slide === key($bSlides)) : ?>
                                                                        <div class="img-wrapper black show"
                                                                             style="background-image: url('<?= $item["img"] ?>')"></div>
                                                                    <?php endif;
                                                                endforeach; ?>
                                                            <?php endif; ?>
                                                            <?php if (!empty($wSlides)) : ?>
                                                                <?php foreach ($wSlides as $key_slide => $item) :
                                                                    if (($item["img"] ?? null) && $key_slide === key($wSlides)) : ?>
                                                                        <div class="img-wrapper white"
                                                                             style="background-image: url('<?= $item["img"] ?>')"></div>
                                                                    <?php endif;
                                                                endforeach; ?>
                                                            <?php endif; ?>

                                                            <div class="text-center title"><?= $product->get_name(); ?></div>
                                                            <div class="text-center price">
                                                                <?php echo wc_price(wc_get_price_including_tax($product, array('price' => $product->get_price()))); ?>
                                                                <div class="real-price d-none"><?= wc_get_price_including_tax($product, array('price' => $product->get_price())) ?></div>
                                                            </div>
                                                            <div class="text-center color">
                                                                <?php if (!empty($bSlides) && !empty($wSlides)) : ?>
                                                                    <span class="colorSelect">
                                                                          <label class="sel-black"
                                                                                 for="changeColor-<?= $product->get_slug(); ?>-all"
                                                                                 data-val="<?php echo sanitize_title($colorAddon["options"][0]["label"] ?? '') . (($colorAddon["display"] ?? '') == "select" ? '-1' : ""); ?>"><?php echo _e((($colorAddon["options"][0]["label"] ?? '') == "Wit" ? "White" : "Black"), "ajaxsystems"); ?></label>
                                                                        <?php if ($colorAddon["options"][1] ?? null) { ?>
                                                                            <input name="changeColor-<?= $product->get_slug(); ?>-all"
                                                                                   value="1"
                                                                                   class="checkbox wizard-product-color"
                                                                                   aria-invalid="false"
                                                                                   id="changeColor-<?= $product->get_slug(); ?>-all"
                                                                                   type="checkbox"
                                                                                   data-name="addon-<?php echo sanitize_title($colorAddon["field_name"] ?? ''); ?>"/>
                                                                            <label class="sel-white"
                                                                                   for="changeColor-<?= $product->get_slug(); ?>-all"
                                                                                   data-val="<?php echo sanitize_title($colorAddon["options"][1]["label"] ?? '') . (($colorAddon["display"] ?? '') == "select" ? '-2' : ""); ?>"><?php echo _e((($colorAddon["options"][1]["label"] ?? '') == "Zwart" ? "Black" : "White"), "ajaxsystems"); ?></label>
                                                                        <?php } ?>
                                                                    </span>
                                                                    <?php
                                                                    foreach ($addons as $ind => $addon) {
                                                                        ?>
                                                                        <?php
                                                                        if (strtolower(trim($addon["name"])) == "kleur") {
                                                                            ?>
                                                                            <input class="addon" type="hidden"
                                                                                   name="addon-<?php echo sanitize_title($addon["field_name"]); ?>"
                                                                                   value="<?php echo sanitize_title($addon["options"][0]["label"]) . ($addon["display"] == "select" ? '-1' : ""); ?>"/>
                                                                            <?php
                                                                        }
                                                                    }
                                                                    ?>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="text-center quantity">
                                                                <div class="quantity-block-wizard">
                                                                    <span class="minus"></span>
                                                                    <input class="product-cnt" type="text"
                                                                           name="quantity-<?= $product->get_slug(); ?>-all"
                                                                           value="0"/>
                                                                    <span class="plus"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                        }



                                     } ?>


                                </div>
                                <?php /*<div class="item-wrapper item-wrapper-another">
                                    <div class="item item-another" data-target="all">
                                        <div class="inside">
                                            <h2>Meer producten toevoegen</h2>
                                            <div class="text">Kies hier voor als je woning een ander soort plattegrond
                                                heeft
                                                dan
                                                hier naast weergegeven
                                            </div>
                                            <button class="btn btnWhiteBorder">Toevoegen</button>
                                        </div>
                                    </div>
                                </div>*/?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php $category_count++; ?>
    <?php endforeach; ?>

    <div class="container-fluid wizard-section wizard-total">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="desc-wrapper">
                        <h2>Afrekenen</h2>
                        <div class="text text-bold">Uw totale pakket kost: €<span class="amount">0</span></div>
                        <button class="btn btnBlack" id="wizard_add_to_cart">Nu afrekenen</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>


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