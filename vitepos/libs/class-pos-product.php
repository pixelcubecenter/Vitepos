<?php
/**
 * Its pos product model
 *
 * @since: 21/09/2021
 * @author: Sarwar Hasan
 * @version 1.0.0
 * @package VitePos\Libs
 */

namespace VitePos\Libs;

use Automattic\WooCommerce\Utilities\NumberUtil;
use Vitepos\Models\Database\Mapbd_Pos_Stock_Log;
use Vitepos\Models\Database\Mapbd_Pos_Warehouse;
use Vitepos\Models\Database\Mapbd_Post;
use Vitepos\Models\Database\Mapbd_postmeta;
use VitePos\Modules\POS_Settings;
use WPForms\Vendor\Stripe\ThinEvent;


/**
 * Class POS Product
 *
 * @package VitePos\Libs
 */
class POS_Product {

	/**
	 * Its property id.
	 *
	 * @var int
	 */
	public $id;                
	/**
	 * Its property barcode.
	 *
	 * @var int
	 */
	public $barcode;
	/**
	 * Its property barcode.
	 *
	 * @var string
	 */
	public $global_unique_id;          
	/**
	 * Its property name.
	 *
	 * @var string
	 */
	public $name;              
	/**
	 * Its property is new.
	 *
	 * @var boolean
	 */
	public $is_new;
	/**
	 * Its property image.
	 *
	 * @var string
	 */
	public $image;             
	/**
	 * Its property outlet_id
	 *
	 * @var int
	 */
	public $outlet_id;
	/**
	 * Its property category_ids
	 *
	 * @var array
	 */
	public $category_ids;
	/**
	 * Its property categories
	 *
	 * @var array
	 */
	public $categories;
	/**
	 * Its property image.
	 *
	 * @var array
	 */
	public $image_gallery;

	/**
	 * Its property sale_price.
	 *
	 * @var float
	 */
	public $sale_price;        
	/**
	 * Its property regular_price.
	 *
	 * @var float
	 */
	public $regular_price;     
	/**
	 * Its property price_html.
	 *
	 * @var string
	 */
	public $price_html;         
	/**
	 * Its property price.
	 *
	 * @var float
	 */
	public $price;             
	/**
	 * Its property cross_sale.
	 *
	 * @var string
	 */
	public $cross_sale;        
	/**
	 * Its property up_sale.
	 *
	 * @var string
	 */
	public $up_sale;           
	/**
	 * Its property attributes.
	 *
	 * @var string
	 */
	public $attributes;
	/**
	 * Its property variations.
	 *
	 * @var string
	 */
	public $variations;        
	/**
	 * Its property group_product.
	 *
	 * @var string
	 */
	public $group_product;     
	/**
	 * Its property parent_product.
	 *
	 * @var string
	 */
	public $parent_product;
	/**
	 * Its property status.
	 *
	 * @var string
	 */
	public $status;
	/**
	 * Its property manage_stock.
	 *
	 * @var string
	 */
	public $manage_stock;
	/**
	 * Its property manage_stock.
	 *
	 * @var bool
	 */
	public $is_virtual;
	/**
	 * Its property stock_quantity.
	 *
	 * @var int
	 */
	public $stock_quantity;
	/**
	 * Its property stock_status.
	 *
	 * @var bool
	 */
	public $stock_status;
	/**
	 * Its property low_stock_amount.
	 *
	 * @var int
	 */
	public $low_stock_amount;
	/**
	 * Its property purchasable.
	 *
	 * @var string
	 */
	public $purchasable;       
	/**
	 * Its property average_rating.
	 *
	 * @var int
	 */
	public $average_rating;
	/**
	 * Its property rating_count.
	 *
	 * @var int
	 */
	public $rating_count;      
	/**
	 * Its property slug.
	 *
	 * @var string
	 */
	public $slug;      
	/**
	 * Its property sku.
	 *
	 * @var string
	 */
	public $sku;               
	/**
	 * Its property description.
	 *
	 * @var string
	 */
	public $description;     
	/**
	 * Its property purchase_cost.
	 *
	 * @var int
	 */
	public $purchase_cost;
	/**
	 * Short name of the product author, from the "Author Color Coder" plugin.
	 *
	 * @var string
	 */
	public $author_short = '';
	/**
	 * Color of the product author, from the "Author Color Coder" plugin.
	 *
	 * @var string
	 */
	public $author_color = '';
	/**
	 * Display name of the product author.
	 *
	 * @var string
	 */
	public $author_name = '';
	/**
	 * Product author (WordPress user ID).
	 *
	 * @var int|string
	 */
	public $vt_author_id = '';
	/**
	 * Brand term ID (WooCommerce Brands or a supported brands plugin).
	 *
	 * @var int|string
	 */
	public $brand_id = '';
	/**
	 * 'Y' when the product is hidden from the website catalog (catalog visibility "hidden").
	 *
	 * @var string
	 */
	public $vt_hide_web = 'N';
	/**
	 * Warranty Requests plugin: 'Y' when the product uses the default warranty (no own _warranty meta).
	 *
	 * @var string
	 */
	public $vt_warranty_default = 'Y';
	/**
	 * Warranty Requests plugin: limited warranty length value.
	 *
	 * @var int|string
	 */
	public $vt_warranty_value = '';
	/**
	 * Warranty Requests plugin: limited warranty unit (days, weeks, months, years).
	 *
	 * @var string
	 */
	public $vt_warranty_duration = 'months';
	/**
	 * Warranty Requests plugin: 'Y' when the product is set to "No Warranty".
	 *
	 * @var string
	 */
	public $vt_warranty_no = 'N';
	/**
	 * The product's effective warranty as text (own or default), e.g. "Warranty: 6 Months".
	 *
	 * @var string
	 */
	public $vt_wr_text = '';
	/**
	 * Company the product is bought from (current value; each order line keeps its own copy).
	 *
	 * @var string
	 */
	public $vt_bought_from = '';
	/**
	 * PCC Social Poster: can this product be posted to Story now ('Y' = published).
	 *
	 * @var string
	 */
	public $vt_story_can = 'N';
	/**
	 * PCC Social Poster: last Story result, array( when, ok, msg ) or null.
	 *
	 * @var array|null
	 */
	public $vt_story_last = null;

	/**
	 * The product brand taxonomy in use on this site, or '' if none.
	 *
	 * @return string
	 */
	public static function brand_taxonomy() {
		foreach ( array( 'product_brand', 'pwb-brand', 'yith_product_brand', 'berocket_brand' ) as $taxonomy ) {
			if ( taxonomy_exists( $taxonomy ) ) {
				return $taxonomy;
			}
		}
		return '';
	}

	/**
	 * Fill author name, short name and color (short name and color from the "Author Color Coder" plugin, pcc_ac_* functions, if installed).
	 *
	 * @param POS_Product $pos_product The POS product.
	 * @param int         $product_id  Product ID (parent product for variations).
	 */
	public static function set_author_short( $pos_product, $product_id ) {
		try {
			$author_id                = (int) get_post_field( 'post_author', $product_id );
			$pos_product->author_name  = $author_id ? (string) get_the_author_meta( 'display_name', $author_id ) : '';
			$pos_product->vt_author_id = $author_id ? $author_id : '';
			if ( function_exists( 'pcc_ac_product_short' ) ) {
				$pos_product->author_short = (string) pcc_ac_product_short( $product_id );
			}
			if ( $author_id && function_exists( 'pcc_ac_author_color' ) ) {
				$pos_product->author_color = (string) pcc_ac_author_color( $author_id );
			}
		} catch ( \Throwable $e ) {
			$pos_product->author_short = '';
			$pos_product->author_color = '';
		}
	}
	/**
	 * Its property taxable.
	 *
	 * @var bool
	 */

