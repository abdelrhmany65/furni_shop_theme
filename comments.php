<?php
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area mt-5">

    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title h4 mb-4 border-bottom pb-2">
            <?php
            $furni_comment_count = get_comments_number();
            if ( '1' === $furni_comment_count ) {
                printf(
                    esc_html__( 'One thought on “%1$s”', 'furni' ),
                    '<span>' . wp_kses_post( get_the_title() ) . '</span>'
                );
            } else {
                printf(
                    esc_html( _nx( '%1$s thought on “%2$s”', '%1$s thoughts on “%2$s”', $furni_comment_count, 'comments title', 'furni' ) ),
                    number_format_i18n( $furni_comment_count ),
                    '<span>' . wp_kses_post( get_the_title() ) . '</span>'
                );
            }
            ?>
        </h2>

        <ol class="comment-list list-unstyled">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size'=> 64,
                'callback'   => function( $comment, $args, $depth ) {
                    ?>
                    <li <?php comment_class('mb-4'); ?> id="comment-<?php comment_ID(); ?>">
                        <div class="card p-3 shadow-sm">
                            <div class="d-flex align-items-center mb-2">
                                <?php echo get_avatar( $comment, 48, '', '', array( 'class' => 'rounded-circle me-2' ) ); ?>
                                <div>
                                    <strong><?php comment_author(); ?></strong>
                                    <div class="text-muted small">
                                        <?php echo get_comment_date(); ?> at <?php echo get_comment_time(); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="comment-content mb-2">
                                <?php comment_text(); ?>
                            </div>
                            <div class="comment-reply small">
                                <?php
                                comment_reply_link( array_merge( $args, array(
                                    'reply_text' => __( 'Reply', 'furni' ),
                                    'depth'      => $depth,
                                    'max_depth'  => $args['max_depth'],
                                ) ) );
                                ?>
                            </div>
                        </div>
                    </li>
                    <?php
                }
            ) );
            ?>
        </ol>

        <?php the_comments_navigation(); ?>

        <?php if ( ! comments_open() ) : ?>
            <p class="no-comments text-muted"><?php esc_html_e( 'Comments are closed.', 'furni' ); ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="comment-form mt-5">
        <?php
        comment_form( array(
            'class_submit' => 'btn',
            'title_reply'  => '<h3 class="h5 mb-3">' . __( 'Leave a Comment', 'furni' ) . '</h3>',
            'comment_field'=> '<div class="mb-3"><textarea id="comment" name="comment" class="form-control" rows="4" required></textarea></div>',
            'fields'       => array(
                'author' => '<div class="mb-3"><input id="author" name="author" type="text" class="form-control" placeholder="Your Name" required></div>',
                'email'  => '<div class="mb-3"><input id="email" name="email" type="email" class="form-control" placeholder="Your Email" required></div>',
                'url'    => '<div class="mb-3"><input id="url" name="url" type="url" class="form-control" placeholder="Website"></div>',
            ),
        ) );
        ?>
    </div>
</div>
