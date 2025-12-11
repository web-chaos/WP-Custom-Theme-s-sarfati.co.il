<?php
$page_id = get_queried_object_id();
if($page_id) {
    $status_banner = get_field('enable_banner', $page_id);
    if($status_banner === true) { ?>
        <a href="<?=(get_field('add_link', $page_id))?get_field('add_link', $page_id):'javascript:void(0)';?>" class="blog-banner">
            <?php if(get_field('add_image_banner', $page_id)) { ?>
                <img src="<?=get_field('add_image_banner', $page_id)['url'];?>" alt="<?=get_field('add_image_banner', $page_id)['title'];?>">
            <?php } ?>
            <?php if(get_field('title_banner', $page_id)||get_field('description_banner', $page_id)) { ?>
                <div class="content-blog-banner">
                    <?php if(get_field('title_banner', $page_id)) { ?>
                        <span class="title-banner"><?=get_field('title_banner', $page_id);?></span>
                    <?php } ?>
                    <?php if(get_field('description_banner', $page_id)) { ?>
                        <span class="desc-banner"><?=get_field('description_banner', $page_id);?></span>
                    <?php } ?>
                </div>
            <?php } ?>
        </a>
    <?php }
} else {
    $pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-blog.php'
    ));
    if ( !empty($pages) ) {
        $page_id = $pages[0]->ID;
    }
    //var_dump($pages);
    $status_banner = get_field('enable_banner', $page_id);
    if($status_banner === true) { ?>
        <a href="<?=(get_field('add_link', $page_id))?get_field('add_link', $page_id):'javascript:void(0)';?>" class="blog-banner">
            <?php if(get_field('add_image_banner', $page_id)) { ?>
                <img src="<?=get_field('add_image_banner', $page_id)['url'];?>" alt="<?=get_field('add_image_banner', $page_id)['title'];?>">
            <?php } ?>
            <?php if(get_field('title_banner', $page_id)||get_field('description_banner', $page_id)) { ?>
                <div class="content-blog-banner">
                    <?php if(get_field('title_banner', $page_id)) { ?>
                        <span class="title-banner"><?=get_field('title_banner', $page_id);?></span>
                    <?php } ?>
                    <?php if(get_field('description_banner', $page_id)) { ?>
                        <span class="desc-banner"><?=get_field('description_banner', $page_id);?></span>
                    <?php } ?>
                </div>
            <?php } ?>
        </a>
    <?php }
}