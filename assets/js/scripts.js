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
    var imgIdInput = $('#feature-image > input.image');
    var addBtn = $('#new-feature-image');
  
    $(document).on( 'click', '#feature-image .add-new-item',function( event ){
        event.preventDefault();

        if ( frame ) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select or Upload Media Of Your Chosen Persuasion',
            button: {
                text: 'Use this media'
            }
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

            arrayIDs = attachments.map( function( attachment ){
                image = '<img src="' + attachment.sizes.thumbnail.url + '" alt="" style="max-width:100%;"/>';
                action = "<button type='button' data-target='" + attachment.id + "' class='button-warning'><span class='dashicons dashicons-edit'></span></button>";
                action += "<button type='button' data-target='" + attachment.id + "' class='button-danger'><span class='dashicons dashicons-trash'></span></button>";
                div = "<div data-id='" + attachment.id + "' class='gallery-item'>" + image + action + "</div>";
                $('#feature-image > #thumbnail').html( div );

                return attachment.id;
            })

            imgIdInput.val( arrayIDs );
        });

        frame.open();
    });

    $(document).on('click','#feature-image button.button-warning',function( event ){
        event.preventDefault();

        if ( frame ) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select or Upload Media Of Your Chosen Persuasion',
            button: {
                text: 'Use this media'
            }
        });

        frame.on('open', function () {
            var id = imgIdInput.val();
            var library = frame.state().get('selection');

            attachment = wp.media.attachment(id);
            attachment.fetch();
            library.add( attachment );

        });

        $(this).parent().remove();

        frame.on( 'select', function() {
            var attachment = frame.state().get('selection').toJSON()[0];

            console.log(attachment);
            image = '<img src="' + attachment.sizes.thumbnail.url + '" alt="" style="max-width:100%;"/>';
            action = "<button type='button' data-target='" + attachment.id + "' class='button-warning'><span class='dashicons dashicons-edit'></span></button>";
            action += "<button type='button' data-target='" + attachment.id + "' class='button-danger'><span class='dashicons dashicons-trash'></span></button>";
            div = "<div data-id='" + attachment.id + "' class='gallery-item'>" + image + action + "</div>";
            $('#feature-image > #thumbnail').html( div );

            imgIdInput.val( attachment.id );
        });

        frame.open();
    })

    $(document).on('click','#feature-image button.button-danger',function( event ){
        event.preventDefault();

        $(this).parent().remove();
        var media_url = imgIdInput.data('href');
        var div = "<div id='new-feature-image'> \
            <button  type='button' class='add-new-item'  href='" + media_url +"'>\
                <span class='dashicons dashicons-plus'></span>\
            </button>\
        </div>";
        $('#feature-image > #thumbnail').html( div );
        imgIdInput.val('');
    })

    $('#addtag #submit').click(function(){
        if (!$('#addtag .form-invalid').length) {
            console.log($('#feature-image > #thumbnail > #new-feature-image').length)
            if( $('#feature-image > #thumbnail > #new-feature-image').length != 0 ) {
                imgIdInput.val("");
            }

            $('#feature-image > #thumbnail > #new-feature-image').empty();
            var media_url = imgIdInput.data('href');
            var div = "<div id='new-feature-image'> \
                <button  type='button' class='add-new-item'  href='" + media_url +"'>\
                    <span class='dashicons dashicons-plus'></span>\
                </button>\
            </div>";
            $('#feature-image > #thumbnail').html( div );
        }
    })
});