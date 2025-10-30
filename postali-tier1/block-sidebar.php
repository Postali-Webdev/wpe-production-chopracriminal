<?php if(get_field('add_testimonial','options')) { ?>
    <div class="testimonial-block">
        <div class="testimonial-interior-wrap">
            <p class="testimonial"><?php the_field('sidebar_testimonial','options'); ?></p>
            <p><strong><?php the_field('sidebar_testimonial_author','options'); ?></strong></p>
        </div>
    </div>
    <div class="spacer-30"></div>
    <p class="sidebar-more"><a href="/reviews/" title="Read more testimonials">Read More Testimonials</a> <span class="icon-tick-down"></span></p>
<?php } ?>

<div class="interior-sidebar-wrap">
<?php if(get_field('add_result','options')) { ?>
    <div class="sidebar-header">NOTABLE RESULT</div>
    <div class="result-block">
        <p class="large"><strong><?php the_field('sidebar_result_headline','options'); ?></strong></p>
        <p class="result"><?php the_field('sidebar_result','options'); ?></p>
    </div>
<?php } ?>
</div>
<p class="sidebar-more"><a href="/results/" title="Read more results">Read More Results</a> <span class="icon-tick-down"></span></p>
<div class="interior-sidebar-wrap">
<?php if(get_field('add_practice_area_menu','options')) { ?>
    <div class="sidebar-header">Our Practice Areas</div>
    <div class="sidebar-menu">
        <?php the_field('practice_area_menu','options'); ?>	
    </div>
<?php } ?>
</div>
<p class="sidebar-more no-border"><a href="/practice-areas/" title="Read more results">All Practice Areas</a> <span class="icon-tick-down"></span></p>