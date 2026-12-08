<?php
/**
 * Playlist Behavior card: autoplay-next and which item the playlist opens
 * on. start_item is whole-field pro (disabled + gem icon), same lock shape
 * as the player screen's _seek_time row - see edit-section-advanced.php.
 *
 * @var int $post_id Current playlist ID, 0 for a brand-new one.
 */
if (!defined('ABSPATH')) {
  exit;
}
?>
<?php
$switch_label      = __('Autoplay Next Item', 'vapfem');
$switch_name       = '_playlist_autoplay_next';
$switch_value      = leanpl_admin_new_playlist_value('_playlist_autoplay_next', $post_id);
$switch_show_if    = null;
$switch_show_if_on = null;
include LEANPL_DIR . '/includes/admin-new/partials/shared/field-switch.php';
?>

<?php $edit_start_item_locked = leanpl_admin_new_playlist_is_locked('_playlist_start_item'); ?>
<div class="lpl-box-border lpl-w-full lpl-h-fit lpl-shrink-0 lpl-flex lpl-flex-row lpl-gap-0 lpl-justify-between lpl-items-center<?php echo $edit_start_item_locked ? ' lpl-cursor-pointer' : ''; ?>"<?php echo $edit_start_item_locked ? ' onclick="openUpgradeModal()" data-upgrade-source="playlist-start-item"' : ''; ?>>
  <div class="lpl-box-border lpl-w-fit lpl-shrink-0 lpl-h-fit lpl-flex lpl-flex-row lpl-gap-[6px] lpl-justify-start lpl-items-center">
    <div class="lpl-text-[13px]/[normal] lpl-box-border lpl-text-[#000000] lpl-font-semibold lpl-text-left [white-space:nowrap]">
      <?php esc_html_e('Start On Item', 'vapfem'); ?>
    </div>
    <?php if ($edit_start_item_locked) : ?>
      <?php echo \LeanPL\Admin_New\Admin_New_Icons::get('gem'); ?>
    <?php endif; ?>
  </div>
  <input type="number" <?php if (!$edit_start_item_locked) : ?>name="_playlist_start_item"<?php endif; ?>
    value="<?php echo esc_attr(leanpl_admin_new_playlist_value('_playlist_start_item', $post_id)); ?>" min="1" step="1"
    <?php if ($edit_start_item_locked) : ?>disabled<?php endif; ?>
    class="lpl-w-[140px] lpl-h-[36px]" />
</div>

<?php
// Listen in order: visitors can't pick tracks, play starts at item 1 and
// always moves on. field-switch.php has no locked mode, so the locked row
// is drawn here: same switch look, drawn off, no hidden input (nothing to
// save), the whole row opens the upgrade popup like Start On Item above.
$edit_in_order_locked = leanpl_admin_new_playlist_is_locked('_playlist_listen_in_order');
?>
<div class="lpl-box-border lpl-w-full lpl-h-fit lpl-shrink-0 lpl-flex lpl-flex-col lpl-gap-[6px]">
  <?php if ($edit_in_order_locked) : ?>
    <div class="lpl-box-border lpl-w-full lpl-h-fit lpl-shrink-0 lpl-flex lpl-flex-row lpl-gap-0 lpl-justify-between lpl-items-center lpl-cursor-pointer" onclick="openUpgradeModal()" data-upgrade-source="playlist-listen-in-order">
      <div class="lpl-box-border lpl-w-fit lpl-shrink-0 lpl-h-fit lpl-flex lpl-flex-row lpl-gap-[6px] lpl-justify-start lpl-items-center">
        <div class="lpl-text-[13px]/[normal] lpl-box-border lpl-text-[#000000] lpl-font-semibold lpl-text-left [white-space:nowrap]">
          <?php esc_html_e('Listen In Order', 'vapfem'); ?>
        </div>
        <?php echo \LeanPL\Admin_New\Admin_New_Icons::get('gem'); ?>
      </div>
      <div role="switch" aria-checked="false" aria-disabled="true"
        class="lpl-box-border lpl-w-[40px] lpl-shrink-0 lpl-h-[23px] lpl-flex lpl-flex-row lpl-gap-0 lpl-p-[2px] lpl-justify-start lpl-items-center lpl-bg-line-strong lpl-rounded-[12px]">
        <div class="lpl-box-border lpl-w-[19px] lpl-shrink-0 lpl-h-[19px] lpl-flex lpl-flex-row lpl-gap-0 lpl-justify-start lpl-items-start lpl-bg-[#FFFFFF] lpl-rounded-[10px]"></div>
      </div>
    </div>
  <?php else : ?>
    <?php
    $switch_label      = __('Listen In Order', 'vapfem');
    $switch_name       = '_playlist_listen_in_order';
    $switch_value      = leanpl_admin_new_playlist_value('_playlist_listen_in_order', $post_id);
    $switch_show_if    = null;
    $switch_show_if_on = null;
    include LEANPL_DIR . '/includes/admin-new/partials/shared/field-switch.php';
    ?>
  <?php endif; ?>
  <div class="lpl-text-[12px]/[normal] lpl-box-border lpl-text-label-secondary lpl-font-normal lpl-text-left">
    <?php esc_html_e('Visitors can\'t pick a track from the list. Plays every track from the first one, so Autoplay Next Item and Start On Item are skipped while this is on.', 'vapfem'); ?>
  </div>
</div>
