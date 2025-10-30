<?php
/**
 * Template Name: Front Page
 * @package Postali Child
 * @author Postali LLC
**/
get_header();
$global_phone = get_field('phone_number', 'options');
?>

<div class="body-container">

    <section id="hp-hero">
        <div class="container container-copy left-offset">
            <div class="columns">
                <div class="column-75 block">
                    <h1><?php the_field('hero_title'); ?></h1>
                    <p class="large-sub-title"><?php the_field('hero_sub_title'); ?></p>
                    <a href="tel:<?php echo $global_phone; ?>" class="btn"><?php echo $global_phone; ?></a>
                    <a href="#content" class="anchor-arrow"></a>
                </div>
            </div>
        </div>
        <div class="container container-img full left-offset align-right">
            <?php if( get_field('hero_banner_image') ) {
                $hero_banner = get_field('hero_banner_image');
                echo "<img src='{$hero_banner['url']}' alt='{$hero_banner['url']}'>";
            } ?>
        </div>
    </section>

    <section id="panel-1">
        <span id="content"></span>
        <div class="columns">
            <div class="column-50">
                <div class="container inner-left">
                    <h2><?php the_field('p1_panel_title'); ?></h2>
                    <div class="line-spacer"></div>
                    <?php the_field('p1_panel_copy'); ?>
                    <?php if( get_field('p1_cta_group') ) {
                        $cta_group = get_field('p1_cta_group');
                        echo "
                        <div class='cta-block'>
                            <p>{$cta_group['cta_copy']}</p>
                            <a href='tel:{$global_phone}' class='btn'>{$global_phone}</a>
                            <a href='{$cta_group['contact_copy_link']['url']}'>{$cta_group['contact_copy_link']['title']}</a>
                        </div>";
                    } ?>
                </div>
            </div>
            <div class="column-50">
                <div class="container inner-right align-right">
                    <?php if( get_field('p1_panel_image') ) {
                        $p1_banner = get_field('p1_panel_image');
                        echo "<img src='{$p1_banner['url']}' alt='{$p1_banner['url']}'>";
                    } ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-2">
        <div class="container">
            <div class="columns">
                <div class="column-66 block center">
                    <?php the_field('p2_panel_copy'); ?>
                </div>
            </div>
            <div class="columns">
                <div class="column-full">
                    <?php if( have_rows('p2_featured_practice_areas') ) {
                        echo "<div class='pa-wrapper'>";
                        while(  have_rows('p2_featured_practice_areas') ) {
                            the_row();
                            $icon = get_sub_field('icon');
                            $title = get_sub_field('title');
                            $page_link = get_sub_field('page_link');
                            echo 
                            "<div class='practice-area'>
                                <img src='{$icon['url']}' alt='{$icon['alt']}' title='{$icon['title']}'>
                                <p>{$title}</p>
                                <a href='{$page_link}' title='learn more about {$title}'></a>
                            </div>";
                        }
                        echo "</div>";
                    } ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-3">
        <div class="container">
            <div class="columns">
                <div class="column-50 block left-column">
                    <h2><?php the_field('p3_panel_title'); ?></h2>
                    <?php if( get_field('p3_panel_image') ) {
                        $p3_banner = get_field('p3_panel_image');
                        echo "<div class='image-wrapper'><img src='{$p3_banner['url']}' alt='{$p3_banner['url']}'></div>";
                    } ?>
                </div>
                <div class="column-50 block right-column">
                    <?php the_field('p3_panel_copy'); ?>
                    <?php if( get_field('p3_cta_group') ) {
                        $cta_group = get_field('p3_cta_group');
                        echo "
                        <div class='cta-block'>
                            <p>{$cta_group['cta_copy']}</p>
                            <div class='row'>
                                <a href='tel:{$global_phone}' class='btn'>{$global_phone}</a>
                                <a href='{$cta_group['contact_copy_link']['url']}'>{$cta_group['contact_copy_link']['title']}</a>
                            </div>
                        </div>";
                    } ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-4">
        <div class="container">
            <div class="columns">
                <div class="column-66 center block">
                    <?php the_field('p4_panel_copy'); ?>
                </div>
            </div>
            <div class="columns">
                <div class="column-full block">
                    <?php if( have_rows('p4_benefits_block') ) {
                        echo "<div class='benefits-wrapper'>";
                        while(  have_rows('p4_benefits_block') ) {
                            the_row();
                            $title = get_sub_field('title');
                            $copy = get_sub_field('copy');
                            echo 
                            "<div class='benefit-border'>
                                <div class='benefit-block'>
                                    <h3>{$title}</h3>
                                    {$copy}
                                </div>
                            </div>";
                        }
                        echo "</div>";
                    } ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-5">
        <div class="container">
            <div class="columns">
                <div class="column-50 block">
                    <h2><?php the_field('p5_panel_title'); ?></h2>
                    <?php if( get_field('p5_panel_image') ) {
                        $p5_banner = get_field('p5_panel_image');
                        echo "
                        <div class='image-wrapper'>
                            <img src='{$p5_banner['url']}' alt='{$p5_banner['url']}'>
                        </div>";
                    } ?>
                </div>
                <div class="column-50 block">
                    <?php the_field('p5_panel_copy'); ?>
                    <?php if( have_rows('p5_reviews_block') ) {
                        $count = 0;
                        $reviews_count = count( get_field('p5_reviews_block') );
                        $quote_block = "";
                        echo "<div class='reviews-wrapper'><div class='reviews-wrapper-inner'>";
                        while(  have_rows('p5_reviews_block') ) {
                            the_row();
                            $count++;
                            $quote = get_sub_field('quote');
                            if( $count == 1 ) {
                                $quote_block .= "
                                    <div class='review-triple-block'>
                                ";
                            }

                            $quote_block .= "<div class='review-block'>
                                <p>{$quote}</p>
                            </div>";

                            if( $count % 3 == 0) {
                                $quote_block .= "</div>";
                                if( $reviews_count > $count ) {
                                    $quote_block .= "<div class='review-triple-block'>";
                                }
                            }

                            if( $reviews_count == $count ) {
                                $quote_block .= "</div>";
                            }
                        }
                        echo $quote_block . "</div>";
                    } ?>
                </div>
            </div>
        </div>
    </section>

    <section id="panel-6">
        <div class="container">
            <div class="columns">
                <div class="column-50 block">
                    <h2><?php the_field('p6_panel_title'); ?></h2>
                    <div class="line-spacer"></div>
                    <?php the_field('p6_panel_copy'); ?>
                </div>
                <div class="column-50 block">
                    <?php echo do_shortcode(get_field('p6_gravity_forms_shortcode')); ?>
                </div>
            </div>
        </div>
    </section>

</div><!-- #front-page -->

<?php get_footer();?>