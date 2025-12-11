<?php
/**
 * Frontend Widget Template
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$widget_position = isset($settings['widget_position']) ? $settings['widget_position'] : 'floating';
?>

<div id="atk-widget" class="atk-widget atk-widget-<?php echo esc_attr($widget_position); ?>" role="complementary" aria-label="<?php esc_attr_e('Accessibility Toolkit', 'midgardsson-accessibility-toolkit'); ?>">
    <button class="atk-toggle-button" aria-expanded="false" aria-controls="atk-panel" aria-label="<?php esc_attr_e('Open Accessibility Toolkit', 'midgardsson-accessibility-toolkit'); ?>">
        <svg class="atk-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24" height="24" aria-hidden="true">
            <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9H15V22H13V16H11V22H9V9H3V7H21V9Z"/>
        </svg>
        <span class="atk-icon-text" aria-hidden="true">♿</span>
    </button>

    <div id="atk-panel" class="atk-panel" aria-hidden="true">
        <div class="atk-panel-header">
            <h2><?php esc_html_e('Accessibility Options', 'midgardsson-accessibility-toolkit'); ?></h2>
            <button class="atk-close-button" aria-label="<?php esc_attr_e('Close Accessibility Toolkit', 'midgardsson-accessibility-toolkit'); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                    <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                </svg>
            </button>
        </div>

        <div class="atk-panel-content">
            <!-- Font Size Controls -->
            <div class="atk-control-group">
                <label class="atk-control-label"><?php esc_html_e('Font Size', 'midgardsson-accessibility-toolkit'); ?></label>
                <div class="atk-button-group">
                    <button class="atk-btn atk-btn-decrease" data-action="decrease-font" aria-label="<?php esc_attr_e('Decrease font size', 'midgardsson-accessibility-toolkit'); ?>">
                        <span aria-hidden="true">A-</span>
                    </button>
                    <button class="atk-btn atk-btn-reset" data-action="reset-font" aria-label="<?php esc_attr_e('Reset font size', 'midgardsson-accessibility-toolkit'); ?>">
                        <span aria-hidden="true">A</span>
                    </button>
                    <button class="atk-btn atk-btn-increase" data-action="increase-font" aria-label="<?php esc_attr_e('Increase font size', 'midgardsson-accessibility-toolkit'); ?>">
                        <span aria-hidden="true">A+</span>
                    </button>
                </div>
                <div class="atk-font-size-display">
                    <span><?php esc_html_e('Current:', 'midgardsson-accessibility-toolkit'); ?> <strong class="atk-current-size">100%</strong></span>
                </div>
            </div>

            <!-- Dyslexia Font -->
            <div class="atk-control-group">
                <label class="atk-control-label">
                    <input type="checkbox" class="atk-checkbox" data-action="toggle-dyslexia" id="atk-dyslexia">
                    <span><?php esc_html_e('Dyslexia-Friendly Font', 'midgardsson-accessibility-toolkit'); ?></span>
                </label>
                
                <!-- Dyslexia font size adjustment -->
                <div class="atk-dyslexia-size-controls" style="margin-top: 10px; display: none;">
                    <label class="atk-control-label" style="margin-bottom: 8px; font-size: 14px;">
                        <?php esc_html_e('Adjust Dyslexia Font Size', 'midgardsson-accessibility-toolkit'); ?>
                    </label>
                    <div class="atk-button-group">
                        <button class="atk-btn atk-btn-decrease" data-action="decrease-dyslexia-font" aria-label="<?php esc_attr_e('Decrease dyslexia font size', 'midgardsson-accessibility-toolkit'); ?>">
                            <span aria-hidden="true">A-</span>
                        </button>
                        <button class="atk-btn atk-btn-reset" data-action="reset-dyslexia-font" aria-label="<?php esc_attr_e('Reset dyslexia font size', 'midgardsson-accessibility-toolkit'); ?>">
                            <span aria-hidden="true">A</span>
                        </button>
                        <button class="atk-btn atk-btn-increase" data-action="increase-dyslexia-font" aria-label="<?php esc_attr_e('Increase dyslexia font size', 'midgardsson-accessibility-toolkit'); ?>">
                            <span aria-hidden="true">A+</span>
                        </button>
                    </div>
                    <div class="atk-font-size-display">
                        <span><?php esc_html_e('Scale:', 'midgardsson-accessibility-toolkit'); ?> <strong class="atk-dyslexia-scale">100%</strong></span>
                    </div>
                </div>
            </div>

            <!-- Dark Mode & High Contrast (side by side) -->
            <div class="atk-control-group">
                <div class="atk-toggle-row" style="display: flex; gap: 12px; justify-content: space-between;">
                    <label class="atk-control-label" style="margin-bottom: 0; flex: 1;">
                        <input type="checkbox" class="atk-checkbox" data-action="toggle-dark-mode" id="atk-dark-mode">
                        <span><?php esc_html_e('Dark Mode', 'midgardsson-accessibility-toolkit'); ?></span>
                    </label>
                    <label class="atk-control-label" style="margin-bottom: 0; flex: 1;">
                        <input type="checkbox" class="atk-checkbox" data-action="toggle-high-contrast" id="atk-high-contrast">
                        <span><?php esc_html_e('High Contrast', 'midgardsson-accessibility-toolkit'); ?></span>
                    </label>
                    <label class="atk-control-label">
                        <input type="checkbox" class="atk-checkbox" data-action="toggle-monochrome" id="atk-monochrome">
                        <span><?php esc_html_e('Mono', 'midgardsson-accessibility-toolkit'); ?></span>
                    </label>
                </div>
            </div>

            <!-- Reset All -->
            <div class="atk-control-group">
                <button class="atk-btn atk-btn-full atk-btn-reset-all" data-action="reset-all">
                    <?php esc_html_e('Reset All Settings', 'midgardsson-accessibility-toolkit'); ?>
                </button>
                        <p style="color:black;font-size:5px;padding-top:1px;">
                          <center>Accessibility Plugin - Midgardsson.no</center>
                        </p>

        </div>
    </div>
</div>