<?php
/*
 * Author: Michael Finkenberger
 * @since V2.5.0.0
 * Last change in plugin version: V2.5.4.1 (Allow additional text / Improve robustness: esc_html() for strings entered by users / Added an optimization if the number of users to vote is zero or if the participation rate is above 100%)
 * Date: 22.01.2024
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



add_shortcode('foodle-poll-bar-graph',function($attr, $content){
  global $wpdb;
  global $foodle_title;
  global $foodle_frontend_tooltips;
  global $foodle_scroll_up_button_visible;
 
  // Not logged in or Foodle id is missing
  if ( ( ! is_user_logged_in() ) || ( ! isset($attr["id"]) ) ) return;

  $poll_id = $attr["id"];

  // Define some basic variables related to the democracy database (quit if poll does not exist)
  $sql = "SELECT * FROM $wpdb->democracy_q WHERE id={$poll_id}";
  $get_foodle_poll = $wpdb->get_row($sql);
  if ( ! isset($get_foodle_poll) ) return; // no such poll id

  $poll_title = esc_html($get_foodle_poll->question);

  if ( ( isset($foodle_scroll_up_button_visible['bar_graph']) ) && ( $foodle_scroll_up_button_visible['bar_graph'] ) ) foodle_provide_scroll_up_button();

  // determine the vote rate for the poll
  $foodle_roles_concerned = maybe_unserialize($get_foodle_poll->roles_concerned); // in case not yet filled
  if ( ! is_array($foodle_roles_concerned) ) $foodle_roles_concerned = array(); // if not yet filled
  if ( $foodle_roles_concerned == array() ) $foodle_roles_concerned = array_keys(wp_roles()->get_names());
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['roles_show_admin'][$poll_id]) ) && ( get_option('foodle_dem_categories')['roles_show_admin'][$poll_id] ) )
    $foodle_remove_admin = false;
  else
    $foodle_remove_admin = true;
  $number_of_users_to_vote = 0;
  foreach( $foodle_roles_concerned as $foodle_role_concerned ) {
    if ( ( $foodle_remove_admin ) && ( $foodle_role_concerned == "administrator" ) ) continue;
    $args = array( 'role' => $foodle_role_concerned );
    $number_of_users_to_vote += count(get_users( $args ));
  }
  $poll_users_voted = $get_foodle_poll->users_voted;
  if ( $number_of_users_to_vote == 0 ) $number_of_users_to_vote = 0.001;
  $foodle_vote_rate = round($poll_users_voted / $number_of_users_to_vote * 100,0); // >100 indicates to the JS function: something's wrong with the votes and the users concernd
  $foodle_vote_rate_initial = ( $foodle_vote_rate > 100 ) ? 0 : $foodle_vote_rate; // for the initial bar graph

  // Check whether to display the shortcode for the current user
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['roles_show_bar_graph'][$poll_id]) ) )
    $roles_show_bar_graph = get_option('foodle_dem_categories')['roles_show_bar_graph'][$poll_id];
  else
    $roles_show_bar_graph = false;
  if ( ! ( ( $foodle_roles_concerned == array() ) || ( ! $roles_show_bar_graph ) || ( ( $roles_show_bar_graph ) && ( count(array_intersect((array)wp_get_current_user()->roles, $foodle_roles_concerned)) > 0 ) ) ) )
    return; // hide bar graph

  $help_bar_graph = ( $foodle_frontend_tooltips ) ? " foodle_tooltip='".__('This bar graph provides data and a graphical<br>impression of the participation rate for this poll.','foodle-for-democracy-poll')."'" : "";

  $output = '
    <div'.$help_bar_graph.' class="foodle-graph-wrapper foodle-graph-wrapper-'.$poll_id.'" id="foodle_graph_wrapper_'.$poll_id.'">
      <div class="foodle-graph-title" id="foodle_graph_title_'.$poll_id.'">'.$poll_title.'</div>
      <div class="foodle-graph-box">
        <div class="foodle-graph">
          <span class="foodle-fill foodle-fill-'.$poll_id.'" id="foodle_fill_'.$poll_id.'" style="width:0%;"></span>
          <div class="foodle-votes-txt">
            <span class="foodle-votes-txt-votes">'. __('Rate of participation','foodle-for-democracy-poll') .': </span>
            <span class="foodle-votes-txt-percent foodle-votes-txt-percent-'.$poll_id.'">'.$foodle_vote_rate_initial.'%</span>
          </div>
        </div>
      </div>
    </div>
    <script type="text/javascript" id="foodle_bar_graph_animate_and_title_auto_remove">
      var $ = jQuery;
      $(document).ready(function() {
        $(".foodle-graph-wrapper-'.$poll_id.'").parents("div#democracy-'.$poll_id.'").find("#foodle_graph_title_'.$poll_id.'").remove();
        setTimeout(function(){ $(".foodle-fill-'.$poll_id.'").foodle_adjust_bar_graph('.$foodle_vote_rate.',"('.$poll_users_voted.'/'.(int)$number_of_users_to_vote.')"); }, 50);
      });
    </script>
  ';

	return $output;
});