	public $is_favorite = 'N';
	/**
	 * Its property taxable.
	 *
	 * @var bool
	 */

	public $taxable = false;
	/**
	 * Its property tax_status
	 *
	 * @var bool
	 */
	public $tax_status;
	/**
	 * Its property tax_class
	 *
	 * @var string
	 */
	public $tax_class;
	/**
	 * Its property tax_class
	 *
	 * @var integer
	 */
	public $tax_rate;
	/**
	 * Its property tax_class
	 *
	 * @var array
	 */
	public $tax_rates;
	/**
	 * It's to check hidden property.
	 *
	 * @var string
	 */
	public $is_hidden;
	/**
	 * Its property type.
	 *
	 * @var string
	 */
	public $type;
	/**
	 * Its property weight.
	 *
	 * @var float
	 */
	public $weight;
	/**
	 * Its property height.
	 *
	 * @var float
	 */
	public $height;
	/**
	 * Its property width.
	 *
	 * @var float
	 */
	public $width;
	/**
	 * Its property length.
	 *
	 * @var float
	 */
	public $length;
	/**
	 * Its addons.
	 *
	 * @var array
	 */
	public $addons = array();
	/**
	 * Its property _is_inclusive
	 *
	 * @var null
	 */
	protected static $_is_inclusive = null;

	/**
	 * The set search props is generated by appsbd
	 *
	 * @param any $filter Its string.
	 * @param any $src_props Its string.
	 */
	public static function set_search_props( &$filter, $src_props ) {
		 global $wpdb;
		if ( ! empty( $src_props ) ) {
			$filter['api_src'] = array();
			foreach ( $src_props as $src_prop ) {
				if ( '*' == $src_prop['prop'] ) {
					$filter['meta_query'] ['relation'] = 'OR';
					$filter['meta_query'][]            = array(
						'key'     => '_sku',
						'value'   => esc_sql( $src_prop['val'] ),
						'compare' => 'like',
					);
					$filter['meta_query'][]            = array(
						'key'     => '_sku',
						'value'   => esc_sql( $src_prop['val'] ),
						'compare' => 'not like',
					);
				}
				if ( '_vt_is_favorite' == $src_prop['prop'] ) {
					if ( 'Y' != $src_prop['val'] ) {
						$filter['meta_query'] ['relation'] = 'OR';
						$filter['meta_query'][]            = array(
							'key'     => '_vt_is_favorite',
							'value'   => esc_sql( $src_prop['val'] ),
							'compare' => '=',
						);
						$filter['meta_query'][]            = array(
							'key'     => '_vt_is_favorite',
							'value'   => esc_sql( $src_prop['val'] ),
							'compare' => 'NOT EXISTS',
						);
					} else {
						$filter['meta_query'][] = array(
							'key'     => '_vt_is_favorite',
							'value'   => esc_sql( $src_prop['val'] ),
							'compare' => '=',
						);
					}
				}
				if ( '_vt_purchase_price_change' == $src_prop['prop'] ) {
					if ( 'Y' == $src_prop['val'] ) {
						$filter['meta_query'][] = array(
							'key'     => '_vt_purchase_price_change',
							'value'   => esc_sql( $src_prop['val'] ),
							'compare' => '=',
						);
					}
				}
				if ( ! empty( $src_prop['prop'] ) && 'vt_author' == $src_prop['prop'] && ! empty( $src_prop['val'] ) ) {
					$filter['author'] = (int) $src_prop['val'];
				}
				if ( ! empty( $src_prop['prop'] ) && isset( $src_prop['val'] ) ) {
					if ( 'category_id' == $src_prop['prop'] && isset( $src_prop['val'] ) && 'all_cat' != $src_prop['val'] ) {
						$filter['tax_query'] = array(
							array(
								'taxonomy' => 'product_cat',
								'field'    => 'term_id',
								'terms'    => array( (int) $src_prop['val'] ),
								'operator' => 'IN',
							),
						);
					} elseif ( 'category' == $src_prop['prop'] && isset( $src_prop['val'] ) && 'all_cat' != $src_prop['val'] ) {
						$filter['tax_query'] = array(
							array(
								'taxonomy' => 'product_cat',
								'field'    => 'slug',
								'terms'    => array( $src_prop['val'] ),
								'operator' => 'IN',
							),
						);
					} elseif ( 'manage_stock' == $src_prop['prop'] && isset( $src_prop['val'] ) ) {
						$filter['meta_query'][] = array(
							'key'     => '_manage_stock',
							'value'   => ! empty( $src_prop['val'] ) ? 'yes' : 'no',
							'compare' => '=',
						);
					} elseif ( 'name' == $src_prop['prop'] || '*' == $src_prop['prop'] ) {
						$filter['meta_query'] ['relation'] = 'OR';
						$filter['meta_query'][]            = array(
							'key'     => '_sku',
							'compare' => 'EXISTS',
						);
						$src_prop['val']                   = trim( $src_prop['val'] );
						$filter['api_src'][]               = ' AND ( 
						(' . $wpdb->postmeta . ".meta_key = '_sku' AND " . $wpdb->postmeta . ".meta_value like '%" . esc_sql( $wpdb->esc_like( $src_prop['val'] ) ) . "%' ) 
						OR (" . $wpdb->posts . ".post_title LIKE '%" . esc_sql( $wpdb->esc_like( $src_prop['val'] ) ) . "%') OR (" . $wpdb->posts . ".ID = '" . esc_sql( $src_prop['val'] ) . "'))";

					} elseif ( 'price' == $src_prop['prop'] ) {
						$filter['meta_key'] = '_price';
						if ( 'bt' == $src_prop['opr'] && isset( $src_prop['val'] ) ) { 
							if ( isset( $src_prop['val'] ) && isset( $src_prop['val']['start'] ) && '' != $src_prop['val']['start'] ) {
								$filter['meta_query'][] = array(
									'key'     => '_price',
									'value'   => floatval( $src_prop['val']['start'] ),
									'compare' => '>=',
									'type'    => 'NUMERIC',
								);
							}
							if ( isset( $src_prop['val'] ) && ! empty( $src_prop['val']['end'] ) ) {
								$filter['meta_query'][] = array(
									'key'     => '_price',
									'value'   => floatval( $src_prop['val']['end'] ),
									'compare' => '<=',
									'type'    => 'NUMERIC',
								);
							}
						} elseif ( in_array( $src_prop['opr'], array( 'gt', 'lt', 'ge', 'le', 'eq' ) ) && isset( $src_prop['val'] ) ) {
							$opr                    = array(
								'eq' => '=',
								'gt' => '>',
								'lt' => '<',
								'ge' => '>=',
								'le' => '<=',
							);
							$filter['meta_query'][] = array(
								'key'     => '_price',
								'value'   => floatval( $src_prop['val'] ),
								'compare' => ! empty( $opr[ $src_prop['opr'] ] ) ? $opr[ $src_prop['opr'] ] : '>=',
								'type'    => 'NUMERIC',
							);
						}
					}
				}
			}
		}
	}

