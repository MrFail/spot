<tr class="form-field">
	<th scope="row" valign="top">
		<label>Feature image for category</label>
	</th>
	<td>
		<div id="feature-image" class="form-field">
			<div id="thumbnail">
				<?php if ( isset( $image ) && !empty( $image ) ) : ?>
				<div data-id='<?php echo $image->id; ?>'>
					<img src="<?php echo $image->url; ?>" alt="" style="max-width:100%;"/>
					<button data-target='<?php echo $image->id; ?>' type='button' class='button-warning'>
						<span class='dashicons dashicons-edit'></span>
					</button>
					<button type='button' data-target='<?php echo $image->id; ?>' class='button-danger'>
						<span class='dashicons dashicons-trash'></span>
					</button>
				</div>
				<?php else: ?>
				<div id="new-feature-image">
					<button  type='button' class="add-new-item"  href="<?php echo $mediaURL; ?>">
						<span class="dashicons dashicons-plus"></span>
					</button>
				</div>
				<?php endif; ?>
			</div>
			<!-- A hidden input to set and post the chosen image id -->
			<input class="image" name="feature_image" type="hidden" value="<?php echo esc_attr( $value ); ?>" data-href="<?php echo $mediaURL; ?>"/>
		</div>
	</td>
</tr>