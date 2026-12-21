function validateBuildingForm(){

let name = document.forms["buildingForm"]["name"].value;

if(name.length < 3){

alert("Building name too short");
return false;

}

return true;

}