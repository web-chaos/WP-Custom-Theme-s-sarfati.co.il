<?php
get_header();
?>

    <main class="container">
        <?php
        $string =  get_the_title();
        $words = explode(" ", $string );
        $last_two_word = implode(' ',array_splice($words, -1 ));
        $except_last_two = implode(' ', $words);
        $page_title = $except_last_two.' <strong>'.$last_two_word.'</strong>';
        ?>
        <header class="page-header">
            <h1 class="page-title"><?php echo $page_title; ?></h1>
            <?php
            $tag = get_queried_object();
            if ($tag && !is_wp_error($tag)) { ?>
                <div class="archive-description"><?=$tag->description;?></div>
            <?php } ?>
        </header>
        <?php
        if ( have_posts() ) { ?>
            <div id="posts-container" class="post-grid">
                <?php
                /* Start the Loop */
                while ( have_posts() ) : the_post();
                    get_template_part( 'template-parts/content', 'post' );
                endwhile; ?>
            </div>
        <?php } ?>
    </main>
<?php
get_footer();