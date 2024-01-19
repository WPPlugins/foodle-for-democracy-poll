/*
 * Author: Michael Finkenberger
 * @since V2.5.3.0
 * Last change in plugin version: V2.5.3.0 (Initial verion)
 * Date: 19.01.2024
 * Tested with the latest plugin version
*/



var $ = jQuery;

var foodle_bar_graph_animation_delay = 400;
var foodle_bar_graph_animation_speed = 1500;
var foodle_bar_graph_animation_stop = foodle_bar_graph_animation_speed + 500;

if ( ! $().foodle_adjust_bar_graph ) $.fn.foodle_adjust_bar_graph = function( foodle_vote_rate ){
  this.parent().find("span.foodle-votes-txt-percent").text( foodle_vote_rate + "%" );
  setTimeout(() => { this.animate({ width: foodle_vote_rate + "%" }, foodle_bar_graph_animation_speed); }, foodle_bar_graph_animation_delay), "linear";
  setTimeout(() => { this.stop(); }, foodle_bar_graph_animation_stop);
  return this;
};

