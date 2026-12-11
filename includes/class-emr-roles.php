<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class EMPR_Roles {

    /**
     * Leave types a casual employee may not request. Casuals accrue no paid
     * leave — EMPR_LeaveBalance skips accrual for them entirely — so allowing
     * these through only fills the approval queue with unentitled requests.
     */
    const CASUAL_BLOCKED_LEAVE = array( 'annual', 'sick' );

    /** The plugin's own roles. Not roster_role_in(), which can add 'administrator'. */
    const ROSTER_ROLES = array( 'emr_employee', 'emr_supervisor', 'emr_manager' );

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

    /**
     * Calendar date (Y-m-d) of a site-local datetime string, e.g. a shift's
     * start_datetime: "2026-09-15 15:00:00" → "2026-09-15".
     *
     * Shift datetimes are stored as site-local wall-clock text with no timezone.
     * Never derive the date with wp_date( 'Y-m-d', strtotime( $datetime ) ):
     * WordPress runs PHP in UTC, so strtotime() reads the site-local string as if
     * it were UTC, and wp_date() then converts that instant into the site timezone
     * a second time. On a UTC+10 site every time from 2:00 PM rolls into the next
     * day; on a UTC−5 site every time before 5:00 AM rolls back a day. The date is
     * already the first ten characters, so take it directly — no conversion at all.
     *
     * @param string $datetime_string Y-m-d or Y-m-d H:i:s (zero-padded, site-local).
     * @return string Y-m-d
     */
    public static function local_date( $datetime_string ) {
        return substr( (string) $datetime_string, 0, 10 );
    }

    /**
     * Format a site-local datetime string (Y-m-d or Y-m-d H:i:s) for display,
     * e.g. local_format( 'D j M, g:i A', $shift->start_datetime ) → "Wed 21 Oct, 9:00 AM".
     *
     * Same trap as local_date(): wp_date( $format, strtotime( $datetime ) ) shifts
     * the shown time by the site's UTC offset. Parsing and formatting both in UTC
     * keeps the stored wall-clock time, while wp_date() still localizes day and
     * month names.
     *
     * @param string $format          PHP date format.
     * @param string $datetime_string Site-local datetime, no timezone.
     * @return string
     */
    public static function local_format( $format, $datetime_string ) {
        $datetime_string = trim( (string) $datetime_string );
        if ( $datetime_string === '' ) return ''; // date_create( '' ) would mean "now"
        $utc = new DateTimeZone( 'UTC' );
        $dt  = date_create( $datetime_string, $utc );
        return $dt ? wp_date( $format, $dt->getTimestamp(), $utc ) : '';
    }

    /**
     * Resolve a user's job type, defaulting to 'fulltime' for managers and
     * supervisors and 'casual' for everyone else. Mirrors the default rule in
     * EMPR_LeaveBalance::job_type() — supervisors are salaried staff and must
     * not fall through to 'casual'.
     */
    public static function job_type( $user_id = 0 ) {
        $uid = $user_id ? (int) $user_id : get_current_user_id();
        $jt  = get_user_meta( $uid, 'empr_job_type', true );
        if ( $jt ) return $jt;
        $user  = get_userdata( $uid );
        $roles = $user ? (array) $user->roles : array();
        if ( in_array( 'emr_manager', $roles, true ) || in_array( 'emr_supervisor', $roles, true ) ) {
            return 'fulltime';
        }
        return 'casual';
    }

    /** True when the user is casual and so cannot request paid leave. */
    public static function is_casual( $user_id = 0 ) {
        return self::job_type( $user_id ) === 'casual';
    }

}
