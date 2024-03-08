
<style> .foodle-ul {margin-bottom:50px!important;color:Navy;} .foodle-ul li {margin-left:4px!important;list-style:disc!important;list-style:outside!important;} </style>

## Complete Foodle Changelog

#### 2.5.11.4
* (Fix) Update of a few German translations.

#### 2.5.11.3
* (Fix) Users with more than one role are not counted more than once.

#### 2.5.11.2
* (Fix) Removed a bug which prevented from adding additional Foodle metafields if only the first one existed (before the bug was introduced).

#### 2.5.11.1

* (Fix) Triggers to show the warning message for roles selection of the bar graph tooltip visibility were optimized.
* Thorough test with WordPress 6.5 version.

#### 2.5.11.0
* (New) If those exist: Added a table with "unexpected voters" in front of the AJAX tooltip table with voters that did not vote, yet. Unexpected voters can occur when playing around with the voter settings after votes have been done.

#### 2.5.10.1
* (Tweak) Improved poll data gathering and related error handling.

#### 2.5.10.0
* (New) Individuals can be excluded from being considered as voters - regardless their role(s) - by the tab 'Special Roles & Users'.

#### 2.5.9.1
* (Fix) Corrected the help tooltip for the bar graph text definition in the Foodle settings.

#### 2.5.9.0
* (New) Introduced bar graph text definition in the Foodle settings.

#### 2.5.8.7
* (Tweak) Added a little structural improvement and a dynamic warning for the bar graph tooltip roles selection in each Democracy Poll edit page.
* (Tweak) A few code improvements.

#### 2.5.8.6
* (Fix) Language correction.

#### 2.5.8.5
* (Fix) Under certain circumstances, hide on mouse out did not work with warning tooltips. Fixed.

#### 2.5.8.4
* (Fix) Small bug fix.

#### 2.5.8.3
* (Tweak) The icon information above the poll list table was further improved and a second icon information underneath the list will show up as soon as the poll list is getting longer than 7 entries.

#### 2.5.8.2
* (New) Added parameter 'foodle_tooltip_touch' to the Foodle tooltip function (see Foodle tips-tab).
* (Tweak) Added tooltip explanations to the icon information above the poll list table.

#### 2.5.8.1
* (New) Added an icon information above the poll list table.

#### 2.5.8.0
* (New) The visibility of the bar graph tooltip with users who did not vote yet can now be controlled by roles.
* (Fix) The adherence to the visibility settings was further improved.

#### 2.5.7.1
* (Tweak) The tips tab content was further improved with relevant information.

#### 2.5.7.0
* (New) Added a new image for the dynamic icon to visualize the following: e) NOT all (maybe the brandnew) Foodle poll parameters have been saved so far, so they are still in their programmed default state.
* (Fix) A few bugs were fixed.

#### 2.5.6.0
* (New) Added additional information to the tooltip with the list of users that did not vote so far.
* (New) Added an indication in case the number of users to vote is zero (could e.g. happen when there's an incorrect role selection for a poll).
* (New) Added a dynamic icon in the Democracy poll list and edit pages to visualize the following: a) everyone voted already, b) not everyone voted so far, c) the numer of users to vote is zero or d) the participation rate exceeds 100%.

#### 2.5.5.1
* (Tweak) The tooltip table with users who did not yet vote is also available in the back end poll list an in each poll edit page (icon).

#### 2.5.5.0
* (New) A table with a list of users who did not vote so far for a poll is being displayed interactively as a tooltip when hovering with the mouse over the related bar graph (also available on touch screens: just touch the bar graph). Can be limited to administrators for each poll individually (= default).

#### 2.5.4.2
* (Fix) Fixed a bug with hiding Democracy Poll and Democracy Poll archives for certain roles.

#### 2.5.4.1
* (Tweak) Added some information to the bar graph (number of users that did vote and total number of users concerned by this poll, plus an indication in case the participation rate exceeds 100%).
* (Tweak) A few optimizations for robustness.
* (Fix) Fixed a bug where administrators could eventually not vote as long as the Foodle poll parameters weren't yet saved at least once for a poll.

#### 2.5.4.0
* (New) Only voters assigned for a poll will be able to vote, provided, they can see the poll anyway. This logic includes the administrator role.
* (New) Aside the visibility of comments, it can now be decided for each poll, whether comments can be entered, depending on roles.
* (Tweak) Some strings were improved for better clarity.

