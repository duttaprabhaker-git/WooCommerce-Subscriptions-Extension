<?php
if (!defined('ABSPATH')) exit;

class WC_Subscriptions_Extension {

    public function __construct() {
        add_action('woocommerce_subscription_status_updated', [$this, 'handle_status_change'], 10, 3);
    }

    public function handle_status_change($subscription, $new_status, $old_status) {
        if ($new_status === 'active') {
            $user_id = $subscription->get_user_id();
            $user = get_userdata($user_id);

            wp_mail(
                $user->user_email,
                "Your Subscription is Active 🎉",
                "Hi " . $user->display_name . ",\n\nYour subscription has been activated successfully!"
            );
        }

        if ($new_status === 'cancelled') {
            $admin_email = get_option('admin_email');
            wp_mail(
                $admin_email,
                "Subscription Cancelled",
                "A subscription was cancelled. ID: " . $subscription->get_id()
            );
        }
    }
}
