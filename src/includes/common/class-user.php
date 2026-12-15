<?php
namespace WallLib\common;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class User
 *
 * @package WallLib\common
 */
class User {

	/**
	 * @var int[]
	 */
	public $blocked_users = array();

	private $wall;

	/**
	 * User constructor.
	 */
	public function __construct( $wall ) {
		$this->wall = $wall;
	}

	public function can_remove_post( $post_id ) {
		$author_id = $this->wall->common()->posts()->get_author( $post_id );

		if ( current_user_can( 'edit_users' ) || get_current_user_id() === absint( $author_id ) ) {
			$can_remove = true;
		} else {
			$can_remove = false;
		}

		return apply_filters( $this->wall->prefix . 'wall_post_can_remove', $can_remove, $post_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	public function can_view_wall( $profile_id ) {
		$can_view = true;

		return apply_filters( $this->wall->prefix . 'wall_can_view', $can_view, $profile_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * @param int $post_id
	 *
	 * @return bool
	 */
	public function can_view_post( $post_id ) {
		// return `false` if doesn't exist.
		$can_view = true;

		$post = get_post( $post_id );
		if ( empty( $post ) || 'publish' !== $post->post_status ) {
			$can_view = false;
		}

		$in_users = array();
		$in_users = apply_filters( $this->wall->prefix . 'wall_post_can_view_in_users', $in_users, $post_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.

		if ( ! empty( $in_users ) ) {
			$in_users  = array_unique( $in_users );
			$in_users  = array_map( 'absint', $in_users );
			$author_id = $this->wall->common()->posts()->get_author( $post_id );
			if ( ! in_array( $author_id, $in_users, true ) ) {
				$can_view = false;
			}
		}

		return apply_filters( $this->wall->prefix . 'wall_post_can_view', $can_view, $post_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	public function can_like( $post_id, $user_id = null ) {
		// return `false` if doesn't exist.
		$can_like = true;

		if ( ! $user_id && is_user_logged_in() ) {
			$user_id = get_current_user_id();
		}

		if ( true !== $this->can_view_post( $post_id ) ) {
			$can_like = false;
		}

		$likes = get_post_meta( $post_id, '_liked', true );
		if ( empty( $likes ) ) {
			$likes = array();
		}
		if ( in_array( $user_id, $likes, true ) ) {
			$can_like = false;
		} else {
			$can_like = $this->can_view_post( $post_id );
		}

		return apply_filters( $this->wall->prefix . 'wall_can_like_post', $can_like, $post_id, $user_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	public function can_unlike( $post_id, $user_id = null ) {
		// return `false` if doesn't exist.
		$can_unlike = true;

		if ( ! $user_id && is_user_logged_in() ) {
			$user_id = get_current_user_id();
		}

		if ( true !== $this->can_view_post( $post_id ) ) {
			$can_unlike = false;
		}

		$likes = get_post_meta( $post_id, '_liked', true );
		if ( empty( $likes ) ) {
			$likes = array();
		}

		if ( ! in_array( $user_id, $likes, true ) ) {
			$can_unlike = false;
		} else {

			$can_unlike = $this->can_view_post( $post_id );
		}

		return apply_filters( $this->wall->prefix . 'wall_can_unlike_post', $can_unlike, $post_id, $user_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * Check if user can view post likes
	 *
	 * @param int|null $post_id
	 * @param int|null $user_id
	 *
	 * @return bool
	 */
	public function can_view_likes( $post_id = null, $user_id = null ) {
		// return `false` if doesn't exist.
		if ( ! $user_id && is_user_logged_in() ) {
			$user_id = get_current_user_id();
		}

		if ( true !== $this->can_view_post( $post_id ) ) {
			return false;
		}

		$profile_id = get_post_field( 'post_author', $post_id );
		if ( ! $profile_id ) {
			return false;
		}

		if ( absint( $profile_id ) === absint( $user_id ) ) {
			return true;
		}

		return apply_filters( $this->wall->prefix . 'wall_custom_privacy_view_likes', true, $user_id, $profile_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * Check if user can view comment likes
	 *
	 * @param int|null $comment_id
	 * @param int|null $user_id
	 *
	 * @return bool
	 */
	public function can_view_comment_likes( $comment_id = null, $user_id = null ) {
		// return `false` if doesn't exist.
		if ( ! $user_id && is_user_logged_in() ) {
			$user_id = get_current_user_id();
		}

		$post_id = get_comment( $comment_id )->comment_post_ID;
		if ( true !== $this->can_view_post( $post_id ) ) {
			return false;
		}

		$comment = get_comment( $comment_id );
		if ( $comment ) {
			$profile_id = $comment->user_id;
		}
		if ( ! $profile_id ) {
			return false;
		}

		if ( absint( $profile_id ) === absint( $user_id ) ) {
			return true;
		}

		return apply_filters( $this->wall->prefix . 'wall_custom_privacy_view_comment_likes', true, $comment_id, $user_id, $profile_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * Check access before changing a personal comment visibility preference.
	 *
	 * @param int $comment_id Comment ID.
	 * @return bool
	 */
	public function can_change_comment_visibility( $comment_id ) {
		$comment = get_comment( $comment_id );
		if ( ! is_user_logged_in() || ! $comment || '1' !== (string) $comment->comment_approved || $this->wall->post_type !== get_post_type( $comment->comment_post_ID ) ) {
			return false;
		}
		if ( ! $this->can_view_comment( $comment_id ) || ! UM()->common()->users()->can_view_user( $comment->user_id ) ) {
			return false;
		}

		return (bool) apply_filters( $this->wall->prefix . 'wall_can_change_comment_visibility', true, $comment_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
	}

	public function can_like_comment( $comment_id, $user_id = null ) {
		// return `false` if doesn't exist.
		$can_like = true;

		if ( ! $user_id && is_user_logged_in() ) {
			$user_id = get_current_user_id();
		}

		$post_id = get_comment( $comment_id )->comment_post_ID;
		if ( true !== $this->can_view_post( $post_id ) ) {
			$can_like = false;
		}

		$likes = get_comment_meta( $comment_id, '_liked', true );
		if ( empty( $likes ) ) {
			$likes = array();
		}
		if ( in_array( $user_id, $likes, true ) ) {
			$can_like = false;
		} else {
			$can_like = $this->can_view_comment( $comment_id );
		}

		return apply_filters( $this->wall->prefix . 'wall_can_like_comment', $can_like, $comment_id, $user_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	public function can_unlike_comment( $comment_id, $user_id = null ) {
		// return `false` if doesn't exist.
		$can_unlike = true;

		if ( ! $user_id && is_user_logged_in() ) {
			$user_id = get_current_user_id();
		}

		$post_id = get_comment( $comment_id )->comment_post_ID;
		if ( true !== $this->can_view_post( $post_id ) ) {
			$can_unlike = false;
		}

		$likes = get_comment_meta( $comment_id, '_liked', true );
		if ( empty( $likes ) ) {
			$likes = array();
		}
		if ( ! in_array( $user_id, $likes, true ) ) {
			$can_unlike = false;
		} else {
			$can_unlike = $this->can_view_comment( $comment_id );
		}

		return apply_filters( $this->wall->prefix . 'wall_can_unlike_comment', $can_unlike, $comment_id, $user_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * @param int $comment_id
	 *
	 * @return bool
	 */
	public function can_view_comment( $comment_id ) {
		// return `false` if doesn't exist.
		$can_view = true;

		$post_id = get_comment( $comment_id )->comment_post_ID;
		if ( true !== $this->can_view_post( $post_id ) ) {
			$can_view = false;
		}

		return apply_filters( $this->wall->prefix . 'wall_comment_can_view', $can_view, $comment_id ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * Can edit a user comment.
	 *
	 * @param int $comment_id
	 * @param int $user_id
	 *
	 * @return bool
	 */
	public function can_edit_comment( $comment_id, $user_id ) {
		$can_edit = false;
		if ( ! $user_id ) {
			return false;
		}

		$comment = get_comment( $comment_id );
		if ( absint( $comment->user_id ) === absint( $user_id ) ) {
			$can_edit = true;
		}

		return apply_filters( $this->wall->prefix . 'wall_can_edit_comment', $can_edit ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * Can comment current user on wall
	 *
	 * @return bool
	 */
	public function can_comment() {
		$res = true;

		if ( ! is_user_logged_in() ) {
			$res = false;
		}

		return apply_filters( $this->wall->prefix . 'wall_can_post_comment', $res ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}

	/**
	 * Can post on that wall.
	 *
	 * @return mixed|null
	 */
	public function can_write() {
		$res = 1;

		if ( ! is_user_logged_in() ) {
			$res = 0;
		}

		return apply_filters( $this->wall->prefix . 'can_post_on_wall', $res ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- properly prefixed after installation and library init.
	}
}
