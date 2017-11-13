<div id="address">
    <div id="web-address" class="form-group">
        <label>Web address</label>
        <input type="text" name="web_address" value="<?php echo $web_address; ?>" class="newtag form-input-tip ui-autocomplete-input" autocomplete="off" />
    </div>
    <div id="personal-data" class="form-group">
        <div class="left">
            <label>Phone number</label>
            <input type="text" name="phone" value="<?php echo $phone; ?>" autocomplete="off" />
        </div>
        <div class="right">
            <label>Email address</label>
            <input type="email" name="email" value="<?php echo $email; ?>" autocomplete="off" />
        </div>
    </div>
    <div class="br"></div>
    <div id="map" class="form-group">
        <label>Address</label>
        <input type="text" name="address" value="<?php echo $address; ?>" class="newtag form-input-tip ui-autocomplete-input" autocomplete="off" />
        <div class="left">
            <label>Latitude</label>
            <input id="latitude" type="text" name="latitude" value="<?php echo $latitude; ?>" autocomplete="off" />
        </div>
        <div class="right">
            <label>Longitude </label>
            <input id="longitude" type="text" name="longitude" value="<?php echo $longitude; ?>" autocomplete="off" />
        </div>
    </div>
    <div id="geo-location" style="height: 500px;">
    </div>
</div>
<script>

    var markersArray = [];
    function initMap() {
        <?php if( isset($latitude) && !empty($latitude) && isset($longitude) && !empty($longitude) ): ?>
        var location = {lat: <?php echo $latitude; ?>, lng: <?php echo $longitude; ?> };
        <?php else: ?>
        var location = {lat: -34.397, lng: 150.644 };
        <?php endif; ?>


        var map = new google.maps.Map(document.getElementById('geo-location'), {
            center: location,
            zoom: 17,
        });
        var infoWindow = new google.maps.InfoWindow({map: map});

        var marker = new google.maps.Marker({
            position: location,
            title: <?php echo isset( $post->post_title ) ? "'$post->post_title'" : "'Location'"; ?>,
        });

        // To add the marker to the map, call setMap();
        marker.setMap(map);
        markersArray.push(marker);
        // moveBus( map, marker );
        google.maps.event.addListener(map, "click", function(event) {
            // place a marker
            placeMarker(map,event.latLng);

            // display the lat/lng in your form's lat/lng fields
            document.getElementById("latitude").value = event.latLng.lat();
            document.getElementById("longitude").value = event.latLng.lng();
        });
    }
    function placeMarker(map,location) {
        // first remove all markers if there are any
        deleteOverlays();

        var marker = new google.maps.Marker({
            position: location,
            map: map
        });

        // add marker in markers array
        markersArray.push(marker);

        //map.setCenter(location);
        console.log(markersArray);
    }

    // Deletes all markers in the array by removing references to them
    function deleteOverlays() {
        if (markersArray) {
            for (i in markersArray) {
                markersArray[i].setMap(null);
            }
            markersArray.length = 0;
        }
    }
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCDWE4UlcMpkHdcMHPzc8j0LEW7euy4YVs&libraries=places&callback=initMap">
</script>