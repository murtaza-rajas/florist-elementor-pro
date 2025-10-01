jQuery(function ($) {
    async function fepRequest(action, data = {}, $btn = null) {
        if ($btn) $btn.prop('disabled', true);

        try {
            const response = await fetch(fep_demo_importer.ajax_url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: new URLSearchParams({
                    action,
                    nonce: fep_demo_importer.nonce,
                    ...data
                })
            });

            return await response.json();
        } catch (err) {
            fepShowAlert('AJAX error.');
            return { success: false, data: err.message };
        } finally {
            if ($btn) $btn.prop('disabled', false);
        }
    }

    // Close dropdown on outside click
    $(document).on('click', function (e) {
        $('.fep-plugin-dropdown').removeClass('open')
            .filter(function () {
                return $(this).is(e.target) || $(this).has(e.target).length;
            }).addClass('open');
    });

    $(document).on('click', '.fep-plugin-dropdown-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).closest('.fep-plugin-dropdown').toggleClass('open');
    });

    // Plugin action
    $(document).on('click', '.fep-plugin-action', async function (e) {
        e.preventDefault();

        var $row = $(this).closest('tr');
        $row.find('.fep-loader').css('display', 'inline-block');
        $row.find('.status-icon-completed, .status-icon-pending').hide();

        const $link = $(this);
        const res = await fepRequest('fep_plugin_action', {
            plugin: $link.data('plugin'),
            plugin_action: $link.data('action')
        });
        $row.find('.fep-loader').hide();
        if (res.success) {

            if ($link.data('action') == 'install' || $link.data('action') == 'uninstall') {
                location.reload();
            }

            $row.find('.status-icon-completed').show();
        } else {
            $row.find('.status-icon-pending').show();
            fepShowAlert(res.data || 'Something went wrong.')
        }
    });

    // Import all content
    $(document).on('click', '.fep-import-content-btn', async function (e) {
        e.preventDefault();
        var $row = $(this).parent('.fep-import-content-wrap').find('.fep-loader');
        $row.css('display', 'inline-block');

        $('.fep-import-content-btn').prop('disabled', true);
        const res = await fepRequest('fep_content_import', {}, $(this));
        $row.hide();
        fepShowAlert(res.success ? (res.data.message || 'Demo imported!') : (res.data || 'Import failed.'));
    });

    // Import page
    $(document).on('click', '.fep-import-page-btn', async function (e) {
        e.preventDefault();
        const domain = $(this).data('domain');
        const res = await fepRequest('fep_page_import', { domain }, $(this));
        if (res.success) {
            await fepImportMenu();
            fepShowAlert(res.data.message || 'Demo page imported!');
        } else fepShowAlert(res.data || 'Import failed.');
    });

    // Run importer
    $(document).on('click', '#fep-run-importer', async function (e) {
        e.preventDefault();

        activateTab('fep-plugins-tab');
        const plugins = $('.fep-plugin-dropdown .fep-plugin-dropdown-content')
            .map(function () {
                return { plugin: $(this).data('plugin'), action: $(this).data('action'), selector: $(this).closest('.fep-plugin-row')};
            }).get().filter(p => p.action !== 'none');

        // Process plugins sequentially
        for (let p of plugins) {

            var $row = p.selector;
            $row.find('.fep-loader').css('display', 'inline-block');
            $row.find('.status-icon-completed, .status-icon-pending').hide();

            await fepRequest('fep_plugin_action', { plugin: p.plugin, plugin_action: p.action });

            $row.find('.fep-loader').hide();
            $row.find('.status-icon-completed').show();
        }

        activateTab('fep-contents-tab', 'fep-plugins-tab');
        // Import content after plugins
        const templates = $('.fep-import-page-btn').map((_, el) => {
            return { domain:$(el).data('domain'), selector: $(el).closest('.fep-plugin-row') }
        }).get();

        var $row = $('.fep-import-content-wrap .fep-loader');
        $row.css('display', 'inline-block');

        $('.fep-import-content-btn').prop('disabled', true);

        const res = await fepRequest('fep_content_import');
        if (res.success) {

            $row.hide();
            fepShowAlert(res.data.message || 'Demo imported!');
            await importTemplates(templates);
        } else fepShowAlert(res.data || 'Import failed.');
    });

    // Close alert
    $(document).on('click', '.fep-custom-alert-close', function () {
        $(this).closest('.fep-custom-alert-wrap').fadeOut(300);
    });

    // Sequential template importer
    async function importTemplates(templates) {

        activateTab('fep-pages-tab', 'fep-contents-tab');
        for (let template of templates) {

            var $row = template.selector;
            $row.find('.fep-loader').css('display', 'inline-block');
            $row.find('.status-icon-completed, .status-icon-pending').hide();

            const domain = template.domain;
            const res = await fepRequest('fep_page_import', { domain });
            
            $row.find('.fep-loader').hide();
            $row.find('.status-icon-completed').show();
            if (!res.success) fepShowAlert(res.data || `Template import failed for ${domain}.`);
        }
        fepShowAlert('All templates imported!');

        const seutp_links_red = await fepRequest('fep_setup_edit_links');
        if (seutp_links_red.success && seutp_links_red.data.edit_url) {
            jQuery('.fep-demo-edit-elementor-btn').attr('href', seutp_links_red.data.edit_url);
        }

        await fepImportMenu();

        activateTab('fep-final-tab', 'fep-pages-tab');
    }

    // Menu creation
    async function fepImportMenu() {
        const res = await fepRequest('fep_create_menus');
        fepShowAlert(res.success ? (res.data.message || 'Menus Created!') : (res.data || 'Menu Creation failed.'));
    }

    // Alert helper
    function fepShowAlert(message) {
        jQuery('.fep-custom-alert-wrap .fep-custom-alert-message').html(message);
        jQuery('.fep-custom-alert-wrap').fadeIn(300);
    }

    function activateTab(tabId, prevTabId = null) {
        $('.fep-tab-nav-box .nav-link').removeClass('active');
        $(`#${tabId}`).addClass('active loading');
        if (prevTabId) {
            $(`#${prevTabId}`).addClass('completed');
            $(`#${prevTabId}`).removeClass('loading');
        }
        // Show tab content
        $('.tab-pane').removeClass('show active');
        $($(document).find(`#${tabId}`).data('bs-target')).addClass('show active');
    }
});
