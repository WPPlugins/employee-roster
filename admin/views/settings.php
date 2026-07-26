<?php if ( ! defined( 'ABSPATH' ) ) exit;

/* Declares that a setting's input was actually rendered on this form.
   handle_settings_save() only writes fields listed in this manifest, so a
   section that this build does not render can never be silently defaulted to
   '0'. Call it inside the same conditional that renders the input. */
function empr_field( $name ) {
    printf( '<input type="hidden" name="empr_present[]" value="%s">', esc_attr( $name ) );
}

/* Helper: render the 4 directional control buttons into a card header */
function empr_card_controls() { ?>
  <div class="emr-card__controls" aria-label="Reorder section">
    <button type="button" class="emr-ctrl" data-dir="up"    title="Move up">↑</button>
    <button type="button" class="emr-ctrl" data-dir="down"  title="Move down">↓</button>
    <button type="button" class="emr-ctrl" data-dir="left"  title="Move to top">↑↑</button>
    <button type="button" class="emr-ctrl" data-dir="right" title="Move to bottom">↓↓</button>
  </div>
<?php }
?>
<div class="wrap emr-settings-wrap">

  <div class="emr-pg-header">
    <div>
      <h1 class="emr-pg-title">Settings</h1>
      <p class="emr-pg-desc">Configure your roster system, team structure, leave rules, and access controls.</p>
    </div>
    <div class="emr-pg-actions">
      <button type="button" data-launch-wizard class="button" title="Re-run the setup wizard">Setup Wizard</button>
      <button type="button" id="emr-reset-layout" class="button emr-reset-btn" title="Restore default card positions">Reset layout</button>
      <input type="submit" form="emr-settings-form" name="empr_save"
        class="button button-primary button-large"
        value="<?php esc_attr_e( 'Save Settings', 'employee-roster' ); ?>">
    </div>
  </div>

  <form id="emr-settings-form" method="post" action="">
    <?php wp_nonce_field( 'empr_settings_save' ); ?>


    <div class="emr-settings-grid" id="emr-settings-grid">

        <div class="emr-card" data-card="general">
          <div class="emr-card__hd">
            <span class="emr-card__icon">◎</span>
            <div class="emr-card__meta">
              <div class="emr-card__title">General</div>
              <div class="emr-card__desc">Company identity and basic display preferences.</div>
            </div>
            <?php empr_card_controls(); ?>
          </div>
          <div class="emr-card__body">
            <table class="form-table">
              <tr>
                <th><label for="emr_company_name">Company Name</label></th>
                <td><input type="text" id="emr_company_name" name="empr_company_name"
                  value="<?php echo esc_attr( EMPR_Settings::get( 'company_name' ) ); ?>"
                  class="regular-text" placeholder="Your company name"><?php empr_field( 'company_name' ); ?></td>
              </tr>
              <tr>
                <th><label for="emr_primary_color">Brand Colour</label></th>
                <td>
                  <input type="color" id="emr_primary_color" name="empr_primary_color"
                    value="<?php echo esc_attr( EMPR_Settings::get( 'primary_color', '#2563EB' ) ); ?>">
                  <?php empr_field( 'primary_color' ); ?>
                  <p class="description">Primary accent colour used across the roster UI.</p>
                </td>
              </tr>
              <tr>
                <th><label for="emr_week_start">Week Starts On</label></th>
                <td>
                  <select id="emr_week_start" name="empr_week_start">
                    <?php
                    $day_names = array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' );
                    $saved_ws  = EMPR_Settings::get( 'week_start', '1' );
                    foreach ( $day_names as $val => $label ) {
                        printf( '<option value="%d"%s>%s</option>', $val, selected( $saved_ws, (string) $val, false ), esc_html( $label ) );
                    }
                    ?>
                  </select>
                  <?php empr_field( 'week_start' ); ?>
                </td>
              </tr>
            </table>
          </div>
        </div>

        

        <div class="emr-card" data-card="departments">
          <div class="emr-card__hd">
            <span class="emr-card__icon">⊞</span>
            <div class="emr-card__meta">
              <div class="emr-card__title">Departments</div>
              <div class="emr-card__desc">Organise shifts by team or function.</div>
            </div>
            <?php empr_card_controls(); ?>
          </div>
          <div class="emr-card__body">
            <div class="emr-row-list" id="emr-dept-list"></div>
            <input type="hidden" name="empr_departments" id="emr-dept-val">
            <?php empr_field( 'departments' ); ?>
          </div>
        </div>

        <div class="emr-card" data-card="locations">
          <div class="emr-card__hd">
            <span class="emr-card__icon">◈</span>
            <div class="emr-card__meta">
              <div class="emr-card__title">Locations</div>
              <div class="emr-card__desc">Each location can carry a unique colour shown on shift cards and calendars.</div>
            </div>
            <?php empr_card_controls(); ?>
          </div>
          <div class="emr-card__body">
            <div class="emr-row-list" id="emr-loc-list"></div>
            <input type="hidden" name="empr_locations" id="emr-loc-val">
            <?php empr_field( 'locations' ); ?>
          </div>
        </div>



        

        <div class="emr-card" data-card="jobtypes">
          <div class="emr-card__hd">
            <span class="emr-card__icon">⊟</span>
            <div class="emr-card__meta">
              <div class="emr-card__title">Employment Type &amp; Overtime</div>
              <div class="emr-card__desc">Maximum weekly hours per employment type. Hours above these limits are flagged as overtime.</div>
            </div>
            <?php empr_card_controls(); ?>
          </div>
          <div class="emr-card__body">
            <table class="form-table">
              <tr>
                <th><label for="emr_hours_fulltime">Full-time</label></th>
                <td>
                  <input type="number" id="emr_hours_fulltime" name="empr_hours_fulltime"
                    min="1" max="168" class="small-text"
                    value="<?php echo esc_attr( EMPR_Settings::get( 'hours_fulltime', 38 ) ); ?>">
                  <?php empr_field( 'hours_fulltime' ); ?>
                  hrs / week
                  <p class="description">Default: 38 hours</p>
                </td>
              </tr>
              <tr>
                <th><label for="emr_hours_parttime">Part-time</label></th>
                <td>
                  <input type="number" id="emr_hours_parttime" name="empr_hours_parttime"
                    min="1" max="168" class="small-text"
                    value="<?php echo esc_attr( EMPR_Settings::get( 'hours_parttime', 24 ) ); ?>">
                  <?php empr_field( 'hours_parttime' ); ?>
                  hrs / week
                  <p class="description">Default: 24 hours</p>
                </td>
              </tr>
              <tr>
                <th>Casual</th>
                <td><span class="description">No fixed limit — overtime is not tracked for casual employees.</span></td>
              </tr>
            </table>
          </div>
        </div>

        <?php if ( method_exists( 'EMPR_Admin', 'render_payroll_settings' ) ) { EMPR_Admin::render_payroll_settings(); } ?>

        <div class="emr-card" data-card="roles">
          <div class="emr-card__hd">
            <span class="emr-card__icon">◉</span>
            <div class="emr-card__meta">
              <div class="emr-card__title">Roles &amp; Permissions</div>
              <div class="emr-card__desc">Control what different roles can see and manage within the roster.</div>
            </div>
            <?php empr_card_controls(); ?>
          </div>
          <div class="emr-card__body">
            <table class="form-table">

              <?php if ( current_user_can( 'manage_options' ) ) : ?>
              <tr>
                <th>Admin Visibility</th>
                <td>
                  <?php
                  $admin_include_all  = EMPR_Settings::get( 'admin_include_all', '0' ) === '1';
                  $admin_include_self = $admin_include_all
                      || get_user_meta( get_current_user_id(), 'empr_admin_include_self', true ) === '1';
                  ?>
                  <label style="display:block;margin-bottom:.5rem">
                    <input type="checkbox" name="empr_admin_include_self" value="1" id="emr_admin_include_self"
                      <?php checked( $admin_include_self, true ); ?>>
                    Include Current Administrator in the staff list
                  </label>
                  <?php empr_field( 'admin_include_self' ); ?>
                  <label style="display:block">
                    <input type="checkbox" name="empr_admin_include_all" value="1" id="emr_admin_include_all"
                      <?php checked( $admin_include_all, true ); ?>>
                    Include All Administrators in the roster
                  </label>
                  <?php empr_field( 'admin_include_all' ); ?>
                  <p class="description">Each administrator independently controls their own roster visibility. Enabling <em>Include Current Administrator</em> adds only you to the staff list as a Manager. Enabling <em>Include All Administrators</em> adds every administrator and permanently opts each one in, so they remain included even if the global setting is later disabled.</p>
                </td>
              </tr>
              <?php endif; ?>

              

              

              

            </table>
          </div>
        </div>



      

      <?php if ( method_exists( 'EMPR_Admin', 'render_notifications_settings' ) ) { EMPR_Admin::render_notifications_settings(); } ?>

      

      

      <div class="emr-card emr-card--muted" data-card="pages">
        <div class="emr-card__hd">
          <span class="emr-card__icon">◫</span>
          <div class="emr-card__meta">
            <div class="emr-card__title">Frontend Pages</div>
            <div class="emr-card__desc">WordPress pages created automatically on activation. Each hosts a shortcode-powered view for logged-in staff.</div>
          </div>
          <?php empr_card_controls(); ?>
        </div>
        <div class="emr-card__body">
          <table class="form-table">
            <?php
            $page_map = array(
              'Dashboard'    => get_option( 'empr_page_dashboard' ),
              'My Shifts'    => get_option( 'empr_page_roster' ),
              'Availability' => get_option( 'empr_page_availability' ),
            );
            foreach ( $page_map as $label => $pid ) :
              $url = $pid ? get_permalink( $pid ) : false;
            ?>
            <tr>
              <th><?php echo esc_html( $label ); ?></th>
              <td>
                <?php if ( $url ) : ?>
                  <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_url( $url ); ?></a>
                <?php else : ?>
                  <span class="emr-not-created">Not created</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </table>
        </div>
      </div>

    </div><!-- /.emr-settings-grid -->

    <div class="emr-settings-footer">
      <input type="submit" name="empr_save" class="button button-primary button-large"
        value="<?php esc_attr_e( 'Save Settings', 'employee-roster' ); ?>">
      <span class="emr-version"><a href="https://employeeroster.io" target="_blank" rel="noopener">EmpRoster</a> v<?php echo esc_html( EMPR_VERSION ); ?></span>
    </div>

  </form>
</div>

<!-- Settings-page styles and scripts are output via wp_add_inline_style / wp_add_inline_script in EMPR_Admin::assets(). -->
