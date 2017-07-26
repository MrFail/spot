<div id="address">
	<div id="web-address" class="form-group">
		<label>Web address</label>
		<input type="text" name="web_address" value="<?php //echo $web_address; ?>" class="newtag form-input-tip ui-autocomplete-input" autocomplete="off" />
	</div>
	<div id="personal-data" class="form-group">
		<div class="left">
			<label>Phone number</label>
			<input type="text" name="phone" value="<?php //echo $phone; ?>" autocomplete="off" />
		</div>
		<div class="right">
			<label>Email address</label>
			<input type="email" name="email" value="<?php //echo $email; ?>" autocomplete="off" />
		</div>
	</div>
	<div class="br"></div>
	<div id="map" class="form-group">
		<label>Address</label>
		<input type="text" name="address" value="<?php //echo $address; ?>" class="newtag form-input-tip ui-autocomplete-input" autocomplete="off" />
		<div class="left">
			<label>Latitude</label>
			<input type="text" name="latitude" value="<?php //echo $latitude; ?>" autocomplete="off" />
		</div>
		<div class="right">
			<label>Longitude </label>
			<input type="email" name="longitude" value="<?php //echo $longitude; ?>" autocomplete="off" />
		</div>
	</div>
</div>

    <script>
      // Note: This example requires that you consent to location sharing when
      // prompted by your browser. If you see the error "The Geolocation service
      // failed.", it means you probably did not give permission for the browser to
      // locate you.

      // function initMap() {
      //   var map = new google.maps.Map(document.getElementById('map'), {
      //     center: {lat: -34.397, lng: 150.644},
      //     zoom: 6
      //   });
      //   var infoWindow = new google.maps.InfoWindow({map: map});

      //   // Try HTML5 geolocation.
      //   if (navigator.geolocation) {
      //     navigator.geolocation.getCurrentPosition(function(position) {
      //       var pos = {
      //         lat: position.coords.latitude,
      //         lng: position.coords.longitude
      //       };

      //       infoWindow.setPosition(pos);
      //       infoWindow.setContent('Location found.');
      //       map.setCenter(pos);
      //     }, function() {
      //       handleLocationError(true, infoWindow, map.getCenter());
      //     });
      //   } else {
      //     // Browser doesn't support Geolocation
      //     handleLocationError(false, infoWindow, map.getCenter());
      //   }
      // }

      // function handleLocationError(browserHasGeolocation, infoWindow, pos) {
      //   infoWindow.setPosition(pos);
      //   infoWindow.setContent(browserHasGeolocation ?
      //                         'Error: The Geolocation service failed.' :
      //                         'Error: Your browser doesn\'t support geolocation.');
      // }
    </script>
    <!-- <script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"> -->
    </script>