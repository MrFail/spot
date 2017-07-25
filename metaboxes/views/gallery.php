<!-- Your image container, which can be manipulated with js -->
<div class="custom-img-container">
    <?php if ( is_array( $images ) ) : ?>
    	<?php foreach ($images as $url ): ?>
        	<img src="<?php echo $image; ?>" alt="" style="max-width:100%;" />
        	    <a class="delete-custom-img" href="#"> <?php _e('Remove this image') ?> </a>
    	<?php endforeach ?>
    <?php endif; ?>
</div>

<!-- Your add & remove image links -->
<p class="hide-if-no-js">
	<a class="upload-custom-img"  href="<?php echo $uploadLink ?>">
        <?php _e('Set custom image') ?>
    </a>
</p>


<!-- A hidden input to set and post the chosen image id -->
<input class="custom-img-id" name="custom-img-id" type="hidden" value="<?php echo esc_attr( $imageID ); ?>" />