	/**
	 * The set sort props is generated by appsbd
	 *
	 * @param any $props Sorting property.
	 * @param any $sort_param Sorting params.
	 */
	public static function set_sort_props( $props, &$sort_param ) {
		foreach ( $props as $prop ) {
			if ( ! empty( $prop['prop'] ) ) {
				if ( 'is_favorite' == $prop['prop'] ) {
					$prop['prop'] = '_vt_is_favorite';
				}
				$prop['prop'] = strtolower( trim( $prop['prop'] ) );
				$prop['ord']  = strtolower( trim( $prop['ord'] ) );
				if ( in_array( $prop['ord'], array( 'asc', 'desc' ) ) ) {
					$sort_param['orderby'] = $prop['prop'];
					$sort_param['order']   = $prop['ord'];
				}
			}
		}
	}

	/**
	 * Its a function get_product_from_woo_products
	 *
	 * @param int   $page Its int.
	 * @param int   $limit Its int.
	 * @param array $src_props Its array.
	 * @param array $sort_props Its array.
	 *
	 * @return stdClass
	 */
	public static function get_product_from_woo_products( $page = 1, $limit = 10, $src_props = array(), $sort_props = array() ) {
		$post_type     = array( 'product' );
		$post_status   = POS_Settings::get_module_instance()->get_product_status();
		$product_query = \VitePos\Libs\POS_Product_Query::get_products( $page, $limit, $src_props, $sort_props, $post_type, $post_status );

		$product_obj           = new \stdClass();
		$product_obj->products = array();
		$product_obj->records  = $product_query->found_posts;
		foreach ( $product_query->posts as $product_id ) {
			$product = wc_get_product( $product_id );
			if ( ! empty( $product ) ) {
				if ( $product instanceof \WC_Product_Variation ) {
					$product = wc_get_product( $product->get_parent_id() );
				}
				if ( in_array( $product->get_type(), [ 'simple', 'variable', 'variation' ], true ) ) {
					$pos_product = self::get_product_data( $product );
				} else {
					$product_obj->records--;
				}
				if ( ! empty( $pos_product ) ) {
					$product_obj->products[] = $pos_product;
				}
			}
		}
		return $product_obj;
	}

	/**
	 * The get product from woo products with variations is generated by appsbd
	 *
	 * @param int   $page Its Page id.
	 * @param int   $limit Its limit.
	 * @param array $src_props Its other search property.
	 * @param array $orders Its orders property.
	 *
	 * @return \stdClass
	 */
	public static function get_product_from_woo_products_with_variations( $page = 1, $limit = 10, $src_props = array(), $orders = array() ) {
		
		$post_type             = array( 'product', 'product_variation' );
		$post_status           = POS_Settings::get_module_instance()->get_product_status();
		$product_query         = \VitePos\Libs\POS_Product_Query::get_products( $page, $limit, $src_props, $orders, $post_type, $post_status );
		$product_obj           = new \stdClass();
		$product_obj->products = array();
		$product_obj->records  = $product_query->found_posts;
		foreach ( $product_query->posts as $product_id ) {
			$product = wc_get_product( $product_id );
			if ( ! empty( $product ) ) {
				if ( $product->get_type() !== 'grouped' ) {
					$pos_product             = self::get_product_variation_data( $product, false, true );
					$product_obj->products[] = $pos_product;
				} else {
					$product_obj->records--;
				}
			}
		}
		return $product_obj;
	}

	/**
	 * The get product from woo products with variations is generated by appsbd
	 *
	 * @param int   $page Its Page id.
	 * @param int   $limit Its limit.
	 * @param array $src_props Its other search property.
	 * @param array $orders Its orders property.
	 *
	 * @return \stdClass
	 */
	public static function get_product_from_woo_products_without_variables( $page = 1, $limit = 10, $src_props = array(), $orders = array() ) {
		
		$post_type             = array( 'product', 'product_variation' );
		$post_status           = POS_Settings::get_module_instance()->get_product_status();
		$product_query         = \VitePos\Libs\POS_Product_Query::get_products( $page, $limit, $src_props, $orders, $post_type, $post_status, true );
		$product_obj           = new \stdClass();
		$product_obj->products = array();
		$product_obj->records  = $product_query->found_posts;
		foreach ( $product_query->posts as $product_id ) {
			$product = wc_get_product( $product_id );
			if ( ! empty( $product ) ) {
				if ( $product->get_type() !== 'grouped' ) {
					$pos_product             = self::get_product_variation_data( $product, false, true );
					$product_obj->products[] = $pos_product;
				} else {
					$product_obj->records--;
				}
			}
		}
		return $product_obj;
	}

	/**
	 * The get categories name is generated by appsbd
	 *
	 * @param \WP_Term[]|int[]|string[]|string|\WP_Error $category Its category.
	 * @param string                                     $seperator Its separator.
	 */
	public static function get_categories_name( $category, $seperator = ' » ' ) {
		if ( $category instanceof \WP_Term ) {
			if ( empty( $category->parent ) ) {
				return $category->name;
			} else {
				$parent_category = get_term( $category->parent, 'product_cat' );
				return self::get_categories_name( $parent_category, $seperator ) . $seperator . $category->name;
			}
		} elseif ( is_string( $category ) ) {
			return $category;
		} else {
			return '';
		}
	}

	/**
	 * The get categories is generated by appsbd
	 *
	 * @param false $is_parent Is parent category.
	 * @param bool  $hide_empty its hide emplt param.
	 *
	 * @return array
	 */
	public static function get_categories( $is_parent = false, $hide_empty = true ) {
		$orderby  = 'name';
		$order    = 'asc';
		$cat_args = array(
			'taxonomy' => 'product_cat',
			'orderby'    => $orderby,
			'order'      => $order,
			'hide_empty' => $hide_empty,
		);
		if ( ! $is_parent ) {
			$cat_args['parent'] = 0;
		}
		$product_categories = get_terms( $cat_args );
		$final_response     = array();
		if ( ! empty( $product_categories ) ) {
			foreach ( $product_categories as $key => $category ) {
				$el_category     = new Product_Category();
				$el_category->id = $category->term_id;
				if ( $is_parent ) {
					$el_category->name = self::get_categories_name( $category );
				} else {
					$el_category->name = $category->name;
				}
				$el_category->slug             = $category->slug;
				$el_category->image            = wp_get_attachment_url( $category->term_id );
				$el_category->parent_id        = $category->parent;
				$el_category->product_count    = $category->count;
				$el_category->taxonomy         = $category->taxonomy;
				$el_category->term_taxonomy_id = $category->term_taxonomy_id;
				if ( ! $is_parent ) {
					$el_category->child = array();
					$el_category->child = self::get_sub_categories( $category->term_id );
				}

				$final_response[] = $el_category;
				unset( $product_categories[ $key ] );
			}
		}
		return $final_response;
	}
	/**
	 * The get categories is generated by appsbd
	 *
	 * @return array
	 */
	public static function get_additional_taxes() {
		$final_response = \WC_Tax::get_tax_rate_classes(); 
		if ( ! in_array( '', $final_response ) ) {
			$standard       = new \stdClass();
			$standard->name = 'Standard rate';
			$standard->slug = '';
			array_unshift( $final_response, $standard );
		}
		return $final_response;
	}

	/**
	 * The get sub categories is generated by appsbd
	 *
	 * @param null $parent Its parent.
	 *
	 * @return array
	 */
	public static function get_sub_categories( $parent = null ) {
		$category  = array();
		$child_arg = array(
			'hide_empty' => false,
			'parent'     => $parent,
			'taxonomy' => 'product_cat',
		);
		$child_cat = get_terms( $child_arg );
		foreach ( $child_cat as $key => $item ) {
			if ( $item->parent == $parent ) {
				if ( ! isset( $item->child ) ) {
					$item->child = array();
				}
				$item->is_selected = '';
				$item->child       = self::get_sub_categories( $item->term_id );
				$item->id          = $item->term_id;
				unset( $item->term_id );
				$category[] = $item;
			}
		}
		return $category;
	}