#### 2.5.3.0
* (New) In each Democracy Poll edit page, it can be decided separately, whether administrators count for the pool of voters (bar graph), when they are selected. This provides additional flexibility for the visibility setup.
* (Tweak) The shortcode [foodle-link-democracy-poll] is no longer visible in Democracy Poll archives, as these archives provide a link anyway.
* (Tweak) Added classes 'foodle-link-shortcode' and 'foodle-link-shortcode-xx' with xx being the poll id to the [foodle-link-democracy-poll] output link.
* (Tweak) Added some robustness to the bar graph animation function.

#### 2.5.2.1
* (Fix) Fixed a bug introduced with the interactive comments tooltip: the safety query before deleting all comments of a poll is back.

#### 2.5.2.0
* (Tweak) The interactive tooltip display of poll comments is now also available on touch screens (just touch the green icon).
* (Fix) Added two missing CSS styles for the comments table in the back end.

#### 2.5.1.0
* (New) A comments table preview is being displayed interactively as a tooltip when hovering with the mouse over the related green icon, which indicates that comments are available for a poll.

#### 2.5.0.7
* (Fix) Make sure that the first ("original") use of each of both shortcodes, [democracy] and [foodle-democracy-poll-list-log], will stay as the first in the list to be properly used by shortcode [foodle-link-democracy-poll].
* (Tweak) Optimized the navigation tabs on the foodle admin page.

#### 2.5.0.6
* (Tweak) Bar graph visibility is now controlled as set in the Foodle settings like all other Foodle parts.
* (Tweak) CSS structures further improved.
* (Fix) A few strings improved.

#### 2.5.0.5
* (Tweak) Further CSS cleanup to cover "aggressive" themes.

#### 2.5.0.4
* (Tweak) Optimized the display logic of the 'so far no comments' message and some spacing with related CSS.

#### 2.5.0.3
* (Tweak) Optimized the display logic and text size of the new comment input title.

#### 2.5.0.2
* (Tweak) The title of both, the Foodle bar graph and the Foodle comments table, will only be removed, when inside the correct (!) Democracy textarea.

#### 2.5.0.1
* (Tweak) The participation rate bar graph will now update simultaneously when a vote is done or changed.
* (Fix) Corrected a string.

#### 2.5.0.0
* (New) A new shortcode [foodle-poll-bar-graph] to display the participation rate of individual polls by means of a bar graph.

#### 2.4.3.0
* (New) The visibility of the Foodle scroll up button can now be controlled in detail throughout front end and back end.
* (Tweak) Some structural improvements in the plugin files.

#### 2.4.2.2
* (Tweak) Scroll up button's hand symbol was corrected and enlarged a bit.
* (Fix) Scroll up button was lacking its help tooltip. Fixed.

#### 2.4.2.1
* (Tweak) The tips tab scroll up button was enhanced to a dynamic version and is now available everywhere in the Foodle admin pages and the Democracy admin pages.

#### 2.4.2.0
* (New) A new function was introduced: Smooth scrolling with various parameters also for administrator use in front end and back end.
* (New) The tips tab now contains top links to the different chapters (incl. a scroll up button) for overview and easy access to the numerous functions, which can also be considered as a list of contents.
* (Tweak) A few strings improved for better clarity.

#### 2.4.1.0
* (New) The use of id="self" for shortcodes in the Democracy textarea now works as well in Democracy archives, i.e. when displayed through shortcode [democracy_archives].
* (Tweak) Translation for role names is now available in Foodle tab 'Special Roles & Users' as well.
* (Tweak) A few message and stability improvements.
* (Fix) Under certain circumstances, when used more than once in one Democracy textarea, id="self" did not properly work. This was fixed.

#### 2.4.0.0
* (New) Introduced visibility management: In each Democracy Poll edit page, the poll-related visibility of Democracy Poll, Foodle and the poll's comments can be tailored in detail depending on the users' roles.
* (Tweak) Improved a few tooltips.
* (Tweak) A few other minor improvements and adaptations.

#### 2.3.7.6
* (New) In each Democracy Poll edit page, an icon will indicate whether a poll did already receive comments (directly under the icon indicating the IP storage).

