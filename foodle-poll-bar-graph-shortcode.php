<?php
/*
 * Author: Michael Finkenberger
 * @since V2.5.0.0
 * Last change in plugin version: V2.5.0.6 (Bar graph visibility is controlled as set in the Foodle settngs)
 * Date: 14.01.2024
 * Tested with the latest plugin version
*/

if(!defined('ABSPATH')) die(); // no direct access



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

  $poll_title = $get_foodle_poll->question;
  $poll_users_voted = $get_foodle_poll->users_voted;
  $foodle_roles_concerned = maybe_unserialize($get_foodle_poll->roles_concerned); // if not yet filled
  if ( ! is_array($foodle_roles_concerned) ) $foodle_roles_concerned = array(); // if not yet filled

  if ( $foodle_roles_concerned == array() ) $foodle_roles_concerned = wp_roles()->get_names();

  if ( ( isset($foodle_scroll_up_button_visible['bar_graph']) ) && ( $foodle_scroll_up_button_visible['bar_graph'] ) ) foodle_provide_scroll_up_button();

  $number_of_users_to_vote = 0;
  foreach( $foodle_roles_concerned as $foodle_role_concerned ) {
    $args = array( 'role' => $foodle_role_concerned );
    $number_of_users_to_vote += count(get_users( $args ));
  }

  // Check whether to display the shortcode for the current user
  if ( ( get_option('foodle_dem_categories') ) && ( isset(get_option('foodle_dem_categories')['roles_show_bar_graph'][$poll_id]) ) )
    $roles_show_bar_graph = get_option('foodle_dem_categories')['roles_show_bar_graph'][$poll_id];
  else
    $roles_show_bar_graph = false;
  if ( ! ( ( $foodle_roles_concerned == array() ) || ( ! $roles_show_bar_graph ) || ( ( $roles_show_bar_graph ) && ( count(array_intersect((array)wp_get_current_user()->roles, $foodle_roles_concerned)) > 0 ) ) ) )
    return; // hide bar graph

  $foodle_bar_graph_animation_delay = 400; // ms
  $foodle_bar_graph_animation_speed = 1500; // ms
  $foodle_bar_graph_animation_stop = $foodle_bar_graph_animation_speed + 500; // ms
  if ( $number_of_users_to_vote == 0 ) $number_of_users_to_vote = 0.000001;
  $foodle_vote_rate = (string)round($poll_users_voted / $number_of_users_to_vote * 100,0);
  if ( round($poll_users_voted / $number_of_users_to_vote * 100,0) > 100 ) $foodle_vote_rate = '101'; // indicates: something's wrong with the votes and the users concernd

  $help_bar_graph = ( $foodle_frontend_tooltips ) ? " foodle_tooltip='".__('This bar graph provides data and a graphical<br>impression of the participation rate for this poll.','foodle-for-democracy-poll')."'" : "";

  $output = '<div'.$help_bar_graph.' class="foodle-graph-wrapper foodle-graph-wrapper-'.$poll_id.'" id="foodle_graph_wrapper_'.$poll_id.'">
              <div class="foodle-graph-title" id="foodle_graph_title_'.$poll_id.'">'.$poll_title.'</div>
              <div class="foodle-graph-box">
                <div class="foodle-graph">
                  <span class="foodle-fill foodle-fill-'.$poll_id.'" id="foodle_fill_'.$poll_id.'" style="width:0%;"></span>
                  <div class="foodle-votes-txt">
                    <span class="foodle-votes-txt-votes">'. __('Rate of participation','foodle-for-democracy-poll') .': </span>
                    <span class="foodle-votes-txt-percent foodle-votes-txt-percent-'.$poll_id.'">'.$foodle_vote_rate.'%</span>
                  </div>
                </div>
              </div>
            </div>
            <script type="text/javascript" id="foodle_bar_graph_animation_function">
              var $ = jQuery;
              if ( ! $().foodle_adjust_bar_graph ) $.fn.foodle_adjust_bar_graph = function( foodle_vote_rate ){
                this.parent().find("span.foodle-votes-txt-percent").text( foodle_vote_rate + "%" );
                setTimeout(() => { this.animate({ width: foodle_vote_rate + "%" }, '.$foodle_bar_graph_animation_speed.' ); }, '.$foodle_bar_graph_animation_delay.'), "linear";
                setTimeout(() => { this.stop(); }, '.$foodle_bar_graph_animation_stop.');
                return this;
              };
              $(".foodle-fill-'.$poll_id.'").foodle_adjust_bar_graph('.$foodle_vote_rate.');
            </script>';
    // remove title, when inside the Democracy textarea
    $output .= '
      <script type="text/javascript" id="foodle_bar_graph_title_auto_remove">
        var $=jQuery;
        $(document).ready(function() {
          var $=jQuery;
          $(".foodle-graph-wrapper-'.$poll_id.'").parents("div#democracy-'.$poll_id.'").find("#foodle_graph_title_'.$poll_id.'").remove();
        });
      </script>
    ';

	return $output;
});