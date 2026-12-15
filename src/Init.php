<?php
namespace WallLib;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Init {

	/**
	 * Plugin url
	 *
	 * @var string
	 */
	public $plugin_url;

	/**
	 * Plugin version
	 *
	 * @var string
	 */
	public $plugin_version;

	/**
	 * Plugin path
	 *
	 * @var string
	 */
	public $plugin_path;

	/**
	 * Plugin basename
	 *
	 * @var string
	 */
	public $plugin_basename;

	/**
	 * Plugin prefix
	 *
	 * @var string
	 */
	public $prefix;

	/**
	 * Plugin prefix
	 *
	 * @var string
	 */
	public $plugin_prefix;

	/**
	 * Plugin text domain
	 *
	 * @var string
	 */
	public $textdomain;

	/**
	 * Plugin classes
	 *
	 * @var array
	 */
	public $classes = array();

	/**
	 * @var mixed|string
	 */
	public $post_type = '';

	/**
	 * @var mixed|string
	 */
	public $hashtag = '';

	/**
	 * Comment type of the wall comments.
	 *
	 * @var string
	 */
	public $comment_type = 'um-social-activity';

	/**
	 * namespace
	 *
	 * @var string
	 */
	public $namespace = __NAMESPACE__;

	/**
	 * WallLib constructor.
	 *
	 * @param array $data Wall configuration.
	 */
	public function __construct( $data ) {
		spl_autoload_register( array( $this, 'wall__autoloader' ) );

		UM()->classes['WallLib\Init'] = $this;

		$this->plugin_url      = $data['plugin_url'];
		$this->plugin_version  = $data['plugin_version'];
		$this->plugin_path     = $data['plugin_path'];
		$this->prefix          = $data['prefix'];
		$this->plugin_prefix   = $data['plugin_prefix'];
		$this->plugin_basename = $data['plugin_basename'];
		$this->textdomain      = $data['textdomain'];
		$this->post_type       = $data['post_type'];
		$this->hashtag         = $data['hashtag'];
		$this->classes         = $data['classes'];

		if ( ! empty( $data['comment_type'] ) ) {
			$this->comment_type = $data['comment_type'];
		}

		$this->includes();
	}

	/**
	 * Autoload UM classes handler
	 *
	 * @since 2.0
	 *
	 * @param $class
	 */
	public function wall__autoloader( $class ) {
		if ( strpos( $class, 'WallLib' ) !== false ) {
			$array                        = explode( '\\', strtolower( $class ) );
			$array[ count( $array ) - 1 ] = 'class-' . end( $array );

			// todo: check slashes in strpos '\\WallLib\\frontend\\'
			if ( strpos( $class, 'WallLib\\frontend\\' ) !== false ) {
				$class = implode( '\\', $array );
				$slash = DIRECTORY_SEPARATOR;
				$path  = str_replace(
					array( strtolower( __NAMESPACE__ ), '_', '\\' ),
					array( '', '-', $slash ),
					$class
				);

				$full_path = __DIR__ . $slash . 'includes' . $path . '.php';
			} elseif ( strpos( $class, 'WallLib\\ajax\\' ) !== false ) {
				$class = implode( '\\', $array );
				$slash = DIRECTORY_SEPARATOR;
				$path  = str_replace(
					array( strtolower( __NAMESPACE__ ), '_', '\\' ),
					array( '', '-', $slash ),
					$class
				);

				$full_path = __DIR__ . $slash . 'includes' . $path . '.php';
			} elseif ( strpos( $class, 'WallLib\\common\\' ) !== false ) {
				$class = implode( '\\', $array );
				$slash = DIRECTORY_SEPARATOR;
				$path  = str_replace(
					array( strtolower( __NAMESPACE__ ), '_', '\\' ),
					array( '', '-', $slash ),
					$class
				);

				$full_path = __DIR__ . $slash . 'includes' . $path . '.php';
			} elseif ( strpos( $class, 'WallLib\\admin\\' ) !== false ) {
				$class = implode( '\\', $array );
				$slash = DIRECTORY_SEPARATOR;
				$path  = str_replace(
					array( strtolower( __NAMESPACE__ ), '_', '\\' ),
					array( '', '-', $slash ),
					$class
				);

				$full_path = __DIR__ . $slash . 'includes' . $path . '.php';
			}

			if ( isset( $full_path ) && file_exists( $full_path ) ) {
				include_once $full_path;
			}
		}
	}

	public function includes() {
		$this->common()->includes();
		if ( UM()->is_request( 'ajax' ) ) {
			$this->ajax()->includes();
		} elseif ( UM()->is_request( 'frontend' ) ) {
			$this->frontend()->includes();
		} elseif ( UM()->is_request( 'admin' ) ) {
			$this->admin()->includes();
		}
	}

	/**
	 *
	 * @return frontend\Init
	 */
	public function frontend() {
		if ( empty( UM()->classes[ $this->prefix . 'WallLib\frontend\Init' ] ) ) {
			UM()->classes[ $this->prefix . 'WallLib\frontend\Init' ] = new frontend\Init( $this );
		}
		return UM()->classes[ $this->prefix . 'WallLib\frontend\Init' ];
	}

	/**
	 *
	 * @return ajax\Init
	 */
	public function ajax() {
		if ( empty( UM()->classes[ $this->prefix . 'WallLib\ajax\Init' ] ) ) {
			UM()->classes[ $this->prefix . 'WallLib\ajax\Init' ] = new ajax\Init( $this );
		}
		return UM()->classes[ $this->prefix . 'WallLib\ajax\Init' ];
	}

	/**
	 *
	 * @return common\Init
	 */
	public function common() {
		if ( empty( UM()->classes[ $this->prefix . 'WallLib\common\Init' ] ) ) {
			UM()->classes[ $this->prefix . 'WallLib\common\Init' ] = new common\Init( $this );
		}
		return UM()->classes[ $this->prefix . 'WallLib\common\Init' ];
	}

	/**
	 *
	 * @return admin\Init
	 */
	public function admin() {
		if ( empty( UM()->classes[ $this->prefix . 'WallLib\admin\Init' ] ) ) {
			UM()->classes[ $this->prefix . 'WallLib\admin\Init' ] = new admin\Init( $this );
		}
		return UM()->classes[ $this->prefix . 'WallLib\admin\Init' ];
	}
}
