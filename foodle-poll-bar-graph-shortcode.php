<?php
/*
 * Author: Michael Finkenberger
 * @since V2.5.0.0
 * Last change in plugin version: V2.5.9.0 (Introduced bar graph text definition in the Foodle settings)
 * Date: 06.02.2024
 * Tested with the latest plugin version
*/

if(!defined('ABSPATH')) die(); // no direct access



// enqueue the front end bar graph animation jQuery function
function hook_foodle_bar_graph_script() {
  $js_url = plugin_dir_url(__FILE__).'js/foodle_bar_graph_animate.js';
  wp_register_script( 'foodle-bar-graph-script', $js_url, array('jquery'), FOODLE_VERSION, false ); // false = not in the footer
  wp_enqueue_script( 'foodle-bar-graph-script' );
}
add_action( 'wp_enqueue_scripts', 'hook_foodle_bar_graph_script' ); // for the front end as well



// Description: AJAX-Function, displaying the comments of a poll interactively.
function foodle_non_voters_hook_ajax_script() {
  $js_url = plugin_dir_url(__FILE__).'js/foodle_non_voters_ajax_file.js';
  wp_register_script( 'foodle_non_voters_ajax_script', $js_url, array('jquery'), FOODLE_VERSION, false );
  wp_enqueue_script( 'foodle_non_voters_ajax_script' );

  wp_localize_script( 'foodle_non_voters_ajax_script', 'foodle_non_voters_ajax_var', array(
    'ajaxurl' => admin_url( 'admin-ajax.php' ),
    'message' => __('Waiting for the users that did not yet<br>vote regarding Democracy id ','foodle-for-democracy-poll')
    )
  );
}
add_action( 'wp_enqueue_scripts', 'foodle_non_voters_hook_ajax_script' ); // for front end...
add_action( 'admin_enqueue_scripts', 'foodle_non_voters_hook_ajax_script' ); // ...and back end



// Copy the related non-voting members to the calling tooltip
function foodle_copy_non_voters_to_tooltip() {
  global $foodle_undefined_error;

  $out = $foodle_undefined_error;

  if ( isset($_POST["foodle_id"]) ) {
    $id  = sanitize_text_field($_POST["foodle_id"]); // The Democracy id
    $out = foodle_get_non_voters($id);
    
  } else { $out = "<div style='color:red;'>".__('Error!<br />Essential parameters for AJAX execution are missing!','foodle-for-democracy-poll')."</div>"; }

  echo $out;
  die();
}
add_action( 'wp_ajax_nopriv_foodle_copy_non_voters_to_tooltip', 'foodle_copy_non_voters_to_tooltip' );
add_action( 'wp_ajax_foodle_copy_non_voters_to_tooltip', 'foodle_copy_non_voters_to_tooltip' );



function foodle_get_non_voters($foodle_id) {
  global $wpdb;

  // Get the poll data and the list of users that did vote
  $sql = "SELECT * FROM $wpdb->democracy_q WHERE id={$foodle_id}";
  $get_foodle_poll = $wpdb->get_row($sql);

  if ( ! isset($get_foodle_poll) ) return '<span style="color:Red;">'.__('Poll id error','foodle-for-democracy-poll').'</span>'; // no such poll id or other sql error

  $sql = "SELECT userid FROM $wpdb->democracy_log WHERE qid={$foodle_id}";
  $get_foodle_users_voted = $wpdb->get_col($sql);
  if ( ! isset($get_foodle_users_voted) ) return '<span style="color:Red;">'.__('Poll logs error','foodle-for-democracy-poll').'</span>'; // no such poll id or other sql error

  // Get the list of users to vote and determine the list of users that did not vote, yet
  $foodle_roles_concerned = maybe_unserialize($get_foodle_poll->roles_concerned); // in case not yet filled
  if ( ! is_array($foodle_roles_concerned) ) $foodle_roles_concerned = array(); // if not yet filled
  if ( $foodle_roles_concerned == array() ) $foodle_roles_concerned = array_keys(wp_roles()->get_names());
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['roles_show_admin'][$foodle_id]) ) )
    $foodle_remove_admin = ( ! ( get_option('foodle_dem_categories')['roles_show_admin'][$foodle_id] ) );
  else
    $foodle_remove_admin = false;
  $number_of_users_to_vote = 0;
  $list_of_users_to_vote = array();
  foreach( $foodle_roles_concerned as $foodle_role_concerned ) {
    if ( ( $foodle_remove_admin ) && ( $foodle_role_concerned == 'administrator' ) ) continue;
    $args = array( 'role' => $foodle_role_concerned );
    $list_of_role_users_to_vote = get_users( $args );
    $number_of_users_to_vote += count($list_of_role_users_to_vote);
    foreach ( $list_of_role_users_to_vote as $role_user_to_vote ) {
      if ( in_array( $role_user_to_vote->ID, $get_foodle_users_voted ) ) continue;
      $list_of_users_to_vote[] = $role_user_to_vote->display_name;
    }
  }

  $list_of_users_to_vote_table = '<figure class="foodle-non-voters-table-figure"><table class="foodle-non-voters-table">';
  $list_of_users_to_vote_table .= '<thead><tr class="foodle-non-voters-table-headline"><th style="white-space:nowrap;color:DarkRed;font-weight:normal;"><strong>'.__('Poll participants who<br>did not vote, yet','foodle-for-democracy-poll').'</strong><br><span style="color:DarkGreen;">'.__('voted','foodle-for-democracy-poll').': '.$get_foodle_poll->users_voted.'/'.$number_of_users_to_vote.'</span>&nbsp;&nbsp;•&nbsp;&nbsp;'.__('did not vote','foodle-for-democracy-poll').': '.count($list_of_users_to_vote).'/'.$number_of_users_to_vote.'</th></tr></thead><tbody>';
  foreach ( $list_of_users_to_vote as $user_to_vote ) {
    $list_of_users_to_vote_table .= '<tr><td style="white-space:nowrap;color:DarkRed;">'.$user_to_vote.'</td></tr>';
  }
  $list_of_users_to_vote_table .= '</tbody></table></figure>';

  return $list_of_users_to_vote_table;
}