#### 2.3.7.5
* (New) In the Democracy Poll's poll list, an icon will indicate whether a poll did already receive comments (directly under the icon indicating the IP storage).

#### 2.3.7.4
* (New) During formular edit in Democracy and Foodle, changed fields (incl. the first new answer) are marked golden for better overview.
* (Tweak) Minor improvements in the handling of the Democracy textarea input field.

#### 2.3.7.3
* (New) Add an admin button to delete all comments for a poll.

#### 2.3.7.2
* (Fix) Fix behaviour of backslash and backslash combinations in comments.

#### 2.3.7.1
* (Tweak) Further improved the handling of the Democracy textarea.

#### 2.3.7.0
* (New) Introduce a user template in the Foodle settings to define a default Democracy textarea for automated use.
* (New) Parameter 'self' is now available as valid input for the Democracy id in shortcodes 'foodle-comments' and 'foodle-link-democracy-poll' when used inside the Democracy Poll textarea.
* (Fix) Secure the handling of backslashes in the comments.
* (Fix) Fix a few formats.

#### 2.3.6.5
* (Fix) Optimize the use of single quotes in comments.

#### 2.3.6.4
* (Fix) Secure line breaks in comments.

#### 2.3.6.3
* (Fix) Comments are filtered in addition to enable the use of some special characters.

#### 2.3.6.2
* (Fix) Bug upon multiple comment edits on one page.

#### 2.3.6.1
* (Fix) Ensure a correct auto-scroll upon comment edit under multiple browsers/conditions.

#### 2.3.6.0
* (New) Added a new parameter ('edit_comments') to shortcode 'foodle-comments' to allow or prohibit users to edit their own comments (see the tips tab).

#### 2.3.5.0
* (New) In the shortcode usage list, the related page/post status is now indicated as well as whether a page/post is secured by a password.
* (New) Make sure that the shortcode usage will address all post statuses except 'inherit' (so far only 'publish' and 'private').
* (New) The search for shortcode usage is now performed as well upon Democracy polls being saved (so far only upon page/post save).

#### 2.3.4.3
* (Fix) Make sure that the shortcode usage also addresses private posts (so far only published ones).

#### 2.3.4.2
* (Tweak) A few smaller improvements including the search for shortcode uses, the democary poll edit page and some formats.

#### 2.3.4.1
* (Tweak) Replaced the column header term 'Delete' by a clipart in order to reduce the column width.

#### 2.3.4.0
* (New) Added a new parameter ('delete_comments') to shortcode 'foodle-comments' to allow or prohibit users to delete their own comments (see the tips tab).
* (Tweak) Added a few classes and ids for the Foodle comments table and its headlines (please consult the tips tab for details).

#### 2.3.3.1
* (Tweak) Added robustness for multiple uses of the same Foodle comments table inside and outside of the Democracy Poll window on one page.

#### 2.3.3.0
* (New) First headline of the Foodle comments table with the poll name will be removed when used inside the Democracy Poll window.

#### 2.3.2.2
* (Tweak) Some format optimizations in the Foodle comments table.
* (Info) Description for changes in version 2.3.1.2 was corrected (the new ID comes with underscores). Please see below.

#### 2.3.2.1
* (New) Updated the comment input headline to become a label for the textarea and indicating the poll's name.
* (Info) Description for changes in version 2.3.1.2 was updated. Please see below.

#### 2.3.2.0
* (Tweak) Display shortcode 'foodle-comments' only, if the poll id exists and if the current user's role relates to the poll's roles concerned.
* (Tweak) Display shortcode 'foodle-democracy-poll-list-log' only, if the current user's role relates to the poll's roles concerned (poll id check was existing before).

#### 2.3.1.2
* (Tweak) Adjusted some formats and added a few classes to have better CSS control over the new Foodle comments table (see the tips tab). Here's a brief list of the main additions: ID foodle-poll-comment-text changed to become a class instead and in parallel added ID foodle_poll_comment_text_X with X representing the related poll id; added Foodle comments table column classes foodle-comments-user, foodle-comments-date and foodle-comments-comment.

#### 2.3.1.1
* (Fix) Ensure correct use of $_POST for sites with more than one instance of shortcode 'foodle_comments'.

#### 2.3.1.0
* (New) Introduce parameter 'show_comments' for shortcode 'foodle-comments' in order to control the visibility of the comments.

