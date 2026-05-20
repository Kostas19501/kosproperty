<h1><?php esc_html_e('Welcome to kosProperty Plugin','kosproperty'); ?></h1>
<div class="content">
    <?php settings_errors(); ?>
    <form method="post" action="options.php">
        <?php
            settings_fields('kosproperty_settings');
            do_settings_sections('kosproperty_settings');
            submit_button();
        ?>
    </form>
</div>