function foodle_get_the_poll_participation_data($poll_id) {
  global $wpdb;

  // get the poll end return if there's an issue
  $sql = "SELECT * FROM $wpdb->democracy_q WHERE id={$poll_id}";
  $get_foodle_poll = $wpdb->get_row($sql);
  if ( ! isset($get_foodle_poll) ) return false; // no such poll id

  // determine the participation rate for the poll
  $foodle_roles_concerned = maybe_unserialize($get_foodle_poll->roles_concerned); // in case not yet filled
  if ( ! is_array($foodle_roles_concerned) ) $foodle_roles_concerned = array(); // if not yet filled
  if ( $foodle_roles_concerned == array() ) $foodle_roles_concerned = array_keys(wp_roles()->get_names());
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['roles_show_admin'][$poll_id]) ) )
    $foodle_remove_admin = ( ! ( get_option('foodle_dem_categories')['roles_show_admin'][$poll_id] ) );
  else
    $foodle_remove_admin = false;
  $number_of_users_to_vote = 0;
  foreach( $foodle_roles_concerned as $foodle_role_concerned ) {
    if ( ( $foodle_remove_admin ) && ( $foodle_role_concerned == "administrator" ) ) continue;
    $args = array( 'role' => $foodle_role_concerned );
    $number_of_users_to_vote += count(get_users( $args ));
  }
  $number_of_users_voted = $get_foodle_poll->users_voted;
  if ( $number_of_users_to_vote == 0 ) $number_of_users_to_vote = 0.001;
  $foodle_participation_rate = round($number_of_users_voted / $number_of_users_to_vote * 100,0); // > 100 indicates: something's wrong with the votes and the users concernd

  $foodle_participation_data = array(
    'participation_rate' => $foodle_participation_rate,
    'users_to_vote'      => (int)$number_of_users_to_vote,
    'users_voted'        => $number_of_users_voted,
    'roles_concerned'    => $foodle_roles_concerned,
    'remove_admin'       => $foodle_remove_admin
  );

  return $foodle_participation_data; // return false or an array of data
}



