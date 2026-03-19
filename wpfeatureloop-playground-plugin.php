<?php
/**
 * Plugin Name: WPFeatureLoop Playground Demo
 * Description: Demo plugin for testing WPFeatureLoop in WordPress Playground.
 * Version: 1.0.0
 * Author: WPFeatureLoop
 * Author URI: https://wpfeatureloop.com
 * License: GPL-2.0-or-later
 */

if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/vendor/autoload.php';

// Initialize SDK with values from WordPress options (set by Blueprint via setSiteOptions)
add_action('init', function () {
    $public_key = get_option('wfl_public_key', '');
    $project_id = get_option('wfl_project_id', '');

    if ($public_key && $project_id) {
        \WPFeatureLoop\Client::init($public_key, $project_id, [
            'language' => 'en',
        ]);
    }
});

// Register admin menu page
add_action('admin_menu', function () {
    add_menu_page(
        'WPFeatureLoop',
        'WPFeatureLoop',
        'manage_options',
        'wpfeatureloop-demo',
        'wfl_demo_render_page',
        'dashicons-feedback',
        30
    );
});

// Render the admin page
function wfl_demo_render_page()
{
    $project_id = get_option('wfl_project_id', '');
    ?>
    <div class="wrap" style="max-width: 800px;">
        <div style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-radius: 12px; padding: 32px; margin: 20px 0 28px; color: #fff;">
            <h1 style="color: #fff; font-size: 22px; margin: 0 0 6px; padding: 0;">
                Live Playground
            </h1>
            <p style="color: #94a3b8; margin: 0 0 24px; font-size: 14px;">
                This is a sandbox environment pre-configured with your project.
            </p>
            <div style="background: rgba(255,255,255,0.08); border-radius: 10px; padding: 20px;">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 24px; background: rgba(59,130,246,0.3); color: #93c5fd; border-radius: 6px; font-size: 12px; font-weight: 600;">1</span>
                        <p style="margin: 0; color: #e2e8f0; font-size: 14px;"><strong>Submit a feature request</strong> <span style="color: #94a3b8;">— use the form below</span></p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 24px; background: rgba(59,130,246,0.3); color: #93c5fd; border-radius: 6px; font-size: 12px; font-weight: 600;">2</span>
                        <p style="margin: 0; color: #e2e8f0; font-size: 14px;"><strong>Check your dashboard</strong> <span style="color: #94a3b8;">— it will appear in the Inbox</span></p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 24px; background: rgba(59,130,246,0.3); color: #93c5fd; border-radius: 6px; font-size: 12px; font-weight: 600;">3</span>
                        <p style="margin: 0; color: #e2e8f0; font-size: 14px;"><strong>Vote on it</strong> <span style="color: #94a3b8;">— see how voting works</span></p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 24px; background: rgba(59,130,246,0.3); color: #93c5fd; border-radius: 6px; font-size: 12px; font-weight: 600;">4</span>
                        <p style="margin: 0; color: #e2e8f0; font-size: 14px;"><strong>Leave a comment</strong> <span style="color: #94a3b8;">— reply from your dashboard</span></p>
                    </div>
                </div>
            </div>
        </div>

        <?php
        try {
            $client = \WPFeatureLoop\Client::getInstance($project_id);
            if ($client) {
                echo $client->renderWidget();
            } else {
                echo '<div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 16px 20px; color: #991b1b; font-size: 14px;">Widget not configured. Make sure the public key and project ID are set.</div>';
            }
        } catch (\Exception $e) {
            echo '<div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 16px 20px; color: #991b1b; font-size: 14px;">Error: ' . esc_html($e->getMessage()) . '</div>';
        }
        ?>
    </div>
    <?php
}
