<?php

/**
 * @package bfc-publication-starter
 */


// Comments
function bws_reply()
{
	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'bws_reply');


// Comments
if (!function_exists('bootscore_comment')) {
	// Used as a callback by wp_list_comments() for displaying the comments.
	function bootscore_comment($comment, $args, $depth)
	{
		// $GLOBALS['comment'] = $comment;

		if ('pingback' == $comment->comment_type || 'trackback' == $comment->comment_type) {
?>
			<li class="bg-light py-2 px-1" id="comment-<?php comment_ID(); ?>" <?php comment_class('media'); ?>>
				<div class="comment-body">
					<?php _e('Pingback:', 'bfc-publication-starter'); ?> <?php comment_author_link(); ?> <?php edit_comment_link(__('Edit', 'bfc-publication-starter'), '<span class="edit-link">', '</span>'); ?>
				</div>
			<?php
		}
			?>

			<li id="comment-<?php comment_ID(); ?>" <?php comment_class(empty($args['has_children']) ? '' : 'parent'); ?>>
				<article id="div-comment-<?php comment_ID(); ?>" class="comment-body d-flex">
					<div class="flex-shrink-0 ">
						<?php if (0 != $args['avatar_size']) echo get_avatar($comment, $args['avatar_size'], '', '', array('class' => 'img-thumbnail rounded-circle')); ?>
					</div>
					<div class="comment-content">
						<div class="">
							<div class="card-body2 px-2">
								<div class="d-flex">
									<div class="mt-0"><?php printf(__('%s <span class="says d-none">says:</span>', 'bfc-publication-starter'), sprintf('<h5 class="mb-0">Name: %s</h5>', get_comment_author_link())); ?>
									</div>

									<div class="small comment-meta text-muted mx-2 align-self-center bg-light px-2">

										<?php edit_comment_link(__('Edit', 'bfc-publication-starter'), '<span class="edit-link">', '</span>'); ?>
									</div>

									<div class="px-2">
										<?php if ('0' == $comment->comment_approved) { ?>
											<p class="comment-awaiting-moderation text-danger mb-0"><?php _e('Awaiting for approval', 'bfc-publication-starter'); ?></p>
										<?php } ?>
									</div>
								</div>
								<div class="card-block">
									<?php comment_text(); ?>
								</div>

							</div> <!-- card-body -->
						</div><!-- card -->
					</div><!-- .comment-content -->
				</article><!-- .comment-body -->
			</li><!-- #comment -->
	<?php
	}
}


// h2 Reply Title
add_filter('comment_form_defaults', 'bws_custom_reply_title');
function bws_custom_reply_title($defaults)
{
	$defaults['title_reply_before'] = '<h4 id="reply-title" class="mt-4">';
	$defaults['title_reply_after'] = '</h4>';
	return $defaults;
}
// h2 Reply Title End


// Comment Cookie Checkbox
function bws_change_comment_form_cookies_consent($fields)
{
	$consent  = empty($commenter['comment_author_email']) ? '' : ' checked="checked"';
	$fields['cookies'] = '<p class="comment-form-cookies-consent custom-control form-check mb-3">' .
		'<input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" class="form-check-input"' . $consent . ' />' .
		'<label for="wp-comment-cookies-consent" class="form-check-label">' . __('Save my name, email, and website in this browser for the next time I comment.', 'bfc-publication-starter') . '</label>' .
		'</p>';
	return $fields;
}
add_filter('comment_form_default_fields', 'bws_change_comment_form_cookies_consent');
// Comment Cookie Checkbox End



// Open comment author link in new tab
add_filter('get_comment_author_link', 'open_comment_author_link_in_new_window');
function open_comment_author_link_in_new_window($author_link)
{
	return str_replace("<a", "<a target='_blank'", $author_link);
}
// Open comment author link in new tab End
