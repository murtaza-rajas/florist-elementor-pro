<?php
/**
 * The Template for displaying post content.
 *
 * @package vertical-gardening-pro
 */

?>
<div class="mb-4 col-lg-10 col-md-12 col-sm-12 col-12">
    <div class="blog-image-box d-lg-flex d-md-block d-sm-flex d-block" style="position:relative;">
        <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-6 col-12 blog-img-box position-relative">
            <div class="post-img">
                <?php if (has_post_thumbnail()) { ?>
                <img src="<?php the_post_thumbnail_url(); ?>">
                <?php } ?>
            </div>
        </div>
        <div class="col-lg-6 col-md-12 col-sm-6 col-12 blog-contents-outer-box align-self-center ps-xl-3 ps-0 pe-xxl-0 pe-xl-3 pe-md-0 pt-lg-0 pt-md-4 pe-sm-4 pt-sm-0 pt-3">
            <div class="blog-contents-box text-lg-start text-md-center text-sm-start text-center">
                <div class="blog-admin-box">
                    <a style="text-align: center" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                        <div class="d-flex">
                            <i class="fa fa-user"></i>
                            <span class="ms-2 news-author">
                            <?php the_author(); ?>
                            </span>
                        </div>
                    </a>
                </div>
                <h4 class="wow fadeInDown m-0" data-duration="3s"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                <p class="m-0"><?php echo get_the_excerpt(); ?></p>
                <div class="d-flex blog-admin-content-box pt-2">
                    
                    <div class="blog-date-admin-box align-self-center">
                        <a style="text-align: center" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
                            <div class="d-flex">
                                <i class="fa fa-calendar align-self-center"></i>
                                <span class="ms-2 news-date">
                                <?php echo esc_html( get_the_date('d/m/Y') ); ?>
                                </span>
                            </div>
                        </a>
                    </div>  
                    <div class="post-comments align-self-center ps-3">
                    <i class="fa-solid fa-comments"></i><span class="ms-2"><?php $get_comments_number = get_comments_number(get_the_ID()) != 0 ? get_comments_number(get_the_ID()) : 0;
                    echo $get_comments_number . ' Comment'; ?></span>
                    </div> 
                    
                </div>              
            </div>
        </div>
    </div>	
</div>
  