#### 2.3.0.2
* (Fix) Corrected shortcode slug from foodle_comments to foodle-comments.

#### 2.3.0.1
* (Tweak) Make sure that shortcode 'foodle-comments' will work for logged-in users only.
#### 2.3.0.0
* (New) Introduced shortcode 'foodle-comments' to collect and display user comments related to individual polls. More details can be found in the Foodle tips tab.
* (Tweak) Following the new shortcode, in order to have more control over the page, the default value of class 'foodle-table-bottom-spacing' was reduced to 0px (60px before).

#### 2.2.0.5
* (Tweak) The role names will now be translated (as far as available) at selection as roles concerned for each Foodle.

#### 2.2.0.4
* (Fix) Corrected the behaviour of the Special Roles & Users table (when adding and deleting lines).
* (Tweak) A few optimizations in back end CSS.

#### 2.2.0.3
* (Fix) Minor improvement regarding the back end Foodle status messages.

#### 2.2.0.2
* (Fix) A micro bug fix.

#### 2.2.0.1
* (Fix) A minor bug fix.

#### 2.2.0.0
* (New) Introduced a role selection per Foodle in order to determine the related roles concerned (e.g. for reminders). No selection = all roles are concerned for the Foodle (for backward compatibility).

#### 2.1.7.0
* (New) Foodle front end tooltips can be switched on and of in the foodle settings (this does not influence the administrator's individual use of the tooltip function provided by Foodle).

#### 2.1.6.1
* (New) Added a front end tooltip to better explain the Foodle table download function.
* (Fix) Some format corrections.

#### 2.1.6.0
* (New) Introduced a button underneath the Foodle table to download the related table to Excel format (Beta).

#### 2.1.5.2
* (Fix) Corrected handling of name attributes containing spaces.

#### 2.1.5.1
* (Fix) Fixed the handling of certain name attributes in the user profile.

#### 2.1.5.0
* (New) In the meta fields definition, the link reference to an existing field in the user profile can now be either an id (as before) or a name.
* Thorough test with WordPress 6.4 version.

#### 2.1.4.3
* (Fix) Format correction in the Foodle table for certain answer list configurations (answerlist="true").
* (Tweak) Adapted headline for the Foodle settings.

#### 2.1.4.2
* (New) In the Foodle settings, protected settings (not able to be delegated to other roles) will be marked with a red lock.

#### 2.1.4.1
* (Tweak) In the Foodle settings, either vote time is disabled, if the related vote date is not checked.

#### 2.1.4.0
* (New) Added a setting to determine, whether the vote date and vote time to be displayed for selected special viewers and/or administrators.

#### 2.1.3.2
* (Tweak) The columns' sum content remark at the Foodle table top left does not appear with a Foodle table setting 'answerlist="true"'.

#### 2.1.3.1
* (Tweak) Setting added to select whether the voters' valid email link in the Foodle table shall be visible for administrators and/or non-administrators.

#### 2.1.3.0
* (New) Added voters' valid email link in the Foodle table for administrators.
* Thorough test with WordPress 6.3 version.

#### 2.1.2.1
* (New) Button for orphaned metafield data deletion is only activated if such data is existing in the database.

#### 2.1.2.0
* (Tweak) Shortcode [foodle-show-extra-fields] display will be visible for logged-in users only.

#### 2.1.1.0
* (New) Added a button to trigger the shortcode usage update manually.

#### 2.1.0.0
* (New) Append democracy_q database by column 'in_foodles' to be able to track Foodle shortcode usage.
* (New) With each page/post save, update democracy_q database with shortcode usage information (correctly now for [democracy] and new for [foodle-for-democracy-poll-list-log]).
* (New) New tab added to dispay the Democracy shortcode usage and Foodle shortcode usage in pages/posts for each Democracy Poll id.
* (Tweak) Introduce option 'foodle_version' to better track updates (also through FTP) and necessary adaptations thereupon.
* (Fix) A few minor optimizations here and there.

#### 2.0.0.5
* (Fix) Corrected some minor formatting.

#### 2.0.0.4
* (Fix) Corrected behaviour with some default settings.
* (Fix) Corrected behaviour with admin menu colors in some isolated cases.

#### 2.0.0.3
* (Fix) Corrected an error on the vote expiry setting introduced with version 2.0.0.0.

#### 2.0.0.2
* (New) The Foodle title setting has been added to the administrator privileges.
* (Tweak) Improved display format of the role allowances setting.

#### 2.0.0.1
* (Fix) Correction of a string with functional influence.

#### 2.0.0.0
* (New) Allow other user roles to manage Foodle (like existing for Democracy). The roles' allowances can be tailored as needed in the Foodle settings. Some settings will remain an administrator privilege (post exclusion, roles/allowances and vote expiry).
* (New) In the metafile definition tab's drop-down of existing metafiles, 'RECOVER' entries appear for recovery of orphaned Foodle field names with still existing data in the database.
* (New) Still existing data in the database for orphaned metafield names can be deleted, if not recovered through the above new function.
* (Tweak) Upon pressing the 'Delete orphaned metafiled entries' button, a confirm popup will explain how to recover still existing data before to really delete it.
* (Fix) A few minor code and string improvements plus some fixes for further stability.

#### 1.9.1.2
* (Fix) Check and correct for admin capablity 'manage-foodle' as re-activiation of plugins will obviously not run the plugin's own activation function (to deactivate and then activate the plugin again would accomplish the same).

#### 1.9.1.1
* (New) Administrator can see the Foodle metafields in the user profiles, even if switched off for the users (then marked for the administrator by a red dashed border).
* (New) Introduced Foodle menu and submenus in the admin menu toolbar. Can be switched on and off in the Foodle settings.
* (New) Introduced capability 'manage_foodle' to prepare future functionality.
* (Tweak) Added a link to the user profile in the extra metafield shortcode.
* (Tweak) Added CSS classes 'foodle-extra-button' and 'foodle-extra-date-delete' to complete the 'foodle-extra-...' CSS classes.
* (Fix) One string replaced.

#### 1.9.0.0
* (New) Shortcode to access the Foodle metafields anywhere in the front end.
* (New) Access to the Foodle metafields in the user profile can be switched off in the Foodle settings.
* (Tweak) Introduced a number of CSS classes to controll the front end appearance of the Foodle metafields.
* (Fix) A number of small optimizations and text corrections.

#### 1.8.8.1
* (Fix) Avoid warnings in non-admin area.

#### 1.8.8.0
* (Tweak) For the Foodle admin menu color input: show color preview and limit input to hex characters.
* (Fix) Allow to delete a 'foodle-date' type input.

#### 1.8.7.7
* (Tweak) Safety queries (confirmations) before saving can now be deactivated.
* (Fix) A few minor corrections and improvements.

#### 1.8.7.6
* (Tweak) A few more confirmation queries.
* (Tweak) A few text corrections.

#### 1.8.7.5
* (Tweak) Enhanced the messaging/information system of Foodle.
* (Tweak) Improved code robustness.

#### 1.8.7.4
* (Tweak) Just to avoid misunderstandings: two WARNINGs changed to INFOs, one WARNING changed to ERROR.

#### 1.8.7.3
* (New) Added graphical information in each Democracy poll edit page, whether IP storage is switched on or off in each poll.
* (Tweak) The 'foodle-date' input now prevents ANY key.

#### 1.8.7.2
* (Fix) Fixed an HTML id conflict.

#### 1.8.7.1
* (Fix) Existing fields were not always deactivated (error introduced by last version) due to a bug.

#### 1.8.7.0
* (New) Introduced new input type 'foodle-date' to control date input formats based on the format stored in foodle settings.

#### 1.8.6.2
* (Tweak) A few improvements with messages and confirmations.

#### 1.8.6.1
* (Tweak) Added tooltip warning for metafield entry deletion in database.
* (Fix) Slightly changed tooltip warning position to avoid flickering at right borders.

#### 1.8.6.0
* (New) Introducing metafield HTML input types to format the input in the user profile.
* (New) Option to delete orphaned own metafields still stored in the database.
* (Fix) Improved a number of original strings and their German translations.

#### 1.8.5.2
* (Fix) Format of FAQs in help tab corrected.

#### 1.8.5.1
* (New) Show FAQs in help tab.

#### 1.8.5.0
* (New) Warning in Democracy and Foodle before leaving the page when input fields or seletions were edited without saving (does not work on IOS).

#### 1.8.4.0
* (New) Enable/Disable fields for selection as left hand category column in the Foodle table. Therefore, the metafield definition was slightly rearranged.
* (Tweak) Some texts were improved for more clarity.
* (Tweak) Democracy and Foodle will be displayed together in the Wordpress settings submenu.

#### 1.8.3.0
* (Fix) Tested and updated to work with WordPress 6.2 version.

#### 1.8.2.5
* (Fix) Corrected an error introduced with version 1.8.2.4.

#### 1.8.2.4
* (New) Added graphical information in the Democracy poll list, whether IP storage is switched on or off in each poll.

#### 1.8.2.3
* (Tweak) Added a few tooltips and a bit of formatting.

#### 1.8.2.2
* (Fix) Ensure that shortcodes (e.g. [foodle-link-democracy-poll]) are also executed within [democracy_archives].
* (Tweak) The string "From posts" in the [democracy_archives] shortcode was modified and can now be translated.
* (Tweak) Some further optimizations in overall formatting and in marking of own votes.
* (Tweak) Added CSS class 'foodle-reminder-email-area'.

#### 1.8.2.1
* (Tweak) A number of formatting improvements.

#### 1.8.2.0
* (New) Added notifications when Democracy Poll database logging is switched off and Foodle can therefore not work.
* (Tweak) Added a button to move to the Foodle settings within a poll admin page.

#### 1.8.1.0
* (Tweak) Further optimization of IP delete function per poll.

#### 1.8.0.1
* (Fix) A minor language correction.

#### 1.8.0.0
* (New) Allow to delete the stored IP adresses of individal polls upon vote. This will preserve the full functionality even when some voters share the same IP address. Foodle still requires the Democracy setting for storing of IP addresses to be selected!

#### 1.7.3.2
* A few CSS optimizations for CSS class 'foodle-link-button'.

#### 1.7.3.1
* A few CSS optimizations.

#### 1.7.3.0
* Code optimization to avoid PHP warnings under certain circumstances.
* Introduced new CSS class "foodle-sort-is" to accompany existing CSS class "foodle-sort-button" (both initially now on "white-space: nowrap;")

#### 1.7.2.1
* Minor typo incl. language file corrections.

#### 1.7.2
* Small improvement to front end CSS in order to work with more themes instantly.
* Added a few CSS classes within the Foodle table for easier access.
* Thorough test with WordPress 6.1.1 version.

#### 1.7.1
* Inserted an explanatory remark in each Democracy Poll edit page for the multiple answers option.

#### 1.7.0
* A shortcode was added to inhibit the display of certain Foodle IDs in a Democracy Poll archive shortcode.
* Thorough test with WordPress 6.0.2 version.

#### 1.6.0
* Optimized sorting algorithm for metafields sorting, since correct sorting was prevented under certain conditions.
* Make sure to have no line starting with spaces!
* Thorough test with WordPress 6.0.1 version.

#### 1.5.6
* Optimized HTML textarea behaviour with line breaks (metafields sorting), occurring under certain conditions.
* Make sure to have no line starting with spaces!
* Thorough test with WordPress 5.9.3 version.

#### 1.5.5.7
* Corrects an AJAX-error, introduced with version 1.5.5.5, which - in some cases - avoided the output upon an AJAX call.

#### 1.5.5.6
* Further SQL optimization.

#### 1.5.5.5
* Avoid any output if poll (referred to in the shortcode) does not exist.
* Some SQL optimizations.

#### 1.5.5.4
* Added a hint whether marked voters are counted in the answer column sums or not.
* Compatibility improvement #9 for PHP 8.0.
* Some CSS improvements.

#### 1.5.5.3
* Improved tick image and size.
* Improved Foodle table background.

#### 1.5.5.2
* Improved category counting behaviour and CSS color scheme in a first-com/first-serve scenario.
* Compatibility improvement #8 for PHP 8.0.

#### 1.5.5.1
* Corrected: Ensure marked users NOT to be counted by default.

#### 1.5.5.0
* For each individual poll, it can be decided, whether to count a marked voter both, in the total count per answer column and in a first-come-first-serve answer.
* Added CSS class 'foodle-cell-is-marked-in' for the cells mith marked user names being counted in the Foodle table.

#### 1.5.4.1
* Corrected location of a translation string.

#### 1.5.4.0
* Added to display "Unknown User" when voting user is not known in the database.
* Compatibility improvement #7 for PHP 8.0.

#### 1.5.3.0
* Tested ok with WordPress 5.8.
* Added links in the help-tabs to plugin settings.

#### 1.5.2.0
* Foodle table headline text is now part of the Foodle settings.
* Missing help translation string added and linked to settings.

#### 1.5.1.0
* Parameter 'status' added in shortcode 'foodle-link-democracy-poll' to select link button display when 'logged-in' and/or 'not-logged-in' as comma-separated list.

#### 1.5.0.0
* Democracy Poll shortcode now allows shortcode usage inside its own text field (underneath the very poll).
* New parameter 'horizontal' added to shortcode 'foodle-link-democracy-poll' for button alignment (left, center, right).
* Shortcode 'foodle-link-democracy-poll' now accepts 'self' as id content for usage inside the Democracy Poll's own text field (located underneath the very poll).
* Added related CSS class 'foodle-link-button' for the button used by shortcode 'foodle-link-democracy-poll'.
* With the above, a usage like [foodle-link-democracy-poll id="self" not_same="true" verbose="false" horizontal="center"] could be interesting.
* Some still missing text and messages wrapped by <code><div></div></code>.

#### 1.4.9.3
* Avoid to offer any existing user meta with array content for field selection.
* Added parameter 'verbose' to shortcode [foodle-link-democracy-poll].
* Some text and messages wrapped by <code><div></div></code>.
* Updated refresh button design.

#### 1.4.9.2
* Compatibility improvement #6 for PHP 8.0.

#### 1.4.9.1
* Correction of refresh button placement when multiple result displays are shown on one page/post.

#### 1.4.9.0
* Added an optional AJAX refresh button in both, the results display before and after voting. Both options can be selected individually for each poll id in the related Democracy Poll admin page.
* Added related CSS class 'democracy-refresh-button'. However, the button uses CSS class 'dem-button' as well and therefore follows the Democracy CSS settings - if not otherwise decided.
* Compatibility improvement #5 for PHP 8.0.
* Minor code and format improvements.

#### 1.4.8.1
* Added CSS classes 'democracy-voted' and 'democracy-not-voted' to the existing 'democracy' CSS class and CSS class 'democracy-your-vote' inside the poll results for the text indicating the users votes - all three to be able to differentiate for CSS use.

#### 1.4.8.0
* Added CSS classes 'democracy-voting' and 'democracy-results' to the existing 'democracy' CSS class in order to be able to differentiate for CSS use.

#### 1.4.7.0
* As the main shortcode was designed (and only makes sense) for registered users and registered voters only, it will now be disabled for other purposes.
* All other functions work regardless this necessary restriction.

#### 1.4.6.0
* Compatibility improvement #4 for PHP 8.0.
* Code structure and robustness further improved.
* CSS class 'foodle-statistics-check-table' added for the related dashboard widget / shortcode.

#### 1.4.5.0
* Compatibility improvement #3 for PHP 8.0.
* Better cross-browser design compatibility (e.g. IE, Safari, Firefox).

#### 1.4.4.0
* A few format adaptations and code improvements.

#### 1.4.3.1
* Table width behaviour and table column width behaviour - while moving a row - was 'beautified'.

#### 1.4.3.0
* Compatibility improvement #2 for PHP 8.0.
* Corrected behaviour during new user registration.
* Improved recognition of invalid user metafields in the user profile

#### 1.4.2.0
* Improved behaviour in Foodle check (dashboard widget & shortcode) to handle polls without responses so far.

#### 1.4.1.0
* Compatibility improvement #1 for PHP 8.0.

#### 1.4.0.2
* Ensure that jquery-ui-sortable is active and don't rely that other acctive plugins did this job already.

#### 1.4.0.1
* Avoid undefinded message for 'is_plugin_active()' under certain conditions (controlling dependency between Foodle and Democracy Poll).

#### 1.4.0.0
* Foodle's back end tooltips (Help & Warning) are now available in the front end (and the back end) for anywhere-use by the administrator.
* Foodle's individual back end CSS and back end javascript/jQuery are now limited to the Foodle admin pages to avoid unnecessary loading elsewhere.
* A few format adaptations in the back end.

#### 1.3.1.0
* Back end manual row moving (for sorting) now works on touchscreens as well (Touch Punch).
* Inadvertent scroll-up upon row moving is being prevented - even for newly added (and not yet saved) rows.
* Row swapping is initiated as soon as the pointer hovers above another row.
* Minor mouse pointer corections.

#### 1.3.0.0
* In the metafield definition table, rows can now be dragged manually to generate a new sorting order.
* In the same manner, the Foodle user capabilities table can be sorted manually as well.
* A few jQuery use improvements.

#### 1.2.3.0
* Further improved timing of initialization events (user_meta, shortcodes, and so on).
* Reduced javascript output size by combining some elements.
* Avoid unnecessary duplication of output.

#### 1.2.2.1
* Logic improvements to avoid unnecessary function calls.
* A few page format enhancements, e.g. with solo="true", 'foodle_table_top_spacing' is no longer used in order to improve administrator layout control.

#### 1.2.2.0
* New shortcode to display content depending on roles. Can e.g. be used to display the Democracy Poll archive or certain polls for selected roles only. Can as well be used for anything in your site.

#### 1.2.1.0
* AJAX improved to avoid potential conflicts with other plugins.

#### 1.2.0.1
* Some explaining strings still needed to be updated following the big move in 1.2.0.0.

#### 1.2.0.0
* Full shortcode flexibility added (thus improving vs. 1.1.6.0), including several Foodle shortcodes with individual parameters for one Democracy Poll on the same page/post.
* Individual Foodle AJAX parameters on the front end are now stored in user-meta in order to avoid any potential conflicting scenarios.
* Added CSS classes 'foodle_democracy_top_spacing' and 'foodle-table-headline'.
* Format improvements in the email reminder area and the Foodle table area.
* The shortcode parameter 'solo="true"' will not only switch off the email reminder area and the headline above the Foodle table but the date column as well, if hidden (this column is hidden and only visible for selected users, when 'show_date="false"').
* Minor code and stability improvements.

#### 1.1.7.0
* Small AJAX bug corrected (introduced with 1.1.6.0).

#### 1.1.6.0
* Several Democracy Poll shortcodes and several related Foodle shortcodes on the same page/post are possible now. However, several Foodle shortcodes for the same poll id will further not be allowed for the sake of the dynamic AJAX interaction. But - if really needed - you may choose to switch AJAX off on such pages/posts (see the Foodle Settings).
* A number of further CSS classes added (see the tips tab) for more administrator design control.

#### 1.1.5.0
* Format error in email-reminder-area corrected.
* Foodle table (column-width) optimized for columns with no responses so far.
* Potential division-by-zero error removed.
* Added CSS class 'foodle-button'.
* Minor improvements.

#### 1.1.4.0
* A few visibility improvements.

#### 1.1.3.0
* Minor adjustments and stability enhancements.

#### 1.1.2.0
* A few strings precised and German translations adapted.
* Position of donation button moved to help tabs.
* Foodle admin footer beautified.

#### 1.1.1.0
* Enhanced check of regular expressions incl. error display upon form submit.
* Strings further optimized and German translation completed.

#### 1.1.0.9
* Missing translation strings completed.

#### 1.1.0.8
* Optimized input validation including Regular Expressions.
* Optimized a few strings.

#### 1.1.0.7
* Page format error corrected. Was introduced with 1.1.0.6 unintentionally.

#### 1.1.0.6
* Previous reminders are shown as well for closed polls or polls, where reminders are switched off.
* Display optimization for answers marked radio ('••') when in radio polls anyway.

#### 1.1.0.5
* Bug in statistics for email reminders corrected.

#### 1.1.0.4
* Added tips tab content: How to handle own CSS styles for the Democracy Poll and Foodle front end.
* Email placeholder added: {user-login}.

#### 1.1.0.3
* Activation conditions checks upon plugin activation and during operation were optimized.
* Minor enhancements in the tips tab.

#### 1.1.0.2
* Minor tips table and CSS adjustments.

#### 1.1.0.1
* Tested ok with WordPress 5.7.1.

#### 1.1.0.0
* Added Democracy Poll enhancement to allow mixed polls (checkboxes and radiobuttons in one poll).
* Added Regular Expressions to control user profile fields.
* Added full control of categories per poll from within the Democracy Poll edit screen.
* Added further Foodle parameter settings.

#### 1.0.0.0
* First stable version with all initial features.