	/**
	 * The set barcode of product is generated by appsbd
	 *
	 * @param \WC_Product $product Its wc product.
	 * @param null        $parent_product Its parent product if exists.
	 *
	 * @return int|string
	 */
	public static function get_barcode_of_product( $product, &$parent_product = null ) {
		if ( ! ( $product instanceof \WC_Product ) ) {
			return '';
		}
		$barcode_type = POS_Settings::get_module_option( 'barcode_field' );
		if ( 'CUS' == $barcode_type ) {
			return $product->get_meta( '_vt_barcode' );
		} elseif ( 'SKU' == $barcode_type ) {
			return $product->get_sku();
		}elseif ( 'GUI' == $barcode_type ) {
			if ( method_exists( $product, 'get_global_unique_id' ) ) {
				return $product->get_global_unique_id();
			} else {
				return $product->get_sku() ? $product->get_sku() : $product->get_id();
			}
		} else {
			return $product->get_id();
		}
	}

	/**
	 * The is inclusive is generated by appsbd
	 *
	 * @return null
	 */
	public static function is_inclusive() {
		if ( is_null( static::$_is_inclusive ) ) {
			/**
			 *
			 *
			 * Its for check is the tax option is inclusive or exclusive.
			 *
			 * @since 3.0.4
			 */
			static::$_is_inclusive = apply_filters( 'woocommerce_prices_include_tax', get_option( 'woocommerce_prices_include_tax' ) === 'yes' );
		}
		return static::$_is_inclusive;
	}

	/**
	 * The get product inclusive price is generated by appsbd
	 *
	 * @param mixed $price Its the actual price.
	 * @param mixed $product Its the product object.
	 *
	 * @return float|string
	 */
	public static function get_product_inclusive_price( $price, &$product ) {
		if ( static::is_inclusive() ) {
			$price = wc_get_price_including_tax(
				$product,
				array(
					'qty'   => 1,
					'price' => $price,
				)
			);
		}
		return ! empty( $price ) ? $price : 0;
	}
	/**
	 * Format a sale price for display.
	 *
	 * @since  3.0.0
	 * @param  string $regular_price Regular price.
	 * @param  string $sale_price    Sale price.
	 * @return string
	 */
	public static function format_sale_price( $regular_price, $sale_price ) {
		
		$formatted_regular_price = is_numeric( $regular_price ) ? wc_price( $regular_price ) : $regular_price;
		$formatted_sale_price    = is_numeric( $sale_price ) ? wc_price( $sale_price ) : $sale_price;

		
		$price = '<del aria-hidden="true">' . $formatted_regular_price . '</del> ';

		
		$price .= '<span class="screen-reader-text">';
		// translators: %s is a product's regular price.

		$price .= '</span>';

		
		$price .= '<ins aria-hidden="true">' . $formatted_sale_price . '</ins>';

		
		$price .= '<span class="screen-reader-text">';
		// translators: %s is a product's current (sale) price.
		$price .= '</span>';

		/**
		 * Its for check is there any change before process
		 *
		 * @since 4.0.0
		 */
		return apply_filters( 'woocommerce_format_sale_price', $price, $regular_price, $sale_price );
	}

	/**
	 * The get price html is generated by appsbd
	 *
	 * @param \WC_Product_Variable $product It is product param.
	 *
	 * @return string
	 */
	public static function get_price_html( $product ) {
		if ( $product->get_type() == 'variable' ) {

			$prices = $product->get_variation_prices( true );

			if ( empty( $prices['price'] ) ) {
				$price = wc_price( 0 );
			} else {
				$min_price     = current( $prices['price'] );
				$max_price     = end( $prices['price'] );
				$min_reg_price = current( $prices['regular_price'] );
				$max_reg_price = end( $prices['regular_price'] );

				if ( $min_price !== $max_price ) {
					$price = wc_price( $min_price ) . ' &nbsp; &ndash; &nbsp; ' . wc_price( $max_price );
				} elseif ( $product->is_on_sale() && $min_reg_price === $max_reg_price ) {
					$price = self::format_sale_price( wc_price( $max_reg_price ), wc_price( $min_price ) );
				} else {
					$price = wc_price( $min_price );
				}
			}

			return $price;
		} else {
			if ( '' === $product->get_price() ) {
				$price = wc_price( 0 );
			} elseif ( $product->is_on_sale() ) {
				$price = self::format_sale_price(
					wc_get_price_to_display(
						$product,
						array( 'price' => $product->get_regular_price() )
					),
					wc_get_price_to_display( $product )
				) . $product->get_price_suffix();
			} else {
				$price = wc_price( wc_get_price_to_display( $product ) ) . $product->get_price_suffix();
			}

			return $price;
		}
	}
	public static function set_purchase_cost($product_id,$val=0.0) {
		if (empty($product_id))
		{
			return false;
		}
		return update_post_meta($product_id,'_cogs_total_value', $val);
	}
	/**
	 * PCC Social Poster: the product's last Story result for the POS screens.
	 *
	 * @param int $product_id Product id.
	 *
	 * @return array|null
	 */
	public static function vt_story_last( $product_id ) {
		$last = get_post_meta( $product_id, '_pcc_sp_story_last', true );
		if ( ! is_array( $last ) || empty( $last['t'] ) ) {
			return null;
		}
		return array(
			'when' => wp_date( 'j M H:i', (int) $last['t'] ),
			'ok'   => ! empty( $last['ok'] ),
			'msg'  => function_exists( 'mb_substr' ) ? mb_substr( (string) $last['msg'], 0, 140 ) : substr( (string) $last['msg'], 0, 140 ),
		);
	}

