<?php
if ( ! defined( 'ABSPATH' ) ) exit;
class EMPR_DB {
    public static function table( $name ) {
        global $wpdb;
        return $wpdb->prefix . 'emr_' . $name;
    }
}
