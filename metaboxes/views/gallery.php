<div class="gallery-items">
<?php if ( isset( $images ) && is_array( $images ) ) : ?>
	<?php foreach ($images as $image ): ?>
	<div data-id='<?php echo $image->id; ?>' class='gallery-item'>
		<img src="<?php echo $image->url; ?>" alt="" style="max-width:100%;"/>
		<button data-target='<?php echo $image->id; ?>' type='button' class='button-danger'>
			<span class='dashicons dashicons-trash'></span>
		</button>
	</div>
	<?php endforeach ?>
<?php endif; ?>
	<div>
		<button  type='button' class="add-new-item"  href="<?php echo $mediaURL; ?>">
			<span class="dashicons dashicons-plus"></span>
		</button>
	</div>
</div>

<!-- A hidden input to set and post the chosen image id -->
<input class="images-array" name="gallery" type="hidden" value="<?php echo esc_attr( $gallery ); ?>" />