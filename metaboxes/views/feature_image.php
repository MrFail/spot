<div id="feature-image" class="form-field">
	<label>Feature image for category</label>
	<?php if ( isset( $image ) && !empty( $image ) ) : ?>
	<div data-id='<?php echo $image->id; ?>' class='gallery-item'>
		<img src="<?php echo $image->url; ?>" alt="" style="max-width:100%;"/>
		<button data-target='<?php echo $image->id; ?>' type='button' class='button-success'>
			<span class='dashicons dashicons-pencil'></span>
		</button>
	</div>
	<?php else: ?>
	<div>
		<button  type='button' class="add-new-item"  href="<?php echo $mediaURL; ?>">
			<span class="dashicons dashicons-plus"></span>
		</button>
	</div>
	<?php endif; ?>
	<p>Some description about this shit!!</p>

	<!-- A hidden input to set and post the chosen image id -->
	<input class="image" name="feature_image" type="hidden" value="<?php echo esc_attr( $image->id ); ?>" />
</div>