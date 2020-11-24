<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');
$theme_path = get_stylesheet_directory_uri() . '/';

// get header
get_header();

?>

<section class="section section-lg">
	<div class="container">
		<div class="row">
            <div class="col-lg-4">
                <?php
                    dynamic_sidebar( 'gyoart_sidebar' );
                ?>
			</div>			
            <div class="col-lg-8">
                <?php 
                    while( have_posts( ) ) : the_post( );
                        $_link = get_the_permalink( );
                        $_pid = $post -> ID;
                    ?>
                        <div class="container">
                            <article class="row clearfix">
                                <header class="article-header">
                                    <h2 class="article-title">
                                        <?php echo $post -> post_title; ?>
                                    </h2>
                                    <div class="article-meta">
                                        <time pubdate datetime="<?php echo get_the_date('c'); ?>" title="<?php echo get_the_date( ); ?>">
                                            Posted On: <?php echo get_the_date( ); ?>
                                        </time>
                                        <dl class="article-categories">
                                            <dt>Categories</dt>
                                            <?php
                                                $_cats = wp_get_post_terms( $_pid, 'gyo_json_art_cats' );
                                                foreach( $_cats as $_cat ) {
                                                    ?>
                                                    <dd class="article-category">
                                                        <a href="<?php echo esc_url( get_term_link( $_cat, 'gyo_json_art_cats' ) ); ?>" title="<?php echo $_cat -> name; ?>"><?php echo $_cat -> name; ?></a>
                                                    </dd>
                                                    <?php
                                                }
                                            ?>
                                        </dl>
                                        <dl class="article-tags">
                                            <dt>Tags</dt>
                                            <?php
                                                $_tags = wp_get_post_terms( $_pid, 'gyo_json_art_tags' );
                                                foreach( $_tags as $_tag ) {
                                                    ?>
                                                    <dd class="article-tag">
                                                        <a href="<?php echo esc_url( get_term_link( $_tag, 'gyo_json_art_tags' ) ); ?>" title="<?php echo $_tag -> name; ?>"><?php echo $_tag -> name; ?></a>
                                                    </dd>
                                                    <?php
                                                }
                                            ?>
                                        </dl>
                                    </div>
                                </header>
                                <section class="section article-content">
                                    <?php
                                        echo apply_filters( 'the_content', $post -> post_content, 1 ); 
                                    ?>
                                </section>
                            </article>
                        </div> 
                    <?php 
                    endwhile;
                ?>
                <footer class="article-footer">
                    <nav class="article-navigation">
                        <ul class="pager">
                            <li class="previous text-left">
                                <?php
                                $prev_post = get_previous_post( );
                                if ( ! empty( $prev_post ) ) {
                                    echo '<a class="" href="' . esc_url( get_permalink( $prev_post -> ID ) ) . '" title="' . $prev_post -> post_title . '"><i class="fa fa-angle-double-left"></i> ';
                                    echo '<span class="post_title">' . substr( strip_tags( $prev_post -> post_title ), 0, 30 ) . ' ...</span></a>';
                                }
                                ?>
                            </li>
                            <li class="next text-right">
                                <?php
                                $next_post = get_next_post( );
                                if ( ! empty( $next_post ) ) {
                                    echo '<a class="" href="' . esc_url( get_permalink( $next_post -> ID ) ) . '" title="' . $next_post -> post_title . '"><span class="post_title">' . substr( strip_tags( $next_post -> post_title ), 0, 30 ) . ' ...</span> ';
                                    echo '<i class="fa fa-angle-double-right"></i></a> ';
                                }
                                ?>
                            </li>
                        </ul>
                    </nav>
                </footer>

            </div>
		</div>
	</div>
</section>

<?php

// reset our query
wp_reset_query( );

// get footer
get_footer();