	/**
	 * The get product data is generated by appsbd
	 *
	 * @param \WC_Product|\WC_Product_Variation|\WC_Product_Simple   $product Its string.
	 * @param false $add_ctg_id Its bool.
	 * @param false $is_no_variable Its bool.
	 *
	 * @return POS_Product
	 */
	public static function get_product_data( $product, $add_ctg_id = false, $is_no_variable = false ) {
		if ( ! ( $product instanceof \WC_Product ) ) {
			return;
		}

		$pos_product       = new self();
		$pos_product->id   = $product->get_id();
		$pos_product->type = $product->get_type();
		if ( 'variation' == $pos_product->type ) {
			$pos_product->name = $product->get_name();
		} else {
			$pos_product->name = $product->get_title();
		}
		$pos_product->image         = self::get_wc_product_image( $product, 'woocommerce_thumbnail' );
		$pos_product->image_gallery = array();
		$pos_product->outlet_id     = 0;

		/**
		 * Its for product feature update
		 *
		 * @since 1.0
		 */
		$outlet_info = apply_filters( 'vitepos/filter/current-outlet', null );
		if ( ! empty( $outlet_info->id ) ) {
			$pos_product->outlet_id = absint( $outlet_info->id );
		}
		$attachment_ids = $product->get_gallery_image_ids();
		foreach ( $attachment_ids as $attachment_id ) {
			$image                        = new \stdClass();
			$image->id                    = $attachment_id;
			$image->url                   = wp_get_attachment_url( $attachment_id );
			$pos_product->image_gallery[] = $image;
		}

		$pos_product->price_html    = self::get_price_html( $product );
		
		$pos_product->status        = $product->get_status();
		$pos_product->is_virtual        = $product->get_virtual();

		$pos_product->price         = static::get_product_inclusive_price( $product->get_price(), $product );
		$pos_product->regular_price = static::get_product_inclusive_price( $product->get_regular_price(), $product );
		$pos_product->description   = $product->get_description();
		if ( POS_Settings::is_default_stock() ) {
			$pos_product->stock_quantity = $product->get_stock_quantity() ? $product->get_stock_quantity() : 0;
		} else {
			/**
			 * This is a outlet stock hook
			 *
			 * @since 1.0.0
			 */
			$pos_product->stock_quantity = apply_filters( 'vitepos/filter/outlet-stock', 0, $product, $outlet_info->id );
		}
		$sale_price = $product->get_sale_price() ? $product->get_sale_price() : 0;
		$pos_product->sale_price = static::get_product_inclusive_price( $sale_price, $product );
		$pos_product->cross_sale = array_map( 'absint', $product->get_cross_sell_ids() );
		$pos_product->up_sale    = array_map( 'absint', $product->get_upsell_ids() );
		self::get_product_category_ids_with_parents( $pos_product->id, $pos_product->category_ids, $pos_product->categories, $add_ctg_id );

		$pos_product->low_stock_amount = $product->get_low_stock_amount();
		$pos_product->manage_stock     = $product->get_manage_stock();
		$pos_product->stock_status     = $product->get_stock_status();
		$pos_product->sku              = $product->get_sku();
		$pos_product->taxable          = $product->is_taxable() ? 'Y' : 'N';
		$pos_product->tax_status       = $product->get_tax_status();
		$pos_product->tax_class        = $product->get_tax_class();
		$pos_product->height           = $product->get_height();
		$pos_product->width            = $product->get_width();
		$pos_product->length           = $product->get_length();
		$pos_product->weight           = $product->get_weight();
		$pos_product->is_new           = false;
		$duration                      = (int) POS_Settings::get_module_option( 'new_badge_duration', 0 );
		$create_date                   = $product->get_date_created();
		if ( ! empty( $create_date ) ) {
			$todate = strtotime( "+ {$duration} DAYS", $create_date->getTimestamp() );
			if ( $todate >= time() ) {
				$pos_product->is_new = true;
			}
		}
		if ( static::is_inclusive() ) {
			$pos_product->tax_rate = 0;
		} else {
			$pos_product->tax_rate = NumberUtil::round(
				( floatval( wc_get_price_including_tax( $product ) ) - floatval( $pos_product->price ) ),
				wc_get_price_decimals()
			);
			$pos_product->tax_rates = [];
			$tax_rates = \WC_Tax::get_rates($pos_product->tax_class);
			foreach ($tax_rates as $rate) {
				$pos_product->tax_rates[] = [
					'label' => $rate['label'],
					'rate' => $rate['rate']
				];
			}
			$taxes = \WC_Tax::calc_tax( $pos_product->price, $tax_rates, false ); 
			$tax_amount = array_sum( $taxes );
			$pos_product->tax_rate = $tax_amount;
		}
		if ( ! $is_no_variable ) {
			if ( $product->is_type( 'variable' ) && $product->has_child() ) {
				$pos_product->variations = self::get_variation_data( $product );

			} else {

				$pos_product->variations = array();
			}
		}

		

		$pos_product->attributes = self::get_attributes( $product );
		$pos_product->barcode    = (string) self::get_barcode_of_product( $product, $parent_product );
		if ( method_exists( $product, 'get_global_unique_id' ) ) {
			$pos_product->global_unique_id = $product->get_global_unique_id();
		} else {
			$pos_product->global_unique_id = $product->get_sku() ? $product->get_sku() : $product->get_id();
		}
		

		
		if ( $parent_product instanceof \WC_Product ) {
			$pos_product->parent_product = self::get_product_data( $parent_product );
		}

		
		if ( $product->is_type( 'grouped' ) && $product->has_child() ) {
			$pos_product->group_product = self::get_grouped_products_data( $product );
		}
		$pos_product->rating_count   = $product->get_rating_count();
		$pos_product->average_rating = wc_format_decimal( $product->get_average_rating(), 2 );
		$pos_product->slug           = $product->get_slug();
		$pos_product->sku            = $product->get_sku();
		$pos_product->purchasable    = 'Y';
		$pos_product->purchase_cost  = get_post_meta($product->get_id(),'_cogs_total_value',true);
		if(empty($pos_product->purchase_cost)){
			$pos_product->purchase_cost=0;
		}
		self::set_author_short( $pos_product, $product->get_parent_id() ? $product->get_parent_id() : $product->get_id() );
		$visibility_product       = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
		$pos_product->vt_hide_web = $visibility_product && 'hidden' === $visibility_product->get_catalog_visibility() ? 'Y' : 'N';
		$own_warranty             = $visibility_product ? $visibility_product->get_meta( '_warranty' ) : '';
		if ( $visibility_product ) {
			try {
				$wr_id    = $visibility_product->get_id();
				$wr_value = function_exists( 'warranty_get_product_warranty' ) ? warranty_get_product_warranty( $wr_id ) : $own_warranty;
				$pos_product->vt_wr_text = POS_Order_Item::warranty_to_text( $wr_value );
				if ( '' === $pos_product->vt_wr_text && ! empty( $own_warranty ) ) {
					$pos_product->vt_wr_text = POS_Order_Item::warranty_to_text( $own_warranty );
				}
			} catch ( \Throwable $e ) {
				$pos_product->vt_wr_text = '';
			}
		}
		$pos_product->vt_bought_from = $visibility_product ? (string) $visibility_product->get_meta( '_vt_bought_from' ) : '';
		if ( class_exists( 'PCC_SP_Story' ) && $visibility_product ) {
			$story_id                  = $visibility_product->get_id();
			$pos_product->vt_story_can  = 'publish' === get_post_status( $story_id ) ? 'Y' : 'N';
			$pos_product->vt_story_last = self::vt_story_last( $story_id );
		}
		if ( ! empty( $own_warranty ) && is_array( $own_warranty ) ) {
			$pos_product->vt_warranty_default = 'N';
			$pos_product->vt_warranty_no      = isset( $own_warranty['type'] ) && 'no_warranty' === $own_warranty['type'] ? 'Y' : 'N';
			if ( ! empty( $own_warranty['value'] ) ) {
				$pos_product->vt_warranty_value = (int) $own_warranty['value'];
			}
			if ( ! empty( $own_warranty['duration'] ) ) {
				$pos_product->vt_warranty_duration = (string) $own_warranty['duration'];
			}
		}
		$brand_taxonomy = self::brand_taxonomy();
		if ( '' !== $brand_taxonomy ) {
			$brand_ids             = wp_get_object_terms( $product->get_parent_id() ? $product->get_parent_id() : $product->get_id(), $brand_taxonomy, array( 'fields' => 'ids' ) );
			$pos_product->brand_id = ! is_wp_error( $brand_ids ) && ! empty( $brand_ids ) ? (int) $brand_ids[0] : '';
		}
			

		if ( $product->meta_exists( '_vt_is_favorite' ) ) {
			$pos_product->is_favorite = $product->get_meta( '_vt_is_favorite' );
		} else {
			$pos_product->is_favorite = 'N';
		}
		if ( $product->meta_exists( '_vt_is_hidden' ) ) {
			$pos_product->is_hidden = $product->get_meta( '_vt_is_hidden' );
		} else {
			$pos_product->is_hidden = 'N';
		}
		/**
		* Its for check is there any change before process
		*
		* @since 2.0
		*/
		$pos_product->addons = apply_filters( 'vitepos/filter/product-details', array(), $pos_product, $product );
		/**
		 * Its for getting 3rd parties addons
		 *
		 * @since 3.0.0
		 */
		$get_addons = apply_filters( 'vitepos/3rd-party/filter/get-addons', array(), $product );
		if ( ! empty( $get_addons ) ) {
			$pos_product->addons = array_merge( $pos_product->addons, $get_addons );
		}
		return $pos_product;
	}