add_shortcode('foodle-poll-bar-graph',function($attr, $content){
  global $wpdb;
  global $foodle_title;
  global $foodle_frontend_tooltips;
  global $foodle_scroll_up_button_visible;
  global $foodle_bar_graph_text;
 
  // Not logged in or Foodle id is missing
  if ( ( ! is_user_logged_in() ) || ( ! isset($attr["id"]) ) ) return;

  $poll_id = $attr["id"];

  // Define some basic variables related to the democracy database (quit if poll does not exist)
  $sql = "SELECT * FROM $wpdb->democracy_q WHERE id={$poll_id}";
  $get_foodle_poll = $wpdb->get_row($sql);
  if ( ! isset($get_foodle_poll) ) return ''; // no such poll id or something's wrong

  $poll_title = esc_html($get_foodle_poll->question);

  if ( ( isset($foodle_scroll_up_button_visible['bar_graph']) ) && ( $foodle_scroll_up_button_visible['bar_graph'] ) ) foodle_provide_scroll_up_button();

  // determine the participation rate for the poll
  $foodle_participation_data = foodle_get_the_poll_participation_data($poll_id); // returns false or an array of data
  if ( $foodle_participation_data === false ) return ''; // no such poll id or something's wrong
  $foodle_participation_rate = $foodle_participation_data['participation_rate'];
  $number_of_users_to_vote = $foodle_participation_data['users_to_vote'];
  $number_of_users_voted = $foodle_participation_data['users_voted'];
  $foodle_roles_concerned = $foodle_participation_data['roles_concerned'];
  $foodle_participation_rate_initial = ( $foodle_participation_rate > 100 ) ? 0 : $foodle_participation_rate; // for the initial bar graph

  // Check whether to display the shortcode for the current user
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['roles_show_bar_graph'][$poll_id]) ) )
    $roles_show_bar_graph = get_option('foodle_dem_categories')['roles_show_bar_graph'][$poll_id];
  else
    $roles_show_bar_graph = false;
  if ( ! ( ( $foodle_roles_concerned == array() ) || ( ! $roles_show_bar_graph ) || ( ( $roles_show_bar_graph ) && ( count(array_intersect((array)wp_get_current_user()->roles, $foodle_roles_concerned)) > 0 ) ) ) )
    return; // hide bar graph

  // decide which tooltip is to be displayed, depending on the Foodle poll setttings; default: for admins only.
  $help_bar_graph = ( $foodle_frontend_tooltips ) ? " foodle_tooltip='".__('This bar graph provides data and a graphical<br>impression of the participation rate for this poll.','foodle-for-democracy-poll')."'" : "";
  $show_non_voters = ' foodle_non_voters_tooltip="'.$poll_id.'"';
  $help_bar_graph_or_show_non_voters = ( current_user_can('manage_options') ) ? $show_non_voters : $help_bar_graph; // for backward compatibility
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['non_voters_to_admin_only'][$poll_id]) ) && ( ! ( get_option('foodle_dem_categories')['non_voters_to_admin_only'][$poll_id] ) ) ) // for backward compatibility
    $help_bar_graph_or_show_non_voters = $show_non_voters; // for backward compatibility
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['roles_for_not_voted'][$poll_id]) ) )
    $roles_for_not_voted = get_option('foodle_dem_categories')['roles_for_not_voted'][$poll_id];
  else
    $roles_for_not_voted = ( $help_bar_graph_or_show_non_voters == $show_non_voters ) ? array('administrator') : array(''); // for backward compatibility
  $help_bar_graph_or_show_non_voters = ( ( $roles_for_not_voted == array()  ) || ( count(array_intersect((array)wp_get_current_user()->roles, $roles_for_not_voted)) > 0 ) ) ? $show_non_voters : $help_bar_graph;
  $foodle_bar_graph_text_html = ( $foodle_bar_graph_text !== '---' ) ? '<span class="foodle-votes-txt-votes">'. $foodle_bar_graph_text .': </span>' : '<span class="foodle-votes-txt-votes"></span>';
  $output = '
    <div class="foodle-graph-wrapper foodle-graph-wrapper-'.$poll_id.'" id="foodle_graph_wrapper_'.$poll_id.'">
      <div class="foodle-graph-title" id="foodle_graph_title_'.$poll_id.'">'.$poll_title.'</div>
      <div class="foodle-graph-box">
        <div'.$help_bar_graph_or_show_non_voters.' class="foodle-graph">
          <span class="foodle-fill foodle-fill-'.$poll_id.'" id="foodle_fill_'.$poll_id.'" style="width:0%;"></span>
          <div class="foodle-votes-txt">
            '.$foodle_bar_graph_text_html.'
            <span class="foodle-votes-txt-percent foodle-votes-txt-percent-'.$poll_id.'">'.$foodle_participation_rate_initial.'%</span>
          </div>
        </div>
      </div>
    </div>
    <script type="text/javascript" id="foodle_bar_graph_animate_and_title_auto_remove">
      var $ = jQuery;
      $(document).ready(function() {
        $(".foodle-graph-wrapper-'.$poll_id.'").parents("div#democracy-'.$poll_id.'").find("#foodle_graph_title_'.$poll_id.'").remove();
        setTimeout(function(){ $(".foodle-fill-'.$poll_id.'").foodle_adjust_bar_graph('.$foodle_participation_rate.',"('.$number_of_users_voted.'/'.$number_of_users_to_vote.')",'.$number_of_users_to_vote.'); }, 50);
      });
    </script>
  ';

	return $output;
});

