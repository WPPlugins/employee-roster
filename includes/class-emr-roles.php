<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EMPR_Roles {

    public static function init() {
        $admin = get_role( 'administrator' );
        if ( $admin ) {
            $caps = array(
                'emr_manage_roster','emr_assign_shifts','emr_approve_leave',
                'emr_view_all_staff','emr_view_attendance','emr_edit_attendance',
                'emr_view_reports','emr_manage_settings','emr_view_own_shifts',
                'emr_clock_in_out','emr_submit_leave','emr_set_availability',
            );
            foreach ( $caps as $cap ) { $admin->add_cap( $cap ); }
        }
    }

    public static function create_roles() {
        remove_role( 'emr_employee' );
        add_role( 'emr_employee', __( 'Employee', 'employee-roster' ), array(
            'read'                 => true,
            'emr_view_own_shifts'  => true,
            'emr_clock_in_out'     => true,
            'emr_submit_leave'     => true,
            'emr_set_availability' => true,
        ) );
    }

    /** True for WP administrators — can perform management actions. */
    public static function is_manager( $user_id = 0 ) {
        $uid = $user_id ? $user_id : get_current_user_id();
        return user_can( $uid, 'manage_options' );
    }

    /** True for WP administrators — can view roster-wide data. */
    public static function can_view_all( $user_id = 0 ) {
        $uid = $user_id ? $user_id : get_current_user_id();
        return self::is_manager( $uid );
    }

    public static function is_admin( $user_id = 0 ) {
        $uid = $user_id ? $user_id : get_current_user_id();
        return user_can( $uid, 'manage_options' );
    }

}