	/**
	 * The get product category ids with parents is generated by appsbd
	 *
	 * @param int|mixed $product_id It is product_id param.
	 * @param array     $categories_ids It is categories_ids param.
	 * @param array     $categories It is categories param.
	 * @param boolean   $add_ctg_id It is add_ctg_id param.
	 */
	public static function get_product_category_ids_with_parents( $product_id, &$categories_ids = array(), &$categories = array(), $add_ctg_id = false ) {
		$category_list = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'all' ) );

		$category_ids = array();

		if ( ! empty( $category_list ) && ! is_wp_error( $category_list ) ) {
			foreach ( $category_list as $category ) {
				$current_category = $category;

				
				$category_ids[] = $current_category->term_id;

				$layer = 0;
				while ( $current_category && $layer < 3 ) {
					$category_ids[] = $current_category->term_id;
					if ( $add_ctg_id ) {
						$categories[] = $current_category->term_id;
					} else {
						$categories[] = $current_category->name;
					}
					if ( $current_category->parent == 0 ) {
						break; 
					}

					$current_category = get_term( $current_category->parent, 'product_cat' );
					$layer++;
				}
			}
		}
		$categories_ids = array_values( array_unique( $category_ids ) );
	}

	/**
	 * The get product variation data is generated by appsbd
	 *
	 * @param mixed $product Its wc product.
	 *
	 * @return \stdClass|void
	 */
	public static function get_product_variation_data( $product ) {
		if ( ! ( $product instanceof \WC_Product ) ) {
			return;
		}
		$pos_product            = new \stdClass();
		$pos_product->id        = $product->get_id();
		$pos_product->outlet_id = 0;
		/**
		 * Its for product feature update
		 *
		 * @since 1.0
		 */
		$outlet_info = apply_filters( 'vitepos/filter/current-outlet', null );
		if ( ! empty( $outlet_info->id ) ) {
			$pos_product->outlet_id = absint( $outlet_info->id );
		}
		$pos_product->barcode       = self::get_barcode_of_product( $product, $parent_product );
		$pos_product->type          = $product->get_type();
		$pos_product->name          = strip_tags( $product->get_name(), '<strong><em>' ); 
		$pos_product->image         = self::get_wc_product_image( $product, 'woocommerce_thumbnail' );
		$pos_product->price         = empty( $product->get_price() ) ? 0 : $product->get_price();
		$pos_product->regular_price = empty( $product->get_regular_price() ) ? 0 : $product->get_regular_price();
		$pos_product->sale_price    = $product->get_sale_price() ? $product->get_sale_price() : 0;
		$pos_product->manage_stock  = $product->get_manage_stock();
		$pos_product->stock_status  = $product->get_stock_status();

		if ( POS_Settings::is_default_stock() ) {
			$pos_product->stock_quantity = $product->get_stock_quantity() ? $product->get_stock_quantity() : 0;
		} else {
			/**
			 * This is a outlet stock hook
			 *
			 * @since 1.0.0
			 */
			$pos_product->stock_quantity = apply_filters( 'vitepos/filter/outlet-stock', 0, $pos_product->id, $pos_product->outlet_id );
		}

		$pos_product->low_stock_amount = $product->get_low_stock_amount();
		$pos_product->parent_product   = null;

		

		if ( $parent_product instanceof \WC_Product ) {
			$pos_product->parent_product          = new \stdClass();
			$pos_product->parent_product->id      = $parent_product->get_id();
			$pos_product->parent_product->barcode = self::get_barcode_of_product( $parent_product );
			$pos_product->parent_product->type    = $parent_product->get_type();
			$pos_product->parent_product->name    = $parent_product->get_name();
		}

		$pos_product->slug               = $product->get_slug();
		$pos_product->sku                = $product->get_sku();
		$pos_product->purchasable        = 'Y';
		$pos_product->purchase_cost      = get_post_meta($product->get_id(),'_cogs_total_value',true);
		if (empty($pos_product->purchase_cost))
		{
			$pos_product->purchase_cost=0;
		}
		$pos_product->prev_purchase_cost = $product->meta_exists( '_vt_prev_purchase_price' ) ? $product->get_meta( '_vt_prev_purchase_price' ) : '0.00';

		return $pos_product;
	}
	/**
	 * The getAttributes is generated by appsbd
	 *
	 * @param any $product Its string.
	 *
	 * @return array
	 */
	public static function get_attributes2( &$product ) {
		$return_attributes = array();
		if ( $product->is_type( 'variable' ) ) {
			
			foreach ( $product->get_available_variations() as $key => $variation ) {

				foreach ( $variation['attributes'] as $attribute => $term_slug ) {
					
					$taxonmomy = str_replace( 'attribute_', '', $attribute );

					
					$attr_label_name = wc_attribute_label( $taxonmomy );

					
					$term_name = get_term_by( 'slug', $term_slug, $taxonmomy );
					if ( ! empty( $term_name->name ) ) {
						$attr_label_name = $term_name->name;
					} else {
						$attr_label_name = $term_slug;
					}
					
					if ( ! isset( $pos_product->attributes[ $taxonmomy ] ) ) {
						$return_attributes[ $taxonmomy ] = array();
					}
					$return_attributes[ $taxonmomy ][ $term_slug ] = $attr_label_name;

				}
			}
		}
		return $return_attributes;
	}
	/**
	 * Get grouped products data
	 *
	 * @param WC_Product $product Its string.
	 *
	 * @return array
	 * @since  2.5.0
	 */
	private static function get_grouped_products_data( $product ) {
		 $products = array();

		foreach ( $product->get_children() as $child_id ) {
			$_product = wc_get_product( $child_id );

			if ( ! $_product || ! $_product->exists() ) {
				continue;
			}

			$products[] = self::get_product_data( $_product );

		}

		return $products;
	}

	/**
	 * The get wc product image is generated by appsbd
	 *
	 * @param any    $product Its string.
	 * @param string $size Its string.
	 *
	 * @return false|string
	 */
	public static function get_wc_product_image( $product, $size = 'woocommerce_thumbnail' ) {
		 $image = '';
		if ( $product->get_image_id() ) {
			$image = wp_get_attachment_image_url( $product->get_image_id(), $size );
		} elseif ( $product->get_parent_id() ) {
			$parent_product = wc_get_product( $product->get_parent_id() );
			if ( $parent_product ) {
				$image = wp_get_attachment_image_url( $parent_product->get_image_id(), $size );
			}
		} else {
			$image = wc_placeholder_img_src( $size );

		}
		return $image;
	}

	/**
	 * The get wc product ids is generated by appsbd
	 *
	 * @param array $filter Its array.
	 *
	 * @return mixed
	 */
	private static function get_wc_product_ids( $filter = array() ) {
		global $wpdb;
		$query = self::query_products( $filter );
		return $query->posts;
	}

	/**
	 * Helper method to get product post objects
	 *
	 * @param array $args request arguments for filtering query.
	 * @return array
	 * @since 2.1
	 */
	private static function query_args( $args ) {
		
		$query_args = array(
			'fields'      => 'ids',
			'post_type'   => 'product',
			
			'post_status' => POS_Settings::get_module_instance()->get_product_status(),
			'meta_query'  => array(),
		);

		
		if ( ! empty( $args['sku'] ) ) {
			if ( ! is_array( $query_args['meta_query'] ) ) {
				$query_args['meta_query'] = array();
			}

			$query_args['meta_query'][] = array(
				'key'     => '_sku',
				'value'   => $args['sku'],
				'compare' => '=',
			);

			$query_args['post_type'] = array( 'product', 'product_variation' );
		}

		$query_args = self::merge_query_args( $query_args, $args );
		return $query_args;
	}

	/**
	 * Add common request arguments to argument list before \WP_Query is run
	 *
	 * @param array $base_args required arguments for the query (e.g. `post_type`, etc).
	 * @param array $request_args arguments provided in the request.
	 * @return array
	 * @since 2.1
	 */
	public static function merge_query_args( $base_args, $request_args ) {
		$args = array();

		
		if ( ! empty( $request_args['created_at_min'] ) || ! empty( $request_args['created_at_max'] ) || ! empty( $request_args['updated_at_min'] ) || ! empty( $request_args['updated_at_max'] ) ) {

			$args['date_query'] = array();

			
			if ( ! empty( $request_args['created_at_min'] ) ) {
				$args['date_query'][] = array(
					'column'    => 'post_date_gmt',
					'after'     => self::parse_datetime( $request_args['created_at_min'] ),
					'inclusive' => true,
				);
			}

			
			if ( ! empty( $request_args['created_at_max'] ) ) {
				$args['date_query'][] = array(
					'column'    => 'post_date_gmt',
					'before'    => self::parse_datetime( $request_args['created_at_max'] ),
					'inclusive' => true,
				);
			}

			
			if ( ! empty( $request_args['updated_at_min'] ) ) {
				$args['date_query'][] = array(
					'column'    => 'post_modified_gmt',
					'after'     => self::parse_datetime( $request_args['updated_at_min'] ),
					'inclusive' => true,
				);
			}

			
			if ( ! empty( $request_args['updated_at_max'] ) ) {
				$args['date_query'][] = array(
					'column'    => 'post_modified_gmt',
					'before'    => self::parse_datetime( $request_args['updated_at_max'] ),
					'inclusive' => true,
				);
			}
		}

		
		if ( ! empty( $request_args['q'] ) ) {
			$args['s'] = $request_args['q'];
		}

		
		if ( ! empty( $request_args['limit'] ) ) {
			$args['posts_per_page'] = $request_args['limit'];
		}

		
		if ( ! empty( $request_args['offset'] ) ) {
			$args['offset'] = $request_args['offset'];
		}

		
		if ( ! empty( $request_args['order'] ) ) {
			$args['order'] = $request_args['order'];
		}

		
		if ( ! empty( $request_args['orderby'] ) ) {
			$args['orderby'] = $request_args['orderby'];

			
			if ( ! empty( $request_args['orderby_meta_key'] ) ) {
				$args['meta_key'] = $request_args['orderby_meta_key'];
			}
		}
		if ( ! empty( $request_args['api_src'] ) ) {
			$args['api_src'] = $request_args['api_src'];
		}
		if ( ! empty( $request_args['api_sort'] ) ) {
			$args['api_sort'] = $request_args['api_sort'];
		}

		
		if ( ! empty( $request_args['post_status'] ) ) {
			$args['post_status'] = $request_args['post_status'];
			unset( $request_args['post_status'] );
		}

		
		if ( ! empty( $request_args['in'] ) ) {
			$args['post__in'] = explode( ',', $request_args['in'] );
			unset( $request_args['in'] );
		}

		
		if ( ! empty( $request_args['in'] ) ) {
			$args['post__in'] = explode( ',', $request_args['in'] );
			unset( $request_args['in'] );
		}

		
		$args['paged'] = ( isset( $request_args['page'] ) ) ? absint( $request_args['page'] ) : 1;
		/**
		 * Its for api query args.
		 *
		 * @since 1.0
		 */
		$args = apply_filters( 'woocommerce_api_query_args', $args, $request_args );

		return array_merge( $base_args, $args );
	}

	/**
	 * The get variation data is generated by appsbd
	 *
	 * @param \WC_Product_Variation $product Its string.
	 *
	 * @return array
	 */
	private static function get_variation_data( $product ) {
		$variations = array();

		foreach ( $product->get_children() as $child_id ) {
			$variation = wc_get_product( $child_id );

			if ( ! $variation || ! $variation->exists() ) {
				continue;
			}
			$variation_obj                = new Product_Variant();
			$variation_obj->id            = $variation->get_id();
			$variation_obj->name          = $variation->get_name();
			$variation_obj->slug          = $variation->get_slug();
			$variation_obj->sku           = $variation->get_sku();
			$variation_obj->product_id    = $product->get_id();
			$regular_price                = $variation->get_regular_price() ? $variation->get_regular_price() : 0;
			$price                        = $variation->get_price() ? $variation->get_price() : 0;
			$sale_price                   = $variation->get_sale_price() ? $variation->get_sale_price() : 0;
			$variation_obj->price         = static::get_product_inclusive_price( $price, $variation );
			$variation_obj->regular_price = static::get_product_inclusive_price( $regular_price, $variation );
			$variation_obj->sale_price    = static::get_product_inclusive_price( $sale_price, $variation );

			$variation_obj->outlet_id = 0;
			/**
			 * Its for product feature update
			 *
			 * @since 1.0
			 */
			$outletinfo = apply_filters( 'vitepos/filter/current-outlet', null );
			if ( ! empty( $outletinfo->id ) ) {
				$variation_obj->outlet_id = absint( $outletinfo->id );
			}
			$variation_obj->price_html   = wc_price( $variation_obj->price ); 
			$variation_obj->manage_stock = POS_Settings::get_manage_stock_without_parent($variation);

			if ( POS_Settings::is_default_stock() ) {
				$variation_obj->stock_quantity = $variation->get_stock_quantity() ? $variation->get_stock_quantity() : 0;
			} else {
				/**
				 * This is a outlet stock hook
				 *
				 * @since 1.0.0
				 */
				$variation_obj->stock_quantity = apply_filters(
					'vitepos/filter/outlet-stock',
					0,
					$variation,
					$outletinfo->id
				);
			}

			$variation_obj->in_stock            = $variation->is_in_stock();
			$variation_obj->low_stock_amount    = $variation->get_low_stock_amount();
			$variation_obj->taxable             = $variation->is_taxable() ? 'Y' : 'N';
			$variation_obj->tax_status          = $variation->get_tax_status();
			$variation_obj->tax_class           = $variation->get_tax_class();
			$variation_obj->height              = $variation->get_height();
			$variation_obj->weight              = $variation->get_weight();
			$variation_obj->length              = $variation->get_length();
			$variation_obj->width               = $variation->get_width();
			$variation_obj->tax_rate            = NumberUtil::round(
				( doubleval( wc_get_price_including_tax( $variation ) ) - doubleval( $variation_obj->price ) ),
				wc_get_price_decimals()
			);
			$variation_obj->tax_rates = [];
			$tax_rates = \WC_Tax::get_rates($variation_obj->tax_class);
			foreach ($tax_rates as $rate) {
				$variation_obj->tax_rates[] = [
					'label' => $rate['label'],
					'rate' => $rate['rate']
				];
			}
			$variation_obj->on_sale             = $variation->is_on_sale() ? 'Y' : 'N';
			$variation_obj->image               = self::get_wc_product_image( $variation, 'woocommerce_thumbnail' );
			$variation_obj->attributes          = self::get_attributes( $variation );
			$variation_obj->barcode             = (string) self::get_barcode_of_product( $variation );

			if ( method_exists( $variation, 'get_global_unique_id' ) ) {
				$variation_obj->global_unique_id = $variation->get_global_unique_id();
			} else {
				$variation_obj->global_unique_id = $variation->get_sku() ? $variation->get_sku() : $variation->get_id();
			}

			
			$vari_cost = get_post_meta($variation->get_id(),'_cogs_total_value',true);
			$variation_obj->purchase_cost       = !empty($vari_cost) ? $vari_cost : 0.0;
			$variation_obj->is_parent_dimension = $variation->get_meta( 'is_parent_dimension' );
			if ( $variation_obj->is_parent_dimension ) {
				$variation_obj->is_parent_dimension = true;
			} else {
				$variation_obj->is_parent_dimension = false;
				$variation_obj->width               = $variation->get_width();
				$variation_obj->height              = $variation->get_height();
				$variation_obj->weight              = $variation->get_weight();
				$variation_obj->length              = $variation->get_length();
			}
			$variations[] = $variation_obj;
		}

		return $variations;
	}

	/**
	 * Get the attributes for a product or product variation
	 *
	 * @param \WC_Product|\WC_Product_Variation $product Its string.
	 * @return array
	 * @since 2.1
	 */
	private static function get_attributes( $product ) {
		$attributes = array();

		if ( $product->is_type( 'variation' ) ) {

			
			foreach ( $product->get_variation_attributes() as $attribute_name => $attribute ) {

				
				$attributes[] = array(
					'name'   => wc_attribute_label( str_replace( 'attribute_', '', $attribute_name ), $product ),
					'slug'   => str_replace( 'attribute_', '', wc_attribute_taxonomy_slug( $attribute_name ) ),
					'option' => $attribute,
				);
			}
		} else {

			foreach ( $product->get_attributes() as $attribute ) {
				$attributes[] = array(
					'id'        => $attribute['id'],
					'name'      => wc_attribute_label( $attribute['name'], $product ),
					
					'slug'      => wc_sanitize_taxonomy_name( $attribute['name'] ),
					
					'visible'   => (bool) $attribute['is_visible'],
					'variation' => (bool) $attribute['is_variation'],
					'options'   => self::get_attribute_options( $product->get_id(), $attribute ),
				);
			}
		}

		return $attributes;
	}

	/**
	 * Get attribute options.
	 *
	 * @param int   $product_id Its integer.
	 * @param array $attribute Its array.
	 * @return array
	 */
	protected static function get_attribute_options( $product_id, $attribute ) {
		$options = array();
		if ( isset( $attribute['is_taxonomy'] ) && $attribute['is_taxonomy'] ) {
			$found_options = wc_get_product_terms( $product_id, $attribute['name'] );
			foreach ( $found_options as $option ) {
				$attr       = new \stdClass();
				$attr->slug = $option->slug;
				$attr->name = $option->name;
				$options[]  = $attr;
			}
			return $options;
		} elseif ( isset( $attribute['value'] ) ) {
			$found_options = array_map( 'trim', explode( '|', $attribute['value'] ) );
			foreach ( $found_options as $option ) {
				$attr       = new \stdClass();
				$attr->slug = $option;
				$attr->name = $option;
				$options[]  = $attr;
			}
			return $options;
		}

		return array();
	}

	/**
	 * Parse an RFC3339 datetime into a MySQl datetime
	 *
	 * Invalid dates default to unix epoch
	 *
	 * @param string $datetime RFC3339 datetime.
	 * @return string MySQl datetime (YYYY-MM-DD HH:MM:SS).
	 * @since 2.1
	 */
	public static function parse_datetime( $datetime ) {
		
		if ( strpos( $datetime, '.' ) !== false ) {
			$datetime = preg_replace( '/\.\d+/', '', $datetime );
		}

		
		$datetime = preg_replace( '/[+-]\d+:+\d+$/', '+00:00', $datetime );

		try {

			$datetime = new DateTime( $datetime, new DateTimeZone( 'UTC' ) );

		} catch ( Exception $e ) {

			$datetime = new DateTime( '@0' );

		}

		return $datetime->format( 'Y-m-d H:i:s' );
	}

	/**
	 * Get attribute options.
	 *
	 * @param int $product_id Its integer.
	 *
	 * @return bool
	 */
	public static function delete_product( $product_id ) {
		$product = wc_get_product( $product_id );
		$is_deleted_variation = true;

		if ( ! empty( $product ) ) {

			
			if ( $product->is_type( 'variable' ) ) {
				foreach ( $product->get_children() as $child_id ) {
					if ( ! self::delete_variation_product( $child_id ) ) {
						$is_deleted_variation = false;
					}
				}
			}

			if ( $is_deleted_variation ) {

				
				delete_post_meta( $product_id, '_sku' );

				
				return wp_delete_post( $product_id, true );
			}
		}

		return false;
	}

	/**
	 * Delete a variation product permanently
	 *
	 * @param int $child_id Variation ID
	 */
	public static function delete_variation_product( $child_id ) {
		$variation = wc_get_product( $child_id );

		if ( $variation ) {

			
			delete_post_meta( $child_id, '_sku' );

			
			return wp_delete_post( $child_id, true );
		}

		return false;
	}

	/**
	 * The update product stock is generated by appsbd
	 *
	 * @param \WC_Product $product Its Product param.
	 * @param any         $outlet_id Its outlet id param.
	 * @param any         $user_id Its user id param.
	 * @param any         $quantity Its quantity param.
	 * @param false       $is_edit Its edit param.
	 *
	 * @return bool
	 */
	public static function update_product_stock( &$product, $outlet_id, $user_id, $quantity, $is_edit = false ) {
		$ref_type = $is_edit ? 'PE' : 'PA';
		$msg      = $is_edit ? 'Product Edited' : 'Product Added';
		if ( POS_Settings::is_default_stock() ) {
			$pre_stock = intval( $product->get_stock_quantity() );
			$product->set_stock_quantity( $quantity );
			$product->set_stock_status( 'instock' );
			$product->save();
			if ( $pre_stock != $quantity ) {
				if ( $pre_stock > $quantity ) {
					return Mapbd_Pos_Stock_Log::AddLog( 'O', 0, $product->get_id(), $pre_stock, ( $pre_stock - $quantity ), $msg, $user_id, $ref_type, 'W' );
				} else {
					return Mapbd_Pos_Stock_Log::AddLog(
						'I',
						0,
						$product->get_id(),
						$pre_stock,
						( $quantity - $pre_stock ),
						$msg,
						$user_id,
						$ref_type,
						'W'
					);
				}
			}
		} else {
			/**
			 * Its a outlet stock hook
			 *
			 * @since 1.0.0
			 */
			$pre_stock = apply_filters( 'vitepos/filter/outlet-stock', 0, $product->get_id(), $outlet_id );
			$product->set_stock_status();
			$product->save();
			if ( $pre_stock > $quantity ) {
				$quantity = $pre_stock - $quantity;
				if ( ! Mapbd_Pos_Warehouse::reduce_stock_for_outlet( $product, $outlet_id, $quantity, $msg, $user_id, $ref_type ) ) {
					
					return false;
				}
			} elseif ( $pre_stock < $quantity ) {
				$quantity = $quantity - $pre_stock;
				if ( ! Mapbd_Pos_Warehouse::increase_stock_for_outlet( $product, $outlet_id, $quantity, $msg, $user_id, $ref_type ) ) {
					
					return false;
				}
			}
		}

		return true;
	}
}
