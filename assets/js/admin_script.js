jQuery(function($){

    var mediaUploader;
    $('#service_meta_image').click(function(e) {
        e.preventDefault();

        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Image',
            button: {
                text: 'Select'
            },
            multiple: false
        });

        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('input[name="service_meta_image"]').val(attachment.url);
        });

        mediaUploader.open();
    });

    var mediaUploader;
    $('#post_image_one').click(function(e) {
        e.preventDefault();

        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Image',
            button: {
                text: 'Select'
            },
            multiple: false
        });

        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('input[name="post_image_one"]').val(attachment.url);
        });

        mediaUploader.open();
    });

    var mediaUploader;
    $('#post_point_two').click(function(e) {
        e.preventDefault();

        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Image',
            button: {
                text: 'Select'
            },
            multiple: false
        });

        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('input[name="post_point_two"]').val(attachment.url);
        });

        mediaUploader.open();
    });

    var mediaUploader;
    $('#post_point_three').click(function(e) {
        e.preventDefault();

        mediaUploader = wp.media.frames.file_frame = wp.media({
            title: 'Choose Image',
            button: {
                text: 'Select'
            },
            multiple: false
        });

        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('input[name="post_point_three"]').val(attachment.url);
        });

        mediaUploader.open();
    });

});
