let map;
let directionsService;
let directionsRenderer;

function initMap() {

map = new google.maps.Map(document.getElementById("map"), {
zoom: 17,
center: { lat: 13.72154497825811, lng: 100.45333708975568 }
});

// let siamMarker = new google.maps.Marker({
//     position: { lat: 13.72154497825811, lng: 100.45333708975568 },
//     map: map,
//     title: "Siam University"
// });

let infoWindow = new google.maps.InfoWindow({
    content: "<b>Siam University</b><br>Bangkok, Thailand"
});

siamMarker.addListener("click", function() {
    infoWindow.open(map, siamMarker);
});

directionsService = new google.maps.DirectionsService();

directionsRenderer = new google.maps.DirectionsRenderer();

directionsRenderer.setMap(map);

fetch("./api/buildings.php")
.then(response => response.json())
.then(data => {
    
    data.forEach(building => {
        
        let marker = new google.maps.Marker({
position: {
    lat: parseFloat(building.latitude),
    lng: parseFloat(building.longitude)
},
map: map,
title: building.name,
icon: "assets/icons/" + building.icon
});

marker.addListener("click", () => {

navigator.geolocation.getCurrentPosition(function(position){

let userLat = position.coords.latitude;
let userLng = position.coords.longitude;

calculateRoute(
userLat,
userLng,
building.latitude,
building.longitude
);

});

});

});

});

}

window.onload = initMap;

function calculateRoute(startLat, startLng, endLat, endLng) {

let start = new google.maps.LatLng(startLat, startLng);
let end = new google.maps.LatLng(endLat, endLng);

let request = {
origin: start,
destination: end,
travelMode: google.maps.TravelMode.WALKING
};

directionsService.route(request, function(result, status){

if(status === "OK"){
directionsRenderer.setDirections(result);

}

});

}