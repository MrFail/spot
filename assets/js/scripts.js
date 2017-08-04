/**
 * Gallery metabox events
 */
jQuery(function($){
    var frame;
    var metaBox = $('#gallery');
    var imgIdInput = $('#gallery .images-array' );
  
    $('#gallery .add-new-item').on( 'click', function( event ){
        event.preventDefault();

        if ( frame ) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select or Upload Media Of Your Chosen Persuasion',
            button: {
                text: 'Use this media'
            },
            multiple: true
        });

        frame.on('open', function () {
            var selectedImages = imgIdInput.val().split(',');
            var library = frame.state().get('selection');

            selectedImages.forEach(function(id){
                attachment = wp.media.attachment(id);
                attachment.fetch();
                library.add( attachment );
            });
        });

        frame.on( 'select', function() {
            var attachments = frame.state().get('selection').toJSON();

            jQuery(document).ready(function(){
                var items = jQuery('.gallery-items').find('.gallery-item');

                if( items.length ) {
                    items.remove();
                }
            })

            arrayIDs = attachments.map( function( attachment ){
                image = '<img src="' + attachment.sizes.thumbnail.url + '" alt="" style="max-width:100%;"/>';
                action = "<button type='button' data-target='" + attachment.id + "' class='button-danger'><span class='dashicons dashicons-trash'></span></button>";
                div = "<div data-id='" + attachment.id + "' class='gallery-item'>" + image + action + "</div>";
                $('#gallery .gallery-items').prepend( div );

                return attachment.id;
            })

            imgIdInput.val( arrayIDs );
        });

        frame.open();
    });

    $(document).on('click','#gallery button.button-danger',function(){

        var id = $(this).data('target');
        console.log(id)

        var array = imgIdInput.val().split(',');

        array = array.filter(function( value ){
            return id != value;
        });

        $(this).parent().remove();
        imgIdInput.val(array);
    })
});

/**
 * Feature image of taxonomy
 */
 jQuery(function($){
    var frame;
    var metaBox = $('#feature-image');
    var imgIdInput = $('#feature-image   .images-array' );
  
    $('#gallery .add-new-item').on( 'click', function( event ){
        event.preventDefault();

        if ( frame ) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select or Upload Media Of Your Chosen Persuasion',
            button: {
                text: 'Use this media'
            },
            multiple: true
        });

        frame.on('open', function () {
            var selectedImages = imgIdInput.val().split(',');
            var library = frame.state().get('selection');

            selectedImages.forEach(function(id){
                attachment = wp.media.attachment(id);
                attachment.fetch();
                library.add( attachment );
            });
        });

        frame.on( 'select', function() {
            var attachments = frame.state().get('selection').toJSON();

            jQuery(document).ready(function(){
                var items = jQuery('.gallery-items').find('.gallery-item');

                if( items.length ) {
                    items.remove();
                }
            })

            arrayIDs = attachments.map( function( attachment ){
                image = '<img src="' + attachment.sizes.thumbnail.url + '" alt="" style="max-width:100%;"/>';
                action = "<button type='button' data-target='" + attachment.id + "' class='button-danger'><span class='dashicons dashicons-trash'></span></button>";
                div = "<div data-id='" + attachment.id + "' class='gallery-item'>" + image + action + "</div>";
                $('#gallery .gallery-items').prepend( div );

                return attachment.id;
            })

            imgIdInput.val( arrayIDs );
        });

        frame.open();
    });

    $(document).on('click','#gallery button.button-danger',function(){

        var id = $(this).data('target');
        console.log(id)

        var array = imgIdInput.val().split(',');

        array = array.filter(function( value ){
            return id != value;
        });

        $(this).parent().remove();
        imgIdInput.val(array);
    })
});