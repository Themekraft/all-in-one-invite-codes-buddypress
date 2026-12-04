<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$all_in_one_invite_codes_mail_templates = get_option( 'all_in_one_invite_codes_mail_templates' )
 ?>
<style>

    .bf-alert.success {
        color: #3c763d;
        background-color: #dff0d8;
        border-color: #d6e9c6;}
    .bf-alert {
        display: block;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid rgba(0,0,0,0.1);
        background-color: #fff;
    }
    .bf-alert.error {
        background-color: #f2dede;
        color: #a94442;
        border-color: #ebccd1;
    }
    #send-invite-aioic input.error {
        border: 1px solid red;
    }
    #send-invite-aioic label.error {
        color: red;
    }


</style>
<?php $all_in_one_invite_codes_buddypress = get_option('all_in_one_invite_codes_buddypress');
$create_invites_restricted =  isset($all_in_one_invite_codes_buddypress['restrict_create_invites']) ? $all_in_one_invite_codes_buddypress['restrict_create_invites'] === 'enabled' ? true : false : false;
?>
<?php if ($create_invites_restricted == false) : ?>
    <div id="aioic_form_hero" class="the_buddyforms_form ">
        <div class="" id="form_message_aioic"></div>
        <div class="form_wrapper clearfix">
            <h2 class="screen-heading general-settings-screen">
                <?php esc_html_e( 'Send Invites', 'all-in-one-invite-codes-buddypress' ); ?>
            </h2>

            <p class="info invite-info">
                <?php esc_html_e( 'Invite non-members to create an account. They will receive an email with a link to register.', 'all-in-one-invite-codes-buddypress' ); ?>
            </p>

            <form action="<?php echo esc_url( bp_displayed_user_domain() . '/all-in-one-invite-codes/multiple-invites/' ); ?>" method="post"  class="" id="send-invite-aioic">
                <input type="hidden" name="action" value="aioic_send_multiple_invites">
                <?php wp_nonce_field( 'buddyforms_form_nonce', '_wpnonce', true, true ) ;?>
                <table class="aioci-invite-settings bp-tables-user" id="<?php echo esc_attr( 'member-invites-table' ); ?>">
                    <thead>
                    <tr>
                        <th class="title"><?php esc_html_e( 'Recipient Name', 'all-in-one-invite-codes-buddypress' ); ?></th>
                        <th class="title"><?php esc_html_e( 'Recipient Email', 'all-in-one-invite-codes-buddypress' ); ?></th>
                        <th class="title"><?php esc_html_e( 'Invites Amount', 'all-in-one-invite-codes-buddypress' ); ?></th>

                        <th class="title actions"></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php
                    $raw = apply_filters( 'bp_invites_member_default_invitation_raw', 1 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- BuddyBoss Platform hook: this screen mirrors BuddyBoss' Send Invites template and honors its filter.
                    for ( $i = 0; $i < $raw; $i++ ) {
                        ?>


                        <tr>
                            <td class="field-name">
                                <input required="true" type="text" name="invitee[<?php echo (int) $i; ?>][]" id="invitee_<?php echo (int) $i; ?>_title"  class="invites-input"/>
                            </td>
                            <td class="field-email">
                                <input required="true" type="email" data-rule-aioic-email="true" name="email[<?php echo (int) $i; ?>][]" id="email_<?php echo (int) $i; ?>_email" value="<?php echo esc_attr( '' ); ?>" class="invites-input" <?php bp_form_field_attributes( 'email' ); ?>/>
                            </td>
                            <td class="field-amount">
                                <input required="true"type="number" name="invite_amount[<?php echo (int) $i; ?>][]" id="invite_amount_<?php echo (int) $i; ?>_invite_amount" value="<?php echo esc_attr( '' ); ?>" class="invites-input" <?php bp_form_field_attributes( 'email' ); ?>/>
                            </td>

                            <td class="field-actions">
                                <span class="field-actions-remove"><i class="bb-icon bb-icon-close"></i></span>
                            </td>
                        </tr>

                    <?php }; ?>
                    <tr>
                        <td class="field-name" colspan="3">
                        </td>
                        <td class="field-actions-last" colspan="">
                            <span class="field-actions-add"><i class="bb-icon bb-icon-plus"></i></span>
                        </td>
                    </tr>

                    </tbody>
                </table>

                <div id="tk_all_in_one_invite_code_send_invite_form">

                    <p><?php esc_html_e('Subject:', 'all-in-one-invite-codes-buddypress'); ?> <input type="text" id="tk_all_in_one_invite_code_send_invite_subject" name="aioic_bp_subject"
                                                                                             value="<?php echo empty( $all_in_one_invite_codes_mail_templates['subject'] ) ? '' : esc_attr( $all_in_one_invite_codes_mail_templates['subject'] ); ?>">
                    </p>
                    <p><?php esc_html_e('Message Text:', 'all-in-one-invite-codes-buddypress'); ?> <textarea cols="70" rows="5"
                                                                                                     id="tk_all_in_one_invite_code_send_invite_message_text"
                                                                                                     name="aioic_bp_body">
                    <?php echo empty( $all_in_one_invite_codes_mail_templates['message_text'] ) ? '' : esc_textarea( $all_in_one_invite_codes_mail_templates['message_text'] ); ?></textarea>
                    </p>
                    <input type="submit" name="aioic-invite-submit" id="submit"  value="<?php esc_attr_e('Send Invites', 'all-in-one-invite-codes-buddypress'); ?>" class="aioic_submit">
                </div>




            </form>
        </div>
    </div>
<?php else: ?>
    <?php esc_html_e( 'Create  Multiple Invite Codes has been disabled. Contact the Administrator.', 'all-in-one-invite-codes-buddypress' ); ?>

<?php endif ?>




